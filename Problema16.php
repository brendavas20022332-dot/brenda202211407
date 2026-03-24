<?php

$numero = $_POST['numero'];

$contador = 0;

for($i=1; $i <= $numero; $i++){

if($numero % $i == 0){
$contador++;
}

}

if($contador == 2){
echo "El número es PRIMO";
}
else{
echo "El número NO es primo";
}

?>