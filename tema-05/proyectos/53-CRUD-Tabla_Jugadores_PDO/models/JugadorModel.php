<?php
    /*
        Modelo: JugadorModel
        CRUD completo con PDO para la tabla jugadores y sus relaciones
    */

    class JugadorModel extends Conexion {

        /*
            Método: get_all()
            Obtiene todos los jugadores con su equipo y las posiciones que puede jugar
        */
        public function get_all() {
            try {
                $sql = "
                    SELECT 
                        j.id,
                        j.nombre,
                        j.pais,
                        j.fecha_nacimiento,
                        j.valoracion,
                        j.internacional,
                        j.dorsal,
                        j.altura_cm,
                        j.pie_habil,
                        j.valor_mercado_millones,
                        e.nombre AS equipo,
                        GROUP_CONCAT(
                            CONCAT(p.nombre, IF(jp.es_principal, ' (P)', ''))
                            ORDER BY jp.es_principal DESC, p.nombre
                            SEPARATOR ', '
                        ) AS posiciones
                    FROM jugadores j
                    INNER JOIN equipos e ON j.equipo_id = e.id
                    LEFT JOIN jugadores_posiciones jp ON j.id = jp.jugador_id
                    LEFT JOIN posiciones p ON jp.posicion_id = p.id
                    GROUP BY j.id, j.nombre, j.pais, j.fecha_nacimiento, j.valoracion,
                             j.internacional, j.dorsal, j.altura_cm, j.pie_habil,
                             j.valor_mercado_millones, e.nombre
                    ORDER BY j.id ASC
                ";

                $pdostmt = $this->pdo->prepare($sql);
                $pdostmt->setFetchMode(PDO::FETCH_OBJ);
                $pdostmt->execute();

                return $pdostmt;
            } catch (PDOException $e) {
                $this->handleError($e);
            }
        }

        /*
            Método: get_equipos()
            Devuelve todos los equipos para los desplegables
        */
        public function get_equipos() {
            try {
                $sql = "SELECT id, nombre FROM equipos ORDER BY nombre ASC";
                $pdostmt = $this->pdo->prepare($sql);
                $pdostmt->setFetchMode(PDO::FETCH_OBJ);
                $pdostmt->execute();
                return $pdostmt;
            } catch (PDOException $e) {
                $this->handleError($e);
            }
        }

        /*
            Método: get_posiciones()
            Devuelve todas las posiciones disponibles
        */
        public function get_posiciones() {
            try {
                $sql = "SELECT id, nombre FROM posiciones ORDER BY nombre ASC";
                $pdostmt = $this->pdo->prepare($sql);
                $pdostmt->setFetchMode(PDO::FETCH_OBJ);
                $pdostmt->execute();
                return $pdostmt;
            } catch (PDOException $e) {
                $this->handleError($e);
            }
        }

        /*
            Método: get_posiciones_by_jugador($jugador_id)
            Devuelve los IDs de las posiciones asociadas a un jugador
        */
        public function get_posiciones_by_jugador($jugador_id) {
            try {
                $sql = "SELECT posicion_id, es_principal FROM jugadores_posiciones WHERE jugador_id = :jugador_id";
                $pdostmt = $this->pdo->prepare($sql);
                $pdostmt->bindParam(':jugador_id', $jugador_id, PDO::PARAM_INT);
                $pdostmt->setFetchMode(PDO::FETCH_OBJ);
                $pdostmt->execute();
                return $pdostmt->fetchAll();
            } catch (PDOException $e) {
                $this->handleError($e);
            }
        }

        /*
            Método: read($id)
            Obtiene un jugador concreto por su ID
        */
        public function read($id) {
            try {
                $sql = "
                    SELECT 
                        j.*,
                        e.nombre AS equipo,
                        GROUP_CONCAT(
                            CONCAT(p.nombre, IF(jp.es_principal, ' (principal)', ''))
                            ORDER BY jp.es_principal DESC, p.nombre
                            SEPARATOR ', '
                        ) AS posiciones
                    FROM jugadores j
                    INNER JOIN equipos e ON j.equipo_id = e.id
                    LEFT JOIN jugadores_posiciones jp ON j.id = jp.jugador_id
                    LEFT JOIN posiciones p ON jp.posicion_id = p.id
                    WHERE j.id = :id
                    GROUP BY j.id
                    LIMIT 1
                ";

                $pdostmt = $this->pdo->prepare($sql);
                $pdostmt->bindParam(':id', $id, PDO::PARAM_INT);
                $pdostmt->setFetchMode(PDO::FETCH_OBJ);
                $pdostmt->execute();

                return $pdostmt->fetch();
            } catch (PDOException $e) {
                $this->handleError($e);
            }
        }

        /*
            Método: create(Jugador $jugador)
            Inserta un nuevo jugador y sus posiciones en una transacción
        */
        public function create(Jugador $jugador) {
            try {
                $this->pdo->beginTransaction();

                $sql = "
                    INSERT INTO jugadores (
                        nombre, pais, fecha_nacimiento, valoracion, internacional,
                        dorsal, altura_cm, pie_habil, valor_mercado_millones, equipo_id
                    ) VALUES (
                        :nombre, :pais, :fecha_nacimiento, :valoracion, :internacional,
                        :dorsal, :altura_cm, :pie_habil, :valor_mercado_millones, :equipo_id
                    )
                ";

                $pdostmt = $this->pdo->prepare($sql);
                $pdostmt->bindValue(':nombre', $jugador->nombre, PDO::PARAM_STR);
                $pdostmt->bindValue(':pais', $jugador->pais, PDO::PARAM_STR);
                $pdostmt->bindValue(':fecha_nacimiento', $jugador->fecha_nacimiento, PDO::PARAM_STR);
                $pdostmt->bindValue(':valoracion', $jugador->valoracion);
                $pdostmt->bindValue(':internacional', $jugador->internacional, PDO::PARAM_INT);
                $pdostmt->bindValue(':dorsal', $jugador->dorsal !== '' ? $jugador->dorsal : null, $jugador->dorsal !== '' ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $pdostmt->bindValue(':altura_cm', $jugador->altura_cm !== '' ? $jugador->altura_cm : null, $jugador->altura_cm !== '' ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $pdostmt->bindValue(':pie_habil', $jugador->pie_habil, PDO::PARAM_STR);
                $pdostmt->bindValue(':valor_mercado_millones', $jugador->valor_mercado_millones);
                $pdostmt->bindValue(':equipo_id', $jugador->equipo_id, PDO::PARAM_INT);
                $pdostmt->execute();

                $jugador_id = $this->pdo->lastInsertId();

                // Insertar posiciones si se seleccionaron
                if (!empty($jugador->posiciones_id)) {
                    $sql_pos = "
                        INSERT INTO jugadores_posiciones (jugador_id, posicion_id, es_principal)
                        VALUES (:jugador_id, :posicion_id, :es_principal)
                    ";
                    $stmt_pos = $this->pdo->prepare($sql_pos);

                    foreach ($jugador->posiciones_id as $pos_id) {
                        $es_principal = ($jugador->posicion_principal == $pos_id) ? 1 : 0;
                        $stmt_pos->bindValue(':jugador_id', $jugador_id, PDO::PARAM_INT);
                        $stmt_pos->bindValue(':posicion_id', $pos_id, PDO::PARAM_INT);
                        $stmt_pos->bindValue(':es_principal', $es_principal, PDO::PARAM_INT);
                        $stmt_pos->execute();
                    }
                }

                $this->pdo->commit();
            } catch (PDOException $e) {
                $this->pdo->rollBack();
                $this->handleError($e);
            }
        }

        /*
            Método: update(Jugador $jugador, $id)
            Actualiza los datos de un jugador y sus posiciones
        */
        public function update(Jugador $jugador, $id) {
            try {
                $this->pdo->beginTransaction();

                $sql = "
                    UPDATE jugadores SET
                        nombre = :nombre,
                        pais = :pais,
                        fecha_nacimiento = :fecha_nacimiento,
                        valoracion = :valoracion,
                        internacional = :internacional,
                        dorsal = :dorsal,
                        altura_cm = :altura_cm,
                        pie_habil = :pie_habil,
                        valor_mercado_millones = :valor_mercado_millones,
                        equipo_id = :equipo_id
                    WHERE id = :id
                    LIMIT 1
                ";

                $pdostmt = $this->pdo->prepare($sql);
                $pdostmt->bindValue(':nombre', $jugador->nombre, PDO::PARAM_STR);
                $pdostmt->bindValue(':pais', $jugador->pais, PDO::PARAM_STR);
                $pdostmt->bindValue(':fecha_nacimiento', $jugador->fecha_nacimiento, PDO::PARAM_STR);
                $pdostmt->bindValue(':valoracion', $jugador->valoracion);
                $pdostmt->bindValue(':internacional', $jugador->internacional, PDO::PARAM_INT);
                $pdostmt->bindValue(':dorsal', $jugador->dorsal !== '' ? $jugador->dorsal : null, $jugador->dorsal !== '' ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $pdostmt->bindValue(':altura_cm', $jugador->altura_cm !== '' ? $jugador->altura_cm : null, $jugador->altura_cm !== '' ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $pdostmt->bindValue(':pie_habil', $jugador->pie_habil, PDO::PARAM_STR);
                $pdostmt->bindValue(':valor_mercado_millones', $jugador->valor_mercado_millones);
                $pdostmt->bindValue(':equipo_id', $jugador->equipo_id, PDO::PARAM_INT);
                $pdostmt->bindValue(':id', $id, PDO::PARAM_INT);
                $pdostmt->execute();

                // Reemplazar posiciones
                $stmt_del = $this->pdo->prepare("DELETE FROM jugadores_posiciones WHERE jugador_id = :jugador_id");
                $stmt_del->bindValue(':jugador_id', $id, PDO::PARAM_INT);
                $stmt_del->execute();

                if (!empty($jugador->posiciones_id)) {
                    $sql_pos = "
                        INSERT INTO jugadores_posiciones (jugador_id, posicion_id, es_principal)
                        VALUES (:jugador_id, :posicion_id, :es_principal)
                    ";
                    $stmt_pos = $this->pdo->prepare($sql_pos);

                    foreach ($jugador->posiciones_id as $pos_id) {
                        $es_principal = ($jugador->posicion_principal == $pos_id) ? 1 : 0;
                        $stmt_pos->bindValue(':jugador_id', $id, PDO::PARAM_INT);
                        $stmt_pos->bindValue(':posicion_id', $pos_id, PDO::PARAM_INT);
                        $stmt_pos->bindValue(':es_principal', $es_principal, PDO::PARAM_INT);
                        $stmt_pos->execute();
                    }
                }

                $this->pdo->commit();
            } catch (PDOException $e) {
                $this->pdo->rollBack();
                $this->handleError($e);
            }
        }

        /*
            Método: delete($id)
            Elimina un jugador (ON DELETE CASCADE borra sus posiciones)
        */
        public function delete($id) {
            try {
                $sql = "DELETE FROM jugadores WHERE id = :id LIMIT 1";
                $pdostmt = $this->pdo->prepare($sql);
                $pdostmt->bindParam(':id', $id, PDO::PARAM_INT);
                $pdostmt->execute();
            } catch (PDOException $e) {
                $this->handleError($e);
            }
        }

        /*
            Método: order($criterio)
            Ordena el listado por cualquiera de las columnas permitidas
        */
        public function order($criterio) {
            try {
                $columnas_validas = [
                    1 => 'j.id',
                    2 => 'j.nombre',
                    3 => 'e.nombre',
                    4 => 'j.pais',
                    5 => 'j.fecha_nacimiento',
                    6 => 'j.valoracion',
                    7 => 'j.internacional',
                    8 => 'j.dorsal',
                    9 => 'j.altura_cm',
                    10 => 'j.pie_habil',
                    11 => 'j.valor_mercado_millones',
                    12 => 'posiciones'
                ];

                $columna = $columnas_validas[$criterio] ?? 'j.id';

                $sql = "
                    SELECT 
                        j.id,
                        j.nombre,
                        j.pais,
                        j.fecha_nacimiento,
                        j.valoracion,
                        j.internacional,
                        j.dorsal,
                        j.altura_cm,
                        j.pie_habil,
                        j.valor_mercado_millones,
                        e.nombre AS equipo,
                        GROUP_CONCAT(
                            CONCAT(p.nombre, IF(jp.es_principal, ' (P)', ''))
                            ORDER BY jp.es_principal DESC, p.nombre
                            SEPARATOR ', '
                        ) AS posiciones
                    FROM jugadores j
                    INNER JOIN equipos e ON j.equipo_id = e.id
                    LEFT JOIN jugadores_posiciones jp ON j.id = jp.jugador_id
                    LEFT JOIN posiciones p ON jp.posicion_id = p.id
                    GROUP BY j.id, j.nombre, j.pais, j.fecha_nacimiento, j.valoracion,
                             j.internacional, j.dorsal, j.altura_cm, j.pie_habil,
                             j.valor_mercado_millones, e.nombre
                    ORDER BY $columna ASC
                ";

                $pdostmt = $this->pdo->prepare($sql);
                $pdostmt->setFetchMode(PDO::FETCH_OBJ);
                $pdostmt->execute();

                return $pdostmt;
            } catch (PDOException $e) {
                $this->handleError($e);
            }
        }

        /*
            Método: filter($expresion)
            Filtra jugadores que coincidan con una expresión de búsqueda
        */
        public function filter($expresion) {
            try {
                $expresion_like = '%' . $expresion . '%';

                $sql = "
                    SELECT 
                        j.id,
                        j.nombre,
                        j.pais,
                        j.fecha_nacimiento,
                        j.valoracion,
                        j.internacional,
                        j.dorsal,
                        j.altura_cm,
                        j.pie_habil,
                        j.valor_mercado_millones,
                        e.nombre AS equipo,
                        GROUP_CONCAT(
                            CONCAT(p.nombre, IF(jp.es_principal, ' (P)', ''))
                            ORDER BY jp.es_principal DESC, p.nombre
                            SEPARATOR ', '
                        ) AS posiciones
                    FROM jugadores j
                    INNER JOIN equipos e ON j.equipo_id = e.id
                    LEFT JOIN jugadores_posiciones jp ON j.id = jp.jugador_id
                    LEFT JOIN posiciones p ON jp.posicion_id = p.id
                    GROUP BY j.id, j.nombre, j.pais, j.fecha_nacimiento, j.valoracion,
                             j.internacional, j.dorsal, j.altura_cm, j.pie_habil,
                             j.valor_mercado_millones, e.nombre
                    HAVING
                        CONCAT_WS(' ', j.id, j.nombre, j.pais, j.fecha_nacimiento, j.valoracion,
                                  j.dorsal, j.altura_cm, j.pie_habil, j.valor_mercado_millones, e.nombre, posiciones)
                        LIKE :expresion
                    ORDER BY j.id ASC
                ";

                $pdostmt = $this->pdo->prepare($sql);
                $pdostmt->bindParam(':expresion', $expresion_like, PDO::PARAM_STR);
                $pdostmt->setFetchMode(PDO::FETCH_OBJ);
                $pdostmt->execute();

                return $pdostmt;
            } catch (PDOException $e) {
                $this->handleError($e);
            }
        }

        /*
            Manejo de errores PDO
        */
        private function handleError(PDOException $e) {
            $error = $e->getMessage();
            include('views/error.view.php');
            exit();
        }
    }
?>