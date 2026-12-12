<?php
    include_once ('vista/Vista.php');
    $view = new Vista();
    $title = "Error: página no encontrada";
    $contenido_main = "ERROR: esta página no existe.";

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
<?= $view->parrafo($contenido_main) ?>
<?= $view->checkShowStatusDiv($mensaje_estado) ?>
<?= $view->mainFin() ?>
<?= $view->footer() ?>
<?= $view->bodyFin() ?>
<?= $view->htmlFin() ?>