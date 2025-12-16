<?php

class DetallePedido {
    private $id;
    private $pedidoId;       
    private $producto;       
    private $cantidad;
    private $precioUnitario;

    public function __construct($id, $pedidoId, Producto $producto, $cantidad, $precioUnitario) {
        $this->id = $id;
        $this->pedidoId = $pedidoId;
        $this->producto = $producto;
        $this->cantidad = $cantidad;
        $this->precioUnitario = $precioUnitario;
    }

    public function getId() { return $this->id; }
    public function getProducto() { return $this->producto; }
    public function getCantidad() { return $this->cantidad; }
    public function getPrecioUnitario() { return $this->precioUnitario; }
    
    public function getSubtotal() {
        return $this->cantidad * $this->precioUnitario;
    }
    
    // Setters
    public function setCantidad($cantidad) { $this->cantidad = $cantidad; }
    public function setPrecioUnitario($precioUnitario) { $this->precioUnitario = $precioUnitario; }
}
?>