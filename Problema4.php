<?php

$t1 = $_POST['texto1'];
$t2 = $_POST['texto2'];

$l1 = substr($t1,0,1);
$l2 = substr($t2,0,1);

if($l1 == $l2){
echo "Los textos inician con la misma letra";
}
else{
echo "Los textos NO inician con la misma letra";
}

?>
