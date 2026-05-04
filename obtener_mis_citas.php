<?php
$conexion = new mysqli("localhost", "root", "", "barberia_db");

$usuario_id = $_GET['usuario_id'];

// Usamos INNER JOIN para traer el nombre del servicio y asegurar que el usuario sea el correcto
$sql = "SELECT c.id, c.fecha_hora, s.nombre as nombre_corte, c.estado 
        FROM citas c 
        INNER JOIN servicios s ON c.servicio_id = s.id 
        WHERE c.usuario_id = '$usuario_id' 
        ORDER BY c.fecha_hora DESC";

$res = $conexion->query($sql);
$citas = [];

while($fila = $res->fetch_assoc()) {
    $citas[] = $fila;
}

echo json_encode($citas);
$conexion->close();
?>