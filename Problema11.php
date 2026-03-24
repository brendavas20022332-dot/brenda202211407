<?php

$numero = $_POST['numero'];

for($i=6; $i <= $numero; $i++){
    
    if($i % 3 == 0){
        echo $i."<br>";
    }

}

?>