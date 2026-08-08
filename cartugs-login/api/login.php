<?php

header("Content-Type: application/json");

include "conexion.php";
// Obtenemos los datos enviados desde el cliente
$datos = json_decode(
    file_get_contents("php://input"),
    true
);
// Validamos que los datos hayan llegado correctamente
$usuario = $datos["usuario"];
$contrasena = $datos["contrasena"];

$sql = "SELECT * FROM usuarios
        WHERE usuario = ?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param("s", $usuario);

$stmt->execute();

$resultado = $stmt->get_result();

// Validamos si se encontró un usuario con el nombre proporcionado
if ($resultado->num_rows > 0) {

    $fila = $resultado->fetch_assoc();
// Validamos la contraseña utilizando password_verify
    if (
        password_verify(
            $contrasena,
            $fila["contrasena"]
        )
    ) {
// Si la contraseña es correcta, devolvemos un mensaje de éxito
        echo json_encode([
            "estado" => true,
            "usuario" => $fila["usuario"]
        ]);

    } else {

        echo json_encode([
            "estado" => false,
            "mensaje" => "Contraseña incorrecta"
        ]);
    }

} else {

    echo json_encode([
        "estado" => false,
        "mensaje" => "Usuario no encontrado"
    ]);
}
?>