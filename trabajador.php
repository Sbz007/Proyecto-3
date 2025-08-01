<?php
session_start();
$host = "localhost";
$dbname = "tecnosoluciones";
$user = "root";
$pass = "";

if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] !== 'Trabajador' && $_SESSION['rol'] !== 'Trabajadora')) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['proyectos'])) {
    $_SESSION['proyectos'] = [
        ['nombre' => 'Login seguro', 'avance' => 100, 'estado' => 'Realizado'],
        ['nombre' => 'Base de datos de clientes', 'avance' => 75, 'estado' => 'En proceso'],
        ['nombre' => 'Gestión de proyectos', 'avance' => 50, 'estado' => 'En proceso'],
        ['nombre' => 'Reportes PDF', 'avance' => 0, 'estado' => 'Por hacer'],
        ['nombre' => 'Diseño UI empresarial', 'avance' => 25, 'estado' => 'En proceso'],
        ['nombre' => 'Conexión PDO', 'avance' => 0, 'estado' => 'Por hacer'],
        ['nombre' => 'CRUD clientes', 'avance' => 100, 'estado' => 'Realizado'],
        ['nombre' => 'Kanban interactivo', 'avance' => 10, 'estado' => 'Por hacer']
    ];
}

function isActive($vista = '') {
    $page = $_GET['vista'] ?? '';
    if ($vista === '' && $page === '') return 'active';
    return (strtolower($page) === strtolower($vista)) ? 'active' : '';
}

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Trabajador</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: #eaf3fc;
        overflow-y: scroll; /* evita saltos al aparecer scroll */
    }

    .layout {
        display: flex;
        min-height: 100vh;
    }

    .sidebar {
        width: 270px;
        background: #fff;
        border-top-right-radius: 18px;
        border-bottom-right-radius: 18px;
        box-shadow: 2px 0 16px rgba(0,0,0,0.08);
        display: flex;
        flex-direction: column;
        position: sticky; /* se mantiene visible en scroll */
        top: 0;
        height: 97.5vh;
        overflow-y: auto; /* habilita desplazamiento si se llena */
        padding-top: 24px;
    }

    .sidebar .logo {
        margin-left: 32px;
        margin-bottom: 32px;
        font-size: 1.5rem;
        font-weight: 700;
        color: #1a237e;
    }

    .nav-links {
        flex: 1;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar li {
        margin-bottom: 8px;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        color: #1a237e;
        text-decoration: none;
        padding: 14px 0 14px 32px;
        font-size: 1.1rem;
        border-radius: 0 24px 24px 0;
        font-weight: 500;
        transition: background 0.2s, color 0.2s;
    }

    .sidebar a i {
        margin-right: 16px;
        font-size: 1.2rem;
    }

    .sidebar a.active,
    .sidebar a:hover {
        background: #1436a3;
        color: #fff;
    }

    .main-content {
        flex: 1;
        padding: 32px 40px;
        background: linear-gradient(180deg, #eaf3fc 0%, #d2e2f6 100%);
        border-top-left-radius: 18px;
        border-bottom-left-radius: 18px;
    }

    .main-header {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-bottom: 24px;
    }

    .main-header .user {
        display: flex;
        align-items: center;
        font-size: 1.2rem;
        font-weight: 600;
        color: #1a237e;
    }

    .main-header .user i {
        font-size: 2rem;
        margin-right: 12px;
    }

    .dashboard-row, .dashboard-banner {
        display: flex;
        gap: 24px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .dashboard-banner {
        background: linear-gradient(90deg, #eafcbb 0%, #d6f7a3 100%);
        border-radius: 18px;
        padding: 18px 32px;
        align-items: center;
    }

    .user-card, .dashboard-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 16px rgba(26,35,126,0.10);
        padding: 18px 24px;
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 260px;
        min-height: 120px;
        font-size: 1.05rem;
        font-weight: 500;
    }

    .dashboard-card.green {
        background: linear-gradient(120deg, #e6f7d9 0%, #b6e2a1 100%);
    }

    .dashboard-card.yellow {
        background: linear-gradient(120deg, #fffbe6 0%, #f9f7a1 100%);
    }

    .dashboard-card.blue {
        background: linear-gradient(120deg, #e3f0ff 0%, #b6d0fa 100%);
    }

    .card-icon {
        width: 40px;
    }

    .fade-in-slide-up {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 0.6s ease-out forwards;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .proyectos-tabla {
        width: 100%;
        border-collapse: collapse;
        background-color: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        margin-top: 24px;
    }

    .proyectos-tabla th, .proyectos-tabla td {
        padding: 14px 18px;
        text-align: left;
    }

    .proyectos-tabla th {
        background-color: #1436a3;
        color: #fff;
        font-weight: 600;
    }

    .proyectos-tabla tr:nth-child(even) {
        background-color: #f5f9ff;
    }

    .proyectos-tabla tr:hover {
        background-color: #e0ecff;
    }

    .avance-barra {
        height: 12px;
        background: #d0d0d0;
        border-radius: 6px;
        overflow: hidden;
    }

    .avance-barra .relleno {
        height: 100%;
        background: #26e07f;
        transition: width 0.5s ease;
    }

    @media (max-width: 900px) {
        .layout {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            border-radius: 0;
            height: auto;
            position: relative;
        }

        .main-content {
            padding: 16px;
            border-radius: 0;
        }

        .dashboard-row {
            flex-direction: column;
        }
    }
</style>

</head>
<body>
<div class="layout">
    <aside class="sidebar">
    <div class="logo">Tecnosoluciones</div>
    <nav class="nav-links">
        <ul>
            <li><a href="trabajador.php" class="<?php echo isActive(''); ?>"><i class="fa fa-home"></i>Inicio</a></li>
            <li><a href="?vista=clientes" class="<?php echo isActive('clientes'); ?>"><i class="fa fa-globe"></i>Clientes</a></li>
            <li><a href="?vista=avance de proyectos" class="<?php echo isActive('avance de proyectos'); ?>"><i class="fa fa-percent"></i>Avance de Proyectos</a></li>
            <li><a href="?vista=kanban" class="<?php echo isActive('kanban'); ?>"><i class="fa fa-th-large"></i>Kanban</a></li>
            <li><a href="?vista=estado y cuenta" class="<?php echo isActive('estado y cuenta'); ?>"><i class="fa fa-dollar-sign"></i>Estado y Cuenta</a></li>
        </ul>
    </nav>
        <div class="sidebar-footer">
    <ul>
        <li><a href="?vista=ayuda"><i class="fa fa-question-circle"></i>Ayuda</a></li>
        <li><a href="logout.php"><i class="fa fa-sign-out-alt"></i>Cerrar sesión</a></li>
    </ul>
</div>

</aside>


    <main class="main-content">
        <div class="main-header">
            <div class="user">
                <i class="fa-solid fa-circle-user"></i>
                ¡Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!
            </div>
        </div>

        <?php $vista = strtolower($_GET['vista'] ?? ''); ?>
        <?php if ($vista === '' || $vista === 'inicio'): ?>
            <div class="fade-in-slide-up">
                <div class="dashboard-banner">
                    <img src="https://img.icons8.com/color/96/000000/news.png" class="card-icon" />
                    <span class="banner-text">¡Mantente informado con las novedades más recientes!</span>
                </div>
                <div class="dashboard-row">
                    <div class="user-card">
                        <i class="fa-solid fa-circle-user"></i>
                        <div>
                            <div class="user-role">Trabajador(a)</div>
                            <div class="user-group">Grupo: <b>Tecnosoluciones</b></div>
                            <div class="user-boss">Jefe directo: <b>hnvnvid</b></div>
                        </div>
                    </div>
                    <div class="dashboard-card green">
                        <img src="https://img.icons8.com/ios-filled/50/26e07f/clock--v1.png" class="card-icon"/>
                        <div>Mi tiempo: ¡Marca y gestiona tu asistencia fácil!</div>
                    </div>
                    <div class="dashboard-card green">
                        <img src="https://img.icons8.com/ios-filled/50/26e07f/help.png" class="card-icon"/>
                        <div>Mesa de Ayuda: ¡Resuelve tus dudas e incidencias!</div>
                    </div>
                </div>
                <div class="dashboard-row">
                    <div class="dashboard-card yellow">
                        <i class="fa fa-calendar-check" style="font-size:2rem;color:#26e07f;margin-right:16px;"></i>
                        <div>Mi Gestión: Vacaciones, descansos, etc. ¡Gestiona aquí!</div>
                    </div>
                    <div class="dashboard-card green">
                        <img src="https://img.icons8.com/ios-filled/50/26e07f/document--v1.png" class="card-icon"/>
                        <div>Mis Documentos: Boletas y documentos por firmar.</div>
                    </div>
                    <div class="dashboard-card blue">
                        <div>
                            <b>¡Impulsa tu desarrollo!</b><br><br>
                            Conoce las herramientas que tenemos para ti.
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif ($vista === 'avance de proyectos'): ?>
            <div class="fade-in-slide-up">
                <h2>Avance de Proyectos</h2>
                <table class="proyectos-tabla">
                    <thead>
                        <tr>
                            <th>Proyecto</th>
                            <th>Avance</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['proyectos'] as $p): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                                <td>
                                    <?php echo $p['avance']; ?>%
                                    <div class="avance-barra">
                                        <div class="relleno" style="width: <?php echo $p['avance']; ?>%"></div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($p['estado']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php elseif ($vista === 'clientes'): ?>
    <div class="fade-in-slide-up">
        <h2>Clientes Registrados</h2>
        <?php
        // Conexión a la base de datos
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->query("SELECT id, nombre, apellido, correo, telefono, ciudad, distrito, edad FROM CLIENTES");
            $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "<p>Error al conectar a la base de datos: " . htmlspecialchars($e->getMessage()) . "</p>";
            $clientes = [];
        }
        ?>

        <table class="proyectos-tabla">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Ciudad</th>
                    <th>Distrito</th>
                    <th>Edad</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $c): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($c['id']); ?></td>
                        <td><?php echo htmlspecialchars($c['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($c['apellido']); ?></td>
                        <td><?php echo htmlspecialchars($c['correo']); ?></td>
                        <td><?php echo htmlspecialchars($c['telefono']); ?></td>
                        <td><?php echo htmlspecialchars($c['ciudad']); ?></td>
                        <td><?php echo htmlspecialchars($c['distrito']); ?></td>
                        <td><?php echo htmlspecialchars($c['edad']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php elseif ($vista === 'kanban'): ?>
    <div class="fade-in-slide-up">
        <h2>Diagrama Kanban</h2>
        <p style="color: #666; margin-bottom: 20px;"></p>   
        
        <div class="kanban" style="display: flex; justify-content: space-between; gap: 20px; margin-top: 30px;">
            <?php 
            $columnas = ['Por hacer', 'En proceso', 'Realizado'];
            foreach ($columnas as $col): 
            ?>
                <div class="columna" style="width: 30%; background: #f5f8ff; padding: 20px; border-radius: 12px; min-height: 300px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <h3 style="background: #1436a3; color: white; padding: 10px; border-radius: 8px; font-weight: 600; margin-top: 0;"><?php echo $col; ?></h3>
                    <?php foreach ($_SESSION['proyectos'] as $p): ?>
                        <?php if ($p['estado'] === $col): ?>
                            <div class="proyecto" style="background: #ffffff; margin: 10px 0; padding: 12px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); border: 1px solid #eef2f7;">
                                <?php echo htmlspecialchars($p['nombre']); ?>
                                <div style="margin-top: 8px; font-size: 0.9em; color: #666;">
                                    Avance: <?php echo $p['avance']; ?>%
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php elseif ($vista === 'estado y cuenta'): ?>

<div class="fade-in-slide-up">
    <h2>Cuenta Cliente y Estado</h2>
    <?php
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->query("SELECT id, nombre, apellido FROM clientes");
        $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<p>Error al obtener los datos: " . htmlspecialchars($e->getMessage()) . "</p>";
        $registros = [];
    }

    // Si no está definido, crear un estado de ejemplo (esto debería hacerse desde admin.php)
    if (!isset($_SESSION['estado_clientes'])) {
        $_SESSION['estado_clientes'] = [
            1 => 'Activo',
            2 => 'Inactivo',
            3 => 'Pendiente',
            // etc.
        ];
    }
    ?>

    <table class="proyectos-tabla">
        <thead>
            <tr>
                <th>Cuenta</th>
                <th>Cliente</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($registros)): ?>
                <tr><td colspan="3">No hay registros disponibles.</td></tr>
            <?php else: ?>
                <?php foreach ($registros as $r): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['id']); ?></td>
                        <td><?php echo htmlspecialchars($r['nombre'] . ' ' . $r['apellido']); ?></td>
                        <td>
                            <?php
                                $id = $r['id'];
                                echo htmlspecialchars($_SESSION['estado_clientes'][$id] ?? 'Sin estado');
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php elseif ($vista === 'ayuda'): ?>
            <div class="fade-in-slide-up">
                <h2>Centro de Ayuda</h2>
                <p>¿Tienes dudas o necesitas asistencia? Aquí puedes encontrar respuestas.</p>
                <ul>
                    <li>📄 Revisa los <strong>manuales del trabajador</strong></li>
                    <li>📧 Contacta a soporte interno</li>
                    <li>🧠 Accede a preguntas frecuentes (FAQ)</li>
                </ul>
<?php endif; ?>
    </main>
</div>
</body>
</html>