<?php

require_once __DIR__ . '/../clases/DetallePedido.php'; 

class DetallePedidoController {

    /**
     * Inicializar  el array de detalles y el contador de ID en la sesión.
     */
    private static function initSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        // Array principal que contendrá todos los objetos DetallePedido
        if (!isset($_SESSION['detalles_pedido'])) {
            $_SESSION['detalles_pedido'] = []; 
        }
        // Contador para simular IDs autoincrementables
        if (!isset($_SESSION['detalle_ultimo_id'])) {
            $_SESSION['detalle_ultimo_id'] = 0;
        }
    }

    /**
     * Crea un nuevo objeto DetallePedido y lo almacena en la colección de la sesión.
     * Este método es llamado por PedidoController::crear().
     * * @param int $pedidoId ID del pedido al que pertenece este detalle.
     * @param Producto $producto Objeto Producto.
     * @param int $cantidad Cantidad solicitada.
     * @param float $precioUnitario Precio unitario acordado.
     * @return array Resultado de la operación, incluyendo el objeto DetallePedido creado.
     */
    public static function crear($pedidoId, Producto $producto, $cantidad, $precioUnitario) {
        self::initSession();

        // Validación de datos
        if (!is_numeric($cantidad) || $cantidad <= 0 || !is_numeric($precioUnitario) || $precioUnitario < 0) {
            return [
                'exito' => false,
                'mensaje' => 'La cantidad debe ser mayor a cero y el precio unitario no puede ser negativo.',
                'tipo' => 'danger'
            ];
        }

        // Generar ID simulado
        $_SESSION['detalle_ultimo_id']++;
        $nuevoId = $_SESSION['detalle_ultimo_id'];

        // Crear instancia del objeto DetallePedido
        $nuevoDetalle = new DetallePedido($nuevoId, $pedidoId, $producto, $cantidad, $precioUnitario);

        // Almacenar en la sesión
        $_SESSION['detalles_pedido'][] = $nuevoDetalle;

        return [
            'exito' => true,
            'mensaje' => 'Detalle agregado: ' . $producto->getNombre() . ' x' . $cantidad,
            'tipo' => 'success',
            'detalle' => $nuevoDetalle // Importante retornar el objeto para que PedidoController pueda calcular el total
        ];
    }
    
    /**
     * Retorna todos los objetos DetallePedido asociados a un Pedido ID específico.
     *
     * @param int $pedidoId ID del pedido.
     * @return array Array de objetos DetallePedido.
     */
    public static function listarPorPedido($pedidoId) {
        self::initSession();
        $detallesPedido = [];
        
        foreach ($_SESSION['detalles_pedido'] as $detalle) {
            // Se asume que la clase DetallePedido tiene el getter getPedidoId()
            if (method_exists($detalle, 'getPedidoId') && $detalle->getPedidoId() == $pedidoId) { 
                $detallesPedido[] = $detalle;
            }
        }
        return $detallesPedido;
    }
    
    /**
     * Elimina todos los detalles asociados a un pedido. Usado por PedidoController::eliminar().
     *
     * @param int $pedidoId ID del pedido cuyos detalles se eliminarán.
     * @return bool True si se realizó la operación.
     */
    public static function eliminarPorPedido($pedidoId) {
        self::initSession();
        
        $detallesRestantes = [];
        $eliminados = 0;
        
        foreach ($_SESSION['detalles_pedido'] as $detalle) {
            if (method_exists($detalle, 'getPedidoId') && $detalle->getPedidoId() != $pedidoId) {
                $detallesRestantes[] = $detalle;
            } else {
                $eliminados++;
            }
        }
        
        $_SESSION['detalles_pedido'] = $detallesRestantes;
        
        return $eliminados > 0;
    }
}