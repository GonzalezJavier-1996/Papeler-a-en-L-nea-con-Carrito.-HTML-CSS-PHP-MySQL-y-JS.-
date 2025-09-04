<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papelería Crea+ Registro</title>
    <link rel="stylesheet" href="../css/registro.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chewy&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Chewy&family=Dancing+Script:wght@400..700&family=DynaPuff:wght@400..700&family=Luxurious+Roman&family=Montserrat:ital,wght@0,500;1,500&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Playwrite+GB+S:ital,wght@0,100..400;1,100..400&display=swap" rel="stylesheet">
</head>
<body>
<header>
        <div class="header-content">
            <div class="titulo-header">
                <h1 class="titulo">PAPELERÍA CREA +</h1>
                <h1 class="slogan">DIBUJA, DISEÑA & CREA SIN LÍMITES</h1>
            </div>
            <div class="logo-container">
                <img src="../imagenes/logo.png" alt="Papelería Crea+">
            </div>
        </div>
    </header>
    <form action="registro_usuarios.php" method="POST">
        <h2 class="titulo-formulario">Únete a la comunidad Crea +</h2>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required><br>
        
        <label for="apellido_paterno">Apellido Paterno:</label>
        <input type="text" name="apellido_paterno" required><br>
        
        <label for="apellido_materno">Apellido Materno:</label>
        <input type="text" id="apellido_materno" name="apellido_materno" required><br>
        
        <label for="num_tel">Número Telefonico:</label>
        <input type="text" name="num_tel" required><br>

        <label for="correo">Correo:</label>
        <input type="email" name="correo"  required><br>
        
        <div class="verContrasena">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" placeholder="Introduce tu contraseña" required>
            <i class="fas fa-eye" id="verContra1" onclick="verContra('password', 'verContra1')"></i>
        </div><br>

        <div class="verContrasena">
        <label for="confirmar_contrasena">Contraseña:</label>
            <input type="password" id="confirmar_contrasena" name="confirmar_contrasena" placeholder="Confirma tu contraseña" required>
            <i class="fas fa-eye" id="verContra2" onclick="verContra('confirmar_contrasena', 'verContra2')"></i>
        </div><br>
        <input type="submit" value="Registrar">
    </form>
    <footer class="pie-pagina">
        <p>Papelería Crea+ &copy; <?= date('Y') ?> - Dibuja, Diseña & Crea Sin Limites.</p>
    </footer>
    <script src="../js/Funciones_Js.js"></script>
</body>
</html>