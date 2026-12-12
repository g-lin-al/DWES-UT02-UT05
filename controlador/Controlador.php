<?php

class Controlador {
    private ?string $nombre_usuario;
    private array $parametros;

    function __construct(?string $usuario_actual, array $parametros=[]) {
        $this->nombre_usuario = $usuario_actual;
        $this->parametros = $parametros;
    }

    public function main() : void {
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';

        include ('plantillas/p_index.php');
    }

    public function gestionar_carta() : void {
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';

        include ("modelo/gestionar_menu.php");

        $contenedor_prods = mostrar_menu();
        include('plantillas/p_gestionar_menu.php');
    }

    public function actualizar_carta() {
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = 'Carta actualizada.';

        include ("modelo/gestionar_menu.php");
        $contenedor_prods = actualizar_carta();

        include('plantillas/p_gestionar_menu.php');
    }

    public function accionNoDefinida() : void {
        $errorInfo = 'Error: acción no definida';
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';

        include ('plantillas/p_error.php');
    }
        
    public function showMethodError(string $methodName) : void {
        $errorInfo = 'Error: Método no encontrado.';
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';

        include ('plantillas/p_error.php');
    }
            
    public function userNotAllowed() : void {
        $errorInfo = 'User not allowed';
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';

        include ('plantillas/p_error.php');
    }

    public function login() : void {
        $nombre_usuario = null;
        $mensaje_estado = '';
        
        if(!isset($this->parametros['user']) || !isset($this->parametros['pass'])) {
            $errorInfo = 'Error: Introduce usuario y contraseña.';
            include ('plantillas/p_error.php');
            
        } else {
            $user = $this->parametros['user'];
            $pass = $this->parametros['pass'];
            
            include_once "modelo/Usuario.php";
            $u = new Usuario();
            $status = $u->validarUsuario($user, $pass);
            
            if($status == true) {
                $_SESSION['user'] = $user;
                $nombre_usuario = $user;
                $mensaje_estado = 'Bienvenid@, '.ucfirst($nombre_usuario);
                } else {
                    $mensaje_estado = 'Error: Usuario o contraseña inválidos.';
                }

            include ('plantillas/p_index.php');
        }
    }
                            
    public function logout() : void {
        include_once "modelo/Usuario.php";
        $u = new Usuario();
        session_destroy();
        unset($_SESSION['user']);
        $nombre_usuario = null;
        $mensaje_estado = "User \"{$this->nombre_usuario}\" disconnected";

        include ('plantillas/p_index.php');
    }

    // public function talleres() : void {
    //     $garageList = [];
    //     $errorInfo = '';
    //     $nombre_usuario = $this->nombre_usuario;
    //     $mensaje_estado = '';

    //     try {
    //         include_once "model/Taller.php";
    //         $t = new Taller();
    //         $garageList = $t->getAll();
    //     } catch (Throwable $e) {
    //         $errorInfo = $e->getMessage();
    //     }
    //     if(!empty($garageList)) {
    //         $garageLisp_as_key_value = [];
    //         foreach($garageList as $g) {
    //             if((isset($g['id']) && isset($g['nombre']))) {
    //                 $garageLisp_as_key_value[$g['id']] = $g['nombre'];
    //             }
    //         }
    //         $garageList = $garageLisp_as_key_value;

    //         include ('plantillas/p_talleres_form.php');
    //     } else {
    //         if(empty($errorInfo)) {
    //             $errorInfo = 'Unknown error';
    //         } 
    //         include ('plantillas/p_error.php');
    //     }
    // }

    // public function infoTaller() : void {
    //     $garageInfo = [];
    //     $errorInfo = '';
    //     $nombre_usuario = $this->nombre_usuario;
    //     $mensaje_estado = '';

    //     if(empty($_GET['id'])) {
    //         $errorInfo = 'Garage id not set';
    //     } else {
    //         $id = $_GET['id'];
    //         try {
    //             include_once "model/Taller.php";
    //             $t = new Taller();
    //             $garageInfo = $t->getOne($id);
    //         } catch (Throwable $e) {
    //             $errorInfo = $e->getMessage();
    //         }
    //     }
    //     if(!empty($garageInfo)) {
    //         include ('plantillas/p_taller_info.php');
    //     } else {
    //         if(empty($errorInfo)) {
    //             $errorInfo = 'Unknown error: no garageInfo data';
    //         }
    //         include ('plantillas/p_error.php');
    //     }
    // }

    } // termina la clase Controlador
        