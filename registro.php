<?php
session_start();
require_once "views/conexion.php"; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre'] ?? '';
    $usuario = $_POST['usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    if ($contrasena === $confirmar && !empty($usuario) && !empty($nombre)) {
        // Verificar si ya existe
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = ?");
        $stmt->execute(params: [$usuario]);

        if ($stmt->fetchColumn() > 0) {
            $error = "Ese nombre de usuario ya existe.";
        } else {
            $hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $rol = "Trabajador"; 
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, usuario, contrasena, rol) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombre, $usuario, $hash, $rol]);
            $_SESSION['registro_exitoso'] = true;
            header("Location: ../tecno"); 
            exit();
        }
    } else {
        $error = "Las contraseñas no coinciden o falta información.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - TecnoSoluciones</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(-45deg, #0a192f, #1e3c72, #2c5364, #0a192f);
            background-size: 400% 400%;
            animation: fondoAnimado 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        @keyframes fondoAnimado {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            display: flex;
            background-color: #ffffff;
            border-radius: 18px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 850px;
            max-width: 95%;
        }

        .left {
            background-color: #1d3557;
            padding: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1;
        }

        .left img {
            width: 180px;
            height: 180px;
            border-radius: 20px;
            object-fit: cover;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .right {
            padding: 60px 50px;
            flex: 1.2;
            background-color: #f9f9f9;
        }

        h2 {
            margin-bottom: 25px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 24px;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 14px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 15px;
        }

        button {
            background-color: #1d3557;
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            margin-top: 15px;
        }

        button:hover {
            background-color: #16324a;
        }

        .error {
            color: red;
            margin-top: 15px;
            font-size: 14px;
            text-align: center;
        }

        .login-link {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        .login-link a {
            color: #1d3557;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="left">
        <img src="views/login.png" alt="Logo Registro">
    </div>
    <div class="right">
        <h2>Crea una cuenta nueva</h2>
        <form method="post">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="contrasena" placeholder="Contraseña" required>
            <input type="password" name="confirmar" placeholder="Confirmar contraseña" required>
            <button type="submit">Registrarse</button>
        </form>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
        <div class="login-link">
            ¿Ya tienes cuenta? <a href="../tecno">Inicia sesión aquí</a>
        </div>
    </div>
</div>
</body>
</html>


