<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['tieneTarjeta' => false]);
    exit;
}

$id_cliente = $_SESSION['usuario_id'];

$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');
if ($conexion->connect_error) {
    echo json_encode(['tieneTarjeta' => false]);
    exit;
}

$sql = "SELECT COUNT(*) AS total FROM tarjetas_usuarios WHERE id_cliente = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$stmt->bind_result($total);
$stmt->fetch();
$stmt->close();
$conexion->close();

echo json_encode(['tieneTarjeta' => $total > 0]);