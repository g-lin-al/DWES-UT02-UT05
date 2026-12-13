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

    public function generar_pedido() : void {
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';

        include ("modelo/Usuario.php");
        $u = new Usuario();

        if ($nombre_usuario == null) {
            $errorInfo = '';
            $mensaje_estado = 'ERROR: no posees el permiso necesario para eso.';
            
            include ('plantillas/p_error.php');
        } else {
            include ("modelo/generar_pedido.php");
            $prods = get_productos();

            $cont_lineas = 0;
            $contenido_main = "<div class='contenedor_pedidos'>";
            foreach ($prods as $prod) {
                if ($prod != []) {
                    $contenido_main .= '
                            <div class="gen_pedido">
                    ';
                    $contenido_main .= '            <img class="foto_menu" src="IMG/'.$prod["3"].'" >
                                <p>'.$prod["0"].': '.$prod["1"].' -> '.$prod["2"].'€</p>
                                <input type="number" name="pr'.$cont_lineas.'" placeholder="Cantidad" >';
                    
                    if ($prod[4]) {
                        $alergenos = explode(",", $prod[4]);
                        foreach ($alergenos as $alerg) {
                            switch ($alerg) { // Mejorable, recoger el nombre del alérgeno e introducirlo en la IMG, con un else para frutos de cáscara
                                case "altramuces":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/altramuces.png" >';
                                    break;
                                case "apio":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_apio.png" >';
                                    break;
                                case "cacahuetes":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_cacahuetes.png" >';
                                    break;
                                case "crustáceos":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_crustáceos.png" >';
                                    break;
                                case "frutos de cáscara":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_frutos_de_cáscara.png" >';
                                    break;
                                case "gluten":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_gluten.png" >';
                                    break;
                                case "huevos":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_huevos.png" >';
                                    break;
                                case "lácteos":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_lácteos.png" >';
                                    break;
                                case "moluscos":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_moluscos.png" >';
                                    break;
                                case "mostaza":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_mostaza.png" >';
                                    break;
                                case "pescado":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_pescado.png" >';
                                    break;
                                case "sésamo":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_sésamo.png" >';
                                    break;
                                case "soja":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_soja.png" >';
                                    break;
                                case "sulfitos":
                                    $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_sulfitos.png" >';
                                    break;
                            }
                        }
                    }
                    $contenido_main .= '
                            </div>
                    ';
                    $cont_lineas++;
                }
            }
            $contenido_main .= "</div>";

            include ('plantillas/p_generar_pedido.php');
        }
    }

    public function realizar_pedido() { // POR IMPLEMENTAR
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';

        $contenido_main = print_r($_GET);

        include ('plantillas/p_factura.php');
    }

    public function gestionar_carta() : void {
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';

        include ("modelo/Usuario.php");
        $u = new Usuario();
        if ($nombre_usuario == null || $u->infoUsuario($nombre_usuario)["rol"] != "admin") {
            $errorInfo = '';
            $mensaje_estado = 'ERROR: no posees el permiso necesario para eso.';
            
            include ('plantillas/p_error.php');
        } else {
            include ("modelo/gestionar_menu.php");
            $contenedor_prods = mostrar_menu();
    
            include('plantillas/p_gestionar_menu.php');
        }
    }

    public function mejores_clientes() {
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';

        include ('plantillas/p_mejores_clientes.php');
    }

    public function actualizar_carta() {
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = 'Carta actualizada.';
        include ("modelo/Usuario.php");
        $u = new Usuario();
        if ($nombre_usuario == null || $u->infoUsuario($nombre_usuario)["rol"] != "admin") {
            $errorInfo = '';
            $mensaje_estado = 'ERROR: no posees el permiso necesario para eso.';

            include ('plantillas/p_error.php');
        } else {
            include ("modelo/gestionar_menu.php");
            $contenedor_prods = actualizar_carta();
    
            include('plantillas/p_gestionar_menu.php');
        }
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
        $mensaje_estado = "Usuario \"{$this->nombre_usuario}\" desconectado.";

        include ('plantillas/p_index.php');
    }

    public function perfil() : void {
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';
        $perfil = "";

        if ($nombre_usuario) {
            include_once "modelo/Usuario.php";
            $u = new Usuario();
            $array_datos = $u->infoUsuario($nombre_usuario);

            foreach ($array_datos as $k=>$v) {
                if ($k != "rol"){
                    $perfil .= ucfirst($k).': <input value="'.$v.'" name="'.$k.'" placeholder="Introduce '.$k.'"><br>';
                } else {
                    $perfil .= ucfirst($k).': <input value="'.$v.'" name="'.$k.'" readonly disabled><br>';
                }
            }
        } else {
            $perfil = "Inicia sesión para visualizar el perfil.";
        }

        include 'plantillas/p_perfil.php';
    }
} // termina la clase Controlador