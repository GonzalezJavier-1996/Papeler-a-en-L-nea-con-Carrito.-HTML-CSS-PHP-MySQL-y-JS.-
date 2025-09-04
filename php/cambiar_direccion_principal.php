<?php
// Conexión a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener el ID de la dirección desde el request
session_start();
$id_usuario = $_SESSION['usuario_id'];
$id_direccion = $_POST['direccion_id'];

// Iniciar la transacción
$conexion->begin_transaction();

try {
    // Desmarcar cualquier dirección anterior como principal
    $sql_update = "UPDATE direcciones_clientes SET es_principal = 0 WHERE id_cliente = ? AND es_principal = 1";
    $stmt_update = $conexion->prepare($sql_update);
    $stmt_update->bind_param("i", $id_usuario);
    $stmt_update->execute();
    $stmt_update->close();

    // Marcar la nueva dirección como principal
    $sql_update_principal = "UPDATE direcciones_clientes SET es_principal = 1 WHERE id_direccion = ? AND id_cliente = ?";
    $stmt_principal = $conexion->prepare($sql_update_principal);
    $stmt_principal->bind_param("ii", $id_direccion, $id_usuario);
    $stmt_principal->execute();
    $stmt_principal->close();

    // Confirmar la transacción
    $conexion->commit();

    // Responder con éxito
    echo json_encode(['success' => 'Dirección principal cambiada exitosamente.']);
} catch (Exception $e) {
    // En caso de error, revertir la transacción
    $conexion->rollback();
    echo json_encode(['error' => 'Hubo un error al cambiar la dirección principal.']);
}

// Cerrar la conexión
$conexion->close();
?>