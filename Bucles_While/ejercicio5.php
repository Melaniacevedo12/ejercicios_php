<?php
// 25. Contar números mayores a 10
$numeros = [5, 12, 20, 7, 15];
$contador = 0;

foreach($numeros as $num){
    if($num > 10){
        $contador++;
    }
}

echo $contador;
?>