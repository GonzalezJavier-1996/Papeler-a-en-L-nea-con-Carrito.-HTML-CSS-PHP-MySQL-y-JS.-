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
<form action="insertar_direcciones.php" method="POST">
    <label for="calle">Calle:</label>
    <input type="text" id="calle" name="calle" required><br>

    <label for="numero_interior">Número Interior:</label>
    <input type="text" id="numero_interior" name="numero_interior"><br>

    <label for="numero_exterior">Número Exterior:</label>
    <input type="text" id="numero_exterior" name="numero_exterior" required><br>

    <label for="piso_depto">Piso/Depto:</label>   
    <input type="text" id="piso_depto" name="piso_depto"><br>

    <label for="estado">Estado:</label>
    <select id="estado" name="estado" required>
    <option value="">-- Selecciona un estado --</option>
    <option value="Aguascalientes">Aguascalientes</option>
    <option value="Baja California">Baja California</option>
    <option value="Baja California Sur">Baja California Sur</option>
    <option value="Campeche">Campeche</option>
    <option value="Chiapas">Chiapas</option>
    <option value="Chihuahua">Chihuahua</option>
    <option value="CDMX">Ciudad de México</option>
    <option value="Coahuila">Coahuila</option>
    <option value="Colima">Colima</option>
    <option value="Durango">Durango</option>
    <option value="Estado de México">Estado de México</option>
    <option value="Guanajuato">Guanajuato</option>
    <option value="Guerrero">Guerrero</option>
    <option value="Hidalgo">Hidalgo</option>
    <option value="Jalisco">Jalisco</option>
    <option value="Michoacán">Michoacán</option>
    <option value="Morelos">Morelos</option>
    <option value="Nayarit">Nayarit</option>
    <option value="Nuevo León">Nuevo León</option>
    <option value="Oaxaca">Oaxaca</option>
    <option value="Puebla">Puebla</option>
    <option value="Querétaro">Querétaro</option>
    <option value="Quintana Roo">Quintana Roo</option>
    <option value="San Luis Potosí">San Luis Potosí</option>
    <option value="Sinaloa">Sinaloa</option>
    <option value="Sonora">Sonora</option>
    <option value="Tabasco">Tabasco</option>
    <option value="Tamaulipas">Tamaulipas</option>
    <option value="Tlaxcala">Tlaxcala</option>
    <option value="Veracruz">Veracruz</option>
    <option value="Yucatán">Yucatán</option>
    <option value="Zacatecas">Zacatecas</option>
</select>

    <label for="municipio">Delegación o Municipio:</label>
    <input type="text" id="municipio" name="municipio" required><br>

    <label for="codigo_postal">Código Postal:</label>
    <input type="text" id="codigo_postal" name="codigo_postal" required><br>

    <label for="colonia">Colonia:</label>
    <input type="text" id="colonia" name="colonia" required><br>

    <input type="submit" value="Registrar">
</form>

    <footer class="pie-pagina">
        <p>Papelería Crea+ &copy; <?= date('Y') ?> - Dibuja, Diseña & Crea Sin Límites.</p>
    </footer>
    <script src="../js/Funciones_Js.js"></script>
</body>
</html>
