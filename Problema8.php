<?php
if(isset($_POST['btn8'])){
    $t1 = $_POST['t1'];
    $t2 = $_POST['t2'];
    $t3 = $_POST['t3'];
    $t4 = $_POST['t4'];
    $t5 = $_POST['t5'];

    if($t1 && $t2 && $t3 && $t4 && $t5){

    
        $concatenado = $t1 . $t2 . $t3 . $t4 . $t5;

        
        $promedio = intval((
            strlen($t1) +
            strlen($t2) +
            strlen($t3) +
            strlen($t4) +
            strlen($t5)
        ) / 5);

        if($promedio < strlen($concatenado)){
            $caracter = $concatenado[$promedio];

            
            if(strpos("aeiouAEIOU", $caracter) !== false){
                echo "El carácter en la posición $promedio es: $caracter y ES vocal";
            } else {
                echo "El carácter en la posición $promedio es: $caracter y NO es vocal";
            }
        } else {
            echo "Error: posición fuera de rango";
        }

    } else {
        echo "Debe ingresar todos los textos";
    }
}
?>
