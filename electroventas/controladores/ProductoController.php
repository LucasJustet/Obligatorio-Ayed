<?php

class ProductoController {

    public static function crear($nombre, $descripcion, $precio, $categoriaId, $proveedorId, $activo = true) {

        if (empty($nombre) || empty($descripcion) || empty($categoriaId) || empty($proveedorId)) {
            return [
                'exito' => false,
                'mensaje' => 'Los campos Nombre, Descripción, Categoría y Proveedor son obligatorios.',
                'tipo' => 'danger'
            ];
        }

        if (!is_numeric($precio) || $precio <= 0) {
            return [
                'exito' => false,
                'mensaje' => 'El precio debe ser un número positivo.',
                'tipo' => 'danger'
            ];
        }

        $activo = (bool) $activo;

        if (!isset($_SESSION['productos'])) {
            $_SESSION['productos'] = [];
        }

        if (!isset($_SESSION['ultimo_id_producto'])) {
            $_SESSION['ultimo_id_producto'] = 0;
        }

        $_SESSION['ultimo_id_producto']++;
        $nuevoId = $_SESSION['ultimo_id_producto'];

        $nuevoProducto = new Producto(
            $nuevoId,
            $nombre,
            $descripcion,
            $precio,
            $categoriaId,
            $proveedorId,
            $activo
        );

        $_SESSION['productos'][$nuevoId] = $nuevoProducto;

        return [
            'exito' => true,
            'mensaje' => 'Producto creado exitosamente: ' . $nuevoProducto->getNombre(),
            'tipo' => 'success',
            'producto' => $nuevoProducto
        ];
    }

    public static function actualizar($id, $nombre, $descripcion, $precio, $categoriaId, $proveedorId, $activo) {

        if (!isset($_SESSION['productos'][$id])) {
            return [
                'exito' => false,
                'mensaje' => 'Producto no encontrado.',
                'tipo' => 'danger'
            ];
        }

        if (empty($nombre) || empty($descripcion) || empty($categoriaId) || empty($proveedorId)) {
            return [
                'exito' => false,
                'mensaje' => 'Los campos Nombre, Descripción, Categoría y Proveedor son obligatorios.',
                'tipo' => 'danger'
            ];
        }

        if (!is_numeric($precio) || $precio <= 0) {
            return [
                'exito' => false,
                'mensaje' => 'El precio debe ser un número positivo.',
                'tipo' => 'danger'
            ];
        }

        $activo = (bool) $activo;

        $producto = $_SESSION['productos'][$id];
        $producto->setNombre($nombre);
        $producto->setDescripcion($descripcion);
        $producto->setPrecio($precio);
        $producto->setCategoriaId($categoriaId);
        $producto->setProveedorId($proveedorId);
        $producto->setActivo($activo);

        return [
            'exito' => true,
            'mensaje' => 'Producto actualizado exitosamente: ' . $producto->getNombre(),
            'tipo' => 'success',
            'producto' => $producto
        ];
    }

    public static function eliminar($id) {

        if (!isset($_SESSION['productos'][$id])) {
            return [
                'exito' => false,
                'mensaje' => 'Producto no encontrado.',
                'tipo' => 'danger'
            ];
        }

        $nombre = $_SESSION['productos'][$id]->getNombre();
        unset($_SESSION['productos'][$id]);

        return [
            'exito' => true,
            'mensaje' => 'Producto eliminado: ' . $nombre,
            'tipo' => 'warning'
        ];
    }

    public static function listarTodos($soloActivos = false) {

        if (!isset($_SESSION['productos'])) {
            return [];
        }

        if (!$soloActivos) {
            return $_SESSION['productos'];
        }

        return array_filter($_SESSION['productos'], function ($producto) {
            return $producto->isActivo();
        });
    }

    public static function buscarPorId($id) {
        return $_SESSION['productos'][$id] ?? null;
    }

    public static function buscarPorNombre($termino) {

        if (!isset($_SESSION['productos'])) {
            return [];
        }

        $termino = strtolower($termino);
        $resultados = [];

        foreach ($_SESSION['productos'] as $producto) {

            if (!$producto->isActivo()) {
                continue;
            }

            if (strpos(strtolower($producto->getNombre()), $termino) !== false) {
                $resultados[] = $producto;
            }
        }

        return $resultados;
    }

    public static function contarTotal($soloActivos = false) {

        if (!isset($_SESSION['productos'])) {
            return 0;
        }

        if (!$soloActivos) {
            return count($_SESSION['productos']);
        }

        return count(array_filter($_SESSION['productos'], function ($producto) {
            return $producto->isActivo();
        }));
    }

    public static function ajustarStock($id, $cantidad) {
        if (!isset($_SESSION['productos'][$id])) {
            return ['exito' => false, 'mensaje' => 'Producto ID ' . $id . ' no encontrado.', 'tipo' => 'danger'];
        }
        
        $producto = $_SESSION['productos'][$id];
        $stockActual = $producto->getStock() ?? 0;
        $stockNuevo = $stockActual + $cantidad;

        if ($stockNuevo < 0 && $cantidad < 0) {
            return [
                'exito' => false,
                'mensaje' => 'Stock insuficiente para esta operación. Actual: ' . $stockActual,
                'tipo' => 'danger'
            ];
        }

        $producto->setStock($stockNuevo);

        return [
            'exito' => true,
            'mensaje' => 'Stock de ' . $producto->getNombre() . ' ajustado. Nuevo stock: ' . $stockNuevo,
            'tipo' => 'success',
            'producto' => $producto
        ];
    }
    
    public static function cambiarEstado($id, $activo) {
        if (!isset($_SESSION['productos'][$id])) {
            return ['exito' => false, 'mensaje' => 'Producto no encontrado.', 'tipo' => 'danger'];
        }

        $producto = $_SESSION['productos'][$id];
        $producto->setActivo((bool) $activo); 

        $estadoTexto = $activo ? 'activo' : 'inactivo';
        
        return [
            'exito' => true,
            'mensaje' => 'Estado del producto "' . $producto->getNombre() . '" cambiado a ' . $estadoTexto . ' exitosamente.',
            'tipo' => 'info',
            'producto' => $producto
        ];
    }
}