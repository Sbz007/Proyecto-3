<?php
// Ejecutar el script Python para generar el Excel
$python = 'python'; // o 'python3' según tu sistema
$script = __DIR__ . '/descargar_excel.py';
$output = shell_exec("$python $script 2>&1");

// Ruta del archivo Excel generado
$file = __DIR__ . '/clientes.xlsx';

if (file_exists($file)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="clientes.xlsx"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file));
    readfile($file);
    exit;
} else {
    echo "No se pudo generar el archivo Excel.<br>";
    echo "Salida del script Python:<br><pre>$output</pre>";
} 