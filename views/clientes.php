<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Conexión PDO
$host = "localhost";
$dbname = "tecnosoluciones";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Variables de control
$modo_modificar = false;
$cliente_editar = ['id' => '', 'nombre' => '', 'apellido' => '', 'correo' => '', 'telefono' => '', 'ciudad' => '', 'distrito' => '', 'edad' => ''];

// Insertar cliente
if (isset($_POST['insertar'])) {
    if (
        !empty($_POST['nombre']) &&
        !empty($_POST['apellido']) &&
        !empty($_POST['correo']) &&
        !empty($_POST['telefono']) &&
        !empty($_POST['ciudad']) &&
        !empty($_POST['distrito']) &&
        !empty($_POST['edad'])
    ) {
        $stmt = $pdo->prepare("INSERT INTO clientes (nombre, apellido, correo, telefono, ciudad, distrito, edad) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['nombre'], $_POST['apellido'], $_POST['correo'], $_POST['telefono'],
            $_POST['ciudad'], $_POST['distrito'], $_POST['edad']
        ]);
        header("Location: clientes.php?reporte=1");
        exit;
    } else {
        $error = "Por favor, complete todos los campos .";
    }
}

// Botón EDITAR (cargar datos al formulario)
if (isset($_POST['editar']) && !empty($_POST['id'])) {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
    $stmt->execute([$id]);
    $cliente_editar = $stmt->fetch();
    $modo_modificar = true;
}

// Guardar cambios
if (isset($_POST['guardar']) && !empty($_POST['id'])) {
    $stmt = $pdo->prepare("UPDATE clientes SET nombre=?, apellido=?, correo=?, telefono=?, ciudad=?, distrito=?, edad=? WHERE id=?");
    $stmt->execute([
        $_POST['nombre'], $_POST['apellido'], $_POST['correo'], $_POST['telefono'],
        $_POST['ciudad'], $_POST['distrito'], $_POST['edad'],
        $_POST['id']
    ]);
    header("Location: clientes.php?reporte=1");
    exit;
}

// Mostrar reporte
$mostrar_reporte = isset($_POST['reporte']) || isset($_GET['reporte']);
$clientes = [];
if ($mostrar_reporte) {
    $stmt = $pdo->query("SELECT * FROM clientes");
    $clientes = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Clientes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
            background-color: #d3e0f7;
            margin: 40px auto;
            max-width: 850px;
            color: #18298a;
        }
        * {
            font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
        }
        h2, h3 {
            text-align: center;
            color: #18298a;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(24,41,138,0.08);
            margin-bottom: 30px;
        }
        input[type="text"], input[type="email"] {
            width: calc(50% - 10px);
            padding: 10px;
            margin: 5px 5px 15px 0;
            border: 1px solid #bfcbe6;
            border-radius: 8px;
            background: #f5f8ff;
            color: #18298a;
        }
        input[type="text"]::placeholder, input[type="email"]::placeholder {
            color: #8a99c7;
        }
        button {
            background-color: #B5EAEA;
            border: none;
            color: #18298a;
            padding: 10px 18px;
            margin: 5px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.2s;
        }
        button:hover {
            background-color: #7ed6df;
        }
        .editar-btn {
            background-color: #B5EAEA;
            color: #18298a;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            box-shadow: none;
            margin: 0;
            transition: background 0.2s;
        }
        .editar-btn:hover {
            background-color: #7ed6df;
        }
        td form {
            display: inline;
            margin: 0;
            padding: 0;
            box-shadow: none;
            background: none;
        }
        table {
            width: 100%;
            background-color: #fff;
            border-collapse: collapse;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(24,41,138,0.10);
        }
        th, td {
            text-align: left;
            padding: 10px 15px;
            border-bottom: 1px solid #c7d3ee;
        }
        th {
            background-color: #18298a;
            color: #fff;
        }
        tr:hover {
            background-color: #e6edfa;
        }
        .regresar {
            text-align: center;
            margin-top: 30px;
        }
        .regresar button {
            background-color: #e6edf8;
            color: #18298a;
            border: 2px solid #bcd0ea;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            box-shadow: none;
            padding: 8px 18px;
            margin-top: 0;
            transition: background 0.2s, border 0.2s;
        }
        .regresar button:hover {
            background-color: #d3e0f7;
            border-color: #a9bfe6;
        }
        .regresar button.shrink {
            /* Eliminar animación shrink */
        }
        .pdf-form {
            text-align: right;
            margin-top: 10px;
        }
        .pdf-form button {
            background-color: #18298a;
            color: #fff;
        }
        .pdf-form button:hover {
            background-color: #101c5c;
        }
        /* Botones personalizados */
        .btn-insertar, .btn-guardar, .botones button {
            background-color: #B5EAEA;
            color: #18298a;
        }
        .btn-insertar:hover, .btn-guardar:hover, .botones button:hover {
            background-color: #7ed6df;
        }
        .btn-reporte {
            background-color: #18298a;
            color: #fff;
        }
        .btn-reporte:hover {
            background-color: #101c5c;
        }
        .btn-pdf {
            background-color: #ff9800;
            color: #fff;
        }
        .btn-pdf:hover {
            background-color: #e68900;
        }
        .btn-cancelar {
            background-color: #b0b8c9;
            color: #18298a;
        }
        .btn-cancelar:hover {
            background-color: #8a99c7;
        }
        /* Animación fade-in para el formulario de edición */
        .fade-in {
            animation: fadeIn 0.7s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-out {
            animation: fadeOut 0.7s ease forwards;
        }
        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(20px); }
        }
        .botones {
            display: flex;
            gap: 16px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h2>Gestión de Clientes</h2>

    <?php if (isset($error)): ?>
        <div style="background: #ffe0e0; color: #c0392b; border: 1px solid #e17055; border-radius: 8px; padding: 12px; margin-bottom: 18px; text-align: center; font-weight: 500; font-size: 16px;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="post" id="clienteForm"<?php if ($modo_modificar) echo " class='fade-in'"; ?>>
        <input type="hidden" name="id" value="<?= $cliente_editar['id'] ?>">
        
        <input type="text" name="nombre" placeholder="Nombre" value="<?= $cliente_editar['nombre'] ?>">
        <input type="text" name="apellido" placeholder="Apellido" value="<?= $cliente_editar['apellido'] ?>">
        
        <input type="email" name="correo" placeholder="Correo" value="<?= $cliente_editar['correo'] ?>">
        <input type="text" name="telefono" placeholder="Teléfono" value="<?= $cliente_editar['telefono'] ?>"><br>
        
        <input type="text" name="ciudad" placeholder="Ciudad" value="<?= $cliente_editar['ciudad'] ?>">
        <input type="text" name="distrito" placeholder="Distrito" value="<?= $cliente_editar['distrito'] ?>">
        <input type="text" name="edad" placeholder="Edad" value="<?= $cliente_editar['edad'] ?>"><br>
        
        <?php if ($modo_modificar): ?>
            <button type="submit" name="guardar">Guardar cambios</button>
            <a href="clientes.php?reporte=1"><button type="button">Cancelar</button></a>
        <?php else: ?>
            <div class="botones">
                <button type="submit" name="insertar">Insertar</button>
                <button type="submit" name="reporte">Reportar</button>
                <a href="generar_pdf.php" download>
                    <button type="button">Generar PDF</button>
                </a>
                <a href="generarexcel.php" download>
                    <button type="button">Descargar Excel</button>
                </a>
                <a href="generar_csv.php" download>
                <button type="button">Generar CSV</button>
                </a>
            </div>
        <?php endif; ?>
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animación fade-out al presionar 'Volver al menú'
        var volverBtn = document.querySelector('.regresar button');
        if (volverBtn) {
            volverBtn.addEventListener('click', function(e) {
                e.preventDefault();
                document.body.classList.add('fade-out');
                setTimeout(function() {
                    window.location.href = '../index.php';
                }, 700);
            });
        }
    });
    </script>

    <?php if ($mostrar_reporte && !$modo_modificar): ?>
        <h3>Reporte de Clientes</h3>
        <table>
            <tr>
                <th>ID</th><th>Nombre</th><th>Apellido</th><th>Correo</th><th>Teléfono</th><th>Ciudad</th><th>Distrito</th><th>Edad</th><th>Editar</th>
            </tr>
            <?php if (count($clientes) > 0): ?>
                <?php foreach ($clientes as $cli): ?>
                <tr>
                    <td><?= $cli['id'] ?></td>
                    <td><?= $cli['nombre'] ?></td>
                    <td><?= $cli['apellido'] ?></td>
                    <td><?= $cli['correo'] ?></td>
                    <td><?= $cli['telefono'] ?></td>
                    <td><?= $cli['ciudad'] ?></td>
                    <td><?= $cli['distrito'] ?></td>
                    <td><?= $cli['edad'] ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $cli['id'] ?>">
                            <button type="submit" name="editar" class="editar-btn">Editar</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="9" style="text-align:center;">Sin clientes registrados</td></tr>
            <?php endif; ?>
        </table>
    <?php endif; ?>

    <div class="regresar">
        <a href="../index.php">
            <button type="button">Volver al menú</button>
        </a>
    </div>
</body>
</html>
