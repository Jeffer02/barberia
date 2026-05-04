<?php
header('Content-Type: application/json');

// Recibimos los datos enviados por JavaScript
$datos = json_decode(file_get_contents("php://input"), true);

// Verificamos que lleguen el ID de la cita y el nuevo estado
if (!isset($datos['id']) || !isset($datos['estado'])) {
    echo json_encode(["exito" => false, "mensaje" => "Datos incompletos"]);
    exit;
}

$id = $datos['id'];
$estado = $datos['estado']; // 'completada' o 'cancelada'

$conexion = new mysqli("localhost", "root", "", "barberia_db");

if ($conexion->connect_error) {
    die(json_encode(["exito" => false, "mensaje" => "Error de conexión"]));
}

// Actualizamos el estado de la cita específica en la base de datos
$sql = "UPDATE citas SET estado = '$estado' WHERE id = $id";

if ($conexion->query($sql) === TRUE) {
    echo json_encode(["exito" => true]);
} else {
    echo json_encode(["exito" => false, "mensaje" => "Error al actualizar en BD"]);
}

$conexion->close();
?>