<?php
    include_once ('vista/Vista.php');
    $view = new Vista();
    $title = "Gestión de carta";

    $boton_actualizar = "Actualizar";
    $accion_actualizar = "actualizar_carta";

    $boton_volver = "Volver a Gestión de carta";
    $accion_volver = "gestionar_carta";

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

<?= $view->checkShowStatusDiv($mensaje_estado) ?>

<?= $view->formIni() ?>
<?php
if ($_GET["action"] == "gestionar_carta") {
    echo $view->actionButton($boton_actualizar, $accion_actualizar);
} else if ($_GET["action"] == "actualizar_carta") {
    echo $view->actionButton($boton_volver, $accion_volver);
}
?>
<?= $contenedor_prods ?>
<?= $view->formFin() ?>

<?= $view->mainFin() ?>
<?= $view->footer() ?>
<?= $view->bodyFin() ?>
<?= $view->htmlFin() ?>