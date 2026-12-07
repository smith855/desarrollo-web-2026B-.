<?php


require_once 'sesion.php';
require_once 'datos.php';

exigirSesion();   


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: panel.php');
    exit;  
}


$nombre      = trim($_POST['nombre'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$precio      = trim($_POST['precio'] ?? '');


$errores = validarProducto($nombre, $descripcion, $precio);

if (count($errores) > 0) {
    $_SESSION['errores'] = $errores;
  
    $_SESSION['valores'] = [
        'nombre'      => $nombre,
        'descripcion' => $descripcion,
        'precio'      => $precio,
    ];
    header('Location: panel.php');
    exit;

$total = agregarProducto($nombre, $descripcion, (float) $precio);
$_SESSION['exito'] = 'Producto agregado. El catálogo tiene ahora ' . $total . ' productos.';


header('Location: panel.php');
exit;
