<?php

function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/**
 * 
 *
 * @param string 
 * @param string 
 * @param string 
 */
function encabezado(string $titulo, string $h1, string $actual = ''): void
{
    $menu = [
        'index.html'      => 'Inicio',
        'precios.php'     => 'Catálogo y Precios',
        'cotizador.html'  => 'Cotizador',
        'formulario.php' => 'Hacer pedido',
        'contacto.html'   => 'Contacto',
        'panel.php'       => 'Panel',
    ];
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> - Ropa Llanera</title>
    <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    <header>
        <h1><?= e($h1) ?></h1>
        <nav aria-label="Menú principal">
            <ul>
                <?php foreach ($menu as $archivo => $texto): ?>
                    <li><a href="<?= e($archivo) ?>"<?= $archivo === $actual ? ' aria-current="page"' : '' ?>><?= e($texto) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>

    <main id="contenido">
    <?php
}

/**
 * 
 *
 * @param string 
 */
function pie(string $scripts = ''): void
{
    ?>
    </main>

    <footer>
        <p>&copy; 2026 Ropa Llanera · Yopal, Casanare · Todos los derechos reservados.</p>
    </footer>
    <?= $scripts ?>
</body>
</html>
    <?php
}
