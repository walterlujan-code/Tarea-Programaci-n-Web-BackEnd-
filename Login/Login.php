<?php

$usuario = $_POST ["Usuario"];

$contrasenia = $_POST ["Contrasenia"];

$ckuser = "admin";

$ckpass = "1234";

if  ($usuario==$ckuser && $contrasenia==$ckpass) {
    header ("location:https://www.potrerodigital.org/");

} else { 
    header ("location:Error.html");
}


?>