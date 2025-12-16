<?php
$stocks = StockController::listarTodos();
?>

<div class="table-section">
    <h2>Listado de Stock (<?php echo count($stocks); ?>)</h2>

    <?php if (empty($stocks)): ?>
        <div class="empty-state">
            <h3>No hay stock registrado</h3>
            <p>Comienza creando el stock de un producto desde el formulario.</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Ubicación</th>
                    <th>Stock mínimo</th>
                    <th>Última actualización</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($stocks as $stock): ?>
                    <?php
                        $producto = ProductoController::buscarPorId(
                            $stock->getProductoS()
                        );
                    ?>
                    <tr>
                        <td>
                            <span class="badge badge-info">
                                #<?php echo $stock->getId(); ?>
                            </span>
                        </td>

                        <td>
                            <strong>
                                <?php
                                    echo $producto
                                        ? htmlspecialchars($producto->getNombre())
                                        : 'Producto eliminado';
                                ?>
                            </strong>
                        </td>

                        <td><?php echo $stock->getCantidad(); ?></td>
                        <td><?php echo htmlspecialchars($stock->getUbicacion()); ?></td>
                        <td><?php echo $stock->getStockMinimo(); ?></td>
                        <td><?php echo $stock->getFechaUltimaActualizacion(); ?></td>

                        <td>
                            <div class="actions">
                                <a href="?editar=<?php echo $stock->getId(); ?>"
                                   class="btn btn-warning">
                                    Editar
                                </a>

                                <form method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('¿Eliminar este stock?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id" value="<?php echo $stock->getId(); ?>">
                                    <button type="submit" class="btn btn-danger">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>




