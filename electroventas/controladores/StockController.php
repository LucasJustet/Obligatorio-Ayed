<?php

require_once __DIR__ . '/../clases/Stock.php';

class StockController {

    // ===============================
    // Inicializar sesión y estructura
    // ===============================
    private static function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['stocks'])) {
            $_SESSION['stocks'] = [];
        }

        if (!isset($_SESSION['stock_ultimo_id'])) {
            $_SESSION['stock_ultimo_id'] = 0;
        }
    }

    // ===============================
    // Crear stock (1 por producto)
    // ===============================
    public static function crear($productoId, $cantidad, $ubicacion, $stockMinimo) {
        self::initSession();

        if (empty($productoId) || $cantidad < 0 || empty($ubicacion) || $stockMinimo < 0) {
            return [
                'exito' => false,
                'mensaje' => 'Todos los campos son obligatorios y deben ser válidos.',
                'tipo' => 'danger'
            ];
        }

        // Verificar si ya existe stock para ese producto
        foreach ($_SESSION['stocks'] as $stock) {
            if ($stock->getProductoS() == $productoId) {
                return [
                    'exito' => false,
                    'mensaje' => 'Este producto ya tiene stock registrado.',
                    'tipo' => 'warning'
                ];
            }
        }

        $_SESSION['stock_ultimo_id']++;
        $nuevoId = $_SESSION['stock_ultimo_id'];

        $nuevoStock = new Stock(
            $nuevoId,
            $productoId,
            (int)$cantidad,
            $ubicacion,
            date('Y-m-d H:i:s'),
            (int)$stockMinimo
        );

        $_SESSION['stocks'][$nuevoId] = $nuevoStock;

        return [
            'exito' => true,
            'mensaje' => 'Stock creado correctamente.',
            'tipo' => 'success'
        ];
    }

    // ===============================
    // Actualizar stock
    // ===============================
    public static function actualizar($id, $cantidad, $ubicacion, $stockMinimo) {
        self::initSession();

        if (!isset($_SESSION['stocks'][$id])) {
            return [
                'exito' => false,
                'mensaje' => 'Stock no encontrado.',
                'tipo' => 'danger'
            ];
        }

        $stock = $_SESSION['stocks'][$id];
        $stock->setCantidad((int)$cantidad);
        $stock->setUbicacion($ubicacion);
        $stock->setStockMinimo((int)$stockMinimo);
        $stock->setFechaUltimaActualizacion(date('Y-m-d H:i:s'));

        return [
            'exito' => true,
            'mensaje' => 'Stock actualizado correctamente.',
            'tipo' => 'success'
        ];
    }

    // ===============================
    // Eliminar stock
    // ===============================
    public static function eliminar($id) {
        self::initSession();

        if (!isset($_SESSION['stocks'][$id])) {
            return [
                'exito' => false,
                'mensaje' => 'Stock no encontrado.',
                'tipo' => 'danger'
            ];
        }

        unset($_SESSION['stocks'][$id]);

        return [
            'exito' => true,
            'mensaje' => 'Stock eliminado correctamente.',
            'tipo' => 'warning'
        ];
    }

    // ===============================
    // Listar todos
    // ===============================
    public static function listarTodos() {
        self::initSession();
        return $_SESSION['stocks'];
    }

    // ===============================
    // Buscar por ID
    // ===============================
    public static function buscarPorId($id) {
        self::initSession();
        return $_SESSION['stocks'][$id] ?? null;
    }

    // ===============================
    // Buscar stock por producto
    // ===============================
    public static function buscarPorProducto($productoId) {
        self::initSession();

        foreach ($_SESSION['stocks'] as $stock) {
            if ($stock->getProductoS() == $productoId) {
                return $stock;
            }
        }
        return null;
    }

    // ===============================
    // Contar total
    // ===============================
    public static function contarTotal() {
        self::initSession();
        return count($_SESSION['stocks']);
    }
}


