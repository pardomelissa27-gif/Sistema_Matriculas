<?php
    $conexion = new mysqli("localhost","root","","bd sistema de matricula");

    if ($conexion->connect_error) {
        die("Error conexión: ". $conexion->connect_error);
    }
    // Esto es solo para confirmar que funciona,  borrarlo después
    //die("Conexión realizada");
?>