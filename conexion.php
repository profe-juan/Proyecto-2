<?php

$conex = mysqli_connect("localhost", "root", "", "biblioteca");

if ($conexion) {
    echo "Registro exitoso";
} else { 
    echo "Registro fallido";

}

?>