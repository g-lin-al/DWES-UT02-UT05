<?php
    include_once ('vista/Vista.php');
    $view = new Vista();
    $title = "Generar pedido";
    $boton_pedir = "Realizar pedido";
    $accion_pedir = "realizar_pedido";

    $contenido_main = $contenido_main;

    if(!is_null($mensaje_estado) && !is_string($mensaje_estado)) {
        $mensaje_estado = null;
    }
    if(!is_null($nombre_usuario) && !is_string($nombre_usuario)) {
        $nombre_usuario = null;
    }
?>

<!DOCTYPE html>
<?= $view->htmlIni('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyIni() ?>
<?= $view->header($title, $nombre_usuario) ?>

<?= $view->navIni() ?>
<?= $view->actionHref('Inicio', 'main') ?>
<?= $view->actionHref('Perfil', 'perfil') ?>
<?= $view->actionHref('Generar pedido', 'generar_pedido') ?>
<?= $view->actionHref('Gestión de carta', 'gestionar_carta') ?>
<?= $view->actionHref('Mejores clientes', 'mejores_clientes') ?>
<?= $view->navFin() ?>

<?= $view->mainIni() ?>
<?= $view->formIni() ?>
<?= $view->actionButton($boton_pedir, $accion_pedir); ?>
<?= $view->divIni($contenido_main) ?>
<?= $view->divFin() ?>
<?= $view->formFin() ?>
<?= $view->checkShowStatusDiv($mensaje_estado) ?>
<?= $view->mainFin() ?>

<?= $view->footer() ?>
<?= $view->bodyFin() ?>
<?= $view->htmlFin() ?>