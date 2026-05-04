<?php
header('Content-Type: application/json');
$conexion = new mysqli("localhost", "root", "", "barberia_db");

$fecha_hoy = date('Y-m-d');
$mes_actual = date('m');
$anio_actual = date('Y');

// 1. Ganancia de Hoy (Citas completadas hoy)
$res_hoy = $conexion->query("SELECT SUM(s.precio) as total FROM citas c 
                             INNER JOIN servicios s ON c.servicio_id = s.id 
                             WHERE DATE(c.fecha_hora) = '$fecha_hoy' AND c.estado = 'completada'");
$total_hoy = $res_hoy->fetch_assoc()['total'] ?? 0;

// 2. Ganancia del Mes (Citas completadas este mes)
$res_mes = $conexion->query("SELECT SUM(s.precio) as total FROM citas c 
                             INNER JOIN servicios s ON c.servicio_id = s.id 
                             WHERE MONTH(c.fecha_hora) = '$mes_actual' 
                             AND YEAR(c.fecha_hora) = '$anio_actual' AND c.estado = 'completada'");
$total_mes = $res_mes->fetch_assoc()['total'] ?? 0;

// 3. Conteo de Citas Pendientes (Estado 'reservada')
$res_pend = $conexion->query("SELECT COUNT(*) as total FROM citas WHERE estado = 'reservada'");
$pendientes = $res_pend->fetch_assoc()['total'] ?? 0;

echo json_encode([
    "total_dia" => $total_hoy,
    "total_mes" => $total_mes,
    "pendientes" => $pendientes // Asegúrate que este nombre sea igual al del JS
]);

$conexion->close();
?>