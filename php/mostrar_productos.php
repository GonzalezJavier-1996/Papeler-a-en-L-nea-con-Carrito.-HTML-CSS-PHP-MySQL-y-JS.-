<?php
$server   = "localhost";
$user     = "root";
$password = "";
$bd       = "proyecto_final_baseDatos";
$conexion = new mysqli($server, $user, $password, $bd);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    echo '<div class="contenedor-productos">';
    while ($producto = $resultado->fetch_assoc()) {
        echo '<div class="tarjeta-producto">';
        $imagen_web = "../" . $producto['imagen_producto'];

        echo '<img src="' . $imagen_web . '" alt="' . htmlspecialchars($producto['nombre_producto']) . '"><br>';
        echo '<strong>' . htmlspecialchars($producto['nombre_producto']) . '</strong><br>';
        echo '<p>' . htmlspecialchars($producto['descripcion_producto']) . '</p>';
        echo '<p><strong>Precio:</strong> $' . number_format($producto['precio_unitario'], 2) . '</p>';
        echo '<p><strong>Stock:</strong> ' . intval($producto['stock']) . '</p>';
        echo '<label for="cantidad_' . $producto['id_producto'] . '">Cantidad:</label>';
        echo '<input type="number" class="input-cantidad" id="cantidad_' . $producto['id_producto'] . '" value="1" min="1">';
        echo '<button type="button" onclick="agregarAlCarrito(this)" data-producto-id="' . $producto['id_producto'] . '">Agregar al carrito <i class="fas fa-shopping-cart"></i></button>';
        echo '</div>';
    }
    echo '</div>';
} else {
    echo "<p>No hay productos disponibles.</p>";
}

$conexion->close();
?>
