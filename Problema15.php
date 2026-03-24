<?php

$texto = $_POST['texto'];

$a=0;
$e=0;
$i=0;
$o=0;
$u=0;

$long = strlen($texto);

for($x=0; $x<$long; $x++){
    $letra = strtolower(substr($texto,$x,1));

    if($letra=="a") $a++;
    if($letra=="e") $e++;
    if($letra=="i") $i++;
    if($letra=="o") $o++;
    if($letra=="u") $u++;
}

$total = $a+$e+$i+$o+$u;   // ← aquí estaba el detalle, debe terminar con ;

echo "El texto <strong>$texto</strong> posee las siguientes vocales:";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Vocal</th><th>Cantidad</th></tr>";
echo "<tr><td>A</td><td>$a</td></tr>";
echo "<tr><td>E</td><td>$e</td></tr>";
echo "<tr><td>I</td><td>$i</td></tr>";
echo "<tr><td>O</td><td>$o</td></tr>";
echo "<tr><td>U</td><td>$u</td></tr>";
echo "<tr><td><strong>Total</strong></td><td><strong>$total</strong></td></tr>";
echo "</table>";

?>
