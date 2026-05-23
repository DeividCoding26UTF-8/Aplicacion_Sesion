<?php
session_start();

include("conexion.php");

$error = "";

if(isset($_SESSION['usuario'])){
    header("Location: dashboard.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    // Seleccionamos todo, incluyendo la nueva columna 'rol'
    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND clave='$clave'";
    $resultado = $conexion->query($sql);

    if($resultado->num_rows > 0){
        $fila_usuario = $resultado->fetch_assoc();
        
        // AQUÍ SE CREAN LAS VARIABLES DE SESIÓN
        $_SESSION['usuario'] = $usuario;
        $_SESSION['rol'] = $fila_usuario['rol']; // Guardamos 'admin' o 'vendedor'

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<div class="login-box">
    <h2>Iniciar sesión</h2>

    <?php
    if($error!=""){
        echo "<p class='error'>$error</p>";
    }
    ?>

    <form method="POST">
        <input name="usuario" placeholder="Usuario" required>
        <input type="password" name="clave" placeholder="Contraseña" required>
        
        <button>Ingresar</button>
    </form>

</div>

</body>
</html>