<?php

class Producto {
    private $id;
    private $nombre;
    private $descripcion;
    private $precio;
    private $categoriaId; 
    private $proveedorId;
    private $activo; 
    private $stock; 
    
    public function __construct($id, $nombre, $descripcion, $precio, $categoriaId, $proveedorId, $activo, $stock = 0) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->categoriaId = $categoriaId;
        $this->proveedorId = $proveedorId;
        $this->activo = $activo;
        $this->stock = $stock; 
    }

 
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getDescripcion() { return $this->descripcion; }
    public function getPrecio() { return $this->precio; }
    public function getCategoriaId() { return $this->categoriaId; }
    public function getProveedorId() { return $this->proveedorId; }
    public function isActivo() { return $this->activo;}
    public function getStock() { return $this->stock; }
    
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function setDescripcion($descripcion) { $this->descripcion = $descripcion; }
    public function setPrecio($precio) { $this->precio = $precio; }
    public function setCategoriaId($categoriaId) { $this->categoriaId = $categoriaId; }
    public function setProveedorId($proveedorId) { $this->proveedorId = $proveedorId; }
    public function setActivo($activo) { $this->activo = $activo;}
    
    public function setStock($stock) { $this->stock = $stock; }

    public function toArray() {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio' => $this->precio,
            'categoriaId' => $this->categoriaId,
            'proveedorId' => $this->proveedorId,
            'activo' => $this->activo,
            'stock' => $this->stock 
        ];
    }
}
?>