<?php

$texto = $_POST['texto'];

$longitud = strlen($texto);

for($i=0; $i < $longitud; $i++){

echo substr($texto,$i,1)."<br>";

}

?>