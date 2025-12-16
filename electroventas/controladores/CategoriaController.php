<?php
require_once __DIR__ . '../clases/Categoria.php'; // Asegúrate de que la ruta sea correcta

class CategoriaController {

    // Inicializa la estructura en sesión si no existe
    private static function initSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['categorias'])) {
            $_SESSION['categorias'] = []; // Array de categorías raíz
        }
        if (!isset($_SESSION['categoria_ultimo_id'])) {
            $_SESSION['categoria_ultimo_id'] = 0;
        }
    }

    public static function crear($nombre, $descripcion, $padreId = null) {
        self::initSession();

        // Validaciones básicas
        if (empty($nombre)) {
            return [
                'exito' => false,
                'mensaje' => 'El nombre de la categoría es obligatorio.',
                'tipo' => 'danger'
            ];
        }

        // Generar ID
        $_SESSION['categoria_ultimo_id']++;
        $nuevoId = $_SESSION['categoria_ultimo_id'];

        // Crear instancia
        $nuevaCategoria = new Categoria($nuevoId, $nombre, $descripcion);

        // Lógica para Árbol: ¿Es raíz o subcategoría?
        if (!empty($padreId)) {
            // Buscar al padre
            $padre = self::buscarPorId($padreId);
            
            if (!$padre) {
                return [
                    'exito' => false,
                    'mensaje' => 'La categoría padre seleccionada no existe.',
                    'tipo' => 'danger'
                ];
            }
            
            // Agregar como hija (el método agregarSubcategoria de tu clase se encarga de setear el padre y nivel)
            $padre->agregarSubcategoria($nuevaCategoria);
            $mensaje = 'Subcategoría "' . $nuevaCategoria->getNombre() . '" agregada a "' . $padre->getNombre() . '"';
            
        } else {
            // Es una categoría Raíz, la guardamos directamente en la sesión
            $_SESSION['categorias'][] = $nuevaCategoria;
            $mensaje = 'Categoría raíz "' . $nuevaCategoria->getNombre() . '" creada exitosamente.';
        }

        return [
            'exito' => true,
            'mensaje' => $mensaje,
            'tipo' => 'success',
            'categoria' => $nuevaCategoria
        ];
    }

    public static function actualizar($id, $nombre, $descripcion) {
        self::initSession();

        // Buscar categoría (recursivamente)
        $categoria = self::buscarPorId($id);

        if (!$categoria) {
            return [
                'exito' => false,
                'mensaje' => 'Categoría no encontrada.',
                'tipo' => 'danger'
            ];
        }

        if (empty($nombre)) {
            return [
                'exito' => false,
                'mensaje' => 'El nombre es obligatorio.',
                'tipo' => 'danger'
            ];
        }

        // Actualizar datos
        $categoria->setNombre($nombre);
        $categoria->setDescripcion($descripcion);

        return [
            'exito' => true,
            'mensaje' => 'Categoría actualizada exitosamente: ' . $categoria->getNombre(),
            'tipo' => 'success',
            'categoria' => $categoria
        ];
    }

    public static function eliminar($id) {
        self::initSession();

        $categoria = self::buscarPorId($id);

        if (!$categoria) {
            return [
                'exito' => false,
                'mensaje' => 'Categoría no encontrada.',
                'tipo' => 'danger'
            ];
        }

        // VALIDACIONES DE REGLA DE NEGOCIO (Según el PDF)
        
        // 1. Verificar si tiene subcategorías
        if (!$categoria->esHoja()) {
            return [
                'exito' => false,
                'mensaje' => 'No se puede eliminar: La categoría tiene subcategorías. Elimínelas primero.',
                'tipo' => 'warning'
            ];
        }

        // 2. Verificar si tiene productos (asumiendo que tu método contarProductosTotales funciona)
        // Nota: Esto requiere que los productos estén cargados en memoria/sesión para que la clase Categoria los vea
        if ($categoria->contarProductosTotales() > 0) {
             return [
                'exito' => false,
                'mensaje' => 'No se puede eliminar: La categoría tiene productos asociados.',
                'tipo' => 'warning'
            ];
        }

        $nombreEliminado = $categoria->getNombre();

        // PROCESO DE ELIMINACIÓN
        if ($categoria->esRaiz()) {
            // Si es raíz, buscar y eliminar del array de sesión principal
            foreach ($_SESSION['categorias'] as $key => $catRaiz) {
                if ($catRaiz->getId() == $id) {
                    unset($_SESSION['categorias'][$key]);
                    // Reindexar array para evitar huecos si se usa for loop numérico luego
                    $_SESSION['categorias'] = array_values($_SESSION['categorias']); 
                    break;
                }
            }
        } else {
            // Si es subcategoría, pedirle al padre que la elimine
            $padre = $categoria->getCategoriaPadre();
            if ($padre) {
                $padre->eliminarSubcategoria($id);
            }
        }

        return [
            'exito' => true,
            'mensaje' => 'Categoría eliminada: ' . $nombreEliminado,
            'tipo' => 'success' // Cambié a success, aunque warning también vale
        ];
    }

    // Retorna las raíces (el árbol completo cuelga de ellas)
    public static function listarRaices() {
        self::initSession();
        return $_SESSION['categorias'];
    }

    // Busca recursivamente en todo el árbol
    public static function buscarPorId($id) {
        self::initSession();
        
        // Recorrer cada raíz almacenada en sesión
        foreach ($_SESSION['categorias'] as $raiz) {
            // Usamos el método buscarPorId DE LA CLASE Categoria (que ya es recursivo)
            $encontrado = $raiz->buscarPorId($id);
            if ($encontrado) {
                return $encontrado;
            }
        }
        return null;
    }
    
    // Método auxiliar para generar opciones de Select (HTML) para las vistas
    // Devuelve un string con todos los <option> indentados
    public static function obtenerOptionsParaSelect($idSeleccionado = null) {
        self::initSession();
        $html = '<option value="">-- Es Categoría Raíz --</option>';
        
        foreach ($_SESSION['categorias'] as $raiz) {
            // Usamos el método generarSelectHTML de tu clase Categoria
            $html .= $raiz->generarSelectHTML($idSeleccionado);
        }
        
        return $html;
    }

    public static function contarTotalCategorias() {
        self::initSession();
        $count = 0;
        foreach ($_SESSION['categorias'] as $raiz) {
            $count++; // Contar la raíz
            $count += $raiz->contarDescendientes(); // Sumar sus hijos
        }
        return $count;
    }
}
?>