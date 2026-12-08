<?php

require_once 'sesion.php';
require_once 'datos.php';
require_once 'plantilla.php';

iniciarSesion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre']  ?? '');
    $email   = trim($_POST['email']   ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    $errores = validarMensaje($nombre, $email, $mensaje);

    if (count($errores) > 0) {
        $_SESSION['contacto_errores'] = $errores;
    } else {
        agregarMensaje($nombre, $email, $mensaje);
        $_SESSION['contacto_ok'] = $nombre;
    }

    header('Location: contacto.php');
    exit;
}

$errores = $_SESSION['contacto_errores'] ?? [];
$ok      = $_SESSION['contacto_ok']      ?? '';
unset($_SESSION['contacto_errores'], $_SESSION['contacto_ok']);

encabezado('Contacto', 'Contacto', 'contacto.html');
?>
        <section>
            <?php if ($ok !== ''): ?>
                <h2>¡Mensaje enviado!</h2>
                <p class="aviso" role="status">Gracias, <?= e($ok) ?>. Te responderemos pronto a tu correo.</p>
                <p><a href="index.html">Volver al inicio</a></p>
            <?php elseif (count($errores) > 0): ?>
                <h2>Revisa tu mensaje</h2>
                <div class="aviso aviso-error" role="alert">
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <p><a href="javascript:history.back()">&larr; Volver y corregir</a></p>
            <?php else: ?>
                <h2>Escríbenos</h2>
                <p>Usa el <a href="contacto.html">formulario de contacto</a>.</p>
            <?php endif; ?>
        </section>
<?php
pie();
