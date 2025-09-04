<?php
// Conexión a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'proyecto_final_baseDatos');
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Sesión y usuario
session_start();
$id_usuario = $_SESSION['usuario_id'];

// Datos del cliente
$sql = "SELECT 
            c.id_cliente,
            c.nombre AS nombre_cliente,
            c.apellido_pa,
            c.apellido_ma,
            c.num_celular,
            c.correo
        FROM clientes c
        WHERE c.id_cliente = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$datos_usuario = $resultado->num_rows > 0 ? $resultado->fetch_assoc() : null;

// Direcciones
$sql_direcciones = "SELECT 
    d.id_direccion,
    d.calle,
    d.num_interior,
    d.num_exterior,
    d.piso_depto,
    d.colonia,
    d.ciudad,
    d.municipio,
    d.codigo_postal,
    d.es_principal
FROM direcciones_clientes d
WHERE d.id_cliente = ?";

$stmt_direcciones = $conexion->prepare($sql_direcciones);
$stmt_direcciones->bind_param("i", $id_usuario);
$stmt_direcciones->execute();
$direcciones = $stmt_direcciones->get_result();

// Tarjetas
$sql_tarjetas = "SELECT nombre_titular, numero_tarjeta, fecha_expiracion 
                 FROM tarjetas_usuarios 
                 WHERE id_cliente = ?";

$stmt_tarjetas = $conexion->prepare($sql_tarjetas);
$stmt_tarjetas->bind_param("i", $id_usuario);
$stmt_tarjetas->execute();
$tarjetas = $stmt_tarjetas->get_result();

// Cerrar conexiones
$stmt->close();
$stmt_tarjetas->close();
$stmt_direcciones->close();
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Datos Personales</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/mis_datos1.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Chewy&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Noto+Sans&display=swap" rel="stylesheet">
</head>
<body>

<header class="header-principal">
    <div class="contenedor-header">
        <h1>Mis Datos Personales</h1>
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
<body>
    <div class="contenedor-principal">
       <div class="container">
    <?php if ($datos_usuario): ?>
    <!-- Datos del usuario -->
    <table>
        <tr><th colspan="2">Datos del Usuario</th></tr>
        <tr><td>Nombre:</td><td><?= htmlspecialchars($datos_usuario['nombre_cliente'] . ' ' . $datos_usuario['apellido_pa'] . ' ' . $datos_usuario['apellido_ma']) ?></td></tr>
        <tr><td>Teléfono:</td><td><?= htmlspecialchars($datos_usuario['num_celular']) ?></td></tr>
        <tr><td>Correo:</td><td><?= htmlspecialchars($datos_usuario['correo']) ?></td></tr>
    </table>

    <!-- Direcciones -->
    <div class="direcciones_usuario"> 
        <h2>Direcciones Registradas</h2>
        <table>
            <tr>
                <th>Calle</th>
                <th>Num. Ext</th>
                <th>Num. Int</th>
                <th>Piso/Depto</th>
                <th>Colonia</th>
                <th>Código Postal</th>
                <th>Ciudad</th>
                <th>Municipio</th>
                <th>¿Principal?</th>
                <th>Acción</th>
            </tr>
            <?php while ($dir = $direcciones->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($dir['calle']) ?></td>
                    <td><?= htmlspecialchars($dir['num_exterior']) ?></td>
                    <td><?= htmlspecialchars($dir['num_interior']) ?></td>
                    <td><?= htmlspecialchars($dir['piso_depto']) ?></td>
                    <td><?= htmlspecialchars($dir['colonia']) ?></td>
                    <td><?= htmlspecialchars($dir['codigo_postal']) ?></td>
                    <td><?= htmlspecialchars($dir['ciudad']) ?></td>
                    <td><?= htmlspecialchars($dir['municipio']) ?></td>
                    <td class="principal-status"><?= $dir['es_principal'] ? '✅ Sí' : 'No' ?></td>
                    <td>
                        <?php if (!$dir['es_principal']): ?>
                            <button class="cambiar-principal" data-id="<?= $dir['id_direccion'] ?>">Seleccionar dirección</button>
                        <?php else: ?>
                            <strong>Principal</strong>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <div class="centrar-boton">
            <a href="nueva_direccion.php"> + Agregar nueva dirección</a>
        </div>    
    </div>

    <!-- Tarjetas -->
    <div class="nueva_tarjeta">
        <h2>Tarjetas Registradas</h2>
        <?php if ($tarjetas->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Nombre del Titular</th>
                    <th>Número de Tarjeta</th>
                    <th>Expira</th>
                </tr>
                <?php while ($t = $tarjetas->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['nombre_titular']) ?></td>
                        <td>**** **** **** <?= htmlspecialchars(substr($t['numero_tarjeta'], -4)) ?></td>
                        <td><?= htmlspecialchars($t['fecha_expiracion']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No tienes tarjetas registradas.</p>
        <?php endif; ?>

        <!-- Botón siempre visible -->
        <div class="centrar-boton1">
            <a href="nueva_tarjeta.php"> + Agregar nueva tarjeta <i class="fa-solid fa-credit-card"></i></a>
        </div>  
    </div>

<?php else: ?>
    <p style="color:red;">No se encontraron datos del usuario.</p>
<?php endif; ?>
</div>

<script src="Funciones_Js.js"></script>
<script>
document.querySelectorAll('.cambiar-principal').forEach(boton => {
    boton.addEventListener('click', function () {
        const idDireccion = this.dataset.id;
        const formData = new FormData();
        formData.append('direccion_id', idDireccion);

        fetch('cambiar_direccion_principal.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.error || 'Error al cambiar la dirección.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('No se pudo conectar con el servidor.');
        });
    });
});
</script>
    </div>
</body>
</html>
