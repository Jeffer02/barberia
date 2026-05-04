<?php
// Permitir recibir datos en formato JSON
header('Content-Type: application/json');

// 1. Recibir el token enviado desde el JavaScript (fetch)
$datos = json_decode(file_get_contents("php://input"), true);

if (!isset($datos['credential'])) {
    echo json_encode(["exito" => false, "mensaje" => "No se recibió el token de Google."]);
    exit;
}

$token = $datos['credential'];

// 2. Validar el token usando la API pública de Google
// Esto es ideal y rápido para XAMPP sin tener que instalar librerías complejas
$url = "https://oauth2.googleapis.com/tokeninfo?id_token=" . $token;

// Usamos @ para suprimir advertencias en caso de que el token sea inválido o haya error de red
$respuesta_google = @file_get_contents($url);

if ($respuesta_google === FALSE) {
    echo json_encode(["exito" => false, "mensaje" => "El token de Google es inválido o expiró."]);
    exit;
}

// Convertir la respuesta de Google a un arreglo de PHP
$datos_usuario = json_decode($respuesta_google, true);

// 3. Si Google nos confirma el correo, procedemos a guardar en MySQL
if (isset($datos_usuario['email'])) {
    $google_id = $datos_usuario['sub']; // ID único que Google le asigna a esa persona
    $email = $datos_usuario['email'];
    $nombre = $datos_usuario['name']; // Nombre completo registrado en Google

    // 4. Conexión a la base de datos
    // Asegúrate de que "barberia_db" sea el nombre exacto de tu base de datos
    $conexion = new mysqli("localhost", "root", "", "barberia_db");

    if ($conexion->connect_error) {
        echo json_encode(["exito" => false, "mensaje" => "Error al conectar a la base de datos."]);
        exit;
    }

    // 5. Buscar si el correo ya está registrado en la tabla de usuarios
    $sql_buscar = "SELECT id FROM usuarios WHERE email = '$email'";
    $resultado = $conexion->query($sql_buscar);

    if ($resultado->num_rows > 0) {
        // Si el usuario ya existe, obtenemos su ID de la base de datos
        $fila = $resultado->fetch_assoc();
        $usuario_id = $fila['id'];
    } else {
        // Si es un usuario nuevo, lo insertamos
        $sql_insertar = "INSERT INTO usuarios (google_id, nombre, email) VALUES ('$google_id', '$nombre', '$email')";
        
        if ($conexion->query($sql_insertar) === TRUE) {
            // Obtenemos el ID que MySQL le acaba de asignar
            $usuario_id = $conexion->insert_id;
        } else {
            echo json_encode(["exito" => false, "mensaje" => "Error al registrar al nuevo usuario."]);
            exit;
        }
    }

    // 6. Devolvemos la confirmación de éxito y los datos al frontend
    echo json_encode([
        "exito" => true, 
        "usuario_id" => $usuario_id, 
        "nombre" => $nombre
    ]);
    
    $conexion->close();

} else {
    echo json_encode(["exito" => false, "mensaje" => "No se pudo obtener la información de la cuenta."]);
}
?>