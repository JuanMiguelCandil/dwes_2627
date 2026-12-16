<?php

declare(strict_types=1);

/*
    Clase: RecetaModel
    Descripción: Modelo que gestiona las operaciones CRUD sobre la tabla recetas
                 (relación 1:N con categorias y M:N con ingredientes)
*/
class RecetaModel
{
    private PDO $conexion;

    // Valores válidos del ENUM dificultad
    public const DIFICULTADES = ['facil' => 'Fácil', 'media' => 'Media', 'dificil' => 'Difícil'];

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    /*
        Método: sqlListado()
        Descripción: SELECT base del listado (receta + categoría + ingredientes concatenados) sin ORDER BY
    */
    private function sqlListado(): string
    {
        return "
            SELECT
                recetas.id,
                recetas.titulo,
                recetas.descripcion,
                categorias.nombre AS categoria,
                (
                    SELECT GROUP_CONCAT(DISTINCT ingredientes.nombre ORDER BY ingredientes.nombre SEPARATOR ', ')
                    FROM recetas_ingredientes
                    INNER JOIN ingredientes
                        ON recetas_ingredientes.ingrediente_id = ingredientes.id
                    WHERE recetas_ingredientes.receta_id = recetas.id
                ) AS ingredientes,
                recetas.tiempo_minutos,
                recetas.raciones,
                recetas.dificultad
            FROM recetas
            INNER JOIN categorias
                ON recetas.categoria_id = categorias.id
        ";
    }

    /*
        Método: obtenerRecetas()
        Descripción: Consulta todas las recetas con su categoría e ingredientes ordenadas por ID
        Devuelve: PDOStatement (filas como stdClass)
    */
    public function obtenerRecetas(): PDOStatement
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            return $this->conexion->query($this->sqlListado() . ' ORDER BY recetas.id ASC');

        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener las recetas: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerCategorias()
        Descripción: Devuelve [id => categoria] ordenado alfabéticamente
    */
    public function obtenerCategorias(): array
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            return $this->conexion
                ->query('SELECT id, nombre AS categoria FROM categorias ORDER BY nombre ASC')
                ->fetchAll();

        } catch (PDOException $e) {
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerIngredientes()
        Descripción: Devuelve [id => ingrediente] ordenado alfabéticamente
    */
    public function obtenerIngredientes(): array
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            return $this->conexion
                ->query('SELECT id, nombre AS ingrediente FROM ingredientes ORDER BY nombre ASC')
                ->fetchAll();

        } catch (PDOException $e) {
            throw new Exception(
                'Error al obtener los ingredientes: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: insertarIngredientes()
        Descripción: Inserta las filas de la tabla intermedia para una receta (se usa dentro de una transacción)
    */
    private function insertarIngredientes(int $receta_id, array $ingredientes): void
    {
        $stmt = $this->conexion->prepare('
            INSERT INTO recetas_ingredientes (receta_id, ingrediente_id)
            VALUES (:receta_id, :ingrediente_id)
        ');
        $stmt->bindValue(':receta_id', $receta_id, PDO::PARAM_INT);
        $ingrediente_id = 0;
        $stmt->bindParam(':ingrediente_id', $ingrediente_id, PDO::PARAM_INT);

        foreach (array_unique($ingredientes) as $valor) {
            $ingrediente_id = (int) $valor;
            $stmt->execute();
        }
    }

    /*
        Método: createReceta()
        Descripción: Inserta una receta y sus ingredientes en UNA ÚNICA TRANSACCIÓN
        Lanza: RuntimeException - Si falla, tras hacer rollBack
    */
    public function createReceta(Receta $receta, array $ingredientes): bool
    {
        try {
            $this->conexion->beginTransaction();

            $stmt = $this->conexion->prepare('
                INSERT INTO recetas (titulo, descripcion, tiempo_minutos, raciones, dificultad, categoria_id)
                VALUES (:titulo, :descripcion, :tiempo_minutos, :raciones, :dificultad, :categoria_id)
            ');
            $stmt->bindValue(':titulo', $receta->titulo, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $receta->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':tiempo_minutos', $receta->tiempo_minutos, PDO::PARAM_INT);
            $stmt->bindValue(':raciones', $receta->raciones, PDO::PARAM_INT);
            $stmt->bindValue(':dificultad', $receta->dificultad, PDO::PARAM_STR);
            $stmt->bindValue(':categoria_id', $receta->categoria_id, PDO::PARAM_INT);
            $stmt->execute();

            $receta_id = (int) $this->conexion->lastInsertId();

            $this->insertarIngredientes($receta_id, $ingredientes);

            $this->conexion->commit();

            return true;

        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al añadir nueva receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: readReceta()
        Descripción: Recupera una receta por su ID como instancia de la clase Receta (FETCH_CLASS) o null si no existe
    */
    public function readReceta(int $id): ?Receta
    {
        try {
            $sql = '
                SELECT id, titulo, descripcion, tiempo_minutos, raciones, dificultad, categoria_id
                FROM recetas
                WHERE id = :id
                LIMIT 1
            ';
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // Fijamos el modo FETCH_CLASS para hidratar directamente el objeto Receta
            $stmt->setFetchMode(PDO::FETCH_CLASS, 'Receta');
            $receta = $stmt->fetch();

            return $receta instanceof Receta ? $receta : null;

        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al leer la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerIngredientesReceta()
        Descripción: Devuelve un array de enteros con los IDs de los ingredientes asociados a una receta
    */
    public function obtenerIngredientesReceta(int $id): array
    {
        try {
            $sql = '
                SELECT ingrediente_id
                FROM recetas_ingredientes
                WHERE receta_id = :receta_id
            ';
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':receta_id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // Devuelve una columna plana convertida a enteros
            return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener los ingredientes de la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: updateReceta()
        Descripción: En una única transacción, actualiza la receta, borra sus ingredientes anteriores
                     y vuelve a insertar los nuevos ingredientes reutilizando insertarIngredientes()
    */
    public function updateReceta(Receta $receta, int $id, array $ingredientes): bool
    {
        try {
            $this->conexion->beginTransaction();

            // Actualizar los datos principales de la receta
            $sql = '
                UPDATE recetas SET
                    titulo = :titulo,
                    descripcion = :descripcion,
                    tiempo_minutos = :tiempo_minutos,
                    raciones = :raciones,
                    dificultad = :dificultad,
                    categoria_id = :categoria_id
                WHERE id = :id
            ';
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':titulo', $receta->titulo, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $receta->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':tiempo_minutos', $receta->tiempo_minutos, PDO::PARAM_INT);
            $stmt->bindValue(':raciones', $receta->raciones, PDO::PARAM_INT);
            $stmt->bindValue(':dificultad', $receta->dificultad, PDO::PARAM_STR);
            $stmt->bindValue(':categoria_id', $receta->categoria_id, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // Eliminar los ingredientes anteriores asociados a la receta
            $sqlDelete = 'DELETE FROM recetas_ingredientes WHERE receta_id = :receta_id';
            $stmtDelete = $this->conexion->prepare($sqlDelete);
            $stmtDelete->bindValue(':receta_id', $id, PDO::PARAM_INT);
            $stmtDelete->execute();

            // Reinsertar los ingredientes seleccionados reutilizando el método privado
            if (!empty($ingredientes)) {
                $this->insertarIngredientes($id, $ingredientes);
            }

            $this->conexion->commit();

            return true;

        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al actualizar la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: showReceta()
        Descripción: Devuelve el detalle completo de una receta (con categoría e ingredientes)
                     como stdClass o null si no existe, reutilizando sqlListado()
    */
    public function showReceta(int $id): ?object
    {
        try {
            $sql = $this->sqlListado() . ' WHERE recetas.id = :id LIMIT 1';
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $stmt->setFetchMode(PDO::FETCH_OBJ);
            $receta = $stmt->fetch();

            return $receta instanceof stdClass ? $receta : null;

        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al mostrar la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: deleteReceta()
        Descripción: En transacción, borra primero las filas de recetas_ingredientes y después la receta.
                     Devuelve true si se eliminó alguna fila de recetas (rowCount() > 0)
    */
    public function deleteReceta(int $id): bool
    {
        try {
            $this->conexion->beginTransaction();

            // Borrar primero las filas asociadas en la tabla intermedia
            $stmtIngredientes = $this->conexion->prepare('
                DELETE FROM recetas_ingredientes
                WHERE receta_id = :receta_id
            ');
            $stmtIngredientes->bindValue(':receta_id', $id, PDO::PARAM_INT);
            $stmtIngredientes->execute();

            // Borrar la receta de la tabla principal
            $stmtReceta = $this->conexion->prepare('
                DELETE FROM recetas
                WHERE id = :id
                LIMIT 1
            ');
            $stmtReceta->bindValue(':id', $id, PDO::PARAM_INT);
            $stmtReceta->execute();

            $eliminada = $stmtReceta->rowCount() > 0;

            $this->conexion->commit();

            return $eliminada;

        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al eliminar la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}