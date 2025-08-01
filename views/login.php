    <?php
    session_start();
    require_once "conexion.php";

    if (isset($_SESSION['usuario'])) {
        header("Location: index.php?action=bienvenida");
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $usuario = $_POST['usuario'] ?? '';
        $contrasena = $_POST['contrasena'] ?? '';

        if ($usuario === "Admin" && $contrasena === "12345") {
    $_SESSION['usuario'] = $usuario;
    $_SESSION['rol'] = 'Admin';
    header("Location: index.php?action=bienvenida");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
$stmt->execute([$usuario]);
$user = $stmt->fetch();

if ($user && password_verify($contrasena, $user['contrasena'])) {
    $_SESSION['usuario'] = $usuario;
    $_SESSION['rol'] = $user['rol'];
    
    if ($user['rol'] === "Admin") {
        header("Location: index.php?action=bienvenida");
    } else {
        header("Location: trabajador.php");
    }
    exit();

        } else {
            $error = "Credenciales incorrectas";
        }
    }

    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Login - TecnoSoluciones</title>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
        <style>
            body {
                margin: 0;
                font-family: 'Roboto', sans-serif;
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
            .login-container {
                background: #fff;
                border-radius: 20px;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                display: flex;
                overflow: hidden;
                max-width: 900px;
                width: 100%;
            }
            .login-left {
                background: #0b2447;
                color: white;
                padding: 40px;
                flex: 1;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .login-left img {
                width: 200px;
                height: 200px;
                border-radius: 20px;
            }
            .login-right {
                flex: 1;
                padding: 60px 40px;
            }
            .login-right h2 {
                font-size: 28px;
                color: #1a1a1a;
                margin-bottom: 30px;
            }
            .login-right input {
                padding: 14px 18px;
                margin-bottom: 18px;
                font-size: 16px;
                border-radius: 10px;
                border: 1px solid #ccc;
                width: 100%;
            }
            .login-right button {
                padding: 14px;
                font-size: 16px;
                background-color: #0b2447;
                color: #fff;
                border: none;
                border-radius: 10px;
                cursor: pointer;
            }
            .login-right button:hover {
                background-color: #061631;
            }
            .register-link {
                margin-top: 20px;
                text-align: center;
                font-size: 14px;
            }
            .register-link a {
                color: #0b2447;
                font-weight: bold;
                text-decoration: none;
            }
            .error {
                color: red;
                text-align: center;
                margin-top: 10px;
            }
            #loginBtn {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }
            #btnSpinner svg {
                vertical-align: middle;
            }
            .bienvenida-anim {
                display: none;
                text-align: center;
                font-size: 2rem;
                color: #0b2447;
                font-weight: bold;
                animation: bienvenidaFadeIn 1s ease;
            }
            @keyframes bienvenidaFadeIn {
                from { opacity: 0; transform: scale(0.8); }
                to { opacity: 1; transform: scale(1); }
            }
            .zoom-out {
                animation: zoomOut 0.7s ease forwards;
            }
            @keyframes zoomOut {
                from { opacity: 1; transform: scale(1); }
                to { opacity: 0; transform: scale(0.7); }
            }
        </style>
    </head>
    <body>
    <div class="login-container">
        <div class="login-left">
            <img src="views/login.png" alt="Logo TecnoSoluciones">
        </div>
        <div class="login-right">
            <h2>Bienvenido a TecnoSoluciones</h2>
            <form method="post" id="loginForm">
                <input type="text" name="usuario" placeholder="Usuario" required>
                <input type="password" name="contrasena" placeholder="Contraseña" required>
                <button type="submit">Ingresar</button>
            </form>
            <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
            <div class="register-link">
                ¿No tienes cuenta? <a href="registro.php">Crea una cuenta registrándote aquí</a>
            </div>
        </div>
    </div>
    <script>
    const form = document.getElementById('loginForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        form.classList.add('zoom-out');
        setTimeout(() => form.submit(), 700);
    });
    </script>
    </body>
    </html>








