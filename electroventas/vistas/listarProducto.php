<?php
// C:\xampp\htdocs\ObligatorioElectroventas\electroventas\vistas\listarProducto.php

// Asegúrate de que CategoriaController y ProveedorController estén disponibles
// Se asume que estos includes están en el script principal (modulos/productos.php)
?>

<div class="discount-form-quick-action" style="margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; background-color: #f0f8ff;">
    <h3>🏷️ Aplicar Descuento Rápido (por ID)</h3>
    <p>Utilice este campo para aplicar un porcentaje de descuento permanente a un producto específico.</p>
    <form method="POST" style="display: flex; gap: 10px; align-items: flex-end;"
          onsubmit="return confirm('¿Aplicar este descuento al ID de producto indicado? Confirme el ID y el Porcentaje.');">
        
        <input type="hidden" name="accion" value="aplicar_descuento">

        <div style="display: flex; flex-direction: column;">
            <label for="descuento_id">ID del Producto:</label>
            <input type="number" name="id" id="descuento_id" required placeholder="ID" min="1" style="width: 80px; padding: 5px; border: 1px solid #aaa;">
        </div>

        <div style="display: flex; flex-direction: column;">
            <label for="descuento_porcentaje">Porcentaje (0-100%):</label>
            <input type="number" 
                   name="porcentaje_descuento" 
                   id="descuento_porcentaje"
                   min="0" 
                   max="100" 
                   step="0.01"
                   required 
                   placeholder="Ej: 15.5"
                   style="width: 100px; padding: 5px; border: 1px solid #aaa;">
        </div>
        
        <button type="submit" class="btn btn-primary" title="Aplicar Descuento Global" style="height: 35px; margin-bottom: 0;">
            Aplicar Descuento
        </button>
    </form>
</div>
<div class="table-section"> 
    <h2>Listado de Productos (<?php echo count($productos); ?>)</h2>

    <?php if (empty($productos)): ?>
        <div class="empty-state">
            <h3>No hay productos registrados</h3>
            <p>Comienza agregando un producto desde el formulario.</p>
        </div>
    <?php else: ?>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th> 
                    <th>Categoría</th>
                    <th>Proveedor</th>
                    <th>Stock</th>
                    <th>Activo</th>
                    <th>Acciones</th> </tr>
            </thead>

            <tbody>
            <?php foreach ($productos as $prod): ?>
                <?php
                    $stock = $prod->getStock();
                    $stockMin = $prod->getStockMinimo();
                    $stockBajo = $stock < $stockMin;
                ?>
                <tr style="<?php echo $stockBajo ? 'background-color:#fff3cd;' : ''; ?>">
                    <td><?php echo $prod->getId(); ?></td>
                    <td><?php echo htmlspecialchars($prod->getNombre()); ?></td>
                    
                    <td>
                        <strong style="color: #c9302c;">$<?php echo number_format($prod->getPrecio(), 2); ?></strong> 
                    </td>
                    
                    <td>
                        <?php echo $prod->getStock(); ?>
                    </td>

                    <td>
                        <?php
                            $categoria = CategoriaController::buscarPorId($prod->getCategoriaId());
                            echo $categoria ? htmlspecialchars($categoria->getNombre()) : 'Sin categoría';
                        ?>
                    </td>

                    <td>
                        <?php
                            $proveedor = ProveedorController::buscarPorId($prod->getProveedorId());
                            echo $proveedor ? htmlspecialchars($proveedor->getNombre()) : 'Sin proveedor';
                        ?>
                    </td>

                    <td>
                        <?php if ($prod->isActivo()): ?>
                            <span style="color: green;">Sí</span>
                        <?php else: ?>
                            <span style="color: red;">No</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <div class="actions-group" style="display:flex; flex-wrap: wrap; gap: 5px;">
                            
                            <a href="productos.php?editar=<?php echo $prod->getId(); ?>"
                               class="btn btn-small btn-warning">
                                Editar
                            </a>

                            <form method="POST" style="display:inline;"
                                  onsubmit="return confirm('¿Eliminar este producto?');">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="<?php echo $prod->getId(); ?>">
                                <button type="submit" class="btn btn-small btn-danger">
                                    Eliminar
                                </button>
                            </form>

                            <a href="productos.php?ver_ruta=<?php echo $prod->getId(); ?>#breadcrumb-ruta"
                                class="btn btn-small btn-secondary" style="background-color:#007bff; color:white;">
                                Ver ruta
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</div>
