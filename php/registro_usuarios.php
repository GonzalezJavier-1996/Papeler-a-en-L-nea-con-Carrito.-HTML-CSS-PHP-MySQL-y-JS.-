<?php
$server   = "localhost";
$user     = "root";
$password = "";
$bd       = "proyecto_final_baseDatos";
$conexion = new mysqli($server, $user, $password, $bd);
if ($conexion -> connect_error){
    die("Conexión Fallida");
}
$nombre = $_POST['nombre'];
$apellido_pa = $_POST['apellido_paterno'];
$apellido_ma = $_POST['apellido_materno'];
$telefono = $_POST['num_tel'];
$correo = $_POST['correo'];
$password = md5($_POST['password']);

$sql1 = "INSERT INTO clientes(nombre, apellido_pa, apellido_ma, num_celular, correo, contrasena)
        VALUES(?,?,?,?,?,?)";
$stmt1 = $conexion->prepare($sql1);
$stmt1->bind_param("ssssss", $nombre, $apellido_pa, $apellido_ma, $telefono, $correo, $password);
$result1 = $stmt1->execute();
if ($result1) {
    echo "<script>alert('Datos enviados correctamente.'); window.location.href='../paginas_principales/index.html';</script>";
} else {
    echo "<script>alert('Error al registrar: " . $conexion->error . "'); window.history.back();</script>";
}
$stmt1->close();
$stmt2->close();
$conexion->close();
?>
