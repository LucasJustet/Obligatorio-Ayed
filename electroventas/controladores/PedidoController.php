<?php
// Asegúrese de que las rutas relativas sean correctas para su estructura de archivos
require_once __DIR__ . '/../clases/Pedido.php'; 
require_once __DIR__ . '/../clases/Producto.php'; 
require_once 'DetallePedidoController.php';
require_once 'ProductoController.php'; 

class PedidoController {

    private static function initSession() {
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
        if (!isset($_SESSION['pedidos'])) { $_SESSION['pedidos'] = []; }
        if (!isset($_SESSION['pedido_ultimo_id'])) { $_SESSION['pedido_ultimo_id'] = 0; }
        
        // Definición de constantes si no están en Pedido.php
        if (!defined('Pedido::ESTADO_PENDIENTE')) {
             define('Pedido::ESTADO_PENDIENTE', 'Pendiente');
             define('Pedido::ESTADO_RECIBIDO', 'Recibido');
        }
    }
    
    /**
     * Crea un nuevo Pedido de Compra (estado PENDIENTE).
     * El stock NO se toca en este punto.
     */
    public static function crear($proveedorId, $detallesData) {
        self::initSession(); 
        
        if (empty($proveedorId) || !is_numeric($proveedorId) || $proveedorId <= 0 || empty($detallesData) || !is_array($detallesData)) {
            return ['exito' => false, 'mensaje' => 'Validación de proveedor o detalles fallida.', 'tipo' => 'danger'];
        }

        $_SESSION['pedido_ultimo_id']++;
        $nuevoPedidoId = $_SESSION['pedido_ultimo_id'];
        $montoTotal = 0.0;
        $detallesPedido = [];
        
        // --- 1. PROCESAR DETALLES (SIN AFECTAR STOCK) ---
        foreach ($detallesData as $data) {
            $producto = ProductoController::buscarPorId($data['productoId'] ?? null);
            $cantidad = intval($data['cantidad'] ?? 0);
            $precioUnitario = floatval($data['precioUnitario'] ?? 0);

            if (!$producto || $cantidad <= 0 || $precioUnitario <= 0) {
                $_SESSION['pedido_ultimo_id']--;
                return ['exito' => false, 'mensaje' => 'Validación fallida: Producto, Cantidad o Precio no válidos.', 'tipo' => 'danger'];
            }
            
            $resultadoDetalle = DetallePedidoController::crear($nuevoPedidoId, $producto, $cantidad, $precioUnitario);
            
            if (!$resultadoDetalle['exito']) {
                $_SESSION['pedido_ultimo_id']--;
                DetallePedidoController::eliminarPorPedido($nuevoPedidoId); 
                return $resultadoDetalle;
            }
            
            $detalleObjeto = $resultadoDetalle['detalle'];
            $montoTotal += $detalleObjeto->getSubtotal();
            $detallesPedido[] = $detalleObjeto;
        }

        $nuevoPedido = new Pedido($nuevoPedidoId, $proveedorId, $detallesPedido, $montoTotal);
        $_SESSION['pedidos'][] = $nuevoPedido;

        return ['exito' => true, 'mensaje' => 'Pedido N°' . $nuevoPedidoId . ' creado. Stock pendiente de recibir. Total: $' . number_format($montoTotal, 2), 'tipo' => 'success', 'pedido' => $nuevoPedido];
    }

    /**
     * Marca el pedido como Recibido y actualiza el inventario (SUMA stock).
     */
    public static function marcarComoRecibido($id) {
        self::initSession();

        $pedido = self::buscarPorId($id);

        if (!$pedido) {
            return ['exito' => false, 'mensaje' => 'Pedido no encontrado.', 'tipo' => 'danger'];
        }

        if ($pedido->getEstado() !== Pedido::ESTADO_PENDIENTE) {
            return ['exito' => false, 'mensaje' => 'El pedido ya está en estado "' . $pedido->getEstado() . '".', 'tipo' => 'warning'];
        }
        
        $ajustesExitosos = [];

        // 🟢 PASO CLAVE: AJUSTAR STOCK (SUMAR)
        foreach ($pedido->getDetalle() as $detalle) {
            $productoId = $detalle->getProducto()->getId(); 
            $cantidad = $detalle->getCantidad();
            
            // Ajustar stock: La cantidad es POSITIVA para SUMAR al inventario.
            $resultadoAjuste = ProductoController::ajustarStock($productoId, $cantidad);
            
            if (!$resultadoAjuste['exito']) {
                // Fallo: Revertir los ajustes de stock ya realizados antes de salir.
                foreach ($ajustesExitosos as $prodId => $cantRevertir) {
                    // Revertir con cantidad negativa
                    ProductoController::ajustarStock($prodId, -$cantRevertir); 
                }
                return ['exito' => false, 'mensaje' => 'Fallo al ajustar el stock para el Producto ID ' . $productoId . '. Recepción cancelada.', 'tipo' => 'danger'];
            }
            $ajustesExitosos[$productoId] = $cantidad;
        }

        // Si todos los stocks se ajustaron, cambiar el estado del pedido
        if ($pedido->marcarComoRecibido()) {
            return ['exito' => true, 'mensaje' => 'Pedido N°' . $id . ' recibido exitosamente y el **Stock Actualizado**.', 'tipo' => 'success'];
        }

        // Si el cambio de estado falla (seguro), revertir los ajustes de stock
        foreach ($ajustesExitosos as $prodId => $cantRevertir) {
            ProductoController::ajustarStock($prodId, -$cantRevertir);
        }
        return ['exito' => false, 'mensaje' => 'Error interno al cambiar el estado del pedido.', 'tipo' => 'danger'];
    }
    
    /**
     * Elimina el Pedido de Compra.
     * Si está PENDIENTE: lo elimina sin tocar stock.
     * Si está RECIBIDO: Revierte el stock antes de eliminarlo.
     */
    public static function eliminar($id) {
        self::initSession(); 
        $pedido = self::buscarPorId($id);

        if (!$pedido) {
            return ['exito' => false, 'mensaje' => 'Pedido N°' . $id . ' no encontrado.', 'tipo' => 'danger'];
        }

        $estado = $pedido->getEstado();
        $mensajeAdicional = '';

        // 1. Lógica de reversión de stock si es RECIBIDO
        if ($estado === Pedido::ESTADO_RECIBIDO) {
            $ajustesExitosos = [];
            
            foreach ($pedido->getDetalle() as $detalle) {
                $productoId = $detalle->getProducto()->getId(); 
                $cantidad = $detalle->getCantidad();
                
                // Revertir stock: La cantidad es NEGATIVA para RESTAR del inventario.
                $resultadoAjuste = ProductoController::ajustarStock($productoId, -$cantidad);
                
                if (!$resultadoAjuste['exito']) {
                    // Fallo: Revertir los ajustes de stock ya realizados antes de salir.
                    foreach ($ajustesExitosos as $prodId => $cantRevertir) {
                        // Revertir con cantidad POSITIVA
                        ProductoController::ajustarStock($prodId, $cantRevertir); 
                    }
                    return ['exito' => false, 'mensaje' => 'Error al revertir stock del Producto ID ' . $productoId . '. Eliminación cancelada.', 'tipo' => 'danger'];
                }
                // Guardamos la cantidad *positiva* para revertir si hay un error más adelante.
                $ajustesExitosos[$productoId] = $cantidad; 
            }
            $mensajeAdicional = " **(Se revirtió el stock)**";

        } elseif ($estado !== Pedido::ESTADO_PENDIENTE) {
            // Bloquear si el estado es diferente de Recibido o Pendiente
             return ['exito' => false, 'mensaje' => 'No se puede eliminar un pedido con estado "' . $estado . '". Solo se permiten "Pendiente" o "Recibido".', 'tipo' => 'warning'];
        }
        
        // 2. Eliminar de la sesión y los detalles asociados
        $pedidosRestantes = array_filter($_SESSION['pedidos'], function($p) use ($id) {
            return $p->getId() != $id;
        });
        
        $_SESSION['pedidos'] = array_values($pedidosRestantes); // Reindexar
        DetallePedidoController::eliminarPorPedido($id); 

        $msg = 'Pedido N°' . $id . ' y sus detalles asociados fueron eliminados.';
        return ['exito' => true, 'mensaje' => $msg . $mensajeAdicional, 'tipo' => 'success'];
    }

    public static function listarTodos() {
        self::initSession(); 
        return $_SESSION['pedidos'];
    }

    public static function buscarPorId($id) {
        self::initSession(); 
        
        foreach ($_SESSION['pedidos'] as $pedido) {
            if ($pedido->getId() == $id) {
                return $pedido;
            }
        }
        return null;
    }
}