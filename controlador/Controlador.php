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
            $mensaje_estado = 'No posees el permiso necesario para eso.';
            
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
                                <input type="number" name="'.$cont_lineas.'" placeholder="Cantidad" >';
                    
                    if ($prod[4]) {
                        $alergenos = explode(",", $prod[4]);
                        foreach ($alergenos as $alerg) {
                            if ($alerg != "frutos de cáscara") {
                                $contenido_main .= '<img class="foto_alergeno" src="IMG/ale_'.trim($alerg).'.png" >';
                            } else {
                                $cascara = "ale_frutos_de_cáscara";
                                $contenido_main .= '<img class="foto_alergeno" src="IMG/'.$cascara.'.png" >';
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

    public function realizar_pedido() {
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';
        $contenido_main = "";

        $pedido = $_GET;

        include ('modelo/generar_pedido.php');
        $array_factura = get_pedido($pedido, $_SESSION["user"]);

        include ('vista/Vista.php');
        $vista = new Vista();
        foreach ($array_factura["productos"] as $obj) {
            $imploded = explode(",", $obj);
            $obj_format = $imploded[0]." ".$imploded[1]." ".$imploded[2]."€/u -> ".$imploded[4]." unidades.";

            $contenido_main .= $vista->parrafo($obj_format);
        }
        $contenido_main .= $vista->parrafo("TOTAL: ".$array_factura["total"]."€");

        include ('plantillas/p_factura.php');
    }

    public function gestionar_carta() : void {
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = '';

        include ("modelo/Usuario.php");
        $u = new Usuario();
        if ($nombre_usuario == null || $u->infoUsuario($nombre_usuario)["rol"] != "admin") {
            $errorInfo = '';
            $mensaje_estado = 'No posees el permiso necesario para eso.';
            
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
        $clientes = [];
        $contenido_main = "";

        include('modelo/generar_pedido.php');
        $pedidos = get_pedidos();

        foreach ($pedidos as $p) {
            if ($p != null && !isset($clientes[$p[0]])) {
                $clientes[$p[0]] = [];
                $clientes[$p[0]]["pedidos"] = 1;
                $clientes[$p[0]]["gastado"] = $p[1];
            } else if ($p != null && $clientes[$p[0]]) {
                $clientes[$p[0]]["pedidos"]++;
                $clientes[$p[0]]["gastado"] += $p[1];
            }
        }

        include ("vista/Vista.php");
        $vista = new Vista();
        foreach ($clientes as $us => $datos) {
            $cliente = "";
            $cliente = ucfirst($us).' ha realizado '.$datos["pedidos"].' pedidos ('.$datos["gastado"].'€ en total).';
            $contenido_main .= $vista->parrafo($cliente);
        }
        
        include ('plantillas/p_mejores_clientes.php');
    }

    public function actualizar_carta() {
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = 'Carta actualizada.';

        include ("modelo/Usuario.php");
        $u = new Usuario();
        if ($nombre_usuario == null || $u->infoUsuario($nombre_usuario)["rol"] != "admin") {
            $errorInfo = '';
            $mensaje_estado = 'No posees el permiso necesario para eso.';

            include ('plantillas/p_error.php');
        } else {
            include ("modelo/gestionar_menu.php");
            $contenedor_prods = actualizar_carta();
    
            include('plantillas/p_gestionar_menu.php');
        }
    }

    public function accionNoDefinida() : void {
        $errorInfo = 'Acción no definida';
        $nombre_usuario = $this->nombre_usuario;
        $mensaje_estado = 'No se ha definido ninguna acción';

        include ('plantillas/p_error.php');
    }
        
    public function showMethodError(string $methodName) : void {
        $errorInfo = 'Método no encontrado.';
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
            $errorInfo = 'Introduce usuario y contraseña.';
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
                    $mensaje_estado = 'Usuario o contraseña inválidos.';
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