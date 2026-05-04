<?php
header('Content-Type: application/json');

// Recibimos los datos enviados desde JavaScript
$datos = json_decode(file_get_contents("php://input"), true);

if (!$datos) {
    echo json_encode(["exito" => false, "mensaje" => "No se recibieron datos."]);
    exit;
}

$usuario = $datos['usuario_id'];
$servicio = $datos['servicio_id'];
$fecha = $datos['fecha'];
$hora = $datos['hora'];
$fecha_hora = $fecha . " " . $hora;
$nombre = $datos['nombre_reserva'];
$celular = $datos['celular'];

$conexion = new mysqli("localhost", "root", "", "barberia_db");

if ($conexion->connect_error) {
    die(json_encode(["exito" => false, "mensaje" => "Error de conexión con la base de datos."]));
}

// -------------------------------------------------------------------
// ESCUDO 1: LÍMITE ANTI-SPAM (Máximo 1 cita pendiente por usuario)
// -------------------------------------------------------------------
$sql_verificar_usuario = "SELECT id FROM citas WHERE usuario_id = '$usuario' AND estado = 'reservada'";
$res_usuario = $conexion->query($sql_verificar_usuario);

if ($res_usuario && $res_usuario->num_rows > 0) {
    // Si encontramos una cita "reservada", bloqueamos al usuario
    echo json_encode(["exito" => false, "mensaje" => "Ya tienes una cita pendiente. Por favor, asiste o cancela tu cita actual antes de reservar otra."]);
    $conexion->close();
    exit; // Detenemos la ejecución del código aquí
}

// -------------------------------------------------------------------
// ESCUDO 2: ANTI-CHOQUES DE CITAS (Evitar doble reserva simultánea)
// -------------------------------------------------------------------
$sql_verificar_hora = "SELECT id FROM citas WHERE fecha_hora = '$fecha_hora' AND estado != 'cancelada'";
$res_hora = $conexion->query($sql_verificar_hora);

if ($res_hora && $res_hora->num_rows > 0) {
    // Si la hora ya está tomada por alguien más en ese instante
    echo json_encode(["exito" => false, "mensaje" => "Lo sentimos, alguien más acaba de reservar este horario. Por favor, actualiza y elige otro."]);
    $conexion->close();
    exit;
}

// -------------------------------------------------------------------
// GUARDADO FINAL (Si pasó las dos pruebas anteriores de seguridad)
// -------------------------------------------------------------------
$sql_insertar = "INSERT INTO citas (usuario_id, servicio_id, fecha_hora, nombre_reserva, celular, estado) 
                 VALUES ('$usuario', '$servicio', '$fecha_hora', '$nombre', '$celular', 'reservada')";

if ($conexion->query($sql_insertar) === TRUE) {
    echo json_encode(["exito" => true, "mensaje" => "¡Excelente! Tu cita ha sido reservada con éxito."]);
} else {
    echo json_encode(["exito" => false, "mensaje" => "Ocurrió un error al intentar guardar tu reserva."]);
}

$conexion->close();
?>