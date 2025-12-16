<?php
// En la gestión de pedidos, generalmente solo se permite crear.
// Asumimos que $proveedores y $productosDisponibles están cargados desde pedido.php.
$editando = false; 
?>

<div class="breadcrumb">
    <a href="index.php">Inicio</a> / <a href="pedido.php">Pedidos</a> / <span>Nuevo Pedido</span>
</div>

<div class="page-header">
    <h1>Creación de Pedidos de Compra</h1>
    <p>Registra un nuevo pedido a un proveedor</p>
</div>

<div class="form-section">
    <h2>Nuevo Pedido</h2>

    <form method="POST" id="form-pedido">

        <input type="hidden" name="accion" value="crear">
        <input type="hidden" name="detalles_json" id="detalles-json" value="[]">

        <div class="form-group">
            <label>Proveedor</label>
            <select name="proveedor_id" required>
                <option value="">Seleccione un proveedor</option>
                <?php 
                // $proveedores viene del módulo pedido.php
                if (isset($proveedores) && is_array($proveedores)):
                    foreach ($proveedores as $prov): 
                ?>
                    <option value="<?php echo $prov->getId(); ?>">
                        <?php echo htmlspecialchars($prov->getNombre()); ?>
                    </option>
                <?php 
                    endforeach; 
                endif; 
                ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Detalle de Productos</label>
            <table class="table table-bordered" id="tabla-detalles">
                <thead>
                    <tr>
                        <th style="width: 35%;">Producto</th>
                        <th style="width: 15%;">Cantidad</th>
                        <th style="width: 25%;">Precio Unitario (Compra)</th>
                        <th style="width: 15%;">Subtotal</th>
                        <th style="width: 10%;">Acción</th>
                    </tr>
                </thead>
                <tbody id="detalles-body">
                    </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right;"><strong>TOTAL:</strong></td>
                        <td id="monto-total-display"><strong>$0.00</strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
            
            <button type="button" class="btn btn-secondary btn-small" id="btn-agregar-detalle">
                + Agregar Producto
            </button>
            <small class="form-text text-muted">Asegúrese de agregar al menos un producto.</small>
        </div>

        <button type="submit" class="btn btn-primary mt-3">
            Generar Pedido de Compra
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('form-pedido');
    const tablaDetalles = document.getElementById('detalles-body');
    const btnAgregar = document.getElementById('btn-agregar-detalle');
    const inputDetallesJson = document.getElementById('detalles-json');
    const montoTotalDisplay = document.getElementById('monto-total-display');
    
    // Lista de productos disponible para el SELECT (PHP a JS)
    const productosDisponibles = <?php 
        $productosArray = [];
        if (isset($productosDisponibles) && is_array($productosDisponibles)) {
            foreach ($productosDisponibles as $p) {
                $productosArray[] = [
                    'id' => $p->getId(),
                    'nombre' => htmlspecialchars($p->getNombre()), // Usamos htmlspecialchars para seguridad
                    'precio' => $p->getPrecio() // Precio de venta (como referencia)
                ];
            }
        }
        echo json_encode($productosArray);
    ?>;

    let detalles = []; // Array de objetos {productoId, cantidad, precioUnitario, index}
    let lastIndex = 0; // Para dar un ID único a cada fila

    function renderProductosSelect(selectedValue = null) {
        let options = '<option value="">Seleccione un producto</option>';
        productosDisponibles.forEach(p => {
            const selected = selectedValue == p.id ? 'selected' : '';
            // data-precio: se usa el precio de venta como valor inicial sugerido para la compra
            options += `<option value="${p.id}" data-precio="${p.precio.toFixed(2)}" ${selected}>${p.nombre} (P.Venta: $${p.precio.toFixed(2)})</option>`;
        });
        return options;
    }

    function calcularTotal() {
        let total = 0;
        detalles.forEach(d => {
            // Asegurarse de que son números válidos antes de multiplicar
            const cantidad = parseFloat(d.cantidad) || 0;
            const precio = parseFloat(d.precioUnitario) || 0;
            total += cantidad * precio;
        });
        montoTotalDisplay.textContent = `$${total.toFixed(2)}`;
        // Serializar y almacenar el array de detalles para enviarlo al controlador PHP
        inputDetallesJson.value = JSON.stringify(detalles); 
        return total;
    }

    function agregarFila(detalle = null) {
        const index = lastIndex++; // Obtener un índice único
        
        const row = tablaDetalles.insertRow();
        row.dataset.index = index;
        row.id = `detalle-row-${index}`;

        // 1. Celda Producto (Select)
        const cellProd = row.insertCell();
        cellProd.innerHTML = `<select class="form-control select-producto" data-index="${index}" required>${renderProductosSelect(detalle ? detalle.productoId : null)}</select>`;
        
        // 2. Celda Cantidad
        const cellCant = row.insertCell();
        cellCant.innerHTML = `<input type="number" min="1" step="1" value="${detalle ? detalle.cantidad : 1}" class="form-control input-cantidad" data-index="${index}" required>`;
        
        // 3. Celda Precio Unitario
        const cellPrecio = row.insertCell();
        cellPrecio.innerHTML = `<input type="number" min="0.01" step="0.01" value="${detalle ? detalle.precioUnitario.toFixed(2) : '0.00'}" class="form-control input-precio" data-index="${index}" required>`;
        
        // 4. Celda Subtotal
        const cellSubtotal = row.insertCell();
        cellSubtotal.className = 'subtotal-display';
        cellSubtotal.textContent = `$0.00`;
        
        // 5. Celda Acción
        const cellAccion = row.insertCell();
        cellAccion.innerHTML = `<button type="button" class="btn btn-danger btn-small btn-remover" data-index="${index}">X</button>`;
        
        // Inicializar el detalle en el array JS
        detalles.push({
            index: index,
            productoId: detalle ? detalle.productoId : null,
            cantidad: detalle ? detalle.cantidad : 1,
            precioUnitario: detalle ? detalle.precioUnitario : 0,
        });

        if (detalle) actualizarFila(index);
    }
    
    function actualizarFila(index) {
        const detalle = detalles.find(d => d.index === parseInt(index));
        const row = document.getElementById(`detalle-row-${index}`);
        if (!row || !detalle) return;

        const subtotal = (parseFloat(detalle.cantidad) || 0) * (parseFloat(detalle.precioUnitario) || 0);
        row.querySelector('.subtotal-display').textContent = `$${subtotal.toFixed(2)}`;
    }

    // --- Handlers de Eventos ---
    btnAgregar.addEventListener('click', () => agregarFila());

    tablaDetalles.addEventListener('change', (e) => {
        const target = e.target;
        const index = target.dataset.index;
        const detalle = detalles.find(d => d.index === parseInt(index));

        if (target.classList.contains('select-producto')) {
            const selectedOption = target.options[target.selectedIndex];
            const precio = parseFloat(selectedOption.dataset.precio || 0);
            const productoId = parseInt(target.value);
            
            detalle.productoId = productoId;
            // Solo actualiza el precio si el precio actual es cero (para no sobrescribir manuales)
            if (parseFloat(target.closest('tr').querySelector('.input-precio').value) === 0) {
                 detalle.precioUnitario = precio;
                 target.closest('tr').querySelector('.input-precio').value = precio.toFixed(2);
            }
            
        } else if (target.classList.contains('input-cantidad')) {
            detalle.cantidad = parseInt(target.value) || 0;
            
        } else if (target.classList.contains('input-precio')) {
            detalle.precioUnitario = parseFloat(target.value) || 0;
        }
        
        actualizarFila(index);
        calcularTotal();
    });

    tablaDetalles.addEventListener('click', (e) => {
        if (e.target.classList.contains('btn-remover')) {
            const indexToRemove = parseInt(e.target.dataset.index);
            
            // Eliminar del array JS
            const detalleIndex = detalles.findIndex(d => d.index === indexToRemove);
            if (detalleIndex !== -1) {
                detalles.splice(detalleIndex, 1);
            }
            
            // Eliminar la fila del DOM
            e.target.closest('tr').remove();
            
            // Re-calcular total
            calcularTotal();
        }
    });

    form.addEventListener('submit', function(e) {
        // Validación de que haya al menos un detalle
        if (detalles.length === 0) {
            alert('Debe agregar al menos un producto al detalle del pedido.');
            e.preventDefault();
            return;
        }
        
        // Asegurarse de que el JSON se actualice por última vez antes de enviar
        calcularTotal();
    });

    // Inicializar con una fila vacía al cargar la página
    agregarFila();

});
</script>