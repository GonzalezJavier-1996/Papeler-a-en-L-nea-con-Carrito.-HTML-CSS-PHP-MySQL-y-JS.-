<?php
session_start();

if (!isset($_GET['id_orden'])) {
    die("Orden no especificada.");
}

$id_orden = intval($_GET['id_orden']);
$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');

// Obtener información de la orden
$stmt_orden = $conexion->prepare("
    SELECT o.numero_ticket, o.fecha_orden, o.total_venta,
           c.nombre AS cliente_nombre, c.apellido_pa AS cliente_apellido,
           u.nombre AS vendedor_nombre
    FROM orden_venta o
    JOIN clientes c ON o.id_cliente = c.id_cliente
    JOIN usuarios_sistema u ON o.id_usuario_sistema = u.id_usuarios_sistema
    WHERE o.id_orden = ?
");
$stmt_orden->bind_param("i", $id_orden);
$stmt_orden->execute();
$orden = $stmt_orden->get_result()->fetch_assoc();
$stmt_orden->close();

// Obtener productos
$stmt_productos = $conexion->prepare("
    SELECT p.nombre_producto, dv.cantidad, dv.precio_unitario
    FROM detalle_venta dv
    JOIN productos p ON dv.id_producto = p.id_producto
    WHERE dv.id_orden = ?
");
$stmt_productos->bind_param("i", $id_orden);
$stmt_productos->execute();
$productos = $stmt_productos->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Compra #<?= $orden['numero_ticket'] ?></title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            max-width: 350px;
            font-size: 26px;
            margin: 0 auto;
            padding: 10px;
            background-color: #f9f9f9;
        }
        .ticket {
            background-color: white;
            border: 1px solid #ddd;
            padding: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            min-height: 500px;
            font-size: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 25px;
            margin: 5px 0;
        }
        .header p {
            font-size: 18px;
            margin: 3px 0;
        }
        .info {
            font-size: 15px;
            margin-bottom: 10px;
        }
        .info strong {
            display: inline-block;
            width: 80px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
            margin-bottom: 10px;
        }
        th {
            text-align: left;
            border-bottom: 1px dashed #000;
            padding: 3px 0;
        }
        td {
            padding: 3px 0;
        }
        .total {
            text-align: right;
            font-weight: bold;
            border-top: 1px dashed #000;
            padding-top: 5px;
            margin-top: 5px;
        }
        .footer {
            text-align: center;
            font-size: 15px;
            margin-top: 15px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
        .btn-print {
            display: block;
            margin: 20px auto;
            padding: 8px 15px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                background-color: white;
            }
            .ticket {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <h1>Papelería Crea+</h1>
            <p>Dibuja, Diseña & Crea Sin Límites</p>
            <p>Ticket #<?= $orden['numero_ticket'] ?></p>
        </div>
        
        <div class="info">
            <p><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($orden['fecha_orden'])) ?></p>
            <p><strong>Cliente:</strong> <?= $orden['cliente_nombre'] ?> <?= $orden['cliente_apellido'] ?></p>
            <p><strong>Atendió:</strong> <?= $orden['vendedor_nombre'] ?></p>
        </div>
        
        <table>
            <tr>
                <th>Producto</th>
                <th>Cant</th>
                <th>P.Unit</th>
                <th>Total</th>
            </tr>
            <?php
            $total = 0;
            while ($row = $productos->fetch_assoc()):
                $subtotal = $row['cantidad'] * $row['precio_unitario'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?= substr($row['nombre_producto'], 0, 15) ?></td>
                <td><?= $row['cantidad'] ?></td>
                <td>$<?= number_format($row['precio_unitario'], 2) ?></td>
                <td>$<?= number_format($subtotal, 2) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        
        <div class="total">
            TOTAL: $<?= number_format($total, 2) ?>
        </div>
        
        <div class="footer">
            <p>¡Gracias por su compra!</p>
            <p>*** Venta final ***</p>
            <p>www.papeleriacrea.com</p>
        </div>
    </div>
    
    <button class="btn-print no-print" onclick="window.print()">Imprimir Ticket</button>
    <a href="mis_compras.php" class="no-print" style="display: block; text-align: center;">Volver a mis compras</a>
</body>
</html>
<?php
$conexion->close();
?>