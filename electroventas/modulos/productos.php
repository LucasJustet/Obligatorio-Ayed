<?php

require_once __DIR__ . '/../clases/Producto.php';
require_once __DIR__ . '/../clases/Proveedor.php';
require_once __DIR__ . '/../controladores/ProductoController.php';
require_once __DIR__ . '/../controladores/CategoriaController.php';
require_once __DIR__ . '/../controladores/ProveedorController.php';

session_start();

$mensaje = "";
$tipoMensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['accion'])) {
        $accion = $_POST['accion'];
        $id = intval($_POST['id'] ?? 0);
        $resultado = ['exito' => false, 'mensaje' => 'Acción no reconocida.', 'tipo' => 'danger'];

        switch ($accion) {
            case 'crear':
                $activo = isset($_POST['activo']);
                $resultado = ProductoController::crear(
                    trim($_POST['nombre']),
                    trim($_POST['descripcion']),
                    floatval($_POST['precio']),
                    intval($_POST['categoria_id']),
                    intval($_POST['proveedor_id']),
                    $activo
                );
                break;

            case 'actualizar':
                $activo = isset($_POST['activo']);
                $resultado = ProductoController::actualizar(
                    $id,
                    trim($_POST['nombre']),
                    trim($_POST['descripcion']),
                    floatval($_POST['precio']),
                    intval($_POST['categoria_id']),
                    intval($_POST['proveedor_id']),
                    $activo
                );
                break;

            case 'eliminar':
                $resultado = ProductoController::eliminar($id);
                break;
                
            case 'cambiar_estado':
                $nuevoEstado = isset($_POST['nuevo_estado']) ? boolval($_POST['nuevo_estado']) : false; 
                $resultado = ProductoController::cambiarEstado($id, $nuevoEstado);
                break;
        }

        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['tipo'];
    }
}

$productoEditar = null;

if (isset($_GET['editar'])) {
    $productoEditar = ProductoController::buscarPorId(intval($_GET['editar']));
}

$productos   = ProductoController::listarTodos();
$categorias  = CategoriaController::listarRaices(); 
$proveedores = ProveedorController::listarTodos();

$titulo = "Gestión de Productos";
$paginaActual = "productos";

include '../includes/header.php';

if (!empty($mensaje)): ?>
    <div class="alert alert-<?php echo $tipoMensaje; ?>">
        <?php echo htmlspecialchars($mensaje); ?>
    </div>
<?php endif; ?>

<?php
include '../vistas/formularioProducto.php';
include '../vistas/listarProducto.php';
include '../includes/footer.php';
?>