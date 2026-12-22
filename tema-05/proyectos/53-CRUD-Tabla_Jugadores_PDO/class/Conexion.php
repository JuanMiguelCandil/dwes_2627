<?php
    /*
        Clase Conexion con PDO
    */

    class Conexion {

        protected $pdo;

        public function __construct() {
            try {
                $dsn = "mysql:host=" . SERVER . ";dbname=" . BD . ";charset=" . CHARSET;

                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_PERSISTENT => false,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . CHARSET . " COLLATE " . COLLATE
                ];

                $this->pdo = new PDO($dsn, USER, PASS,$options);
            } catch (PDOException $e) {
                include('views/partials/error.partial.php');
                exit();
            }
        }

        public function getPdo() {
            return $this->pdo;
        }
    }
?>