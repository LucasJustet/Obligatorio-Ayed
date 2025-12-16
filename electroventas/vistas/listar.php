<?php
$clientes = ClienteController::listarTodos();
?>

<div class="table-section">
    <h2>Lista de Clientes (<?php echo count($clientes); ?>)</h2>
    
    <?php if (empty($clientes)): ?>
        <div class="empty-state">
            <div style="font-size: 4em;"></div>
            <h3>No hay clientes registrados</h3>
            <p>Comienza agregando tu primer cliente usando el formulario de arriba.</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Fecha Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><span class="badge badge-info">#<?php echo $cliente->getId(); ?></span></td>
                        <td><strong><?php echo htmlspecialchars($cliente->getNombreCompleto()); ?></strong></td>
                        <td><?php echo htmlspecialchars($cliente->getEmail()); ?></td>
                        <td><?php echo htmlspecialchars($cliente->getTelefono()); ?></td>
                        <td><?php echo htmlspecialchars($cliente->getDireccion()); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($cliente->getFechaRegistro())); ?></td>
                        <td>
                            <div class="actions">
                                <a href="?editar=<?php echo $cliente->getId(); ?>" class="btn btn-warning">
                                    Editar
                                </a>
                                
                                <form method="POST" style="display: inline;" 
                                      onsubmit="return confirm('¿Estás seguro de eliminar a <?php echo htmlspecialchars($cliente->getNombreCompleto()); ?>?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id" value="<?php echo $cliente->getId(); ?>">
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