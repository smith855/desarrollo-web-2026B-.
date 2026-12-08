<?php

require_once 'sesion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: panel.php');
    exit;
}

cerrarSesion();  

header('Location: login.php');
exit;
