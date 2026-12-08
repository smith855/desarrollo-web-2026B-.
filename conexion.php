<?php
/* ===========================================================================
   DESARROLLO WEB (FI20064) · Grupo G3 · Periodo 2026B
   Semana 11 — conexion.php · LA CONEXIÓN A LA BASE DE DATOS

   Este archivo hace UNA sola cosa: abrir la conexión y dejar disponible la
   variable $pdo. No imprime nada, no decide nada, no consulta nada.

   Es el mismo archivo que se construyó en la guía de preparación de la base
   de datos de la semana pasada, con una línea quitada: el echo de prueba.
   Ahora que otros archivos lo incluyen, no puede imprimir nada, porque
   cualquier salida antes de un header() produce el error
   "headers already sent" y rompe todas las redirecciones del sitio.
   =========================================================================== */

/* --------------------------------------------------------------------------
   LOS DATOS DE LA CONEXIÓN

   Estos cuatro valores son lo único que cambia al pasar de su equipo al
   servidor de producción. Por eso están juntos y arriba: para no tener que
   buscarlos entre el código el día de la entrega.
   -------------------------------------------------------------------------- */
$servidor = 'localhost';        // donde corre MariaDB
$base     = 'ropallanera';         // la base creada en phpMyAdmin
$usuario  = 'ropa-llanera';     // el usuario de la aplicación, NO root
$clave    = 'deiner321';        // la contraseña que usted le puso

try {
    /* ----------------------------------------------------------------------
       PDO es la forma de hablar con la base de datos que vamos a usar.

       Existen otras (mysqli, por ejemplo), pero PDO tiene dos ventajas que
       pesan: funciona igual con MariaDB, PostgreSQL o SQLite —cambia solo
       esta línea— y hace las consultas preparadas de forma natural, que es
       la defensa contra la inyección SQL que veremos hoy.

       charset=utf8mb4 va en la cadena de conexión, no es opcional. Sin él,
       las tildes que la base guarda bien llegan mal a PHP.
       ---------------------------------------------------------------------- */
    $pdo = new PDO(
        "mysql:host=$servidor;dbname=$base;charset=utf8mb4",
        $usuario,
        $clave,
        [
            /* Que un error de SQL lance una excepción en vez de pasar
               desapercibido. Sin esta línea, una consulta mal escrita
               devuelve false en silencio y el error aparece treinta líneas
               más abajo, donde no está la causa. */
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

            /* Que cada fila llegue como arreglo asociativo: $fila['vereda'].
               Por omisión PDO devuelve cada valor DOS veces, una por nombre
               y otra por número de columna, y eso estorba al recorrer. */
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            /* Consultas preparadas DE VERDAD, hechas por el servidor de base
               de datos. Sin esta línea PDO las simula armando la cadena él
               mismo; funciona, pero la protección queda del lado de PHP en
               vez del lado de MariaDB. Con false, es MariaDB quien separa
               la orden de los datos. */
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    /* En desarrollo conviene ver el mensaje real. En producción NUNCA: el
       mensaje de error de una base de datos delata el nombre de la base, el
       usuario y a veces la estructura de las tablas. Esa es información que
       un atacante agradece. */
    http_response_code(500);
    exit('No se pudo conectar con la base de datos: ' . $e->getMessage());
}
