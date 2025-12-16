<?php
$proveedores = ProveedorController::listarTodos();
   
?>

<div class="table-section">
    <h2>Lista de Proveedores (<?php echo count($proveedores); ?>)</h2>
    
    <?php if (empty($proveedores)): ?>
        <div class="empty-state">
            <div style="font-size: 4em;"></div>
            <h3>No hay proveedores registrados</h3>
            <p>Comienza agregando tu primer proveedor usando el formulario de arriba.</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre de la Empresa</th>
                    <th>Nombre de contacto</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proveedores as $proveedor): ?>
                    <tr>
                        <td><span class="badge badge-info">#<?php echo $proveedor->getId(); ?></span></td>
                        <td><strong><?php echo htmlspecialchars($proveedor->getNombre()); ?></strong></td>
                        <td><?php echo htmlspecialchars($proveedor->getContactoNombre()); ?></td>
                        <td><?php echo htmlspecialchars($proveedor->getEmail()); ?></td>
                        <td><?php echo htmlspecialchars($proveedor->getTelefono()); ?></td>
                        <td><?php echo htmlspecialchars($proveedor->getDireccion()); ?></td>
                        <td>
                            <div class="actions">
                                <a href="?editar=<?php echo $proveedor->getId(); ?>" class="btn btn-warning">
                                    Editar
                                </a>
                                
                                <form method="POST" style="display: inline;" 
                                      onsubmit="return confirm('¿Estás seguro de eliminar a <?php echo htmlspecialchars($proveedor->getNombre()); ?>?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id" value="<?php echo $proveedor->getId(); ?>">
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
    <?php endif; 
    ?>
</div>