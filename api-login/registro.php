<?php

include "conexion.php";

header("Content-Type: application/json");

// Mostrar errores de PHP
error_reporting(E_ALL);
ini_set('display_errors', 1);

$datos = json_decode(file_get_contents("php://input"), true);

// Verificar datos
if (!$datos) {
    echo json_encode([
        "error" => "No se recibieron datos"
    ]);
    exit;
}

$usuario = trim($datos['usuario']);
$contrasena = trim($datos['contrasena']);

if ($usuario == "" || $contrasena == "") {
    echo json_encode([
        "error" => "Campos vacíos"
    ]);
    exit;
}

// Encriptar contraseña
$contrasenaSegura = password_hash($contrasena, PASSWORD_DEFAULT);

// Consulta SQL
$sql = "INSERT INTO usuarios (usuario, contrasena) VALUES (?, ?)";

// Preparar consulta
$stmt = $conexion->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "error" => "Error en prepare: " . $conexion->error
    ]);
    exit;
}

$stmt->bind_param("ss", $usuario, $contrasenaSegura);

// Ejecutar
if ($stmt->execute()) {

    echo json_encode([
        "mensaje" => "Usuario registrado correctamente"
    ]);

} else {

    echo json_encode([
        "error" => "Error SQL: " . $stmt->error
    ]);
}

$stmt->close();
$conexion->close();

?>