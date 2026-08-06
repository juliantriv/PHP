<?php

header("Content-Type: application/json");

include "conexion.php";

$datos = json_decode(
    file_get_contents("php://input"),
    true
);

$usuario = $datos["usuario"];
$contrasena = $datos["contrasena"];

$sql = "SELECT * FROM usuarios
        WHERE usuario = ?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param("s", $usuario);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    $fila = $resultado->fetch_assoc();

    if (
        password_verify(
            $contrasena,
            $fila["contrasena"]
        )
    ) {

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