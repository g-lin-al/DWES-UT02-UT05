<?php
    class DatosUsuario {
        private $data = [];

        public function __construct() {
            $this->data = [
                ['usuario' => 'guille', 'contrasenia' => '123', 'rol' => 'admin'],
                ['usuario' => 'medivh', 'contrasenia' => '456', 'rol' => 'user']
            ];
        }
        
        public function __get(string $propiedad) : mixed {
            if(property_exists($this, $propiedad)) {
                return $this->$propiedad;
            } else {
                throw new Exception("Propiedad no existente.");
            }
        }
    }