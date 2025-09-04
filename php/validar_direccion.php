<?php
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['tieneDireccion' => false]);
    exit;
}

$id_cliente = $_SESSION['usuario_id'];

$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');
if ($conexion->connect_error) {
    echo json_encode(['tieneDireccion' => false]);
    exit;
}

$sql = "SELECT COUNT(*) AS total FROM direcciones_clientes WHERE id_cliente = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$stmt->bind_result($total);
$stmt->fetch();
$stmt->close();
$conexion->close();

echo json_encode(['tieneDireccion' => $total > 0]);