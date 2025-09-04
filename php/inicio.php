<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../paginas_principales/index.html');
    exit();
}

$conexion = new mysqli("localhost", "root", "", "proyecto_final_baseDatos");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papelería Crea+ Inicio</title>
    <link rel="stylesheet" href="../css/inicio1.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chewy&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Chewy&family=Dancing+Script:wght@400..700&family=DynaPuff:wght@400..700&family=Luxurious+Roman&family=Montserrat:ital,wght@0,500;1,500&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Playwrite+GB+S:ital,wght@0,100..400;1,100..400&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header-principal">
        <div class="contenedor-header">
            <h1>Catálogo De Productos</h1>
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
        <?php include("mostrar_productos.php"); ?>
    </main>
    <div class="cart-bubble" onclick="resumen_compra()">
    <i class="fas fa-shopping-cart"></i>
    <div class="cart-count" id="cartCount"><?= isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0 ?></div>
</div>
    
    <footer class="pie-pagina">
        <p>Papelería Crea+ &copy; <?= date('Y') ?> - Dibuja, Diseña & Crea Sin Límites.</p>
    </footer>
    <script src="../js/Funciones_Js.js"></script>
</body>
</html>