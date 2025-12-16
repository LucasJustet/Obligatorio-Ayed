<?php
// Si existe stock para editar
$editando = isset($stockEditar) && $stockEditar !== null;
?>

<div class="breadcrumb">
    <a href="index.php">Inicio</a> / <span>Stock</span>
</div>

<div class="page-header">
    <h1>Gestión de Stock</h1>
    <p>Control y administración del stock de productos</p>
</div>

<div class="form-section">
    <h2><?php echo $editando ? 'Editar Stock' : 'Registrar Stock'; ?></h2>

    <form method="POST" action="stocks.php">

        <!-- ACCIÓN -->
        <input type="hidden"
               name="accion"
               value="<?php echo $editando ? 'actualizar' : 'crear'; ?>">

        <!-- ID (solo edición) -->
        <?php if ($editando): ?>
            <input type="hidden" name="id" value="<?php echo $stockEditar->getId(); ?>">
        <?php endif; ?>

        <!-- PRODUCTO -->
        <div class="form-group">
            <label>Producto</label>
            <select name="producto_id" required <?php echo $editando ? 'disabled' : ''; ?>>
                <option value="">Seleccione un producto</option>

                <?php foreach ($productos as $producto): ?>
                    <option value="<?php echo $producto->getId(); ?>"
                        <?php echo ($editando && $stockEditar->getProductoS() == $producto->getId()) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($producto->getNombre()); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- IMPORTANTE: mantener producto al editar -->
            <?php if ($editando): ?>
                <input type="hidden"
                       name="producto_id"
                       value="<?php echo $stockEditar->getProductoS(); ?>">
            <?php endif; ?>
        </div>

        <!-- CANTIDAD -->
        <div class="form-group">
            <label>Cantidad</label>
            <input type="number"
                   name="cantidad"
                   min="0"
                   required
                   value="<?php echo $editando ? $stockEditar->getCantidad() : ''; ?>">
        </div>

        <!-- UBICACIÓN -->
        <div class="form-group">
            <label>Ubicación</label>
            <input type="text"
                   name="ubicacion"
                   placeholder="Depósito / Estantería"
                   required
                   value="<?php echo $editando ? htmlspecialchars($stockEditar->getUbicacion()) : ''; ?>">
        </div>

        <!-- STOCK MÍNIMO -->
        <div class="form-group">
            <label>Stock mínimo</label>
            <input type="number"
                   name="stock_minimo"
                   min="0"
                   required
                   value="<?php echo $editando ? $stockEditar->getStockMinimo() : ''; ?>">
        </div>

        <!-- BOTONES -->
        <button type="submit" class="btn btn-primary">
            <?php echo $editando ? 'Actualizar Stock' : 'Crear Stock'; ?>
        </button>

        <?php if ($editando): ?>
            <a href="stocks.php" class="btn btn-secondary">Cancelar</a>
        <?php endif; ?>

    </form>
</div>



