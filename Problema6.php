<?php

$texto = $_POST['texto'];

$ultima = substr($texto,-1);

if($ultima == "s" || $ultima == "S"){
echo "El texto termina con S";
}
else{
echo "El texto NO termina con S";
}

?>