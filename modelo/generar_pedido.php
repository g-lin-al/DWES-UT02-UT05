<?php
function get_productos() {
    $array_prods = [];
    $file = fopen("modelo/ficheros/menu.csv", "r");
    $cont_lineas = 0;

    while(!feof($file)) {
        $array_prods[$cont_lineas] = fgetcsv($file, 0, "\t", "\"", "\\");
        $cont_lineas++;
    }

    fclose($file);
    return $array_prods;
}

function get_pedido(array $pedido, string $usuario) : array{
    array_shift($pedido);

    $array_prods = get_productos();
    $pedido_total = [];
    $pedido_total["productos"] = [];
    $pedido_total["total"] = 0;
    $precio_total = 0;

    foreach ($pedido as $obj=>$cant) {
        if ($cant != null) {
            $producto = implode(",", $array_prods[$obj]).$cant;
            array_push($pedido_total["productos"], $producto);

            $precio_total += (intval($cant) * $array_prods[$obj][2]);
            }
            $pedido_total["total"] = $precio_total;
    }


    $pedido_archivo = [];
    array_push($pedido_archivo, $usuario, floatval($precio_total));
    $archivo = fopen("modelo/ficheros/pedidos.csv", "a");
    fputcsv($archivo, $pedido_archivo, "\t", "\"", "\\");
    fclose($archivo);

    return $pedido_total;
}

function get_pedidos() {
    $array_pedidos = [];
    $file = fopen("modelo/ficheros/pedidos.csv", "r");
    $cont_lineas = 0;

    while(!feof($file)) {
        $array_pedidos[$cont_lineas] = fgetcsv($file, 0, "\t", "\"", "\\");
        $cont_lineas++;
    }

    fclose($file);
    return $array_pedidos;
}