<?php
// Incluir el archivo de funciones auxiliares y controladores
// require_once 'config/init.php'; 
// require_once 'controllers/PedidoController.php'; 

$pedidoId = $_GET['id'] ?? null;
if (!$pedidoId) {
    header('Location: pedidos.php?msg=' . urlencode('Error: ID de pedido no especificado'));
    exit;
}

$pedido = PedidoController::buscarPorId($pedidoId);
if (!$pedido) {
    header('Location: pedidos.php?msg=' . urlencode('Error: Pedido no encontrado'));
    exit;
}

// Cargar datos auxiliares
global $productos, $proveedores; 
$productosDisponibles = $productos;
$prov = $proveedores[$pedido->getProveedorId()] ?? null;
$nombreProveedor = $prov ? htmlspecialchars($prov->getNombre()) : 'Proveedor Desconocido';

$esPendiente = $pedido->getEstado() === Pedido::ESTADO_PENDIENTE;
$mensaje = $_GET['msg'] ?? '';

?>

<div class="breadcrumb">
    <a href="index.php">Inicio</a> / <a href="pedidos.php">Pedidos</a> / <span>Detalle Pedido #<?php echo $pedido->getId(); ?></span>
</div>

<div class="page-header">
    <h1>Detalle Pedido #<?php echo $pedido->getId(); ?></h1>
    <p>Proveedor: <strong><?php echo $nombreProveedor; ?></strong></p>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-info"><?php echo htmlspecialchars($mensaje); ?></div>
<?php endif; ?>

<div class="status-box">
    <p>Estado: 
        <span class="badge 
            <?php 
                if ($pedido->getEstado() === Pedido::ESTADO_RECIBIDO) echo 'badge-success';
                elseif ($pedido->getEstado() === Pedido::ESTADO_CANCELADO) echo 'badge-danger';
                else echo 'badge-warning';
            ?>">
            <?php echo htmlspecialchars($pedido->getEstado()); ?>
        </span>
    </p>
    <p>Monto Total: <strong>$<?php echo number_format($pedido->getMontoTotal(), 2, ',', '.'); ?></strong></p>
    <p>Fecha Creación: <?php echo date('d/m/Y H:i', strtotime($pedido->getFechaCreacion())); ?></p>
</div>

<?php if ($esPendiente): ?>
<div class="form-section">
    <h2>Agregar Ítem al Pedido (ABM Detalle)</h2>
    <form method="POST" action="controller.php">
        <input type="hidden" name="accion" value="agregar_detalle">
        <input type="hidden" name="pedido_id" value="<?php echo $pedido->getId(); ?>">
        
        <div class="form-row">
            <div class="form-group flex-3">
                <label for="producto_id">Producto</label>
                <select id="producto_id" name="producto_id" required>
                    <option value="">-- Seleccione un Producto --</option>
                    <?php foreach ($productosDisponibles as $prod): ?>
                        <option value="<?php echo $prod->getId(); ?>" data-precio="<?php echo $prod->getPrecio(); ?>">
                            <?php echo htmlspecialchars($prod->getNombre()); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group flex-1">
                <label for="cantidad">Cantidad</label>
                <input type="number" id="cantidad" name="cantidad" value="1" min="1" required>
            </div>
            
            <div class="form-group flex-2">
                <label for="precio_unitario">Precio Unitario (Compra)</label>
                <input type="number" step="0.01" id="precio_unitario" name="precio_unitario" value="" required>
            </div>
            
            <div class="form-group flex-1">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary full-width">
                    Agregar
                </button>
            </div>
        </div>
    </form>
</div>
<?php else: ?>
    <div class="alert alert-info">
        Este pedido ya está **Recibido** o **Cancelado**. Los detalles no pueden ser modificados.
    </div>
<?php endif; ?>

<div class="table-section">
    <h2>Ítems del Pedido (<?php echo count($pedido->getDetalles()); ?>)</h2>
    
    <?php if (empty($pedido->getDetalles())): ?>
        <div class="empty-state">
            <h3>Este pedido no tiene detalles</h3>
            <p>Agrega productos usando el formulario de arriba.</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID Detalle</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                    <?php if ($esPendiente): ?>
                        <th>Acciones</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedido->getDetalles() as $detalle): ?>
                    <tr>
                        <td>#<?php echo $detalle->getId(); ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($detalle->getProducto()->getNombre()); ?></strong>
                        </td>
                        <td><?php echo $detalle->getCantidad(); ?></td>
                        <td>$<?php echo number_format($detalle->getPrecioUnitario(), 2, ',', '.'); ?></td>
                        <td>$<?php echo number_format($detalle->getSubtotal(), 2, ',', '.'); ?></td>
                        <?php if ($esPendiente): ?>
                            <td>
                                <form method="POST" action="controller.php" style="display: inline;" 
                                    onsubmit="return confirm('¿Eliminar ítem del pedido?');">
                                    <input type="hidden" name="accion" value="eliminar_detalle">
                                    <input type="hidden" name="pedido_id" value="<?php echo $pedido->getId(); ?>">
                                    <input type="hidden" name="detalle_id" value="<?php echo $detalle->getId(); ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="<?php echo $esPendiente ? 4 : 3; ?>" style="text-align: right;"><strong>TOTAL PEDIDO:</strong></td>
                    <td><strong>$<?php echo number_format($pedido->getMontoTotal(), 2, ',', '.'); ?></strong></td>
                    <?php if ($esPendiente): ?>
                        <td></td>
                    <?php endif; ?>
                </tr>
            </tfoot>
        </table>
    <?php endif; ?>
</div>

<div style="margin-top: 20px;">
    <a href="pedidos.php" class="btn btn-secondary">
        ← Volver al Listado de Pedidos
    </a>
</div>

<script>
    document.getElementById('producto_id').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];
        var precio = selectedOption.getAttribute('data-precio');
        if (precio) {
            document.getElementById('precio_unitario').value = precio;
        }
    });
</script>