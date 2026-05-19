<?php
// 9. Promedio de 3 notas
$n1 = 4.0;
$n2 = 3.5;
$n3 = 2.8;

$promedio = ($n1 + $n2 + $n3) / 3;

echo $promedio . "<br>";

if($promedio >= 3.0){
    echo "Aprueba";
}else{
    echo "Reprueba";
}
?>