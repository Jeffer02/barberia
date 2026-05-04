<?php
header('Content-Type: application/json');
$conexion = new mysqli("localhost", "root", "", "barberia_db");

// Obtenemos la fecha y hora actual
$fecha_actual = date('Y-m-d');
$hora_actual = date('H:i:s');

// SQL: Actualizar a 'no_asistio' las citas que:
// 1. Estén como 'reservada'
// 2. La fecha sea hoy y la hora ya haya pasado, O la fecha sea anterior a hoy.
$sql = "UPDATE citas SET estado = 'no_asistio' 
        WHERE estado = 'reservada' 
        AND (DATE(fecha_hora) < '$fecha_actual' 
        OR (DATE(fecha_hora) = '$fecha_actual' AND TIME(fecha_hora) < '$hora_actual'))";

if($conexion->query($sql)) {
    $afectados = $conexion->affected_rows;
    echo json_encode(["exito" => true, "mensaje" => "Cierre completado. $afectados citas marcadas como no asistió."]);
} else {
    echo json_encode(["exito" => false, "mensaje" => "Error al cerrar caja: " . $conexion->error]);
}

$conexion->close();
?>