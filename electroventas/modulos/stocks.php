<?php

// Incluir archivos necesarios
require_once '../clases/Stock.php';
require_once '../clases/Producto.php';
require_once '../includes/sesion.php';
require_once '../controladores/StockController.php';
require_once '../controladores/ProductoController.php';

// Variables para mensajes
$mensaje = "";
$tipoMensaje = "";

// ========== PROCESAR ACCIONES ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CREAR STOCK
    if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {
        $resultado = StockController::crear(
            intval($_POST['producto_id']),
            intval($_POST['cantidad']),
            trim($_POST['ubicacion']),
            intval($_POST['stock_minimo'])
        );

        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['tipo'];
    }

    // ACTUALIZAR STOCK (REEMPLAZA, NO SUMA)
    if (isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
        $resultado = StockController::actualizar(
            intval($_POST['id']),
            intval($_POST['cantidad']),
            trim($_POST['ubicacion']),
            intval($_POST['stock_minimo'])
        );

        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['tipo'];
    }

    // ELIMINAR STOCK
    if (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        $resultado = StockController::eliminar(intval($_POST['id']));

        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['tipo'];
    }
}

// ========== OBTENER STOCK PARA EDITAR ==========
$stockEditar = null;
if (isset($_GET['editar'])) {
    $stockEditar = StockController::buscarPorId(intval($_GET['editar']));
}

// ========== DATOS ==========
$productos = ProductoController::listarTodos();
$stocks = StockController::listarTodos();

// ========== VISTAS ==========
$titulo = "Gestión de Stock";
$paginaActual = "stock";

include '../includes/header.php';

// Mensajes
if (!empty($mensaje)): ?>
    <div class="alert alert-<?php echo $tipoMensaje; ?>">
        <?php echo htmlspecialchars($mensaje); ?>
    </div>
<?php endif;

// Formulario
include '../vistas/formularioStock.php';

// Listado
include '../vistas/listarStock.php';

// Footer
include '../includes/footer.php';


