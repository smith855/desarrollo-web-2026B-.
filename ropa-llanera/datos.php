<?php

date_default_timezone_set('America/Bogota');

const ARCHIVO_PRODUCTOS = __DIR__ . '/productos.json';
const ARCHIVO_PEDIDOS   = __DIR__ . '/pedidos.json';
const ARCHIVO_MENSAJES  = __DIR__ . '/mensajes.json';

const IMAGEN_POR_DEFECTO = 'img/sin-foto.svg';


const PRODUCTOS_INICIALES = [
    [
        'nombre'      => "Sombrero Pelo e' Guama",
        'descripcion' => 'Sombrero tradicional llanero de alta calidad',
        'precio'      => 150000,
        'imagen'      => 'img/sombrero.jpg',
    ],
    [
        'nombre'      => 'Liquiliqui Completo',
        'descripcion' => 'Incluye chaqueta y pantalón en lino',
        'precio'      => 280000,
        'imagen'      => 'img/formal.jpg',
    ],
    [
        'nombre'      => 'Cotizas de Cuero',
        'descripcion' => 'Calzado cómodo para el trabajo o baile',
        'precio'      => 60000,
        'imagen'      => 'img/cotiza.jpg',
    ],
    [
        'nombre'      => 'Cinturón Llanero',
        'descripcion' => 'Cuero grabado a mano',
        'precio'      => 45000,
        'imagen'      => 'img/correa.jpg',
    ],
];



function leerJson(string $archivo, array $porDefecto = []): array
{
    if (!file_exists($archivo)) {
        return $porDefecto;
    }
    $datos = json_decode(file_get_contents($archivo), true);
    return is_array($datos) ? $datos : $porDefecto;
}

function escribirJson(string $archivo, array $datos): bool
{
    $json = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
    return file_put_contents($archivo, $json, LOCK_EX) !== false;
}


function leerProductos(): array
{
    if (!file_exists(ARCHIVO_PRODUCTOS)) {
        escribirJson(ARCHIVO_PRODUCTOS, PRODUCTOS_INICIALES);
        return PRODUCTOS_INICIALES;
    }
    return leerJson(ARCHIVO_PRODUCTOS, PRODUCTOS_INICIALES);
}


function agregarProducto(string $nombre, string $descripcion, float $precio): int
{
    $productos = leerProductos();
    $productos[] = [
        'nombre'      => $nombre,
        'descripcion' => $descripcion,
        'precio'      => $precio,
        'imagen'      => IMAGEN_POR_DEFECTO,
    ];
    escribirJson(ARCHIVO_PRODUCTOS, $productos);
    return count($productos);
}


function nombresDeProductos(): array
{
    return array_column(leerProductos(), 'nombre');
}


function clasificarPrecio(float $precio): array
{
    if ($precio >= 200000) return ['texto' => 'Gama alta', 'clase' => 'alto'];
    if ($precio >= 100000) return ['texto' => 'Estándar',  'clase' => 'medio'];
    if ($precio >= 50000)  return ['texto' => 'Accesible', 'clase' => 'bajo'];
    return ['texto' => 'Económico', 'clase' => 'critico'];
}


function valorTotalCatalogo(array $productos): float
{
    return array_sum(array_column($productos, 'precio'));
}


function pesos(float $valor): string
{
    return '$' . number_format($valor, 0, ',', '.');
}


function validarProducto(string $nombre, string $descripcion, $precio): array
{
    $errores = [];

    if ($nombre === '') {
        $errores[] = 'El nombre del producto es obligatorio.';
    } elseif (mb_strlen($nombre) < 3) {
        $errores[] = 'El nombre del producto es demasiado corto (mínimo 3 caracteres).';
    } elseif (mb_strlen($nombre) > 60) {
        $errores[] = 'El nombre del producto es demasiado largo (máximo 60 caracteres).';
    } elseif (in_array(mb_strtolower($nombre), array_map('mb_strtolower', nombresDeProductos()), true)) {
        // NUEVO: no se permiten dos productos con el mismo nombre
        $errores[] = 'Ya existe un producto con ese nombre.';
    }

    if ($descripcion === '') {
        $errores[] = 'La descripción es obligatoria.';
    } elseif (mb_strlen($descripcion) < 5) {
        $errores[] = 'La descripción debe tener al menos 5 caracteres.';
    } elseif (mb_strlen($descripcion) > 150) {
        $errores[] = 'La descripción es demasiado larga (máximo 150 caracteres).';
    }

    if (!is_numeric($precio) || (float) $precio <= 0) {
        $errores[] = 'El precio debe ser un número mayor que cero.';
    } elseif ((float) $precio > 10000000) {
        $errores[] = 'El precio supera el límite permitido ($10.000.000).';
    }

    return $errores;
}

/* --------------------------------------------------------------------------
   PEDIDOS (formulario.php -> registro.php)
   -------------------------------------------------------------------------- */

function validarPedido(array $p): array
{
    $errores = [];

    $largoNombre = mb_strlen($p['nombre']);
    if ($largoNombre < 5 || $largoNombre > 80) {
        $errores[] = 'El nombre debe tener entre 5 y 80 caracteres.';
    }

    if (!preg_match('/^[0-9]{6,10}$/', $p['cedula'])) {
        $errores[] = 'La cédula debe tener entre 6 y 10 dígitos, sin puntos.';
    }

    if (!filter_var($p['correo'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo electrónico no es válido.';
    }

    if (!preg_match('/^3[0-9]{9}$/', $p['celular'])) {
        $errores[] = 'El celular debe tener 10 dígitos y empezar por 3.';
    }

    if (!in_array($p['producto'], nombresDeProductos(), true)) {
        $errores[] = 'Seleccione un producto del catálogo.';
    }

    $cantidad = filter_var($p['cantidad'], FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 50]]);
    if ($cantidad === false) {
        $errores[] = 'La cantidad debe ser un número entero entre 1 y 50.';
    }

    $fecha = DateTime::createFromFormat('Y-m-d', $p['fecha']);
    if (!$fecha || $fecha->format('Y-m-d') !== $p['fecha']) {
        $errores[] = 'La fecha de entrega no es válida.';
    } elseif ($p['fecha'] < date('Y-m-d')) {
        $errores[] = 'La fecha de entrega no puede ser anterior a hoy.';
    }

    if ($p['municipio'] === '' || mb_strlen($p['municipio']) > 40) {
        $errores[] = 'Escriba el municipio de entrega.';
    }

    if (mb_strlen($p['obs']) > 300) {
        $errores[] = 'Las observaciones no pueden pasar de 300 caracteres.';
    }

    if ($p['datos'] !== 'si') {
        $errores[] = 'Debe autorizar el tratamiento de sus datos personales.';
    }

    return $errores;
}

/**
 * Guarda el pedido y devuelve su número.
 */
function agregarPedido(array $p): int
{
    $pedidos = leerJson(ARCHIVO_PEDIDOS);
    $p['numero'] = count($pedidos) + 1;
    $p['recibido'] = date('Y-m-d H:i:s');
    $pedidos[] = $p;
    escribirJson(ARCHIVO_PEDIDOS, $pedidos);
    return $p['numero'];
}

function leerPedidos(): array
{
    return leerJson(ARCHIVO_PEDIDOS);
}



function validarMensaje(string $nombre, string $email, string $mensaje): array
{
    $errores = [];
    if (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 80) {
        $errores[] = 'El nombre debe tener entre 3 y 80 caracteres.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo electrónico no es válido.';
    }
    if (mb_strlen($mensaje) < 10 || mb_strlen($mensaje) > 500) {
        $errores[] = 'El mensaje debe tener entre 10 y 500 caracteres.';
    }
    return $errores;
}

function agregarMensaje(string $nombre, string $email, string $mensaje): void
{
    $mensajes = leerJson(ARCHIVO_MENSAJES);
    $mensajes[] = [
        'nombre'   => $nombre,
        'email'    => $email,
        'mensaje'  => $mensaje,
        'recibido' => date('Y-m-d H:i:s'),
    ];
    escribirJson(ARCHIVO_MENSAJES, $mensajes);
}
