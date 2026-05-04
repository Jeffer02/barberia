<?php
header('Content-Type: application/json');
$datos = json_decode(file_get_contents("php://input"), true);

$fecha = $datos['fecha'];
$hora = $datos['hora'];

$conexion = new mysqli("localhost", "root", "", "barberia_db");

$sql = "INSERT INTO bloqueos (fecha, hora) VALUES ('$fecha', '$hora')";

if ($conexion->query($sql) === TRUE) {
    echo json_encode(["exito" => true]);
} else {
    echo json_encode(["exito" => false, "mensaje" => "Error al guardar el bloqueo"]);
}

$conexion->close();
?>