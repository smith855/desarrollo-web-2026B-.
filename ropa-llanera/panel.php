<?php


require_once 'sesion.php';
require_once 'datos.php';
require_once 'plantilla.php';

exigirSesion();               

$usuario   = usuarioActual();
$productos = leerProductos();
$pedidos   = leerPedidos();
$mensajes  = leerJson(ARCHIVO_MENSAJES);


$errores = $_SESSION['errores'] ?? [];
$exito   = $_SESSION['exito']   ?? '';
$valores = $_SESSION['valores'] ?? ['nombre' => '', 'descripcion' => '', 'precio' => ''];
unset($_SESSION['errores'], $_SESSION['exito'], $_SESSION['valores']);

encabezado('Panel', 'Panel de la tienda', 'panel.php');
?>
        <section class="barra-usuario">
            <p>Sesión iniciada como <strong><?= e($usuario['nombre']) ?></strong>
               (<?= e($usuario['rol']) ?>)</p>
           
            <form action="salir.php" method="post">
                <button type="submit">Cerrar sesión</button>
            </form>
        </section>

        <section class="indicadores" aria-label="Resumen de la tienda">
            <article><strong><?= count($productos) ?></strong><span>Productos</span></article>
            <article><strong><?= count($pedidos) ?></strong><span>Pedidos recibidos</span></article>
            <article><strong><?= count($mensajes) ?></strong><span>Mensajes de contacto</span></article>
            <article><strong><?= pesos(valorTotalCatalogo($productos)) ?></strong><span>Valor del catálogo</span></article>
        </section>

        
        <section>
            <h2>Productos registrados</h2>

            <p class="resumen">
                <?= count($productos) ?> productos en el catálogo ·
                suma de precios: <?= pesos(valorTotalCatalogo($productos)) ?>
            </p>

            <div class="tabla-scroll">
                <table>
                    <caption>Catálogo con clasificación por precio</caption>
                    <thead>
                        <tr>
                            <th scope="col">Producto</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Precio</th>
                            <th scope="col">Clasificación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $p):
                            $clase = clasificarPrecio($p['precio']); ?>
                        <tr>
                           
                            <th scope="row"><?= e($p['nombre']) ?></th>
                            <td><?= e($p['descripcion']) ?></td>
                            <td class="precio"><?= pesos($p['precio']) ?></td>
                            <td class="estado <?= e($clase['clase']) ?>"><?= e($clase['texto']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        
        <section>
            <h2>Agregar un producto</h2>

            <?php if ($exito !== ''): ?>
                <p class="aviso" role="status"><?= e($exito) ?></p>
            <?php endif; ?>

            <?php if (count($errores) > 0): ?>
                <div class="aviso aviso-error" role="alert">
                    <strong>El servidor rechazó el envío:</strong>
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

           
            <form id="form-producto" action="guardar.php" method="post" novalidate>

                <div class="campo">
                    <label for="nombre">Nombre del producto</label>
                    <input type="text" id="nombre" name="nombre" required
                           minlength="3" maxlength="60"
                           value="<?= e($valores['nombre']) ?>">
                    <span class="error" id="error-nombre" aria-live="polite"></span>
                </div>

                <div class="campo">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="3" required
                              minlength="5" maxlength="150"><?= e($valores['descripcion']) ?></textarea>
                    <span class="error" id="error-descripcion" aria-live="polite"></span>
                </div>

                <div class="campo">
                    <label for="precio">Precio (COP, sin puntos)</label>
                    <input type="number" id="precio" name="precio" required
                           min="1000" max="10000000" step="1000"
                           value="<?= e($valores['precio']) ?>">
                    <span class="error" id="error-precio" aria-live="polite"></span>
                </div>

                <button type="submit">Agregar producto</button>
            </form>
        </section>

  
        <section>
            <h2>Pedidos recibidos</h2>
            <?php if (count($pedidos) === 0): ?>
                <p>Todavía no hay pedidos. Llegarán aquí desde el formulario de pedido.</p>
            <?php else: ?>
                <div class="tabla-scroll">
                    <table>
                        <caption><?= count($pedidos) ?> pedidos</caption>
                        <thead>
                            <tr>
                                <th scope="col">N.º</th>
                                <th scope="col">Cliente</th>
                                <th scope="col">Producto</th>
                                <th scope="col">Cant.</th>
                                <th scope="col">Entrega</th>
                                <th scope="col">Municipio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_reverse($pedidos) as $pe): ?>
                            <tr>
                                <td><?= e($pe['numero']) ?></td>
                                <td><?= e($pe['nombre']) ?><br><small><?= e($pe['celular']) ?></small></td>
                                <td><?= e($pe['producto']) ?></td>
                                <td><?= e($pe['cantidad']) ?></td>
                                <td><?= e($pe['fecha']) ?></td>
                                <td><?= e($pe['municipio']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
       
        <section>
            <h2>Mensajes de contacto</h2>
            <?php if (count($mensajes) === 0): ?>
                <p>Todavía no hay mensajes de clientes.</p>
            <?php else: ?>
                <div class="tabla-scroll">
                    <table>
                        <caption><?= count($mensajes) ?> mensajes recibidos</caption>
                        <thead><tr><th>Nombre</th><th>Correo</th><th>Mensaje</th><th>Fecha</th></tr></thead>
                        <tbody>
                        <?php foreach (array_reverse($mensajes) as $mensaje): ?>
                            <tr>
                                <td><?= e($mensaje['nombre']) ?></td>
                                <td><?= e($mensaje['email']) ?></td>
                                <td><?= e($mensaje['mensaje']) ?></td>
                                <td><?= e($mensaje['recibido']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
<?php
pie('<script src="js/validacion.js"></script>');
