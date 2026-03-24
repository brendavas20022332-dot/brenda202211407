<?php

$a = $_POST['n1'];
$b = $_POST['n2'];

while($b != 0){

$temp = $b;
$b = $a % $b;
$a = $temp;

}

echo "El MCD es: ".$a;

?>