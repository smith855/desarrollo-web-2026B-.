<?php

require_once 'datos.php';
require_once 'plantilla.php';

$productos = leerProductos();

encabezado('Catálogo y Precios', 'Catálogo de Precios', 'precios.php');
?>
        <section>
            <h2>Nuestros productos</h2>

            
            <div class="tabla-scroll">
               
                <table>
                    
                    <thead>
                        <tr>
                            <th scope="col">Foto</th>
                            <th scope="col">Producto</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Precio</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $p): ?>
                        <tr>
                            <td>
                                <img src="<?= e($p['imagen'] ?? IMAGEN_POR_DEFECTO) ?>"
                                     alt="<?= e($p['nombre']) ?>" width="90" height="90" loading="lazy">
                            </td>
                            
                            <th scope="row"><?= e($p['nombre']) ?></th>
                            <td><?= e($p['descripcion']) ?></td>
                            <td class="precio"><?= pesos($p['precio']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <p><a href="cotizador.html">Calcula el total de tu compra en el cotizador &rarr;</a></p>
        </section>
<?php
pie();
