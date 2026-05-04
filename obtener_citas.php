<?php
$conexion = new mysqli("localhost", "root", "", "barberia_db");
$f = $_GET['fecha'];
$res = $conexion->query("SELECT c.id, TIME(c.fecha_hora) as hora, c.nombre_reserva, s.nombre as nombre_corte, s.precio, c.estado 
                         FROM citas c 
                         INNER JOIN servicios s ON c.servicio_id = s.id 
                         WHERE DATE(c.fecha_hora) = '$f'");
echo json_encode($res->fetch_all(MYSQLI_ASSOC));
?>