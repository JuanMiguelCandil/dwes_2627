<?php

declare(strict_types=1);

class Conexion
{
    // Constantes de conexión cargadas desde config/configDB.php
    private const HOST = DB_HOST;
    private const USUARIO = DB_USER;
    private const PASSWORD = DB_PASS;
    private const BASE_DATOS = DB_NAME;
    private const PUERTO = DB_PORT;
    private const CHARSET = DB_CHARSET;

    private ?PDO $conexion = null;

    // Opciones recomendadas de PDO para excepciones, fetch asociativo y sentencias preparadas reales
    private array $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    /**
     * Abre la conexión PDO con MySQL.
     */
    public function __construct()
    {
        $dsn = 'mysql:host=' . self::HOST
            . ';dbname=' . self::BASE_DATOS
            . ';charset=' . self::CHARSET
            . ';port=' . self::PUERTO;

        try {
            $this->conexion = new PDO(
                $dsn,
                self::USUARIO,
                self::PASSWORD,
                $this->opciones
            );
        } catch (PDOException $e) {
            // Se conserva la excepción original como causa ($e)
            throw new RuntimeException(
                'No se pudo conectar con la base de datos.',
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Devuelve el objeto PDO activo.
     */
    public function getConexion(): PDO
    {
        if ($this->conexion === null) {
            throw new LogicException('La conexión con la base de datos está cerrada.');
        }

        return $this->conexion;
    }

    /**
     * Cierra explícitamente la conexión PDO.
     */
    public function cerrarConexion(): void
    {
        $this->conexion = null;
    }
}