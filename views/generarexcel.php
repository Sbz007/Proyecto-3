<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=clientes.xls");
header("Pragma: no-cache");
header("Expires: 0");

$pdo = new PDO("mysql:host=localhost;dbname=tecnosoluciones;charset=utf8", "root", "");

$stmt = $pdo->query("SELECT * FROM clientes");
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Generar tabla HTML como Excel
echo "<html><head><meta charset='UTF-8'></head><body>";
echo "<table border='1'>";
echo "<tr style='background:#d0e1f9; font-weight:bold;'>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Correo</th>
        <th>Teléfono</th>
        <th>Ciudad</th>
        <th>Distrito</th>
        <th>Edad</th>
      </tr>";

foreach ($clientes as $c) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($c['id']) . "</td>";
    echo "<td>" . htmlspecialchars($c['nombre']) . "</td>";
    echo "<td>" . htmlspecialchars($c['apellido']) . "</td>";
    echo "<td>" . htmlspecialchars($c['correo']) . "</td>";
    echo "<td>" . htmlspecialchars($c['telefono']) . "</td>";
    echo "<td>" . htmlspecialchars($c['ciudad']) . "</td>";
    echo "<td>" . htmlspecialchars($c['distrito']) . "</td>";
    echo "<td>" . htmlspecialchars($c['edad']) . "</td>";
    echo "</tr>";
}

echo "</table></body></html>";
