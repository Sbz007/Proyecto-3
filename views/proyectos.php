<?php
session_start();

if (!isset($_SESSION['proyectos'])) {
    $_SESSION['proyectos'] = [
        ['nombre' => 'Login seguro', 'avance' => 100, 'estado' => 'Realizado'],
        ['nombre' => 'Base de datos de clientes', 'avance' => 75, 'estado' => 'En proceso'],
        ['nombre' => 'Gestión de proyectos', 'avance' => 50, 'estado' => 'En proceso'],
        ['nombre' => 'Reportes PDF', 'avance' => 0, 'estado' => 'Por hacer'],
        ['nombre' => 'Diseño UI empresarial', 'avance' => 25, 'estado' => 'En proceso'],
        ['nombre' => 'Conexión PDO', 'avance' => 0, 'estado' => 'Por hacer'],
        ['nombre' => 'CRUD clientes', 'avance' => 100, 'estado' => 'Realizado'],
        ['nombre' => 'Kanban interactivo', 'avance' => 10, 'estado' => 'Por hacer'],
    ];
}

$page = $_GET['vista'] ?? '';

function header_html($title = "Gestión de Proyectos") {
    echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><title>$title</title>
    <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap' rel='stylesheet'>
    <style>
    html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to bottom right, #cbd7ea, #cbd7ea);
        padding: 30px;
        text-align: center;
        color: #1a237e;
        box-sizing: border-box;
    }

    /* ENCABEZADO SUPERIOR */
    .header {
        background-color: #1a237e;
        color: white;
        padding: 16px 0;
        font-size: 1.5rem;
        font-weight: bold;
        text-align: center;
        letter-spacing: 1px;
        margin: -30px -30px 30px -30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }

    h2 {
        color: #1a237e;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    ul {
        list-style: none;
        padding: 0;
    }

    li {
        margin: 15px;
    }

    a {
        text-decoration: none;
        color: white;
        background: #283593;
        padding: 10px 20px;
        border-radius: 8px;
        display: inline-block;
        margin-top: 10px;
    }

    a:hover {
        background: #1a237e;
    }

    .kanban {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin-top: 30px;
    }

    .columna {
        width: 30%;
        background: #f5f8ff;
        padding: 20px;
        border-radius: 12px;
        min-height: 300px;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .columna h3 {
        background: #1a237e;
        color: white;
        padding: 10px;
        border-radius: 8px;
        font-weight: 600;
    }

    .proyecto {
        background: #ffffff;
        margin: 10px 0;
        padding: 12px;
        border-radius: 8px;
        cursor: grab;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        border: 1px solid #eef2f7;
    }

    .progreso {
        margin: 10px auto;
        font-weight: bold;
        max-width: 500px;
        background: #ffffff;
        padding: 10px;
        border-radius: 8px;
        color: #1a237e;
    }

    .tarea {
        margin: 18px auto;
        max-width: 420px;
        background: #ffffff;
        padding: 22px 18px;
        border-radius: 12px;
        text-align: left;
    }

    .tarea input[type='range'] {
        height: 8px;
        width: 100%;
    }

    .tarea span {
        font-size: 1.18rem;
    }

    .ventana {
        background-color: #ffffff;
        border: none;
        border-radius: 12px;
        width: 85%;
        margin: 0 auto;
        padding: 25px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    .ventana h2 {
        text-align: center;
        color: #1a237e;
        margin-bottom: 20px;
        font-weight: 600;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    th, td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid #cfd8dc;
        border-right: 1px solid #cfd8dc;
    }

    th {
        background-color: #1a237e;
        color: white;
        font-weight: 600;
    }
    
    th:last-child, td:last-child {
        border-right: none;
    }
    
    tbody tr:last-child td {
        border-bottom: none;
    }

    tr:nth-child(even) {
        background-color: #f0f4ff;
    }

    tr:hover {
        background-color: #e1ecff;
    }

    select {
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 1rem;
        background-color: #fff;
        font-family: 'Poppins', sans-serif;
    }

    button {
        margin-top: 25px;
        background-color: #1a237e;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
    }

    button:hover {
        background-color: #0d1540;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    #mensaje {
        margin-top: 15px;
        text-align: center;
        font-weight: 600;
        color: #1a237e;
        display: none;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 30px auto 0 auto;
        max-width: 320px;
        gap: 20px;
    }

    .form-actions .volver, .form-actions button {
        margin-top: 0;
    }

    .volver a {
        background-color: transparent;
        color: #1a237e;
        font-weight: 600;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 8px;
        transition: all 0.3s ease;
        border: 2px solid #c5d4e8;
    }
    
    .volver a:hover {
        background-color: #eaf0f8;
        border-color: #a8b9d3;
    }

    .volver {
        margin-top: 30px;
        display: inline-block;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 25px;
        max-width: 600px;
        margin: 30px auto;
    }

    .menu-grid a {
        background-color: #1a237e;
        color: white;
        padding: 25px 15px;
        border-radius: 12px;
        font-weight: bold;
        font-size: 1rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: all 0.3s cubic-bezier(.25,.8,.25,1);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .menu-grid a:hover {
        background-color: #0d1540;
        transform: scale(1.06) translateY(-8px);
        box-shadow: 0 12px 32px rgba(0,0,0,0.18);
        z-index: 2;
    }

    .menu-grid img {
        width: 64px;
        height: 64px;
        margin-bottom: 15px;
        filter: drop-shadow(0 2px 3px rgba(0,0,0,0.2));
    }

    .fade-in {
        animation: fadeIn 0.7s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .fade-out {
        animation: fadeOut 0.7s ease forwards;
    }
    @keyframes fadeOut {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(20px); }
    }

    </style>
    <script>
        let draggedItem;
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.proyecto').forEach(item => {
                item.setAttribute('draggable', 'true');

                item.addEventListener('dragstart', e => {
                    draggedItem = item;
                    setTimeout(() => item.style.display = 'none', 0);
                });

                item.addEventListener('dragend', e => {
                    setTimeout(() => item.style.display = 'block', 0);
                    draggedItem = null;
                });
            });

            document.querySelectorAll('.columna').forEach(col => {
                col.addEventListener('dragover', e => e.preventDefault());

                col.addEventListener('drop', e => {
                    if (draggedItem) {
                        col.appendChild(draggedItem);
                    }
                });
            });
        });

        // Animación fade-out al presionar 'Volver al menú'
        document.addEventListener('DOMContentLoaded', function() {
    var volverLinks = document.querySelectorAll('.volver a');
    volverLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const contenido = document.getElementById('contenido');
            contenido.classList.add('fade-out');
            setTimeout(function() {
                window.location.href = link.getAttribute('href');
            }, 700);
        });
    });
});
</script>
</head>
<body>
    <div class='header'>TecnoSoluciones</div>
    <div id='contenido' class='fade-in'>
";
}


// Asignación de tareas
if ($page === 'tareas') {
    header_html("Asignación de Tareas");
    echo "<div class='fade-in'>";
    echo "<h2>Asignación de Tareas</h2>";

    // Lista de tareas y usuarios
    $tareas = [
        'Implementar login seguro',
        'Diseñar base de datos en Workbench',
        'Crear interfaz CRUD de clientes',
        'Agregar validaciones a formularios',
        'Diseñar vista de reportes en PDF'
    ];
    $usuarios = ['Ayasta', 'Huamani', 'Rivas', 'Ramirez', 'Zorrilla'];

    // Guardar asignaciones
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach ($tareas as $i => $tarea) {
            if (isset($_POST["usuario_$i"])) {
                $_SESSION['asignaciones'][$i] = $_POST["usuario_$i"];
            }
        }
        echo "<div id='mensaje'>✅ Tareas asignadas correctamente.</div>";
    }

    // Mostrar formulario
    echo "<form method='post' id='tareasForm'>";
    foreach ($tareas as $i => $tarea) {
        $asignado = $_SESSION['asignaciones'][$i] ?? '';
        echo "<div class='tarea' style='display: flex; justify-content: space-between; align-items: center; gap: 15px;'>
                <span style='flex: 1;'>$tarea</span>
                <select name='usuario_$i' style='flex: 1;'>
                    <option value=''>-- Asignar --</option>";
        foreach ($usuarios as $u) {
            $selected = ($u === $asignado) ? "selected" : "";
            echo "<option value='$u' $selected>$u</option>";
        }
        echo "</select></div>";
    }
    echo "</form>";

    echo "<div class='form-actions'>";
    echo "<div class='volver'><a href='?'>Volver al menú</a></div>";
    echo "<button type='submit' form='tareasForm'>Guardar Asignaciones</button>";
    echo "</div>";
    
    echo "</div>";
    echo "</body></html>";


// Avance de proyectos
} elseif ($page === 'avance') {
    header_html("Avance de Proyectos");
    echo "<div class='fade-in'>";
    echo "<h2>Avance de Proyectos</h2>";

    // Procesar cambios de avance si se envía el formulario
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        foreach ($_SESSION['proyectos'] as $i => $p) {
            if (isset($_POST["avance_$i"])) {
                $nuevo_avance = max(0, min(100, intval($_POST["avance_$i"])));
                $_SESSION['proyectos'][$i]['avance'] = $nuevo_avance;

                // Actualizar estado automáticamente
                if ($nuevo_avance === 100) {
                    $_SESSION['proyectos'][$i]['estado'] = "Realizado";
                } elseif ($nuevo_avance > 0) {
                    $_SESSION['proyectos'][$i]['estado'] = "En proceso";
                } else {
                    $_SESSION['proyectos'][$i]['estado'] = "Por hacer";
                }
            }
        }
        echo "<div id='mensaje'>✅ Avances actualizados correctamente.</div>";
    }

    // Formulario con sliders alineados al costado
    echo "<form method='post' id='avanceForm'>";
    foreach ($_SESSION['proyectos'] as $i => $p) {
        echo "<div class='tarea' style='display: flex; align-items: center; justify-content: space-between; gap: 15px;'>
                <div style='flex: 1; font-weight: bold;'>{$p['nombre']}</div>
                <input type='range' name='avance_$i' value='{$p['avance']}' min='0' max='100' 
                    style='flex: 2;' 
                    oninput='document.getElementById(\"porcentaje_$i\").innerText = this.value + \"%\"'>
                <span id='porcentaje_$i' style='width: 50px; text-align: right;'>{$p['avance']}%</span>
            </div>";
    }
    echo "</form>";

    echo "<div class='form-actions'>";
    echo "<div class='volver'><a href='?'>Volver al menú</a></div>";
    echo "<button type='submit' form='avanceForm'>Guardar Cambios</button>";
    echo "</div>";

    echo "</div>";
    echo "</body></html>";


// Diagrama Kanban
} elseif ($page === 'kanban') {
    header_html("Diagrama Kanban");
    echo "<div class='fade-in'>";
    echo "<h2>Diagrama Kanban</h2>";

    // Procesar cambios si se envió el formulario
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['estados'])) {
        $estados_actualizados = json_decode($_POST['estados'], true);
        foreach ($_SESSION['proyectos'] as &$proyecto) {
            if (isset($estados_actualizados[$proyecto['nombre']])) {
                $proyecto['estado'] = $estados_actualizados[$proyecto['nombre']];
            }
        }
        echo "<div id='mensaje'>✅ Cambios guardados correctamente.</div>";
    }

    // Mostrar Kanban
    echo "<form method='post' id='kanbanForm'>";
    echo "<input type='hidden' name='estados' id='estadoInput'>";
    echo "<div class='kanban'>";
    $columnas = ['Por hacer', 'En proceso', 'Realizado'];
    foreach ($columnas as $col) {
        echo "<div class='columna' id='$col'><h3>$col</h3>";
        foreach ($_SESSION['proyectos'] as $p) {
            if ($p['estado'] === $col) {
                // Usamos el nombre como ID para rastrear su ubicación
                echo "<div class='proyecto' data-nombre=\"" . htmlspecialchars($p['nombre']) . "\">{$p['nombre']}</div>";
            }
        }
        echo "</div>";
    }
    echo "</div>";
    echo "</form>";

    echo "<div class='form-actions'>";
    echo "<div class='volver'><a href='?'>Volver al menú</a></div>";
    echo "<button type='submit' form='kanbanForm'>Guardar Cambios</button>";
    echo "</div>";

    // Script para guardar estados antes de enviar
    echo <<<JS
    <script>
    function guardarEstados() {
        const estados = {};
        document.querySelectorAll('.columna').forEach(col => {
            const estado = col.id;
            col.querySelectorAll('.proyecto').forEach(proy => {
                const nombre = proy.dataset.nombre;
                estados[nombre] = estado;
            });
        });
        document.getElementById('estadoInput').value = JSON.stringify(estados);
    }

    document.getElementById('kanbanForm').addEventListener('submit', guardarEstados);
    </script>
JS;

    echo "</div>";
    echo "</body></html>";


// Estado y Cuenta
} elseif ($page === 'estado') {
    header_html("Estado y Cuenta"); 
    echo "<div class='fade-in'>";
    // Conexión a la base de datos
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=tecnosoluciones;charset=utf8", "root", "");
        $stmt = $pdo->query("SELECT id, nombre, apellido FROM clientes");
        $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<p>Error de conexión a la base de datos: " . $e->getMessage() . "</p>";
        $clientes = [];
    }

    echo <<<HTML
    <div class="ventana">
        <h2>Estado y Cuenta</h2>
        <table>
            <thead>
                <tr><th>Cuenta</th><th>Cliente</th><th>Estado</th></tr>
            </thead>
            <tbody>
HTML;

    foreach ($clientes as $cliente) {
        $cuenta = str_pad($cliente['id'], 5, "0", STR_PAD_LEFT);
        $nombre_completo = htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']);
        echo <<<HTML
            <tr>
                <td>$cuenta</td>
                <td>$nombre_completo</td>
                <td>
                    <select>
                        <option>Pagado</option>
                        <option>Caducado</option>
                        <option>Pendiente</option>
                        <option>Atrasado</option>
                    </select>
                </td>
            </tr>
HTML;
    }

    echo <<<HTML
            </tbody>
        </table>
        <button type="submit">Guardar Cambios</button>
        </form>
    </div>
HTML;
    
    echo "<div class='form-actions' style='max-width: 85%;'>";
    echo "<div class='volver'><a href='?'>Volver al menú</a></div>";
    echo "</div>";

    echo "</div>";
    echo "</body></html>";


// Menú principal
} else {
    header_html("Gestión de Proyectos");
    echo "<h2>GESTIÓN DE PROYECTOS</h2>
<div class='menu-grid'>
    <a href='?vista=tareas'>
        <img src='https://cdn-icons-png.flaticon.com/512/1583/1583276.png' alt='Tareas'>
        <span>1. Asignación de tareas</span>
    </a>
    <a href='?vista=avance'>    
        <img src='https://cdn-icons-png.flaticon.com/512/3103/3103446.png' alt='Avance'>
        <span>2. Avance de proyectos</span>
    </a>
    <a href='?vista=kanban'>
        <img src='https://cdn-icons-png.flaticon.com/512/17008/17008681.png' alt='Kanban'>
        <span>3. Diagrama Kanban</span>
    </a>
    <a href='?vista=estado'>
        <img src='https://c1.klipartz.com/pngpicture/929/372/sticker-png-credit-icon-statement-icon-accounting-icon-line.png' alt='Estado'>
        <span>4. Estado y cuenta</span>
    </a>
</div>
<div class='volver'><a href='../index.php'>Volver al menú</a></div></body></html>";
}
?>  