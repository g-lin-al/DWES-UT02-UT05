<?php
// PARA GENERAR PEDIDO:
// Retornar la carta con un campo adicional de cantidad
// Al modificar la carta y darle a enviar, recorrer cada producto y retornar su pedido (productos y cantidades)
// En el documento de factura, multiplicar los precios por cantidad de cada producto y generar el total










// $archivo_ruta = 'pedidos.csv';

// if (!isset($_GET["ingredientes"]) && !isset($_GET["inputs"])) {
//     echo '<form>
//         <input type="number" placeholder="Cantidad inputs" name="inputs">
//         <button>Enviar</button>
//     </form>';
// } else if (!isset($_GET["ingredientes"]) && isset($_GET["inputs"])) {
//     $inputs = $_GET["inputs"];
//     $body_generado = "<form>";
//     for ($i = 0; $i < $inputs; $i++) {
//         $body_generado .= '<input type="text" name="ingredientes[]" placeholder="ingrediente num '.$i.'">';
//     }
//     $body_generado .= '<button>Enviar</button></form>';
//     echo $body_generado;
// } else if (isset($_GET["ingredientes"]) && !isset($_GET["inputs"])) { // Esto podria ser la factura
//     $ingredientes = $_GET["ingredientes"];
//     $archivo = fopen($archivo_ruta, 'a+');

//     fputcsv($archivo, $ingredientes, ',', '"', '');

//     if ($archivo) {
//         fclose($archivo);
//     }

//     for ($i = 0; $i < count($ingredientes); $i++) {
//         print_r($ingredientes[$i]."<br>");
//     }
// }