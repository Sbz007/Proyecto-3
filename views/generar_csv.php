<?php
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="clientes.csv"');

$pdo = new PDO("mysql:host=localhost;dbname=tecnosoluciones;charset=utf8", "root", "");

$stmt = $pdo->query("SELECT * FROM clientes");

$output = fopen("php://output", "w");
fputcsv($output, ['ID', 'Nombre', 'Apellido', 'Correo', 'Teléfono', 'Ciudad', 'Distrito', 'Edad']);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}
fclose($output);
exit;
?>
