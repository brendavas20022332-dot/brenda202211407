<?php

$inicio = $_POST['inicio'];
$fin = $_POST['fin'];

if($inicio == $fin){
echo "Los valores no pueden ser iguales";
}
else{

if($inicio > $fin){
$temp = $inicio;
$inicio = $fin;
$fin = $temp;
}

for($i=$inicio; $i<=$fin; $i++){
echo $i."<br>";
}

}

?>