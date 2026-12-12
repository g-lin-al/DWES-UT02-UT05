<?php
    class DatosUsuario {
        private $datos = [];

        public function __construct() {
            $this->datos = $this->montar_datos();
        }
        
        public function __get(string $nombre) : mixed {
            if(property_exists($this, $nombre)) {
                return $this->$nombre;
            } else {
                throw new Exception("Propiedad no existente.");
            }
        }

        // Función que recoge los datos de usuarios.csv y los monta en un array que poder utilizar en el constructor
        private function montar_datos () {
            $array_datos = array();
            $campos = array();
            $i = 0;
            $archivo = fopen("modelo/ficheros/usuarios.csv", "r");
            if ($archivo) {
                while (($fila = fgetcsv($archivo, 0, ",", "\"", "\n")) != false) {
                    if (empty($campos)) {
                        $campos = $fila;
                        continue;
                    }
                    foreach ($fila as $clave=>$valor) {
                        $array_datos[$i][$campos[$clave]] = $valor;
                    }
                    $i++;
                }
                if (!feof($archivo)) {
                    echo "Error: unexpected fgets() fail\n";
                }
                fclose($archivo);
            }
            return $array_datos;
        }
    }