<?php
header("Content-Type: application/json");

include "conexion.php";

$sql = "SELECT id, usuario, correo FROM usuarios";
$resultado = $conexion->query($sql);

$usuarios = [];

while ($fila = $resultado->fetch_assoc()) {
    $usuarios[] = $fila;
}

echo json_encode($usuarios);
?>