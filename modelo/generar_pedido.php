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

function get_pedido() {
    
}