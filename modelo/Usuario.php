<?php

class Usuario {
    private array $datos;

    public function __construct() {
        include_once "modelo/DatosUsuario.php";
        $user = new DatosUsuario();
        $this->datos = $user->datos;
    }

    public function validarUsuario(string $user, string $pass) : bool { // login
        
        $validacion = false;
        foreach($this->datos as $d) {
            if(($d['usuario'] == $user) && ($d['contrasenia'] == $pass)) {
                $validacion = true;
                break;
            }
        }
        return $validacion;
    }

    public function infoUsuario(string $user) : array { // acciones
        $datos_usuario = [];
        foreach($this->datos as $d) {
            if(($d['user'] == $user)) {
                $datos_usuario = $d;
                break;
            }
        }
        return $datos_usuario;
    }
}