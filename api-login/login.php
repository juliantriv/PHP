<?php

//este trae el archivo de conexion para poder hacer la conexion a la base de datos
include "conexion.php";

// Configurar la respuesta como JSON
header("Content-Type: application/json");

// Recibir los datos enviados desde el cliente en formato JSON
$datos = json_decode(file_get_contents("php://input"), true);



// Verificar si los datos recibidos son válidos
if (!isset($datos['usuario']) || !isset($datos['contrasena'])) {
    echo json_encode([
        "error" => "Datos incompletos"
    ]);
    exit;
}

$usuario = $datos['usuario'];
$contrasena = $datos['contrasena'];

// Preparar la consulta SQL para verificar si el usuario existe en la base de datos
$sql = "SELECT * FROM usuarios WHERE usuario = ?";

// Preparar la declaración SQL para evitar inyecciones SQL
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

// Verificar si se encontró el usuario y validar la contraseña
if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    

    if (password_verify($contrasena, $fila['contrasena'])) {
        echo json_encode([
            "mensaje" => "Inicio de sesión exitoso"
        ]);

    } else {
        echo json_encode([
            "error" => "Contraseña incorrecta"
        ]);
    }
} else {
    echo json_encode([
        "error" => "Usuario no encontrado"
    ]);
}

// Cerrar la declaración y la conexión
$stmt->close();
$conexion->close();
?>