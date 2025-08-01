<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(to bottom right, #eaf0f8, #cbd7ea);
            color: #1a237e;
        }

        /* Barra superior */
        .header {
            background-color: #1a237e;
            color: white;
            padding: 16px 0;
            font-size: 1.5rem;
            font-weight: bold;
            text-align: center;
            letter-spacing: 1px;
        }

        h1 {
            margin-top: 50px;
            color: #1a237e;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 2rem;
        }

        .opciones {
            display: flex;
            justify-content: center;
            gap: 50px;
            margin-top: 60px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.12);
            padding: 20px;
            width: 220px;
            text-decoration: none;
            color: #1a237e;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .card img {
            width: 100%;
            border-radius: 6px;
        }

        .card h3 {
            margin-top: 12px;
            font-weight: bold;
        }

        .logout {
            margin-top: 40px;
            display: inline-block;
            background: #c62828;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .logout:hover {
            background: #b71c1c;
        }
    </style>
</head>
<body>

    <div class="header">TecnoSoluciones</div>

    <h1>Bienvenido <?php echo htmlspecialchars($_SESSION['usuario']); ?>, ¿a dónde desea ir?</h1>

    <div class="opciones">
        <a href="views/clientes.php" class="card">
            <img src="clientes.png" alt="Clientes">
            <h3>CLIENTES</h3>
        </a>

        <a href="views/proyectos.php" class="card">
            <img src="proyectos.png" alt="Proyectos">
            <h3>GESTIÓN DE PROYECTOS</h3>
        </a>
    </div>

    <a class="logout" href="logout.php">Cerrar sesión</a>

</body>
</html>


