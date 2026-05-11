<?php
session_start();
require_once("conexion.php");

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
    $res = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($res) > 0) {

        $user = mysqli_fetch_assoc($res);

        if (hash('sha256', $password) == $user['password']) {

            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['rol'] = $user['rol'];
            $_SESSION['mostrar_bienvenida'] = true;

            header("Location: listar.php");
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no existe";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            background: linear-gradient(to bottom, #87CEFA 0%, #40E0D0 50%, #90EE90 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* TARJETA */
        .login-box {
            background: #f5f5f5;
            padding: 40px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        /* TITULO */
        .login-box h2 {
            text-align: center;
            color: #1b7f6b;
            margin-bottom: 20px;
        }

        /* INPUTS */
        .login-box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
        }

        /* BOTON */
        .login-box button {
            width: 100%;
            padding: 12px;
            background: #1b9e8a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-box button:hover {
            background: #157a6a; 
        }

        /* ERROR */
        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <div style="text-align:center; margin-bottom:20px;">
            <img src="img/logo-plastypetco.png" style="width:80px; margin-bottom:10px; opacity:0.6;">

            <h2 style="margin:0; color:#1b7f6b;">Ingreso al sistema</h2>

            <p style="font-size:14px; color:#555;">
                Bienvenido al sistema de gestión RRHH - SST
            </p>
        </div>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
        </form>
    </div>

</body>

</html>