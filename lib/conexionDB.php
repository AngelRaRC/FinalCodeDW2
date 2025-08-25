<?php 
    class ConexionDB{
        public $conexion;
        private $host = "127.0.0.1";
        private $usr = "root";
        private $pass = "";
        private $bdatos = "dw2f2_arios";
        private $port = 3306;
        private $error;

        public function conectar() {
            $this->conexion = new mysqli($this->host, $this->usr, $this->pass, $this->bdatos, $this->port);
            if ($this->conexion->connect_error) {
                $this->error = $this->conexion->connect_error;
            }
        }

        public function getError() {
            return $this->error;
        }
    }
?>
