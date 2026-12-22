<?php
    /*
        Clase Jugador
    */

    class Jugador {
        public $id;
        public $nombre;
        public $pais;
        public $fecha_nacimiento;
        public $valoracion;
        public $internacional;
        public $dorsal;
        public $altura_cm;
        public $pie_habil;
        public $valor_mercado_millones;
        public $equipo_id;
        public $posiciones_id; // array de ids de posiciones (para M:N)
        public $posicion_principal; // id de la posición principal

        public function __construct(
            $id = null,
            $nombre = null,
            $pais = null,
            $fecha_nacimiento = null,
            $valoracion = null,
            $internacional = 0,
            $dorsal = null,
            $altura_cm = null,
            $pie_habil = 'derecho',
            $valor_mercado_millones = 0.00,
            $equipo_id = null,
            $posiciones_id = [],
            $posicion_principal = null
        ) {
            $this->id = $id;
            $this->nombre = $nombre;
            $this->pais = $pais;
            $this->fecha_nacimiento = $fecha_nacimiento;
            $this->valoracion = $valoracion;
            $this->internacional = $internacional;
            $this->dorsal = $dorsal;
            $this->altura_cm = $altura_cm;
            $this->pie_habil = $pie_habil;
            $this->valor_mercado_millones = $valor_mercado_millones;
            $this->equipo_id = $equipo_id;
            $this->posiciones_id = $posiciones_id;
            $this->posicion_principal = $posicion_principal;
        }
    }
?>