<?php
$file = fopen("../ficheros/menu.csv", "r");
$matriz = [];
$cont_lineas = 0;

while(!feof($file)) {
    $matriz[$cont_lineas] = fgetcsv($file, 0, "\t", "\"", "\\");
    $cont_lineas++;
}

fclose($file);

// echo '<pre>'.print_r($matriz, true).'</pre>';

$contenedor_prods = "";
$cont_prod = 0;

// RECORDAR DIVS clase Vista
foreach ($matriz as $prod) {
    if ($prod != []) {
        $contenedor_prods .= '    <input type="text" value="'.$prod["0"].'" name="tipo" >
            <input type="text" value="'.$prod["1"].'" name="sabor" >
            <input type="number" value="'.$prod["2"].'" name="precio" >
            <input type="text" value="'.$prod["3"].'" name="img-url" >';
        
        if ($prod[4]) {
            $contenedor_prods .= '
            <input type="text" value="'.$prod["4"].'" name="alergenos" >';
        } else {
            $contenedor_prods .= '
            <input type="text" value ="" name="alergenos" >';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar menú</title>
</head>
<body>
    <form>
        <!-- clase vista tiene metodos de form, RECORDAR -->
        <?= $contenedor_prods ?>
    </form>
</body>
</html>