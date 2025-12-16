<?php

// =========================================================
// 1. INCLUDES Y DEPENDENCIAS
// =========================================================
// Asegúrese de que estas rutas son CORRECTAS en relación a la ubicación de este archivo.
require_once __DIR__ . '/../clases/Pedido.php';
require_once __DIR__ . '/../clases/Producto.php';
require_once __DIR__ . '/../clases/Proveedor.php'; 
require_once __DIR__ . '/../controladores/PedidoController.php';
require_once __DIR__ . '/../controladores/ProveedorController.php';
require_once __DIR__ . '/../controladores/ProductoController.php'; 
require_once __DIR__ . '/../controladores/DetallePedidoController.php'; 

// La sesión debe iniciarse antes de cualquier salida
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// =========================================================
// 2. VARIABLES DE ESTADO Y MENSAJES
// =========================================================
$mensaje = "";
$tipoMensaje = "";

// =========================================================
// 3. PROCESAR ACCIONES (POST)
// =========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion = $_POST['accion'] ?? '';
    // La variable $id se usa para el ID del Pedido en la mayoría de las acciones.
    $id = intval($_POST['id'] ?? 0); 
    
    switch ($accion) {

        case 'crear':
            $proveedorId  = intval($_POST['proveedor_id'] ?? 0);
            $detallesJson = $_POST['detalles_json'] ?? '[]'; 
            $detallesData = json_decode($detallesJson, true); 

            $resultado = PedidoController::crear($proveedorId, $detallesData);
            break;

        case 'recibir':
            $resultado = PedidoController::marcarComoRecibido($id);
            break;
            
        case 'eliminar':
            // 🚨 ACCIÓN DE ELIMINAR IMPLEMENTADA 🚨
            $resultado = PedidoController::eliminar($id);
            break;

        case 'modificar_detalle': // 🆕 Modificar cantidad de un detalle (solo pendiente)
            $detalleId     = intval($_POST['detalle_id'] ?? 0);
            $nuevaCantidad = intval($_POST['nueva_cantidad'] ?? -1);

            $resultado = PedidoController::modificarDetalle(
                $id,
                $detalleId,
                $nuevaCantidad
            );
            break;

        case 'eliminar_detalle': // 🆕 Eliminar un detalle (solo pendiente)
            $detalleId = intval($_POST['detalle_id'] ?? 0);

            $resultado = PedidoController::eliminarDetalle($id, $detalleId);
            break;

        default:
            $resultado = [
                'mensaje' => 'Acción no válida.',
                'tipo'    => 'danger'
            ];
            break;
    }

    // Asignar mensaje para la vista
    $mensaje     = $resultado['mensaje'] ?? '';
    $tipoMensaje = $resultado['tipo'] ?? 'info';
}

// =========================================================
// 4. DATOS PARA LAS VISTAS
// =========================================================

// Lista completa de pedidos
$pedidos = PedidoController::listarTodos();

// Datos para los formularios
$proveedores          = ProveedorController::listarTodos(); 
$productosDisponibles = ProductoController::listarTodos(); 

// =========================================================
// 5. VISTAS (OUTPUT)
// =========================================================
$titulo        = "Gestión de Pedidos de Compra";
$paginaActual  = "pedidos";

include '../includes/header.php';

// ---------- MOSTRAR MENSAJES ----------
if (!empty($mensaje)): ?>
    <div class="alert alert-<?php echo $tipoMensaje; ?>">
        <?php echo htmlspecialchars($mensaje); ?>
    </div>
<?php endif; ?>

<?php
// Formulario de creación
include '../vistas/formularioPedido.php';

// Listado de pedidos
include '../vistas/listarPedido.php';

// Footer
include '../includes/footer.php';
?>
