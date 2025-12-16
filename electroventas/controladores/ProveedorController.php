<?php

class ProveedorController {

    private static function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['proveedores'])) {
            $_SESSION['proveedores'] = [];
        }

        if (!isset($_SESSION['proveedor_ultimo_id'])) {
            $_SESSION['proveedor_ultimo_id'] = 0;
        }
    }

    public static function crear($nombre, $contactoNombre, $telefono, $email, $direccion) {
        self::initSession();

        if (empty($nombre) || empty($contactoNombre) || empty($telefono) || empty($email) || empty($direccion)) {
            return [
                'exito' => false,
                'mensaje' => 'Todos los campos son obligatorios.',
                'tipo' => 'danger'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'exito' => false,
                'mensaje' => 'El formato del email no es válido.',
                'tipo' => 'danger'
            ];
        }

        $_SESSION['proveedor_ultimo_id']++;
        $nuevoId = $_SESSION['proveedor_ultimo_id'];

        $nuevoProveedor = new Proveedor(
            $nuevoId,
            $nombre,
            $contactoNombre,
            $telefono,
            $email,
            $direccion
        );

        $_SESSION['proveedores'][$nuevoId] = $nuevoProveedor;

        return [
            'exito' => true,
            'mensaje' => 'Proveedor creado exitosamente: ' . $nuevoProveedor->getNombre(),
            'tipo' => 'success'
        ];
    }

    public static function actualizar($id, $nombre, $contactoNombre, $telefono, $email, $direccion) {
        self::initSession();

        if (!isset($_SESSION['proveedores'][$id])) {
            return [
                'exito' => false,
                'mensaje' => 'Proveedor no encontrado.',
                'tipo' => 'danger'
            ];
        }

        $proveedor = $_SESSION['proveedores'][$id];
        $proveedor->setNombre($nombre);
        $proveedor->setContactoNombre($contactoNombre);
        $proveedor->setTelefono($telefono);
        $proveedor->setEmail($email);
        $proveedor->setDireccion($direccion);

        return [
            'exito' => true,
            'mensaje' => 'Proveedor actualizado exitosamente: ' . $proveedor->getNombre(),
            'tipo' => 'success'
        ];
    }

    public static function eliminar($id) {
        self::initSession();

        if (!isset($_SESSION['proveedores'][$id])) {
            return [
                'exito' => false,
                'mensaje' => 'Proveedor no encontrado.',
                'tipo' => 'danger'
            ];
        }

        $nombre = $_SESSION['proveedores'][$id]->getNombre();
        unset($_SESSION['proveedores'][$id]);

        return [
            'exito' => true,
            'mensaje' => 'Proveedor eliminado: ' . $nombre,
            'tipo' => 'warning'
        ];
    }

    public static function listarTodos() {
        self::initSession();
        return $_SESSION['proveedores'];
    }

    public static function buscarPorId($id) {
        self::initSession();
        return $_SESSION['proveedores'][$id] ?? null;
    }

    public static function contarTotal() {
        self::initSession();
        return count($_SESSION['proveedores']);
    }
}
