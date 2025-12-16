<?php

// Incluir archivos necesarios
require_once __DIR__ . '/../clases/Categoria.php';
require_once __DIR__ . '/../controladores/CategoriaController.php'; // Asegúrate de que la ruta sea controllers o controladores según tu carpeta
session_start();

// Variables para mensajes
$mensaje = "";
$tipoMensaje = "";

// ========== PROCESAR ACCIONES ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // CREAR CATEGORÍA
    if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {
        // El campo padre_id puede venir vacío si es raíz
        $padreId = !empty($_POST['padre_id']) ? intval($_POST['padre_id']) : null;

        $resultado = CategoriaController::crear(
            trim($_POST['nombre']),
            trim($_POST['descripcion']),
            $padreId
        );
        
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['tipo'];
    }
    
    // ACTUALIZAR CATEGORÍA
    if (isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
        $resultado = CategoriaController::actualizar(
            intval($_POST['id']),
            trim($_POST['nombre']),
            trim($_POST['descripcion'])
        );
        
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['tipo'];
    }
    
    // ELIMINAR CATEGORÍA
    if (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        $resultado = CategoriaController::eliminar(intval($_POST['id']));
        
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['tipo'];
    }
}

// ========== OBTENER CATEGORÍA PARA EDITAR ==========
$categoriaEditar = null;
if (isset($_GET['editar'])) {
    $categoriaEditar = CategoriaController::buscarPorId(intval($_GET['editar']));
}

// ========== INCLUIR VISTAS ==========
$titulo = "Gestión de Categorías";
$paginaActual = "categorias"; // Para marcar activo en el menú si tienes esa lógica

include '../includes/header.php';

// Mostrar mensajes
if (!empty($mensaje)): ?>
    <div class="alert alert-<?php echo $tipoMensaje; ?>">
        <?php echo htmlspecialchars($mensaje); ?>
    </div>
<?php endif;

// 1. Mostrar formulario (Lo creamos abajo)
include '../vistas/formularioCategoria.php';

// 2. Mostrar lista tipo Árbol (Lo creamos abajo)
include '../vistas/listarCategoria.php';

// Footer
include '../includes/footer.php';
?>