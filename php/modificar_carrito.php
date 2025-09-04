<?php
session_start();

if (!isset($_SESSION['orden_activa'])) {
    echo json_encode(['success' => false, 'message' => 'No hay orden activa']);
    exit;
}

$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');
if ($conexion->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Error de conexión: ' . $conexion->connect_error]));
}

$id_orden = $_SESSION['orden_activa'];
$id_producto = intval($_POST['id']);
$accion = $_POST['accion'];

// Verificar si el producto existe en la orden
$stmt = $conexion->prepare("SELECT cantidad FROM detalle_venta WHERE id_orden = ? AND id_producto = ?");
$stmt->bind_param("ii", $id_orden, $id_producto);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Producto no encontrado en la orden']);
    exit;
}

$row = $result->fetch_assoc();
$cantidad_actual = $row['cantidad'];

// Realizar la acción solicitada
switch ($accion) {
    case 'sumar':
        $nueva_cantidad = $cantidad_actual + 1;
        break;
    case 'restar':
        $nueva_cantidad = max(1, $cantidad_actual - 1); // No permitir menos de 1
        break;
    case 'eliminar':
        $nueva_cantidad = 0;
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        exit;
}

if ($nueva_cantidad > 0) {
    // Actualizar cantidad
    $stmt = $conexion->prepare("UPDATE detalle_venta SET cantidad = ? WHERE id_orden = ? AND id_producto = ?");
    $stmt->bind_param("iii", $nueva_cantidad, $id_orden, $id_producto);
} else {
    // Eliminar producto
    $stmt = $conexion->prepare("DELETE FROM detalle_venta WHERE id_orden = ? AND id_producto = ?");
    $stmt->bind_param("ii", $id_orden, $id_producto);
}

if ($stmt->execute()) {
    // Recalcular el total de la orden
    $stmt = $conexion->prepare("
        UPDATE orden_venta o
        SET o.total_venta = (
            SELECT SUM(dv.precio_unitario * dv.cantidad)
            FROM detalle_venta dv
            WHERE dv.id_orden = ?
        )
        WHERE o.id_orden = ?");
    $stmt->bind_param("ii", $id_orden, $id_orden);
    $stmt->execute();
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al actualizar la base de datos']);
}

$conexion->close();
?>