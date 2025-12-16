<?php

class Proveedor {
    private $id;
    private $nombre;
    private $contactoNombre;
    private $telefono;
    private $email;
    private $direccion;

    public function __construct($id, $nombre, $contactoNombre, $telefono, $email, $direccion) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->contactoNombre = $contactoNombre;
        $this->telefono = $telefono;
        $this->email = $email;
        $this->direccion = $direccion;
    }

 
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getContactoNombre() { return $this->contactoNombre; }
    public function getTelefono() { return $this->telefono; }
    public function getEmail() { return $this->email; }
    public function getDireccion() { return $this->direccion; }

   
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function setContactoNombre($contactoNombre) { $this->contactoNombre = $contactoNombre; }
    public function setTelefono($telefono) { $this->telefono = $telefono; }
    public function setEmail($email) { $this->email = $email; }
    public function setDireccion($direccion) { $this->direccion = $direccion; }

    public function toArray() {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'contactoNombre' => $this->contactoNombre,
            'telefono' => $this->telefono,
            'email' => $this->email,
            'direccion' => $this->direccion
        ];
    }
}