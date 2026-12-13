<?php

declare(strict_types=1);

class ProductoModel
{
    private PDO $conexion;

    /**
     * Recibe la conexión PDO mediante inyección de dependencias.
     */
    public function __construct(PDO $conexion)
    {
        $this->conexion =$conexion;
    }

    /**
     * Obtiene todos los productos con su categoría y etiquetas agrupadas en una cadena.
     */
    public function obtenerProductos(): PDOStatement
    {
        try {
            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    (
                        SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                        FROM producto_etiqueta
                        INNER JOIN etiquetas ON producto_etiqueta.etiqueta_id = etiquetas.id
                        WHERE producto_etiqueta.producto_id = productos.id
                    ) AS etiquetas,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY productos.id ASC
            ";

            // Se fija FETCH_OBJ antes de query() para que el PDOStatement herede ese modo
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            return $this->conexion->query($sql);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),$e
            );
        }
    }

    /**
     * Devuelve un array asociativo [id => nombre] para rellenar el desplegable de categorías.
     */
    public function obtenerCategorias(): array
    {
        try {
            $sql = 'SELECT id, nombre FROM categorias ORDER BY nombre ASC';$stmt = $this->conexion->query($sql);
            return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener las categorías: ' . $e->getMessage(),
                (int) $e->getCode(),$e
            );
        }
    }

    /**
     * Devuelve un array asociativo [id => nombre] para generar los checkboxes de etiquetas.
     */
    public function obtenerEtiquetas(): array
    {
        try {
            $sql = 'SELECT id, nombre FROM etiquetas ORDER BY nombre ASC';$stmt = $this->conexion->query($sql);
            return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener las etiquetas: ' . $e->getMessage(),
                (int) $e->getCode(),$e
            );
        }
    }

    /**
     * Obtiene los IDs de las etiquetas asignadas a un producto.
     */
    public function obtenerEtiquetasProducto(int $id): array
    {
        try {
            $sql = 'SELECT etiqueta_id FROM producto_etiqueta WHERE producto_id = :producto_id';
            $stmt =$this->conexion->prepare($sql);$stmt->bindValue(':producto_id', $id, PDO::PARAM_INT);$stmt->execute();

            return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener las etiquetas del producto: ' . $e->getMessage(),
                (int) $e->getCode(),$e
            );
        }
    }

    /**
     * Inserta el producto y sus etiquetas en una única transacción para garantizar atomicidad.
     */
    public function createProducto(Producto $producto, array$etiquetas = []): bool
    {
        try {
            $this->conexion->beginTransaction();

            $sql = '
                INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id)
                VALUES (:nombre, :descripcion, :precio, :stock, :categoria_id)
            ';
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':nombre',$producto->nombre, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion',$producto->descripcion, PDO::PARAM_STR);
            // El precio se vincula como string para conservar decimales exactos en PDO
            $stmt->bindValue(':precio', (string) $producto->precio, PDO::PARAM_STR);$stmt->bindValue(':stock', (int) $producto->stock, PDO::PARAM_INT);$stmt->bindValue(':categoria_id', (int) $producto->categoria_id, PDO::PARAM_INT);$stmt->execute();

            $productoId = (int)$this->conexion->lastInsertId();

            // Inserta cada etiqueta vinculando variables por referencia para reutilizar la sentencia
            if (!empty($etiquetas)) {$sqlEtiqueta = '
                    INSERT INTO producto_etiqueta (producto_id, etiqueta_id)
                    VALUES (:producto_id, :etiqueta_id)
                ';
                $stmtEtiqueta = $this->conexion->prepare($sqlEtiqueta);
                $stmtEtiqueta->bindParam(':producto_id',$productoId, PDO::PARAM_INT);

                $etiquetaIdParam = 0;
                $stmtEtiqueta->bindParam(':etiqueta_id',$etiquetaIdParam, PDO::PARAM_INT);

                foreach ($etiquetas as$etiquetaId) {
                    $etiquetaIdParam = (int)$etiquetaId;
                    $stmtEtiqueta->execute();
                }
            }

            $this->conexion->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {$this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),$e
            );
        }
    }

    /**
     * Recupera un producto hidratado como instancia de la clase Producto.
     */
    public function readProducto(int $id): ?Producto
    {
        try {
            $sql = '
                SELECT id, nombre, descripcion, precio, stock, categoria_id
                FROM productos
                WHERE id = :id
                LIMIT 1
            ';
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':id',$id, PDO::PARAM_INT);
            $stmt->execute();$stmt->setFetchMode(PDO::FETCH_CLASS, 'Producto');

            $producto =$stmt->fetch();
            return $producto instanceof Producto ? $producto : null;
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al leer el producto: ' . $e->getMessage(),
                (int) $e->getCode(),$e
            );
        }
    }

    /**
     * Obtiene los datos completos del producto (categoría y etiquetas) para la vista de detalle.
     */
    public function showProducto(int $id): ?stdClass
    {
        try {
            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    (
                        SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                        FROM producto_etiqueta
                        INNER JOIN etiquetas ON producto_etiqueta.etiqueta_id = etiquetas.id
                        WHERE producto_etiqueta.producto_id = productos.id
                    ) AS etiquetas,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                WHERE productos.id = :id
                LIMIT 1
            ";

            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':id',$id, PDO::PARAM_INT);
            $stmt->execute();$stmt->setFetchMode(PDO::FETCH_OBJ);

            $producto =$stmt->fetch();
            return $producto instanceof stdClass ? $producto : null;
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al mostrar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),$e
            );
        }
    }

    /**
     * Actualiza los datos de un producto y reemplaza sus etiquetas dentro de una transacción.
     */
    public function updateProducto(Producto $producto, int $id, array$etiquetas = []): bool
    {
        try {
            $this->conexion->beginTransaction();

            $sql = '
                UPDATE productos SET
                    nombre = :nombre,
                    descripcion = :descripcion,
                    precio = :precio,
                    stock = :stock,
                    categoria_id = :categoria_id,
                    update_up = CURRENT_TIMESTAMP
                WHERE id = :id
            ';
            $stmt =$this->conexion->prepare($sql);$stmt->bindValue(':nombre', $producto->nombre, PDO::PARAM_STR);$stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);$stmt->bindValue(':precio', (string) $producto->precio, PDO::PARAM_STR);$stmt->bindValue(':stock', (int) $producto->stock, PDO::PARAM_INT);$stmt->bindValue(':categoria_id', (int) $producto->categoria_id, PDO::PARAM_INT);$stmt->bindValue(':id', $id, PDO::PARAM_INT);$stmt->execute();

            // Se eliminan las etiquetas previas para volver a registrar las seleccionadas
            $sqlDelete = 'DELETE FROM producto_etiqueta WHERE producto_id = :producto_id';
            $stmtDelete =$this->conexion->prepare($sqlDelete);$stmtDelete->bindValue(':producto_id', $id, PDO::PARAM_INT);$stmtDelete->execute();

            if (!empty($etiquetas)) {$sqlInsert = '
                    INSERT INTO producto_etiqueta (producto_id, etiqueta_id)
                    VALUES (:producto_id, :etiqueta_id)
                ';
                $stmtInsert = $this->conexion->prepare($sqlInsert);
                $stmtInsert->bindParam(':producto_id',$id, PDO::PARAM_INT);

                $etiquetaIdParam = 0;
                $stmtInsert->bindParam(':etiqueta_id',$etiquetaIdParam, PDO::PARAM_INT);

                foreach ($etiquetas as$etiquetaId) {
                    $etiquetaIdParam = (int)$etiquetaId;
                    $stmtInsert->execute();
                }
            }

            $this->conexion->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {$this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al actualizar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),$e
            );
        }
    }

    /**
     * Elimina un producto por ID; sus filas en producto_etiqueta caen por ON DELETE CASCADE.
     */
    public function deleteProducto(int $id): bool
    {
        try {
            $sql = 'DELETE FROM productos WHERE id = :id LIMIT 1';
            $stmt =$this->conexion->prepare($sql);$stmt->bindValue(':id', $id, PDO::PARAM_INT);$stmt->execute();

            return $stmt->rowCount() > 0; } catch (PDOException$e) {
            throw new RuntimeException(
                'Error al eliminar el producto (puede estar asociado a un pedido): ' . $e->getMessage(),
                (int) $e->getCode(),$e
            );
        }
    }

    /**
     * Ordena los productos de forma ascendente según el número de columna (1 a 7).
     */
    public function orderProductos(int $criterio): PDOStatement
    {
        try {
            // Validación de rango para concatenar con seguridad en ORDER BY
            if ($criterio < 1 || $criterio > 7) {$criterio = 1;
            }

            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    (
                        SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                        FROM producto_etiqueta
                        INNER JOIN etiquetas ON producto_etiqueta.etiqueta_id = etiquetas.id
                        WHERE producto_etiqueta.producto_id = productos.id
                    ) AS etiquetas,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY {$criterio} ASC
            ";

            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            return $this->conexion->query($sql);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al ordenar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),$e
            );
        }
    }

    /**
     * Busca coincidencias parciales en todos los campos visibles, incluidas las etiquetas.
     */
    public function filterProductos(string $expresion): PDOStatement
    {
        try {
            $sql = "
                SELECT * FROM (
                    SELECT
                        productos.id,
                        productos.nombre,
                        productos.descripcion,
                        categorias.nombre AS categoria,
                        IFNULL((
                            SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                            FROM producto_etiqueta
                            INNER JOIN etiquetas ON producto_etiqueta.etiqueta_id = etiquetas.id
                            WHERE producto_etiqueta.producto_id = productos.id
                        ), '') AS etiquetas,
                        productos.stock,
                        productos.precio
                    FROM productos
                    INNER JOIN categorias
                        ON productos.categoria_id = categorias.id
                ) AS listado
                WHERE CAST(CONCAT_WS(' ', id, nombre, descripcion, categoria, etiquetas, stock, precio) AS CHAR CHARACTER SET utf8mb4) LIKE :expresion
                ORDER BY id ASC
            ";

            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':expresion', '%' . $expresion . '%', PDO::PARAM_STR);
            $stmt->execute();

            return $stmt;
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al filtrar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}