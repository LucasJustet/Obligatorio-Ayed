<?php
$proveedorEditar = isset($proveedorEditar) ? $proveedorEditar : null;
?>

<div class="breadcrumb">
    <a href="index.php">Inicio</a> / <span>Proveedor</span>
</div>

<div class="page-header">
    <h1>ABM de Proveedores</h1>
    <p>Administra tus proveedores</p>
</div>

<div class="form-section">
    <h2><?php echo $proveedorEditar ? 'Editar Proveedor' : 'Agregar Nuevo Proveedor'; ?></h2>
    
    <form method="POST" action="proveedores.php">
        <input type="hidden" name="accion" value="<?php echo $proveedorEditar ? 'actualizar' : 'crear'; ?>">
        <?php if ($proveedorEditar): ?>
            <input type="hidden" name="id" value="<?php echo $proveedorEditar->getId(); ?>">
        <?php endif; ?>
        
        <div class="form-row">
            <div class="form-group">
                <label for="nombre">Nombre de la empresa *</label>
                <input type="text" 
                       id="nombre" 
                       name="nombre" 
                       value="<?php echo $proveedorEditar ? htmlspecialchars($proveedorEditar->getNombre()) : ''; ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="apellido">Nombre de la persona de contacto *</label>
                <input type="text" 
                       id="contactoNombre" 
                       name="contactoNombre" 
                       value="<?php echo $proveedorEditar ? htmlspecialchars($proveedorEditar->getContactoNombre()) : ''; ?>" 
                       required>
            </div>
        </div>
        
        <div class="form-group">
            <label for="telefono">Teléfono</label>
                <input type="tel" 
                id="telefono" 
                name="telefono" 
                value="<?php echo $proveedorEditar ? htmlspecialchars($proveedorEditar->getTelefono()) : ''; ?>"
                >
            </div>

        <div class="form-row">
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="<?php echo $proveedorEditar ? htmlspecialchars($proveedorEditar->getEmail()) : ''; ?>" 
                       required>
            </div>
        
        <div class="form-group">
            <label for="direccion">Dirección</label>
            <textarea id="direccion" 
                      name="direccion"
                      placeholder="Dirección completa"><?php echo $proveedorEditar ? htmlspecialchars($proveedorEditar->getDireccion()) : ''; ?></textarea>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary">
                <?php echo $proveedorEditar ? 'Actualizar Proveedor' : 'Crear Proveedor'; ?>
            </button>
            
            <?php if ($proveedorEditar): ?>
                <a href="proveedores.php" class="btn btn-secondary">Cancelar</a>
            <?php endif; ?>
        </div>
    </form>
</div>