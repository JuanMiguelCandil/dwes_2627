<?php

declare(strict_types=1);

class ProductoModel
{
    private mysqli $conexion;

    /**
     * Constructor: recibe la conexión mediante inyección de dependencias.
     */
    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    /**
     * Obtiene todos los productos.
     */
    public function obtenerProductos(): mysqli_result
    {
        try {
            $sql = '
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY productos.id
            ';

            return $this->conexion->query($sql);
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Obtiene todas las categorías.
     */
    public function obtenerCategorias(): array
    {
        try {
            
            $sql = 'SELECT id, nombre AS categoria FROM categorias ORDER BY nombre ASC';
            
            // Ejecuto Prepare
            // Devuelve un objeto de la clase mysqli_stmt
            $stmt = $this->conexion->prepare($sql);

            // Ejecuto el  comando sql
            $stmt->execute();

            // devuelvo el array asociativo
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: createProducto
        Descripción: Añade nuevo producto a la tabla productos
        Parámetros:
            - $producto: objeto de la clase Producto
    */
    public function createProducto(Producto $producto): bool
    {
        try {
            $prepare_sql = '
                INSERT INTO productos (
                    id,
                    nombre,
                    descripcion,
                    precio,
                    stock,
                    categoria_id
                ) VALUES (null, ?, ?, ?, ?, ?)
            ';

            // Obtengo objeto clase mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincular parámetros con el objeto $producto
            $stmt->bind_param(
                'ssdii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id
            );

            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: readProducto($id)
        Descripción: Obtiene en un objeto de la clase producto, todos los detalles del 
        producto a editar
        Parámetros:
            - $id - producto
        Devuelve:
            - Objeto de la clase producto
    */
    public function readProducto(int $id): ?Producto
    {
        try {
            $prepare_sql = '
            SELECT id, nombre, descripcion, precio, stock, categoria_id
            FROM productos
            WHERE id = ?
            LIMIT 1
        ';

            // Obtengo objeto clase mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);
            
            // Vincular parámetros con el objeto $producto
            $stmt->bind_param('i', $id);
            $stmt->execute();

            $producto = $stmt->get_result()->fetch_object('Producto');
            return $producto ?: null;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al leer el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: updateProducto($producto, $id)
        Descripción: actualiza los detalles de un producto
        Parámetros:
            - $producto (objeto de la clase Producto)
            - $id - id del producto
    */
    public function updateProducto(Producto $producto, int $id): bool
    {
        try {
            $prepare_sql = '
                UPDATE productos SET
                    nombre = ?,
                    descripcion = ?,
                    precio = ?,
                    stock = ?,
                    categoria_id = ?
                WHERE id = ?
            ';

            // Obtengo objeto clase mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);
            // Vincular parámetros con el objeto $producto
            $stmt->bind_param(
                'ssdiii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id,
                $id
            );

            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al actualizar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Elimina un producto de la tabla productos a partir de su ID.
     *
     * @param int $id Identificador del producto a eliminar.
     * @return bool True si se ejecuta correctamente la eliminación.
     * @throws Exception Si ocurre un error SQL (por ejemplo, restricción de clave ajena).
     */
    public function deleteProducto(int $id): bool
    {
        try {
            // Sentencia preparada para borrar un único producto por su clave primaria
            $sql = 'DELETE FROM productos WHERE id = ? LIMIT 1';
            $stmt = $this->conexion->prepare($sql);

            // Vincular el ID como entero ('i')
            $stmt->bind_param('i', $id);

            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            // Relanzar como Exception genérica para que la capture el controlador
            throw new Exception(
                'Error al eliminar el producto (puede tener líneas de pedido asociadas): ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Obtiene los productos ordenados de forma ascendente según el número de columna indicado.
     *
     * @param int $criterio Número de columna del SELECT (1: id, 2: nombre, 3: descripcion, 4: categoria, 5: stock, 6: precio).
     * @return mysqli_result Resultado de la consulta con los productos ordenados.
     * @throws Exception Si ocurre un error al ejecutar la consulta en MySQL.
     */
    public function orderProductos(int $criterio): mysqli_result
    {
        try {
            // Lista blanca de columnas permitidas para evitar inyección SQL o valores inválidos
            $columnasValidas = [1, 2, 3, 4, 5, 6];
            if (!in_array($criterio, $columnasValidas, true)) {
                $criterio = 1; // Por defecto ordena por ID
            }

            // Consulta con INNER JOIN para mostrar el nombre de categoría y ordenar por índice de columna
            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY {$criterio} ASC
            ";

            return $this->conexion->query($sql);
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al ordenar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Filtra los productos que contengan la expresión indicada en cualquiera de sus campos visibles.
     *
     * @param string $expresion Texto o valor a buscar.
     * @return mysqli_result Resultado de la consulta filtrada.
     * @throws Exception Si ocurre un error en la preparación o ejecución de la consulta.
     */
    public function filterProductos(string $expresion): mysqli_result
    {
        try {
            // CONCAT_WS concatena los campos separados por espacio para buscar en todos a la vez con LIKE
            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                WHERE CONCAT_WS(' ',
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre,
                    productos.stock,
                    productos.precio
                ) LIKE ?
                ORDER BY productos.id ASC
            ";

            // Preparar la consulta y añadir comodines (%) para coincidencia parcial
            $stmt = $this->conexion->prepare($sql);
            $like = '%' . $expresion . '%';
            $stmt->bind_param('s', $like);
            $stmt->execute();

            return $stmt->get_result();
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al filtrar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}