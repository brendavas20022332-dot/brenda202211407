<?php

$n1 = $_POST['n1'];
$n2 = $_POST['n2'];
$n3 = $_POST['n3'];

$mayor = max($n1,$n2,$n3);
$menor = min($n1,$n2,$n3);

echo "El número mayor es: ".$mayor."<br>";
echo "El número menor es: ".$menor;

?>