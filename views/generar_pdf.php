<?php
require('fpdf/fpdf.php');

// Conexión
$pdo = new PDO("mysql:host=localhost;dbname=tecnosoluciones;charset=utf8", "root", "");

// Obtener clientes
$stmt = $pdo->query("SELECT * FROM clientes");
$clientes = $stmt->fetchAll();

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Reporte de Clientes', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(10, 10, 'ID', 1);
$pdf->Cell(40, 10, 'Nombre', 1);
$pdf->Cell(40, 10, 'Apellido', 1);
$pdf->Cell(55, 10, 'Correo', 1);
$pdf->Cell(40, 10, 'Telefono', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 11);
foreach ($clientes as $cli) {
    $pdf->Cell(10, 10, $cli['id'], 1);
    $pdf->Cell(40, 10, $cli['nombre'], 1);
    $pdf->Cell(40, 10, $cli['apellido'], 1);
    $pdf->Cell(55, 10, $cli['correo'], 1);
    $pdf->Cell(40, 10, $cli['telefono'], 1);
    $pdf->Ln();
}

$pdf->Output('I', 'reporte_clientes.pdf');
