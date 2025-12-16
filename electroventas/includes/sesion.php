<?php
require_once __DIR__ . '/../clases/Proveedor.php';

session_start();

if (!isset($_SESSION['proveedores'])) {
    $_SESSION['proveedores'] = [];
    $_SESSION['ultimo_id'] = 0;
    
    // Cargo datos de ejemplo
    // $cliente1 = new Cliente(1, "Juan", "Pérez", "juan.perez@email.com", "099123456", "Av. 18 de Julio 1234");
    // $cliente2 = new Cliente(2, "María", "González", "maria.gonzalez@email.com", "098765432", "Bulevar Artigas 5678");
    // $cliente3 = new Cliente(3, "Carlos", "Rodríguez", "carlos.rodriguez@email.com", "091234567", "21 de Setiembre 9876");
    
    // $_SESSION['clientes'][1] = $cliente1;
    // $_SESSION['clientes'][2] = $cliente2;
    // $_SESSION['clientes'][3] = $cliente3;
    $_SESSION['ultimo_id'] = 1;
}

function obtenerProveedores() {
    return $_SESSION['proveedores'];
}

function obtenerProveedorPorId($id) {
    return isset($_SESSION['proveedores'][$id]) ? $_SESSION['proveedores'][$id] : null;
}

?>