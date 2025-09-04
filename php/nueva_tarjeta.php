<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Datos Personales</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/nueva_direccion.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
 <h2><i class="fas fa-credit-card"></i> Registrar nueva tarjeta</h2>

  <form action="guardar_tarjeta.php" method="POST">

    <label for="nombre_titular">Nombre del Titular:</label><br>
    <input type="text" name="nombre_titular" required><br><br>

    <label for="numero_tarjeta">Número de Tarjeta:</label><br>
    <input type="text" name="numero_tarjeta" maxlength="20" required><br><br>

    <label for="fecha_expiracion">Fecha de Expiración (MM/AA):</label><br>
    <input type="text" name="fecha_expiracion" maxlength="5" required><br><br>

    <label for="codigo_clave">CVV:</label><br>
    <input type="text" name="codigo_clave" maxlength="3" required><br><br>

    <input type="submit" value="Guardar Tarjeta">
  </form>

    <footer class="pie-pagina">
        <p>Papelería Crea+ &copy; <?= date('Y') ?> - Dibuja, Diseña & Crea Sin Límites.</p>
    </footer>
    <script src="../js/Funciones_Js.js"></script>
</body>
</html>
