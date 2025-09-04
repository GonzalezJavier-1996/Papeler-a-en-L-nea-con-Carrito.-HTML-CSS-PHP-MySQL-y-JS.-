<?php
session_start();

$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
if (!isset($_SESSION['orden_activa'])) {
    echo "<script>
                    alert('No hay productos en tu carrito.!');
                    window.location.href ='inicio.php';
                  </script>";
            exit();
    exit;
}

$id_orden = $_SESSION['orden_activa'];

$stmt = $conexion->prepare("
    SELECT o.numero_ticket, o.fecha_orden, o.total_venta,
           c.nombre AS nombre_cliente, c.apellido_pa AS apellido_pa_cliente, c.apellido_ma AS apellido_ma_cliente,
           u.nombre AS nombre_vendedor, u.apellido_pa AS apellido_pa_vendedor, u.apellido_ma AS apellido_ma_vendedor
    FROM orden_venta o
    JOIN clientes c ON o.id_cliente = c.id_cliente
    JOIN usuarios_sistema u ON o.id_usuario_sistema = u.id_usuarios_sistema
    WHERE o.id_orden = ?");
$stmt->bind_param("i", $id_orden);
$stmt->execute();
$orden = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$orden) {
    echo "<p>No se encontró la orden.</p>";
    exit;
}

$stmt = $conexion->prepare("
    SELECT dv.id_producto, p.nombre_producto, dv.precio_unitario, dv.cantidad, (dv.precio_unitario * dv.cantidad) AS subtotal
    FROM detalle_venta dv
    JOIN productos p ON dv.id_producto = p.id_producto
    WHERE dv.id_orden = ?");
$stmt->bind_param("i", $id_orden);
$stmt->execute();
$productos = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen de Compra</title>
    <link rel="stylesheet" href="../css/resumen_compra1.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chewy&display=swap" rel="stylesheet">
</head>
<body>
<header class="header-principal">
    <div class="contenedor-header">
        <h1>Resumen De Compra</h1>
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

<div class="info-orden" style="text-align:center; margin: 20px 0;">
    <p><strong>Número de Ticket:</strong> <?= htmlspecialchars($orden['numero_ticket']) ?></p>
    <p><strong>Cliente:</strong> <?= htmlspecialchars($orden['nombre_cliente'] . ' ' . $orden['apellido_pa_cliente'] . ' ' . $orden['apellido_ma_cliente']) ?></p>
    <p><strong>Vendedor:</strong> <?= htmlspecialchars($orden['nombre_vendedor'] . ' ' . $orden['apellido_pa_vendedor'] . ' ' . $orden['apellido_ma_vendedor']) ?></p>
</div>

<div class="finalizar_compra">
    <h2 style="text-align:center;">Productos</h2>
<table border="1" cellpadding="10" style="margin:auto;">
    <thead>
        <tr>
            <th>Producto</th>
            <th>Precio Unitario</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $total_general = 0;
        while ($row = $productos->fetch_assoc()): 
            $total_general += $row['subtotal'];
        ?>
        <tr>
            <td><?= htmlspecialchars($row['nombre_producto']) ?></td>
            <td>$<?= number_format($row['precio_unitario'], 2) ?></td>
            <td>
                <button onclick="modificarCantidad(<?= $row['id_producto'] ?>, 'restar')">
                    <i class="fas fa-minus"></i>
                </button>
                <?= $row['cantidad'] ?>
                <button onclick="modificarCantidad(<?= $row['id_producto'] ?>, 'sumar')">
                    <i class="fas fa-plus"></i>
                </button>
            </td>
            <td>$<?= number_format($row['subtotal'], 2) ?></td>
            <td>
                <button onclick="modificarCantidad(<?= $row['id_producto'] ?>, 'eliminar')">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" style="text-align:right;"><strong>Total:</strong></td>
            <td colspan="2"><strong>$<?= number_format($total_general, 2) ?></strong></td>
        </tr>
    </tfoot>
</table>

<div class="formulario-compra">
    <form id="form_finalizar" action="finalizar_compra.php" method="POST" onsubmit="return verificarDatos(event)">
        <label for="metodo_pago"><strong>Método de pago:</strong></label><br>
        <select id="metodo_pago" name="metodo_pago">
            <option value="">-- Selecciona un método --</option>
            <option value="Efectivo">Efectivo</option>
            <option value="Tarjeta">Tarjeta</option>
            <option value="Transferencia">Transferencia</option>
        </select><br><br>

        <button type="submit">Finalizar compra</button>
    </form>
</div>

</div>
<footer class="pie-pagina">
    <p>Papelería Crea+ &copy; <?= date('Y') ?> - Dibuja, Diseña & Crea Sin Límites.</p>
</footer>
<script src="../js/Funciones_Js.js"></script>
<script>
function verificarDirecciones(event) {
    event.preventDefault(); // Evitar envío inmediato

    fetch('validar_direccion.php', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.tieneDireccion) {
            // Tiene dirección, enviar el formulario
            document.getElementById('form_finalizar').submit();
        } else {
            // No tiene dirección, redirigir a mis_datos.php con mensaje
            alert('Debes agregar al menos una dirección antes de finalizar la compra.');
            window.location.href = 'mis_datos.php?mensaje=sin_direccion';
        }
    })
    .catch(error => {
        alert('Error al verificar direcciones, intenta de nuevo.');
        console.error(error);
    });
    return false; // para seguridad no enviar el form aquí
}
function verificarDatos(event) {
    event.preventDefault();

    const metodoPago = document.getElementById('metodo_pago').value;

    if (metodoPago === "") {
        alert("Por favor selecciona un método de pago antes de finalizar la compra.");
        return false; // Aquí es importante retornar false para evitar el envío
    }

    // Luego verifica las direcciones y tarjetas como ya haces:
    fetch('validar_direccion.php', { method: 'POST' })
    .then(res => res.json())
    .then(data => {
        if (!data.tieneDireccion) {
            alert('Debes agregar al menos una dirección antes de finalizar la compra.');
            window.location.href = 'mis_datos.php?mensaje=sin_direccion';
            return false;
        }

        if (metodoPago === 'tarjeta') {
            fetch('validar_tarjeta.php', { method: 'POST' })
            .then(res2 => res2.json())
            .then(data2 => {
                if (!data2.tieneTarjeta) {
                    alert('Debes agregar al menos una tarjeta para pagar con tarjeta.');
                    window.location.href = 'mis_datos.php?mensaje=sin_tarjeta';
                    return false;
                }
                // Todo ok, enviar el formulario
                document.getElementById('form_finalizar').submit();
            })
            .catch(err => {
                alert('Error al verificar tarjetas.');
                console.error(err);
            });
        } else {
            document.getElementById('form_finalizar').submit();
        }
    })
    .catch(err => {
        alert('Error al verificar direcciones.');
        console.error(err);
    });

    return false; // Evitar que se envíe inmediatamente
}
</script>
</body>
</html>
<?php $conexion->close(); ?>
