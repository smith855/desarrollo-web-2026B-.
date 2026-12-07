<?php


const ARCHIVO_USUARIOS = __DIR__ . '/usuarios.json';

function leerUsuarios(): array
{
    if (!file_exists(ARCHIVO_USUARIOS)) {
        $iniciales = [
            [
                'usuario' => 'admin',
                'nombre'  => 'Deiner',
                'rol'     => 'administrador',
           
                'clave'   => password_hash('deiner123', PASSWORD_DEFAULT),
            ],
            [
                'usuario' => 'tecnico',
                'nombre'  => 'Samy',
                'rol'     => 'tecnico',
                'clave'   => password_hash('samy123', PASSWORD_DEFAULT),
            ],
        ];
        file_put_contents(ARCHIVO_USUARIOS,
            json_encode($iniciales, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        return $iniciales;
    }

    $u = json_decode(file_get_contents(ARCHIVO_USUARIOS), true);
    return is_array($u) ? $u : [];
}

/**
 * Comprueba usuario y contraseña.
 *
 * @return array|null  
 */
function verificarCredenciales(string $usuario, string $clave): ?array
{
    foreach (leerUsuarios() as $u) {
        if ($u['usuario'] === $usuario) {
           
            if (password_verify($clave, $u['clave'])) {
                unset($u['clave']);   
                return $u;
            }
            return null;
        }
    }
    return null;
}
