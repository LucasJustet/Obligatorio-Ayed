<?php

// ================== INCLUDES Y DEPENDENCIAS ==================
require_once __DIR__ . '/../clases/Pedido.php';
require_once __DIR__ . '/../clases/Producto.php';
require_once __DIR__ . '/../clases/Proveedor.php'; 
require_once __DIR__ . '/../controladores/PedidoController.php';
require_once __DIR__ . '/../controladores/ProductoController.php'; 
require_once __DIR__ . '/../controladores/ProveedorController.php'; 
// NO NECESITAMOS DetallePedidoController porque el objeto Pedido ya tiene la lista de DetallePedido

session_start();

// ================== VARIABLES DE ESTADO ==================
$pedido = null;
$mensaje = "";
$tipoMensaje = "";
$detalles = [];
$proveedor = null;

// ================== PROCESAR CONSULTA ==================
if (isset($_GET['id'])) {
    $pedidoId = intval($_GET['id']);
    
    // 1. Buscar el Pedido principal
    $pedido = PedidoController::buscarPorId($pedidoId);

    if ($pedido) {
        // 2. Obtener los detalles del pedido (ya están dentro del objeto Pedido)
        $detalles = $pedido->getDetalle();
        
        // 3. Obtener la información del Proveedor para el encabezado
        $proveedor = ProveedorController::buscarPorId($pedido->getProveedorId());
        
        if (!$proveedor) {
             $mensaje = "Advertencia: Proveedor ID " . $pedido->getProveedorId() . " no encontrado.";
             $tipoMensaje = "warning";
        }
        
    } else {
        $mensaje = "Error: Pedido ID " . $pedidoId . " no encontrado.";
        $tipoMensaje = "danger";
    }
} else {
    $mensaje = "Error: ID de pedido no especificado.";
    $tipoMensaje = "danger";
}

// ================== VISTAS ==================
$titulo = "Detalle del Pedido de Compra";
$paginaActual = "pedidos"; // Mantiene la navegación en la sección de pedidos

include '../includes/header.php';

// ---------- MENSAJES ----------
if (!empty($mensaje)): ?>
    <div class="alert alert-<?php echo $tipoMensaje; ?>">
        <?php echo htmlspecialchars($mensaje); ?>
    </div>
<?php endif; ?>

<?php
// Solo cargamos la vista si el pedido fue encontrado
if ($pedido):
    // 1. Mostrar vista del detalle
    include '../vistas/listarDetallePedido.php';
endif;

// ---------- FOOTER ----------
include '../includes/footer.php';
?>