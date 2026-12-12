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
    
    // ??????????? Usar el name con solo el numero, y al recoger el GET para actualizar ir usandolo para cada linea del csv al escribir ??????????????????????????????????? 
    foreach ($matriz as $prod) {
        if ($prod != []) {
            $contenedor_prods .= '
                    <div>
            ';
            $contenedor_prods .= '            <input type="text" value="'.$prod["0"].'" name="tipo'.$contador_prods.'[]" >
                        <input type="text" value="'.$prod["1"].'" name="sabor'.$contador_prods.'[]" >
                        <input type="number" value="'.$prod["2"].'" name="precio'.$contador_prods.'[]" >
                        <input type="text" value="'.$prod["3"].'" name="img-url'.$contador_prods.'[]" >';
            
            if ($prod[4]) {
                $contenedor_prods .= '
                        <input type="text" value="'.$prod["4"].'" name="alergenos'.$contador_prods.'[]" >';
            } else {
                $contenedor_prods .= '
                        <input type="text" value ="" name="alergenos'.$contador_prods.'[]" >';
            }
            $contenedor_prods .= '
                    </div>
            ';
            $contador_prods++;
        }
    }

    return $contenedor_prods;
}

function actualizar_carta(array $datos) : string {
    $array_productos = [];

    
    return "Por implementar";
}