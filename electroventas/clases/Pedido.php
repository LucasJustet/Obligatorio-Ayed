<?php

class Pedido {
    const ESTADO_PENDIENTE = 'Pendiente';
    const ESTADO_RECIBIDO = 'Recibido';
    const ESTADO_CANCELADO = 'Cancelado'; 

    private $id;
    private $proveedorId; 
    private $fechaCreacion;
    private $fechaRecepcion; 
    private $estado; 
    private $detalle; 
    private $montoTotal;

    public function __construct($id, $proveedorId, $detalle, $montoTotal, $estado = self::ESTADO_PENDIENTE) {
        $this->id = $id;
        $this->proveedorId = $proveedorId;
        $this->fechaCreacion = date('Y-m-d H:i:s');
        $this->fechaRecepcion = null;
        $this->estado = $estado;
        $this->detalle = $detalle;
        $this->montoTotal = $montoTotal;
    }


    public function getId() { return $this->id; }
    public function getProveedorId() { return $this->proveedorId; }
    public function getFechaCreacion() { return $this->fechaCreacion; }
    public function getFechaRecepcion() { return $this->fechaRecepcion; }
    public function getEstado() { return $this->estado; }
    public function getDetalle() { return $this->detalle; }
    public function getMontoTotal() { return $this->montoTotal; }


    public function setEstado($estado) { $this->estado = $estado; }
    public function setFechaRecepcion($fechaRecepcion) { $this->fechaRecepcion = $fechaRecepcion; }
    public function setMontoTotal($montoTotal) { $this->montoTotal = $montoTotal; }

    public function marcarComoRecibido() {
        if ($this->estado === self::ESTADO_PENDIENTE) {
            $this->estado = self::ESTADO_RECIBIDO;
            $this->fechaRecepcion = date('Y-m-d H:i:s');
            return true;
        }
        return false;
    }

    public function toArray() {
        return [
            'id' => $this->id,
            'proveedorId' => $this->proveedorId,
            'fechaCreacion' => $this->fechaCreacion,
            'fechaRecepcion' => $this->fechaRecepcion,
            'estado' => $this->estado,
            'montoTotal' => $this->montoTotal,
            'detalle' => $this->detalle
        ];
    }
}
?>