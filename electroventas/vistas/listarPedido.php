<div class="table-section"> 
    <h2>Listado de Pedidos de Compra (<?php echo count($pedidos); ?>)</h2>

    <?php if (empty($pedidos)): ?>
        <div class="empty-state">
            <h3>No hay pedidos registrados</h3>
            <p>Comienza generando un nuevo pedido de compra.</p>
        </div>
    <?php else: ?>

        <?php 
        // Crear un mapa de proveedores para búsqueda rápida
        $mapaProveedores = [];
        foreach ($proveedores as $prov) {
            $mapaProveedores[$prov->getId()] = $prov->getNombre();
        }
        
        // Crear un mapa de productos para búsqueda rápida por ID
        $mapaProductos = [];
        if (isset($productosDisponibles)) {
            foreach ($productosDisponibles as $prod) {
                $mapaProductos[$prod->getId()] = $prod; 
            }
        }
        ?>

        <table class="table table-pedidos-expandible">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Proveedor</th>
                    <th>Fecha Creación</th>
                    <th>Monto Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($pedidos as $ped): ?>
                
                <tr class="pedido-row" data-id="<?php echo $ped->getId(); ?>">
                    <td><?php echo $ped->getId(); ?></td>
                    
                    <td>
                        <?php 
                            $provId = $ped->getProveedorId();
                            echo htmlspecialchars($mapaProveedores[$provId] ?? 'N/D');
                        ?>
                    </td>
                    
                    <td><?php echo date('Y-m-d', strtotime($ped->getFechaCreacion())); ?></td>
                    
                    <td><strong>$<?php echo number_format($ped->getMontoTotal(), 2); ?></strong></td>

                    <td>
                        <?php if ($ped->getEstado() === 'Recibido'): ?>
                            <span style="color: green; font-weight: bold;">RECIBIDO</span>
                            <small class="text-muted d-block">(<?php echo date('Y-m-d', strtotime($ped->getFechaRecepcion())); ?>)</small>
                        <?php else: ?>
                            <span style="color: orange; font-weight: bold;">PENDIENTE</span>
                        <?php endif; ?>
                    </td>

                    <td class="acciones-col">
                        <?php if ($ped->getEstado() === 'Pendiente'): ?>
                            
                            <form method="POST" style="display:inline;"
                                    onsubmit="return confirm('¿Confirmar la recepción del Pedido N°<?php echo $ped->getId(); ?>? Esto afectará el stock.');">
                                <input type="hidden" name="accion" value="recibir">
                                <input type="hidden" name="id" value="<?php echo $ped->getId(); ?>">
                                <button type="submit" class="btn btn-small btn-success" title="Marcar como recibido y actualizar Stock">
                                    <i class="fas fa-check"></i> Recibir
                                </button>
                            </form>
                            
                            <form method="POST" style="display:inline;"
                                    onsubmit="return confirm('¿Está seguro de ELIMINAR el Pedido N°<?php echo $ped->getId(); ?>?');">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="<?php echo $ped->getId(); ?>">
                                <button type="submit" class="btn btn-small btn-danger" title="Eliminar pedido">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>
                            
                        <?php else: ?>
                            <button type="button" class="btn btn-small btn-success" disabled title="Pedido ya recibido.">
                                <i class="fas fa-check"></i> Recibido
                            </button>
                            <button type="button" class="btn btn-small btn-danger" disabled title="No se puede eliminar un pedido recibido.">
                                <i class="fas fa-trash"></i> Eliminar
                            </button>
                        <?php endif; ?>
                        
                        <button type="button" class="btn btn-small btn-info btn-toggle-detalle" 
                                data-id="<?php echo $ped->getId(); ?>" title="Ver/Ocultar detalles">
                            Ver Detalle
                        </button>
                    </td>
                </tr>
                
                <tr class="detalle-row detalle-<?php echo $ped->getId(); ?>" style="display: none;">
                    <td colspan="6">
                        <div class="detalle-contenido">
                            <h4>Detalles del Pedido N°<?php echo $ped->getId(); ?></h4>
                            
                            <?php 
                            $detalles = $ped->getDetalle();
                            if (empty($detalles)): ?>
                                <p>Este pedido no contiene productos registrados.</p>
                            <?php else: ?>
                                <table class="table table-condensed detalle-table">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Cantidad</th>
                                            <th>Precio Unitario</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($detalles as $detalle): 
                                            $prodObj = $mapaProductos[$detalle->getProducto()->getId()] ?? null;
                                        ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($prodObj ? $prodObj->getNombre() : 'Producto Desconocido'); ?></td>
                                            <td><?php echo number_format($detalle->getCantidad(), 0); ?></td>
                                            <td>$<?php echo number_format($detalle->getPrecioUnitario(), 2); ?></td>
                                            <td>$<?php echo number_format($detalle->getSubtotal(), 2); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleButtons = document.querySelectorAll('.btn-toggle-detalle');

    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const pedidoId = this.dataset.id;
            const detalleRow = document.querySelector(`.detalle-${pedidoId}`);
            
            if (detalleRow.style.display === 'none') {
                detalleRow.style.display = 'table-row';
                this.textContent = 'Ocultar Detalle';
            } else {
                detalleRow.style.display = 'none';
                this.textContent = 'Ver Detalle';
            }
        });
    });
});
</script>