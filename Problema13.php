<?php

$filas = $_POST['filas'];

echo "<table border='1'>";

for($i=1; $i <= $filas; $i++){

if($i % 2 == 0){
echo "<tr style='background:blue'>";
}
else{
echo "<tr style='background:green'>";
}

echo "<td>Columna 1</td>";
echo "<td>Columna 2</td>";
echo "<td>Columna 3</td>";

echo "</tr>";
}

echo "</table>";

?>