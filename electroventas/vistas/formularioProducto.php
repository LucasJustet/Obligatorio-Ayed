<?php
$editando = isset($productoEditar) && $productoEditar !== null;
?>

<div class="breadcrumb">
    <a href="index.php">Inicio</a> / <span>Productos</span>
</div>

<div class="page-header">
    <h1>ABM de Productos</h1>
    <p>Administra tus productos</p>
</div>

<div class="form-section">
    <h2><?php echo $editando ? 'Editar Producto' : 'Nuevo Producto'; ?></h2>

    <form method="POST">

        <input type="hidden" name="accion" value="<?php echo $editando ? 'actualizar' : 'crear'; ?>">

        <?php if ($editando): ?>
            <input type="hidden" name="id" value="<?php echo $productoEditar->getId(); ?>">
        <?php endif; ?>

        <!-- NOMBRE -->
        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="nombre" required
                   value="<?php echo $editando ? htmlspecialchars($productoEditar->getNombre()) : ''; ?>">
        </div>

        <!-- DESCRIPCIÓN -->
        <div class="form-group">
            <label>Descripción</label>
            <textarea name="descripcion" required><?php
                echo $editando ? htmlspecialchars($productoEditar->getDescripcion()) : '';
            ?></textarea>
        </div>

        <!-- PRECIO -->
        <div class="form-group">
            <label>Precio</label>
            <input type="number" step="0.01" name="precio" required
                   value="<?php echo $editando ? $productoEditar->getPrecio() : ''; ?>">
        </div>

        <!-- CATEGORÍA (PADRES + HIJAS) -->
        <div class="form-group">
            <label>Categoría</label>
            <select name="categoria_id" required>
                <?php
                echo CategoriaController::obtenerOptionsParaSelect(
                    $editando ? $productoEditar->getCategoriaId() : null
                );
                ?>
            </select>
        </div>

        <!-- PROVEEDOR -->
        <div class="form-group">
            <label>Proveedor</label>
            <select name="proveedor_id" required>
                <option value="">Seleccione un proveedor</option>
                <?php foreach ($proveedores as $prov): ?>
                    <option value="<?php echo $prov->getId(); ?>"
                        <?php echo ($editando && $productoEditar->getProveedorId() == $prov->getId()) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($prov->getNombre()); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- ACTIVO -->
        <div class="form-group">
            <label>
                <input type="checkbox" name="activo"
                    <?php
                        if (!$editando || $productoEditar->isActivo()) {
                            echo 'checked';
                        }
                    ?>>
                Producto activo
            </label>
        </div>

        <!-- BOTONES -->
        <button type="submit" class="btn btn-primary">
            <?php echo $editando ? 'Actualizar Producto' : 'Crear Producto'; ?>
        </button>

        <?php if ($editando): ?>
            <a href="productos.php" class="btn btn-secondary">Cancelar</a>
        <?php endif; ?>

    </form>
</div>



