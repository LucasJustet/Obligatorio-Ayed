<?php

class Categoria {
    private $id;
    private $nombre;
    private $descripcion;
    private $categoriaPadre;      
    private $subcategorias;        
    private $nivel;                
    
    public function __construct($id, $nombre, $descripcion = "") {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->categoriaPadre = null;
        $this->subcategorias = [];  
        $this->nivel = 0;
    }
    
    public function agregarSubcategoria($categoria) {
        $this->subcategorias[] = $categoria;
        $categoria->setCategoriaPadre($this);
        $categoria->setNivel($this->nivel + 1);
    }
    
    public function eliminarSubcategoria($id) {
        foreach ($this->subcategorias as $key => $sub) {
            if ($sub->getId() == $id) {
                unset($this->subcategorias[$key]);
                // Re-indexar el array
                $this->subcategorias = array_values($this->subcategorias);
                return true;
            }
        }
        return false;
    }
    
    public function moverA($nuevoPadre) {
        if ($this->categoriaPadre != null) {
            $this->categoriaPadre->eliminarSubcategoria($this->id);
        }
        
        $nuevoPadre->agregarSubcategoria($this);
    }
    
    
    public function recorridoPreOrden($nivel = 0) {
        $indent = str_repeat("  ", $nivel);
        echo $indent . $this->nombre . " (ID: " . $this->id . ")\n";
        
        foreach ($this->subcategorias as $sub) {
            $sub->recorridoPreOrden($nivel + 1);
        }
    }

    public function mostrarArbolHTML($indent = "") {
        echo $indent . "<strong>" . htmlspecialchars($this->nombre) . "</strong> ";
        echo "<span style='color: #999;'>(Nivel " . $this->nivel . ")</span><br>";
        
        foreach ($this->subcategorias as $sub) {
            $sub->mostrarArbolHTML($indent . "&nbsp;&nbsp;&nbsp;&nbsp;");
        }
    }
    
    public function recorridoPostOrden() {
        foreach ($this->subcategorias as $sub) {
            $sub->recorridoPostOrden();
        }
        
        echo " " . $this->nombre . "\n";
    }
    
    public static function recorridoPorNiveles($raiz) {
        $cola = [$raiz];
        
        while (!empty($cola)) {
            $actual = array_shift($cola);
            echo " " . $actual->getNombre() . " (Nivel " . $actual->getNivel() . ")\n";
            
            foreach ($actual->getSubcategorias() as $hijo) {
                $cola[] = $hijo;
            }
        }
    }

    public function buscarPorId($id) {
        if ($this->id == $id) {
            return $this;
        }
        
        foreach ($this->subcategorias as $sub) {
            $resultado = $sub->buscarPorId($id);
            if ($resultado != null) {
                return $resultado;
            }
        }
        
        return null;
    }
    
    public function buscarPorNombre($nombre, &$resultados = []) {
        if (stripos($this->nombre, $nombre) !== false) {
            $resultados[] = $this;
        }
        
        foreach ($this->subcategorias as $sub) {
            $sub->buscarPorNombre($nombre, $resultados);
        }
        
        return $resultados;
    }
    
    /**
     * Contar productos en esta categoría y todas sus subcategorías
     * ESTE ES EL MÉTODO CLAVE PARA TU PROYECTO
     */
    public function contarProductosTotales() {
        global $productos; // Array global de productos
        
        $count = 0;
        
        // Contar productos de esta categoría
        foreach ($productos as $prod) {
            if ($prod->getCategoria()->getId() == $this->id) {
                $count++;
            }
        }
        
        // Sumar recursivamente productos de subcategorías
        foreach ($this->subcategorias as $sub) {
            $count += $sub->contarProductosTotales();
        }
        
        return $count;
    }
    
    /**
     * Obtener TODOS los productos de esta categoría y subcategorías
     * MÉTODO IMPORTANTE: Búsqueda recursiva de productos
     */
    public function obtenerTodosLosProductos() {
        global $productos;
        
        $resultado = [];
        
        // Productos directos de esta categoría
        foreach ($productos as $prod) {
            if ($prod->getCategoria()->getId() == $this->id) {
                $resultado[] = $prod;
            }
        }
        
        // Productos de todas las subcategorías (recursivo)
        foreach ($this->subcategorias as $sub) {
            $resultado = array_merge($resultado, $sub->obtenerTodosLosProductos());
        }
        
        return $resultado;
    }
    
    /**
     * Calcular altura del subárbol
     * Altura = distancia máxima desde este nodo hasta una hoja
     */
    public function calcularAltura() {
        // Caso base: si no tiene hijos, altura = 0
        if (empty($this->subcategorias)) {
            return 0;
        }
        
        // Encontrar la altura máxima de todos los hijos
        $alturaMaxima = 0;
        foreach ($this->subcategorias as $sub) {
            $altura = $sub->calcularAltura();
            if ($altura > $alturaMaxima) {
                $alturaMaxima = $altura;
            }
        }
        
        return 1 + $alturaMaxima;
    }
    
    /**
     * Contar total de nodos descendientes
     */
    public function contarDescendientes() {
        $count = 0;
        
        foreach ($this->subcategorias as $sub) {
            $count++;  // Contar el hijo
            $count += $sub->contarDescendientes();  // Contar sus descendientes
        }
        
        return $count;
    }
    
    /**
     * Contar hojas (nodos sin hijos)
     */
    public function contarHojas() {
        // Si no tiene hijos, es una hoja
        if (empty($this->subcategorias)) {
            return 1;
        }
        
        // Sumar hojas de todos los hijos
        $count = 0;
        foreach ($this->subcategorias as $sub) {
            $count += $sub->contarHojas();
        }
        
        return $count;
    }
    
    /**
     * Verificar si es hoja (no tiene hijos)
     */
    public function esHoja() {
        return empty($this->subcategorias);
    }
    
    /**
     * Verificar si es raíz (no tiene padre)
     */
    public function esRaiz() {
        return $this->categoriaPadre === null;
    }
    
    /**
     * Verificar si puede ser eliminada
     * Solo se puede eliminar si no tiene hijos ni productos
     */
    public function puedeSerEliminada() {
        global $productos;
        
        // Verificar que no tenga subcategorías
        if (!empty($this->subcategorias)) {
            return false;
        }
        
        // Verificar que no tenga productos asociados
        foreach ($productos as $prod) {
            if ($prod->getCategoria()->getId() == $this->id) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Verificar si hay ciclo (para evitar referencias circulares)
     */
    public function existeCiclo($objetivo) {
        // Si este nodo es el objetivo, hay ciclo
        if ($this->id == $objetivo->getId()) {
            return true;
        }
        
        // Si no hay padre, no hay ciclo
        if ($this->categoriaPadre == null) {
            return false;
        }
        
        // Verificar recursivamente en el padre
        return $this->categoriaPadre->existeCiclo($objetivo);
    }
    
    /**
     * Obtener ruta completa desde la raíz (Breadcrumb)
     * Ejemplo: "Inicio > Electrónica > Computadoras > Laptops"
     */
    public function getRutaCompleta($separador = " > ") {
        $ruta = [];
        $actual = $this;
        
        // Recorrer hacia arriba hasta la raíz
        while ($actual != null) {
            array_unshift($ruta, $actual->getNombre());
            $actual = $actual->getCategoriaPadre();
        }
        
        return implode($separador, $ruta);
    }
    
    /**
     * Obtener array de ancestros
     */
    public function getAncestros() {
        $ancestros = [];
        $actual = $this->categoriaPadre;
        
        while ($actual != null) {
            $ancestros[] = $actual;
            $actual = $actual->getCategoriaPadre();
        }
        
        return array_reverse($ancestros);
    }
    
    /**
     * Obtener hermanos (nodos con el mismo padre)
     */
    public function getHermanos() {
        if ($this->categoriaPadre == null) {
            return [];
        }
        
        $hermanos = [];
        foreach ($this->categoriaPadre->getSubcategorias() as $hijo) {
            if ($hijo->getId() != $this->id) {
                $hermanos[] = $hijo;
            }
        }
        
        return $hermanos;
    }
    
    /**
     * Convertir el árbol a array asociativo (para JSON)
     */
    public function toArray() {
        $array = [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'nivel' => $this->nivel,
            'subcategorias' => []
        ];
        
        foreach ($this->subcategorias as $sub) {
            $array['subcategorias'][] = $sub->toArray();
        }
        
        return $array;
    }
    
    /**
     * Generar SELECT HTML con opciones indentadas
     */
    public function generarSelectHTML($idSeleccionado = null, $nivel = 0) {
    $indent = str_repeat('— ', $nivel);

    $selected = ($idSeleccionado !== null && $this->id == $idSeleccionado)
        ? ' selected'
        : '';

    $html = "<option value='{$this->id}'{$selected}>
                {$indent}{$this->nombre}
             </option>";

    foreach ($this->subcategorias as $sub) {
        $html .= $sub->generarSelectHTML($idSeleccionado, $nivel + 1);
    }

    return $html;
}
    
    // ============================================================
    // GETTERS Y SETTERS
    // ============================================================
    
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getDescripcion() { return $this->descripcion; }
    public function getCategoriaPadre() { return $this->categoriaPadre; }
    public function getSubcategorias() { return $this->subcategorias; }
    public function getNivel() { return $this->nivel; }
    
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function setDescripcion($desc) { $this->descripcion = $desc; }
    public function setCategoriaPadre($padre) { $this->categoriaPadre = $padre; }
    public function setNivel($nivel) { 
        $this->nivel = $nivel;
        // Actualizar nivel de todos los hijos recursivamente
        foreach ($this->subcategorias as $sub) {
            $sub->setNivel($nivel + 1);
        }
    }
}
?>