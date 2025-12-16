<?php
$categoriaEditar = isset($categoriaEditar) ? $categoriaEditar : null;
?>

<div class="breadcrumb">
    <a href="index.php">Inicio</a> / <span>Categorías</span>
</div>

<div class="page-header">
    <h1>Gestión de Categorías</h1>
    <p>Organiza tu catálogo en forma de árbol</p>
</div>

<div class="form-section">
    <h2><?php echo $categoriaEditar ? 'Editar Categoría' : 'Crear Nueva Categoría'; ?></h2>
    
    <form method="POST" action="categorias.php">
        <input type="hidden" name="accion" value="<?php echo $categoriaEditar ? 'actualizar' : 'crear'; ?>">
        
        <?php if ($categoriaEditar): ?>
            <input type="hidden" name="id" value="<?php echo $categoriaEditar->getId(); ?>">
        <?php endif; ?>
        
        <div class="form-row">
            <div class="form-group">
                <label for="nombre">Nombre de la Categoría *</label>
                <input type="text" 
                       id="nombre" 
                       name="nombre" 
                       value="<?php echo $categoriaEditar ? htmlspecialchars($categoriaEditar->getNombre()) : ''; ?>" 
                       required>
            </div>
            
            <?php if (!$categoriaEditar): ?>
            <div class="form-group">
                <label for="padre_id">Categoría Padre (Opcional)</label>
                <select name="padre_id" id="padre_id" class="form-control">
                    <?php try {
                        echo CategoriaController::obtenerOptionsParaSelect(); 
                    } catch (\Throwable $e) {
                        // Esto permite que el resto de la página cargue, pero deberías arreglar el error de recursividad
                        echo '<option value="">ERROR AL CARGAR ÁRBOL</option>';
                        // Puedes loguear el error aquí: error_log($e->getMessage());
                    }?>
                </select>
                <small>Dejar en "Es Categoría Raíz" si es una categoría principal.</small>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" 
                      name="descripcion" 
                      rows="3"
                      placeholder="Descripción detallada de la categoría"><?php echo $categoriaEditar ? htmlspecialchars($categoriaEditar->getDescripcion()) : ''; ?></textarea>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary">
                <?php echo $categoriaEditar ? 'Actualizar Categoría' : 'Crear Categoría'; ?>
            </button>
            
            <?php if ($categoriaEditar): ?>
                <a href="categorias.php" class="btn btn-secondary">Cancelar Edición</a>
            <?php endif; ?>
        </div>
    </form>
</div>