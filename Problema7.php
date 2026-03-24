<?php
if(isset($_POST['btn7'])){
    $t1 = $_POST['t1'];
    $t2 = $_POST['t2'];
    $t3 = $_POST['t3'];

    if($t1 != "" && $t2 != "" && $t3 != ""){
        $c1 = substr($t1, -1);
        $c2 = substr($t2, -1);
        $c3 = substr($t3, -1);

        if($c1 == $c2 && $c2 == $c3){
            echo "Los tres textos terminan con el mismo carácter: $c1";
        } else {
            echo "Los textos NO terminan con el mismo carácter";
        }
    } else {
        echo "Debe ingresar todos los textos";
    }
}
?>