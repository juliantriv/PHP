<?php

// Datos de conexión
$host = "localhost";
$usuario = "root";
$password = "";
$basedatos = "api_login";

// Crear conexión
$conexion = new mysqli($host, $usuario, $password, $basedatos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Conexion fallida: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");

?>