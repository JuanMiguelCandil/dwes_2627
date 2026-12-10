<?php

declare(strict_types=1);

class Conexion
{
    // Datos de conexión
    private const HOST = DB_HOST;
    private const USUARIO = DB_USER;
    private const PASSWORD = DB_PASS;
    private const BASE_DATOS = DB_NAME;
    private const PUERTO = DB_PORT;
    private const CHARSET = DB_CHARSET;

    // Objeto de conexión
    private ?PDO $conexion = null;

    private string $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::BASE_DATOS . ';port=' . self::PUERTO . ';charset=' . self::CHARSET;

    private array $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    /**
     * Constructor: establece la conexión con la base de datos.
     */
    public function __construct()
    {
        try {
            // Establecer conexión
            $this->conexion = new PDO(
                $this->dsn,
                self::USUARIO,
                self::PASSWORD,
                $this->opciones
            );
        } catch (PDOException $e) {
            // Capturar errores de conexión
            throw new Exception(
                'Error al conectar con la base de datos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Devuelve el objeto de conexión PDO.
     */
    public function getConexion(): PDO
    {
        if ($this->conexion === null) {
            throw new LogicException('La conexión con la base de datos está cerrada.');
        }

        return $this->conexion;
    }

    /**
     * Cierra la conexión con la base de datos.
     */
    public function cerrarConexion(): void
    {
        $this->conexion = null;
    }
}