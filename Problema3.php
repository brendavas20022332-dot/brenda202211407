<?php

$texto = $_POST['texto'];
$numero = $_POST['numero'];

$longitud = strlen($texto);

if($longitud > $numero){
echo "La longitud del texto es MAYOR que el número";
}
elseif($longitud < $numero){
echo "La longitud del texto es MENOR que el número";
}
else{
echo "La longitud del texto es IGUAL al número";
}

?>