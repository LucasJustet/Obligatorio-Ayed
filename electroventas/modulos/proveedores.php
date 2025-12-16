<?php

// Incluir archivos necesarios
require_once '../includes/sesion.php';
require_once '../controladores/ProveedorController.php';

// Variables para mensajes
$mensaje = "";
$tipoMensaje = "";

// ========== PROCESAR ACCIONES ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // CREAR PROVEEDOR
    if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {
        $resultado = ProveedorController::crear(
            trim($_POST['nombre']),
            trim($_POST['contactoNombre']),
            trim($_POST['telefono']),
            trim($_POST['email']),
            trim($_POST['direccion'])
        );
        
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['tipo'];
    }
    
    // ACTUALIZAR PROVEEDOR
    if (isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
        $resultado = ProveedorController::actualizar(
            intval($_POST['id']),
            trim($_POST['nombre']),
            trim($_POST['contactoNombre']),
            trim($_POST['telefono']),
            trim($_POST['email']),
            trim($_POST['direccion'])
        );
        
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['tipo'];
    }
    
    // ELIMINAR PROVEEDOR
    if (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        $resultado = ProveedorController::eliminar(intval($_POST['id']));
        
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['tipo'];
    }
}

// ========== OBTENER PROVEEDOR PARA EDITAR ==========
$proveedorEditar = null;
if (isset($_GET['editar'])) {
    $proveedorEditar = ProveedorController::buscarPorId(intval($_GET['editar']));
}

// ========== INCLUIR VISTAS ==========
$titulo = "Gestión de Proveedores";
$paginaActual = "proveedores";
include '../includes/header.php';

// Mostrar mensajes
if (!empty($mensaje)): ?>
    <div class="alert alert-<?php echo $tipoMensaje; ?>">
        <?php echo htmlspecialchars($mensaje); ?>
    </div>
<?php endif;

// Mostrar formulario
include '../vistas/formularioProveedor.php';

// Mostrar lista
include '../vistas/listarProveedor.php';

// Footer
include '../includes/footer.php';
?>