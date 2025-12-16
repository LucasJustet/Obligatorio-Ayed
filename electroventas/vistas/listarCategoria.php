<?php

$totalCategorias = CategoriaController::contarTotalCategorias();
$raices = CategoriaController::listarRaices();

?>

<div class="table-section">
    <h2>Árbol de Categorías (<?php echo $totalCategorias; ?>)</h2>
    
    <?php if ($totalCategorias === 0): ?>
        <div class="empty-state">
            <div style="font-size: 4em;">&#x1F333;</div>
            <h3>No hay categorías registradas</h3>
            <p>Comienza agregando tu primera categoría raíz usando el formulario de arriba.</p>
        </div>
    <?php else: ?>
        
        <div class="tree-container" style="border: 1px solid #ddd; border-radius: 8px; padding: 15px;">
            
            <?php 
            /**
             * * @param Categoria $nodo El nodo actual a renderizar.
             * @param int $nivel La profundidad del nodo (0 = raíz).
             */
            function mostrarNodoConAcciones($nodo, $nivel = 0) {
               
                $indent = $nivel * 25; 
                $color = $nivel === 0 ? '#1b5e20' : '#455a64'; 
                $weight = $nivel === 0 ? '600' : '400';
                $background = $nivel % 2 === 0 ? '#fff' : '#f7f7f7';

                echo "<div style='margin-left: {$indent}px; padding: 10px 5px; background: {$background}; border-bottom: 1px dashed #e0e0e0; display: flex; justify-content: space-between; align-items: center;'>";
                
                // === COLUMNA DE DATOS ===
                echo "<div>";
                // Icono para indicar subcategoría
                if ($nivel > 0) {
                    echo "<span style='margin-right: 5px; color: #aaa;'>&boxh;</span>"; 
                }
                
                // Nombre y Descripción
                echo "<strong style='color: {$color}; font-weight: {$weight};'>" . htmlspecialchars($nodo->getNombre()) . "</strong>";
                echo " <small style='color:#999'>(" . htmlspecialchars($nodo->getDescripcion()) . " | ID: " . $nodo->getId() . ")</small>";
                
                echo "</div>";
                
                // === COLUMNA DE ACCIONES ===
                echo "<div class='actions'>";
                
                // 1. Botón Editar
                echo "<a href='categorias.php?editar=" . $nodo->getId() . "' class='btn btn-small btn-warning' style='margin-right: 5px;'>";
                echo "Editar";
                echo "</a>";
                
                // 2. Formulario Eliminar (POST)
                $mensajeConfirmacion = "ADVERTENCIA: ¿Estás seguro de eliminar la categoría '" . htmlspecialchars($nodo->getNombre()) . "'? Esta acción es irreversible y podría fallar si tiene subcategorías o productos asociados.";
                
                echo "<form method='POST' style='display: inline;' 
                            onsubmit='return confirm(\"" . $mensajeConfirmacion . "\");'>";
                echo "<input type='hidden' name='accion' value='eliminar'>";
                echo "<input type='hidden' name='id' value='" . $nodo->getId() . "'>";
                echo "<button type='submit' class='btn btn-small btn-danger'>Eliminar</button>";
                echo "</form>";
                
                echo "</div>";
                
                echo "</div>";
                
                // === Llamada Recursiva para los hijos ===
                // Usamos el método getSubcategorias() de tu clase Categoria
                foreach ($nodo->getSubcategorias() as $sub) {
                    mostrarNodoConAcciones($sub, $nivel + 1);
                }
            }
            
            // Iterar sobre las categorías Raíz
            foreach ($raices as $raiz) {
                mostrarNodoConAcciones($raiz);
            }
            ?>
        </div>
        
    <?php endif; // Fin del if empty($totalCategorias)
    ?>
</div>