<?php
    include_once ('vista/Vista.php');
    $view = new Vista();
    $title = "Gestionar menú";

    $boton_actualizar = "Actualizar";
    $accion_actualizar= "actualizar_carta";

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
<?= $view->actionHref('Gestionar pedido', 'gestionar_pedido') ?>
<?= $view->actionHref('Gestión de carta', 'gestionar_carta') ?>
<?= $view->actionHref('Mejores clientes', 'mejores_clientes') ?>
<?= $view->navFin() ?>
<?= $view->mainIni() ?>

<?= $view->checkShowStatusDiv($mensaje_estado) ?>

<?= $view->formIni() ?>
<?= $view->actionButton($boton_actualizar, $accion_actualizar) ?>
<?= $contenedor_prods ?>
<?= $view->formFin() ?>

<?= $view->mainFin() ?>
<?= $view->footer() ?>
<?= $view->bodyFin() ?>
<?= $view->htmlFin() ?>