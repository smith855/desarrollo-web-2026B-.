<?php


require_once 'sesion.php';   
require_once 'datos.php';
require_once 'plantilla.php';

iniciarSesion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  
    $pedido = [
        'nombre'    => trim($_POST['nombre']    ?? ''),
        'cedula'    => trim($_POST['cedula']    ?? ''),
        'correo'    => trim($_POST['correo']    ?? ''),
        'celular'   => trim($_POST['celular']   ?? ''),
        'producto'  => trim($_POST['producto']  ?? ''),
        'cantidad'  => trim($_POST['cantidad']  ?? ''),
        'fecha'     => trim($_POST['fecha']     ?? ''),
        'municipio' => trim($_POST['municipio'] ?? ''),
        'obs'       => trim($_POST['obs']       ?? ''),
        'datos'     => $_POST['datos'] ?? '',
    ];

    
    $errores = validarPedido($pedido);

    if (count($errores) > 0) {
        $_SESSION['pedido_errores'] = $errores;
    } else {
        $pedido['cantidad'] = (int) $pedido['cantidad'];
        $numero = agregarPedido($pedido);
        $_SESSION['pedido_ok'] = [
            'numero'   => $numero,
            'nombre'   => $pedido['nombre'],
            'producto' => $pedido['producto'],
            'cantidad' => $pedido['cantidad'],
            'fecha'    => $pedido['fecha'],
        ];
    }

    header('Location: registro.php');
    exit;
}


$errores = $_SESSION['pedido_errores'] ?? [];
$ok      = $_SESSION['pedido_ok']      ?? null;
unset($_SESSION['pedido_errores'], $_SESSION['pedido_ok']);

encabezado('Pedido', 'Tu pedido', 'formulario.php');
?>
        <section>
            <?php if ($ok !== null): ?>
                <h2>¡Pedido recibido!</h2>
                <p class="aviso" role="status">
                    Gracias, <strong><?= e($ok['nombre']) ?></strong>. Registramos tu pedido
                    n.º <?= e($ok['numero']) ?>: <?= e($ok['cantidad']) ?> × <?= e($ok['producto']) ?>,
                    para entregar el <?= e($ok['fecha']) ?>. Te contactaremos por celular.
                </p>
                <p><a href="index.html">Volver al inicio</a></p>

            <?php elseif (count($errores) > 0): ?>
                <h2>No pudimos registrar el pedido</h2>
                <div class="aviso aviso-error" role="alert">
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <p><a href="javascript:history.back()">&larr; Volver al formulario y corregir</a></p>

            <?php else: ?>
               
                <h2>Formulario de pedido</h2>
                <p>Para hacer un pedido, llena el <a href="formulario.php">formulario de pedido</a>.</p>
            <?php endif; ?>
        </section>
<?php
pie();
