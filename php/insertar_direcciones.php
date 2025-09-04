<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    die("Usuario no autenticado.");
}

$id_cliente = $_SESSION['usuario_id'];

$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$calle = trim($_POST['calle']);
$numero_interior = !empty($_POST['numero_interior']) ? trim($_POST['numero_interior']) : null;
$numero_exterior = trim($_POST['numero_exterior']);
$piso_depto = !empty($_POST['piso_depto']) ? trim($_POST['piso_depto']) : null;
$colonia = trim($_POST['colonia']);
$codigo_postal = trim($_POST['codigo_postal']);
$estado = trim($_POST['estado']);
$municipio = trim($_POST['municipio']);

// Validación rápida
if (empty($calle) || empty($numero_exterior) || empty($colonia) || empty($codigo_postal) || empty($estado) || empty($municipio)) {
    die("Todos los campos obligatorios deben ser completados.");
}

$consulta_existente = $conexion->prepare("SELECT COUNT(*) FROM direcciones_clientes WHERE id_cliente = ?");
$consulta_existente->bind_param("i", $id_cliente);
$consulta_existente->execute();
$consulta_existente->bind_result($total);
$consulta_existente->fetch();
$es_principal = ($total == 0) ? 1 : 0;
$consulta_existente->close();

// Insertar la dirección
$sql = "INSERT INTO direcciones_clientes 
            (id_cliente, calle, num_interior, num_exterior, piso_depto, colonia, codigo_postal, ciudad, municipio, es_principal) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("issssssssi", 
    $id_cliente, $calle, $numero_interior, $numero_exterior, $piso_depto, 
    $colonia, $codigo_postal, $estado, $municipio, $es_principal);

if ($stmt->execute()) {
    echo "<script>alert('Dirección registrada correctamente'); window.location.href = 'mis_datos.php';</script>";

} else {
    echo "Error al insertar dirección: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
