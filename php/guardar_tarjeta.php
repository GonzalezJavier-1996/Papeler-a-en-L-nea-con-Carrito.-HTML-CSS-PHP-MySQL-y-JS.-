<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    die("Usuario no autenticado.");
}

$id_cliente = $_SESSION['usuario_id'];

// Conexión a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Recoger los datos del formulario
$nombre_titular = $_POST['nombre_titular'];
$numero_tarjeta = $_POST['numero_tarjeta'];
$fecha_expiracion = $_POST['fecha_expiracion'];
$codigo_clave = $_POST['codigo_clave'];

// Validación básica
if (empty($nombre_titular) || empty($numero_tarjeta) || empty($fecha_expiracion) || empty($codigo_clave)) {
    die("Todos los campos son obligatorios.");
}

// Insertar la tarjeta
$sql = "INSERT INTO tarjetas_usuarios 
        (id_cliente, nombre_titular, numero_tarjeta, fecha_expiracion, codigo_clave) 
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("issss", $id_cliente, $nombre_titular, $numero_tarjeta, $fecha_expiracion, $codigo_clave);

if ($stmt->execute()) {
    echo "<script>alert('Tarjeta registrada correctamente'); window.location.href = 'mis_datos.php';</script>";
} else {
    echo "Error al guardar la tarjeta: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
