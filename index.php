<?php
session_start();

include "controlador/Controlador.php";

//$action = $_GET['action'] ?? 'main';
if (!isset($_GET['action'])) {
	$action = "main";
} else if (empty($_GET['action']) || !method_exists('Controlador', $_GET['action'])) {
	$action = "accionNoDefinida";
} else {
	$action = $_GET['action'];
}
//get/post data
$params = $_GET;
unset($params['action']);

if (isset($_SESSION["user"])){
	$usuario_actual = $_SESSION["user"];
} else {
	$usuario_actual = null;
}

$controlador = new Controlador($usuario_actual, $params);
if(method_exists($controlador, $action)) {

    $reflection = new ReflectionMethod($controlador, $action);
    if (!$reflection->isPublic()) {
	    $controlador->showMethodError($action);
    } else {
		if($action == 'login') {
	    	$controlador->login();
		} else if($action == 'logout') {
	    	$controlador->logout();
		} else {
	    	$controlador->$action();
        }
    }
}
?>