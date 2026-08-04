<?php


    // Datos de conexión a la base de datos en database debo colocar el nombre de la base de datos a conectar
    
    $host = "localhost";
    $usuario = "root";
    $password = "";
    $basedatos = "api_login";

    // Crear conexión con mysqli

    $conexion = new mysqli($host, $usuario, $password, $basedatos);


    // Verificar la conexión si existe un error en la conexión se detiene el script y muestra el mensaje que quieras colcoar
        if($conexion->connect_error){
            die("Conexion fallida: " . $conexion->connect_error);
        }

?>
