<?php

$inicio = $_POST['inicio'];
$fin = $_POST['fin'];

if($inicio == $fin){
echo "Los valores deben ser diferentes";
}

elseif(abs($inicio-$fin) < 5){
echo "Debe existir al menos una diferencia de 5";
}

else{

if($inicio > $fin){
$temp = $inicio;
$inicio = $fin;
$fin = $temp;
}

for($i=$inicio; $i <= $fin; $i+=5){
echo $i."<br>";
}

}

?>