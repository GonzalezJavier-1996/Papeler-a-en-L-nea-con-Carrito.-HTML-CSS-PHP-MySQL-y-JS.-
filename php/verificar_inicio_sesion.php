<?php
session_start();
$server   = "localhost";
$user     = "root";
$password = "";
$bd       = "proyecto_final_baseDatos";

// Establecer la conexión con la base de datos
$conexion = new mysqli($server, $user, $password, $bd);
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['correo'];
    $contrasena = md5($_POST['password']);

    $query = "SELECT id_cliente, correo, contrasena FROM clientes WHERE correo = ?";
    $stmt = mysqli_prepare($conexion, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $usuario);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            // Obtener el resultado
            mysqli_stmt_bind_result($stmt, $id_registro, $correo, $hashed_password);
            mysqli_stmt_fetch($stmt);

            if ($contrasena == $hashed_password) {
                // Iniciar sesión y almacenar el ID del usuario en la sesión
                $_SESSION['usuario_id'] = $id_registro;

                echo "<script>
                        alert('Inicio de sesión exitoso');
                        window.location.href = 'inicio.php';
                      </script>";
                exit();
            } else {
                echo "<script>
                        alert('Contraseña incorrecta');
                        window.location.href ='/proyecto_final_bd/index.html';
                      </script>";
                exit();
            }
        } else {
            echo "<script>
                    alert('Usuario no encontrado');
                    window.location.href ='/proyecto_final_bd/index.html';
                  </script>";
            exit();
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error en la consulta: " . mysqli_error($conexion);
    }
}

mysqli_close($conexion);
?>
