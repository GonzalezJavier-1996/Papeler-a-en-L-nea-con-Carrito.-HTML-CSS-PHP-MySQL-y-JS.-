<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    die("Acceso no autorizado.");
}

$id_cliente = $_SESSION['usuario_id'];
$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener todas las compras del cliente
$stmt = $conexion->prepare("
    SELECT id_orden, numero_ticket, fecha_orden, total_venta
    FROM orden_venta
    WHERE id_cliente = ? AND estado = 'finalizada'
    ORDER BY fecha_orden DESC
");
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Compras</title>
    <link rel="stylesheet" href="../css/mis_compras.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chewy&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Chewy&family=Dancing+Script:wght@400..700&family=DynaPuff:wght@400..700&family=Luxurious+Roman&family=Montserrat:ital,wght@0,500;1,500&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Playwrite+GB+S:ital,wght@0,100..400;1,100..400&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header-principal">
        <div class="contenedor-header">
            <h1>Mis Compras</h1>
            <img src="../imagenes/logo.png" alt="Papelería Crea+" class="logo">
        </div>
    </header>
    
    <nav class="menu-navegacion">
    <ul>
        <li><a href="inicio.php"><i class="fas fa-file-invoice"></i>Inicio</a></li>
        <li><a href="mis_datos.php"><i class="fas fa-user-edit"></i>Mis Datos</a></li>
        <li><a href="mis_compras.php"><i class="fas fa-history"></i>Mis Compras</a></li>
    </ul>

    <div class="cerrar_sesion" onclick="cerrarSesion()">
        <i class="fas fa-sign-out-alt"></i> Cerrar sesión
    </div>
</nav>

    <main class="contenido">
    <h2>Historial de Compras</h2>

<?php if ($resultado->num_rows > 0): ?>
    <table border="1" cellpadding="10">
        <tr>
            <th>Número de Ticket</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Acciones</th>
        </tr>
        <?php while ($row = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['numero_ticket']) ?></td>
                <td><?= htmlspecialchars($row['fecha_orden']) ?></td>
                <td>$<?= number_format($row['total_venta'], 2) ?></td>
                <td><a href="detalle_de_cada_compra.php?id_orden=<?= $row['id_orden'] ?>">Ver Detalle</a></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>Tu historial de compras aparecerá aqui</p>
    <p>¡Realiza tu primer compra!</p>

<?php endif; ?>
    </main>
    <footer class="pie-pagina">
        <p>Papelería Crea+ &copy; <?= date('Y') ?> - Dibuja, Diseña & Crea Sin Límites.</p>
    </footer>
    <script src="../js/Funciones_Js.js"></script>
</body>
</html>