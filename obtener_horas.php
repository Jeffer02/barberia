<?php
header('Content-Type: application/json');
$fecha = $_GET['fecha'];
$conexion = new mysqli("localhost", "root", "", "barberia_db");

$horas_ocupadas = [];
$bloqueo_total = false;

// 1. Revisar la tabla de bloqueos del barbero
$sql_bloqueos = "SELECT hora FROM bloqueos WHERE fecha = '$fecha'";
$res_bloqueos = $conexion->query($sql_bloqueos);

if ($res_bloqueos && $res_bloqueos->num_rows > 0) {
    while($fila = $res_bloqueos->fetch_assoc()) {
        if ($fila['hora'] === 'TODO') {
            $bloqueo_total = true; // El barbero bloqueó todo el día
        } else {
            $horas_ocupadas[] = $fila['hora']; // Bloqueó una hora específica
        }
    }
}

// Si todo el día está bloqueado, devolvemos un mensaje especial y detenemos el código
if ($bloqueo_total) {
    echo json_encode(["dia_bloqueado" => true]);
    $conexion->close();
    exit;
}

// 2. Revisar las citas de los clientes (solo las que no estén canceladas)
$sql_citas = "SELECT TIME(fecha_hora) as hora FROM citas WHERE DATE(fecha_hora) = '$fecha' AND estado != 'cancelada'";
$res_citas = $conexion->query($sql_citas);

if ($res_citas && $res_citas->num_rows > 0) {
    while($fila = $res_citas->fetch_assoc()) {
        $horas_ocupadas[] = $fila['hora'];
    }
}

// Devolvemos el array con las horas ocupadas (ya sea por clientes o por descansos)
echo json_encode($horas_ocupadas);
$conexion->close();
?>