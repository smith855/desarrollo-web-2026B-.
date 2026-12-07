<?php
require_once 'datos.php';
$productos = leerProductos();
?>
<!DOCTYPE html>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <title>Ropa Llanera - Formulario de pedido</title>
    <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    
    <header>
        <h1>Formulario de pedido</h1>
        <nav aria-label="Menú principal">
            <ul>
                <li><a href="index.html">Inicio</a></li>
                <li><a href="precios.php">Catálogo y Precios</a></li>
                <li><a href="cotizador.html">Cotizador</a></li>
                <li><a href="formulario.php" aria-current="page">Hacer pedido</a></li>
                <li><a href="contacto.html">Contacto</a></li>
                <li><a href="panel.php">Panel</a></li>
            </ul>
        </nav>
    </header>

    <main id="contenido">
        <section>
            <h2>Haz tu pedido</h2>
            <p class="ayuda">Los campos marcados con * son obligatorios.</p>

           
            <form action="registro.php" method="post">

                <fieldset>
                    <legend>Datos del cliente</legend>

                    <div class="campo">
                        <label for="nombre">Nombre completo *</label>
                        ->
                        <input type="text" id="nombre" name="nombre"
                               required minlength="5" maxlength="80" autocomplete="name">
                    </div>

                    <div class="campo">
                        <label for="cedula">Número de cédula *</label>
                        <input type="text" id="cedula" name="cedula"
                               required pattern="[0-9]{6,10}" inputmode="numeric"
                               title="Entre 6 y 10 dígitos, sin puntos"
                               aria-describedby="ayuda-cedula">
                        <span class="ayuda" id="ayuda-cedula">Entre 6 y 10 dígitos, sin puntos.</span>
                    </div>

                    <div class="campo">
                        <label for="correo">Correo electrónico *</label>
                        <input type="email" id="correo" name="correo"
                               required maxlength="100" autocomplete="email">
                    </div>

                    <div class="campo">
                        <label for="celular">Celular *</label>
                      
                        <input type="tel" id="celular" name="celular"
                               required pattern="3[0-9]{9}" inputmode="numeric"
                               title="10 dígitos, empezando por 3. Ejemplo: 3101234567"
                               autocomplete="tel-national">
                    </div>
                </fieldset>

                
                <fieldset>
                    <legend>Datos del pedido</legend>

                    <div class="campo">
                        
                        <label for="producto">Producto *</label>
                        <select id="producto" name="producto" required>
                            <option value="">Seleccione una opción</option>
                           
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo">
                       
                        <label for="cantidad">Cantidad *</label>
                        <input type="number" id="cantidad" name="cantidad"
                               required min="1" max="50" step="1" value="1">
                    </div>

                    <div class="campo">
                      
                        <label for="fecha">Fecha de entrega deseada *</label>
                        <input type="date" id="fecha" name="fecha" required>
                    </div>

                    <div class="campo">
                        <!-- CORRECCIÓN: for="Sitio" con mayúscula; se unificó todo en minúscula -->
                        <label for="municipio">Municipio de entrega *</label>
                        <input list="municipios" id="municipio" name="municipio"
                               required maxlength="40" autocomplete="off">
                        <datalist id="municipios">
                            <option value="Yopal"></option>
                            <option value="Aguazul"></option>
                            <option value="Tauramena"></option>
                            <option value="Villanueva"></option>
                            <option value="Monterrey"></option>
                            <option value="Paz de Ariporo"></option>
                        </datalist>
                    </div>
                </fieldset>

                <fieldset>
                   
                    <legend>Observaciones y autorización</legend>

                    <div class="campo">
                        <label for="obs">Observaciones (talla, color, medidas...)</label>
                        <textarea id="obs" name="obs" rows="4" maxlength="300"></textarea>
                    </div>

                    <div class="campo campo-check">
                      
                        <input type="checkbox" id="datos" name="datos" value="si" required>
                        <label for="datos">Autorizo el tratamiento de mis datos personales *</label>
                    </div>
                </fieldset>

                <button type="submit">Enviar pedido</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Ropa Llanera · Yopal, Casanare · Todos los derechos reservados.</p>
    </footer>

    <script>
      
        const hoy = new Date();
        hoy.setMinutes(hoy.getMinutes() - hoy.getTimezoneOffset());
        document.getElementById('fecha').min = hoy.toISOString().slice(0, 10);
    </script>
</body>
</html>
