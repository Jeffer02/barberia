<?php
header('Content-Type: application/json');

$datos = json_decode(file_get_contents("php://input"), true);

if (!$datos) {
    echo json_encode(["exito" => false, "mensaje" => "No se recibieron datos"]);
    exit;
}

$nombre = $datos['nombre'];
$apellido = $datos['apellido'];
$celular = $datos['celular'];
$email = $datos['email'];
$password = $datos['password'];

// Encriptamos la contraseña por seguridad
$password_encriptada = password_hash($password, PASSWORD_BCRYPT);

$conexion = new mysqli("localhost", "root", "", "barberia_db");

if ($conexion->connect_error) {
    die(json_encode(["exito" => false, "mensaje" => "Error de conexión"]));
}

// 1. Verificar si el correo ya existe
$check_email = "SELECT id FROM usuarios WHERE email = '$email'";
$res_check = $conexion->query($check_email);

if ($res_check->num_rows > 0) {
    echo json_encode(["exito" => false, "mensaje" => "El correo ya está registrado"]);
} else {
    // 2. Insertar nuevo usuario
    $sql = "INSERT INTO usuarios (nombre, apellido, celular, email, password) 
            VALUES ('$nombre', '$apellido', '$celular', '$email', '$password_encriptada')";

    if ($conexion->query($sql) === TRUE) {
        echo json_encode(["exito" => true, "mensaje" => "Usuario registrado"]);
    } else {
        echo json_encode(["exito" => false, "mensaje" => "Error al registrar"]);
    }
}

$conexion->close();
?>