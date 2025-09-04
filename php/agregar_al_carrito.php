<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'mensaje' => 'Sesión no iniciada']);
    exit;
}

$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');
if ($conexion->connect_error) {
    echo json_encode(['success' => false, 'mensaje' => 'Error de conexión a la base de datos']);
    exit;
}

// Validar entrada
$id_producto = filter_input(INPUT_POST, 'id_producto', FILTER_VALIDATE_INT);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!$id_producto || !$cantidad) {
    echo json_encode(['success' => false, 'mensaje' => 'Datos inválidos']);
    exit;
}

$id_cliente = $_SESSION['usuario_id'];
$id_usuario_sistema = 1; 
try {
    // Crear orden si no existe
    if (!isset($_SESSION['orden_activa'])) {
        $numero_ticket = uniqid('TICKET_');
        
        $stmt = $conexion->prepare("INSERT INTO orden_venta (numero_ticket, id_cliente, total_venta, id_usuario_sistema) VALUES (?, ?, 0, ?)");
        $stmt->bind_param("sii", $numero_ticket, $id_cliente, $id_usuario_sistema);
        $stmt->execute();
        $_SESSION['orden_activa'] = $stmt->insert_id;
        $stmt->close();
    }

    $id_orden = $_SESSION['orden_activa'];

    // Verificar si el producto ya está en el carrito
    $stmt = $conexion->prepare("SELECT id_detalle_venta, cantidad FROM detalle_venta WHERE id_orden = ? AND id_producto = ?");
    $stmt->bind_param("ii", $id_orden, $id_producto);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Actualizar cantidad existente
        $nueva_cantidad = $row['cantidad'] + $cantidad;
        $update = $conexion->prepare("UPDATE detalle_venta SET cantidad = ? WHERE id_detalle_venta = ?");
        $update->bind_param("ii", $nueva_cantidad, $row['id_detalle_venta']);
        $update->execute();
        $update->close();
    } else {
        // Agregar nuevo producto
        $stmt_precio = $conexion->prepare("SELECT precio_unitario FROM productos WHERE id_producto = ?");
        $stmt_precio->bind_param("i", $id_producto);
        $stmt_precio->execute();
        $precio_result = $stmt_precio->get_result();
        
        if ($precio_result->num_rows === 0) {
            throw new Exception('Producto no encontrado');
        }
        
        $precio = $precio_result->fetch_assoc()['precio_unitario'];
        $stmt_precio->close();

        $insert = $conexion->prepare("INSERT INTO detalle_venta (id_orden, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
        $insert->bind_param("iiid", $id_orden, $id_producto, $cantidad, $precio);
        $insert->execute();
        $insert->close();
    }

    // Actualizar total de la orden
    $stmt_total = $conexion->prepare("SELECT SUM(cantidad * precio_unitario) AS total FROM detalle_venta WHERE id_orden = ?");
    $stmt_total->bind_param("i", $id_orden);
    $stmt_total->execute();
    $total = $stmt_total->get_result()->fetch_assoc()['total'];
    $stmt_total->close();

    $update_total = $conexion->prepare("UPDATE orden_venta SET total_venta = ? WHERE id_orden = ?");
    $update_total->bind_param("di", $total, $id_orden);
    $update_total->execute();
    $update_total->close();

    // Actualizar sesión del carrito
    $_SESSION['carrito'][$id_producto] = ($_SESSION['carrito'][$id_producto] ?? 0) + $cantidad;
    $total_items = array_sum($_SESSION['carrito']);

    echo json_encode([
        'success' => true,
        'mensaje' => 'Producto agregado al carrito',
        'total_items' => $total_items
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'mensaje' => 'Error: ' . $e->getMessage()
    ]);
}
?>