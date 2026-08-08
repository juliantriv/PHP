<?php
header("Content-Type: application/json");
// Incluimos el archivo de conexión a la base de datos
include "conexion.php";
// Consulta para obtener todos los usuarios
$sql = "SELECT id, usuario, correo FROM usuarios";
$resultado = $conexion->query($sql);

$usuarios = [];
// Recorremos los resultados y los almacenamos en un array
while ($fila = $resultado->fetch_assoc()) {
    $usuarios[] = $fila;
}
// Devolvemos los usuarios en formato JSON
echo json_encode($usuarios);
?>