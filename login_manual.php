<?php
header('Content-Type: application/json');

$datos = json_decode(file_get_contents("php://input"), true);

if (!$datos) {
    echo json_encode(["exito" => false, "mensaje" => "Datos incompletos"]);
    exit;
}

$email = $datos['email'];
$password = $datos['password'];

$conexion = new mysqli("localhost", "root", "", "barberia_db");

if ($conexion->connect_error) {
    die(json_encode(["exito" => false, "mensaje" => "Error de conexión"]));
}

// Buscamos al usuario por email
$sql = "SELECT id, nombre, password, celular FROM usuarios WHERE email = '$email'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $usuario = $resultado->fetch_assoc();
    
    // Verificamos si la contraseña es correcta (comparando con el hash)
    if (password_verify($password, $usuario['password'])) {
        // Login exitoso
        echo json_encode([
            "exito" => true,
            "usuario_id" => $usuario['id'],
            "nombre" => $usuario['nombre'],
            "celular" => $usuario['celular']
        ]);
    } else {
        echo json_encode(["exito" => false, "mensaje" => "Contraseña incorrecta"]);
    }
} else {
    echo json_encode(["exito" => false, "mensaje" => "El correo no está registrado"]);
}

$conexion->close();
?>