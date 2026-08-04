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

// Validar que los campos no estén vacíos
$contrasenaSegura = password_hash($contrasena, PASSWORD_DEFAULT);

// Preparar la consulta SQL para insertar el nuevo usuario en la base de datos
$sql = "INSERT INTO usuarios (usuario, contrasena) VALUES (? , ?)";

// Preparar la declaración SQL para evitar inyecciones SQL
$stmt = $conexion->prepare($sql);

// Vincular los parámetros a la declaración preparada
$stmt->bind_param("ss", $usuario, $contrasenaSegura);

// Ejecutar la declaración preparada y verificar si se ejecutó correctamente
if ($stmt->execute()) {
    echo json_encode([
        "mensaje" => "Usuario registrado exitosamente"
    ]);
}   else {
    echo json_encode([
        "error" => "Error al registrar el usuario",
    ]);
}

// Cerrar la declaración y la conexión
$stmt->close();
$conexion->close();
?>