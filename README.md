# Ropa Llanera · Desarrollo Web 2026B

Tienda de ropa llanera de Yopal (Casanare), hecha con HTML, CSS, JavaScript y PHP sobre XAMPP. Esta es la versión corregida del proyecto.

## Estructura

```
ropa-llanera/
├── index.html          Inicio + video
├── precios.php         Catálogo (lo genera PHP desde productos.json)
├── cotizador.html      Calculadora de compra
├── formulario.php     Formulario de pedido  -> registro.php
├── contacto.html       Formulario de contacto -> contacto.php
├── login.php           Entrada al panel
├── panel.php           Panel protegido: productos, agregar producto, pedidos
├── guardar.php         Guarda productos nuevos (desde el panel)
├── registro.php        Guarda pedidos (desde formulario.php)
├── contacto.php        Guarda mensajes (desde contacto.html)
├── salir.php           Cierra la sesión
├── datos.php           Funciones de productos, pedidos y mensajes
├── sesion.php          Funciones de sesión
├── usuarios.php        Usuarios con contraseña en hash
├── plantilla.php       Encabezado, menú y pie comunes de las páginas PHP
├── .htaccess           Bloquea el acceso a los archivos .json
├── css/estilos.css     ÚNICA hoja de estilos (reemplaza estilos.css + responsivo.css)
├── js/cotizador.js     Cálculo del cotizador
├── js/validacion.js    Validación del formulario del panel
├── js/simulador.js     Ejercicio de consola (node js/simulador.js)
└── img/                Imágenes (favicon.svg y sin-foto.svg ya incluidas)
```

Los archivos `productos.json`, `usuarios.json`, `pedidos.json` y `mensajes.json` se crean solos la primera vez que se usan.

## Archivos que tienen que copiar ustedes

Estos archivos no venían en lo que se subió, así que hay que moverlos a mano:

| Archivo original | Dónde va ahora |
|---|---|
| hombre.jpg, mujer.jpg | `img/` |
| sombrero.jpg, formal.jpg, cotiza.jpg, correa.jpg | `img/` |
| tienda.mp4 | `img/` (la ruta ya está corregida en index.html) |

Hay que borrar del proyecto `precios.html` (ahora es `precios.php`), `responsivo.css` (quedó unido a `css/estilos.css`) y `desktop.ini`.

## Cómo probarlo en XAMPP

1. Copien la carpeta `ropa-llanera` dentro de `C:\xampp\htdocs\`.
2. Abran el **XAMPP Control Panel** y pulsen **Start** en **Apache**. MySQL no hace falta, porque los datos se guardan en archivos JSON.
3. En el navegador, abran **http://localhost/ropa-llanera/**.
4. Para entrar al panel, abran **http://localhost/ropa-llanera/panel.php**. Los mandará al login:
   - `admin` / `deiner123`
   - `tecnico` / `samy123`
5. Prueben lo siguiente:
   - En el panel, agreguen un producto con datos malos (nombre "ab", precio vacío). JavaScript tiene que mostrar los errores.
   - Agreguen un producto válido. Tiene que aparecer en el panel **y** en Catálogo y Precios.
   - Hagan un pedido en "Hacer pedido". Tiene que salir la confirmación y el pedido tiene que verse en el panel.
   - Abran http://localhost/ropa-llanera/pedidos.json. Tiene que salir **403 Forbidden**, porque el .htaccess está funcionando.
   - Cierren la sesión y vuelvan a abrir panel.php. Tiene que mandarlos al login.

> Si ya tenían un `usuarios.json` viejo en la carpeta, bórrenlo para que se cree de nuevo con los usuarios de arriba.


## Panel administrativo

El panel incluye:
- Acceso con sesión protegida.
- Resumen de productos, pedidos, mensajes y valor del catálogo.
- Registro de productos nuevos con validación en navegador y servidor.
- Listado de pedidos y mensajes recibidos.
- Catálogo y formulario de pedidos conectados: los productos agregados desde el panel aparecen automáticamente en ambos.

Credenciales iniciales de demostración:
- Usuario: `admin` · Contraseña: `deiner123`
- Usuario: `tecnico` · Contraseña: `samy123`

Al iniciar por primera vez, el sistema crea `usuarios.json` y `productos.json` automáticamente. Los archivos JSON quedan bloqueados para acceso directo por Apache mediante `.htaccess`.
