<?php

require_once 'Producto.php'; // Asegúrate de tener la clase Producto incluida

class Stock { 
    private $id;
    private $producto; // OBJETO Producto
    private $cantidad;
    private $ubicacion;
    private $fechaUltimaActualizacion;
    private $stockMinimo;
    private $stockComprometido;

    // Constructor con Type Hinting para asegurar que se pasa un objeto Producto
    public function __construct($id, Producto $producto, $cantidad, $ubicacion, $fechaUltimaActualizacion, $stockMinimo, $stockComprometido = 0) {
        $this->id = $id;
        $this->producto = $producto; 
        $this->cantidad = (int)$cantidad;
        $this->ubicacion = $ubicacion;
        $this->fechaUltimaActualizacion = $fechaUltimaActualizacion; 
        $this->stockMinimo = (int)$stockMinimo;
        $this->stockComprometido = (int)$stockComprometido; 
    }

    // --- Getters ---
    public function getId() { return $this->id; }

    // Devuelve el objeto Producto (ya no el ID)
    public function getProducto() { 
        return $this->producto; 
    }

    public function getCantidad() { return $this->cantidad; }
    public function getUbicacion() { return $this->ubicacion; }
    public function getFechaUltimaActualizacion() { return $this->fechaUltimaActualizacion; }
    public function getStockMinimo() { return $this->stockMinimo; }
    public function getStockComprometido() { return $this->stockComprometido; }

    // --- Cálculo de stock disponible ---
    public function getStockDisponibleReal() {
        return $this->cantidad - $this->stockComprometido;
    }

    // --- Setters ---
    public function setProducto(Producto $producto) { // Setter con Type Hinting
        $this->producto = $producto; 
    }

    public function setCantidad($cantidad) { $this->cantidad = (int)$cantidad; }
    public function setUbicacion($ubicacion) { $this->ubicacion = $ubicacion; }
    public function setFechaUltimaActualizacion($fechaUltimaActualizacion) { $this->fechaUltimaActualizacion = $fechaUltimaActualizacion; }
    public function setStockMinimo($stockMinimo) { $this->stockMinimo = (int)$stockMinimo; }
    public function setStockComprometido($stockComprometido) { $this->stockComprometido = (int)$stockComprometido; }

    // --- toArray ---
    public function toArray() {
        return [
            'id' => $this->id,
            'producto' => $this->producto ? $this->producto->toArray() : null,
            'cantidad' => $this->cantidad,
            'ubicacion' => $this->ubicacion,
            'fechaUltimaActualizacion' => $this->fechaUltimaActualizacion,
            'stockMinimo' => $this->stockMinimo,
            'stockComprometido' => $this->stockComprometido
        ];
    }
}
?>
