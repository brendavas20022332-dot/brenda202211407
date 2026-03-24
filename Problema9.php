<?php

$nombre = $_POST['nombre'];
$numero = $_POST['numero'];

echo "Hola ".$nombre."<br>";

for($i=1; $i<=$numero; $i++){
echo $i."<br>";
}

?>