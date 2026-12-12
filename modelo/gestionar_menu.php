<?php
function mostrar_menu() : string{
    $file = fopen("modelo/ficheros/menu.csv", "r");
    $matriz = [];
    $cont_lineas = 0;
    
    while(!feof($file)) {
        $matriz[$cont_lineas] = fgetcsv($file, 0, "\t", "\"", "\\");
        $cont_lineas++;
    }
    
    fclose($file);
    
    $contenedor_prods = "";
    $contador_prods = 0;
    
    foreach ($matriz as $prod) {
        if ($prod != []) {
            $contenedor_prods .= '
                    <div>
            ';
            $contenedor_prods .= '            <input type="text" value="'.$prod["0"].'" name="'.$contador_prods.'[\'tipo\']" >
                        <input type="text" value="'.$prod["1"].'" name="'.$contador_prods.'[\'sabor\']" >
                        <input type="number" value="'.$prod["2"].'" name="'.$contador_prods.'[\'precio\']" >
                        <input type="text" value="'.$prod["3"].'" name="'.$contador_prods.'[\'img-url\']" >';
            
            if ($prod[4]) {
                $contenedor_prods .= '
                        <input type="text" value="'.$prod["4"].'" name="'.$contador_prods.'[\'alergenos\']" >';
            } else {
                $contenedor_prods .= '
                        <input type="text" value ="" name="'.$contador_prods.'[\'alergenos\']" >';
            }
            $contenedor_prods .= '
                    </div>
            ';
            $contador_prods++;
        }
    }

    return $contenedor_prods;
}

function actualizar_carta() : string {
    $nuevos_datos = $_GET;
    array_shift($nuevos_datos);
    $archivo = fopen("modelo/ficheros/menu.csv", "w+");

    foreach ($nuevos_datos as $prod=>$datos) {
        $fila = [];
        foreach($datos as $k=>$v) {
            array_push($fila, $v);
            }
        fputcsv($archivo, $fila, "\t", "\"", "\\");
    }

    return "Vuelva a la gestión de carta para comprobar los cambios";
}