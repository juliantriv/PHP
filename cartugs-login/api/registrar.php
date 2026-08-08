<?php

header("Content-Type: application/json");

include "conexion.php";
// Obtenemos los datos enviados desde el cliente
$datos = json_decode(file_get_contents("php://input"), true);

if (!$datos) {
    echo json_encode([
        "estado" => false,
        "mensaje" => "No llegaron datos a la API"
    ]);
    exit();
}
// Validamos que los campos no estén vacíos
$usuario = $datos["usuario"] ?? "";
$correo = $datos["correo"] ?? "";
$contrasenaTexto = $datos["contrasena"] ?? "";

if ($usuario == "" || $correo == "" || $contrasenaTexto == "") {

    echo json_encode([
        "estado" => false,
        "mensaje" => "Todos los campos son obligatorios"
    ]);
    exit();
}
// Hasheamos la contraseña antes de guardarla en la base de datos
$contrasena = password_hash($contrasenaTexto, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (usuario, correo, contrasena)
        VALUES (?, ?, ?)";

$stmt = $conexion->prepare($sql);
// Validamos si la preparación de la consulta fue exitosa
if (!$stmt) {

    echo json_encode([
        "estado" => false,
        "mensaje" => "Error en la consulta: " . $conexion->error
    ]);
    exit();
}

$stmt->bind_param("sss", $usuario, $correo, $contrasena);

if ($stmt->execute()) {

    echo json_encode([
        "estado" => true,
        "mensaje" => "Usuario registrado correctamente"
    ]);

} else {

    echo json_encode([
        "estado" => false,
        "mensaje" => "Error al registrar: " . $stmt->error
    ]);
}

$stmt->close();
$conexion->close();

?>