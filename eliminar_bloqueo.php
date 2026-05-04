<?php
header('Content-Type: application/json');
$datos = json_decode(file_get_contents("php://input"), true);

$fecha = $datos['fecha'];
$hora = $datos['hora'];

$conexion = new mysqli("localhost", "root", "", "barberia_db");

if ($conexion->connect_error) {
    die(json_encode(["exito" => false, "mensaje" => "Error de conexión"]));
}

// Eliminamos el bloqueo específico de esa fecha y hora
$sql = "DELETE FROM bloqueos WHERE fecha = '$fecha' AND hora = '$hora'";

if ($conexion->query($sql) === TRUE) {
    if ($conexion->affected_rows > 0) {
        echo json_encode(["exito" => true, "mensaje" => "Horario desbloqueado correctamente."]);
    } else {
        echo json_encode(["exito" => false, "mensaje" => "No había ningún bloqueo en ese horario."]);
    }
} else {
    echo json_encode(["exito" => false, "mensaje" => "Error al eliminar el bloqueo."]);
}

$conexion->close();
?>