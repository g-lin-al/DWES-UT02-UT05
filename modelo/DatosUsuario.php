<?php
    class DatosUsuario {
        private $datos = [];

        public function __construct() {
            $this->datos = [
                ['usuario' => 'guille', 'contrasenia' => '123', 'rol' => 'admin'],
                ['usuario' => 'medivh', 'contrasenia' => '456', 'rol' => 'user']
            ];
        }
        
        public function __get(string $nombre) : mixed {
            if(property_exists($this, $nombre)) {
                return $this->$nombre;
            } else {
                throw new Exception("Propiedad no existente.");
            }
        }
    }