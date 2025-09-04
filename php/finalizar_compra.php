<?php
session_start();

if (!isset($_SESSION['orden_activa'])) {
    die("No hay una orden activa.");
}

$id_orden = $_SESSION['orden_activa'];
$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->begin_transaction();

try {
    // Verificar si hay productos en el carrito
    $stmt = $conexion->prepare("SELECT COUNT(*) FROM detalle_venta WHERE id_orden = ?");
    $stmt->bind_param("i", $id_orden);
    $stmt->execute();
    $stmt->bind_result($cantidad_productos);
    $stmt->fetch();
    $stmt->close();

    if ($cantidad_productos == 0) {
        throw new Exception("El carrito está vacío, no se puede finalizar.");
    }

    // Obtener productos y actualizar el stock
    $stmt = $conexion->prepare("SELECT id_producto, cantidad FROM detalle_venta WHERE id_orden = ?");
    $stmt->bind_param("i", $id_orden);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $id_producto = $row['id_producto'];
        $cantidad = $row['cantidad'];

        $update = $conexion->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");
        $update->bind_param("ii", $cantidad, $id_producto);
        $update->execute();
        $update->close();
    }
    $stmt->close();

    $update_estado = $conexion->prepare("UPDATE orden_venta SET estado = 'finalizada' WHERE id_orden = ?");
    $update_estado->bind_param("i", $id_orden);
    $update_estado->execute();
    $update_estado->close();

    // Confirmar cambios
    $conexion->commit();

    // Limpiar la sesión
    unset($_SESSION['orden_activa']);
    unset($_SESSION['carrito']);

    // Redirigir al usuario
    echo "<script>
            alert('Gracias por su compra.! Su pedido llegará aproximadamente en 90 min.');
            window.location.href ='mis_compras.php';
          </script>";
    exit();

} catch (Exception $e) {
    $conexion->rollback();
    echo "<p>Error al finalizar la compra: " . $e->getMessage() . "</p>";
}
?>
