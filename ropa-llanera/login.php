<?php


require_once 'sesion.php';
require_once 'usuarios.php';
require_once 'plantilla.php';

iniciarSesion();


if (haySesion()) {
    header('Location: panel.php');
    exit;
}

$error   = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = trim($_POST['usuario'] ?? '');
    $clave   = $_POST['clave'] ?? '';  

    if ($usuario === '' || $clave === '') {
        $error = 'Escriba el usuario y la contraseña.';
    } else {
        $u = verificarCredenciales($usuario, $clave);

        if ($u === null) {
           
            $error = 'Usuario o contraseña incorrectos.';
            usleep(400000);   
        } else {
            abrirSesionDe($u);  
            header('Location: panel.php');
            exit;
        }
    }
}

encabezado('Entrar', 'Acceso al panel', 'panel.php');
?>
        <section>
            <h2>Entrar al panel</h2>

            <?php if ($error !== ''): ?>
                <p class="aviso aviso-error" role="alert"><?= e($error) ?></p>
            <?php endif; ?>

           
            <form method="post" action="login.php">
                <div class="campo">
                    <label for="usuario">Usuario</label>
                    <input type="text" id="usuario" name="usuario" required
                           autocomplete="username" value="<?= e($usuario) ?>">
                </div>

                <div class="campo">
                    <label for="clave">Contraseña</label>
                    <input type="password" id="clave" name="clave" required
                           autocomplete="current-password">
                </div>

                <button type="submit">Entrar</button>
            </form>

          
            
        </section>
<?php
pie();
