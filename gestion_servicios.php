<?php
header('Content-Type: application/json');
$conexion = new mysqli("localhost", "root", "", "barberia_db");

if ($conexion->connect_error) {
    die(json_encode(["exito" => false, "mensaje" => "Error de conexión"]));
}

// 1. OBTENER SERVICIOS (Para mostrar en Admin e Index)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $res = $conexion->query("SELECT * FROM servicios WHERE estado = 1");
    $servicios = [];
    while($fila = $res->fetch_assoc()) {
        $servicios[] = $fila;
    }
    echo json_encode($servicios);
    exit;
}

// 2. GUARDAR O EDITAR SERVICIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $precio = $conexion->real_escape_string($_POST['precio']);
    $id = isset($_POST['id']) && !empty($_POST['id']) ? intval($_POST['id']) : null;
    
    // Valor por defecto
    $foto_nombre = "default.jpg"; 

    // LÓGICA DE SUBIDA DE FOTO
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        if (!file_exists('uploads')) { 
            mkdir('uploads', 0777, true); 
        }
        
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_nombre = time() . "." . $ext; 
        $ruta_destino = __DIR__ . "/uploads/" . $foto_nombre;
        
        if(!move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
            $foto_nombre = "default.jpg"; 
        }
    } elseif (isset($_POST['foto_actual']) && !empty($_POST['foto_actual'])) {
        // Si no subió foto nueva, mantenemos la que ya tenía
        $foto_nombre = $_POST['foto_actual'];
    }

    if ($id) {
        // ACTUALIZAR
        $sql = "UPDATE servicios SET nombre='$nombre', precio='$precio', foto='$foto_nombre' WHERE id=$id";
    } else {
        // INSERTAR NUEVO
        $sql = "INSERT INTO servicios (nombre, precio, foto, estado) VALUES ('$nombre', '$precio', '$foto_nombre', 1)";
    }

    if ($conexion->query($sql)) {
        header("Location: admin.php"); // Regresa al admin al terminar
    } else {
        echo "Error: " . $conexion->error;
    }
}
$conexion->close();
?>