<?php
$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'login':
        include('views/login.php');
        break;
    case 'bienvenida':
        include ('views/bienvenida.php');
        break;
    default:
        echo "404 Página no encontrada";
}
