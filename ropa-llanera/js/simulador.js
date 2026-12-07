/* ===========================================================================
   Ropa Llanera · simulador.js · EJERCICIO DE CONSOLA (JavaScript básico)

   Este archivo no se carga en ninguna página: se ejecuta en la consola
   del navegador (F12) o con Node:   node js/simulador.js

   CORRECCIONES:
   - Había un "/" suelto en la línea 75 que causaba un SyntaxError y no
     dejaba ejecutar NADA del archivo.
   - El IVA se calculaba como si el precio NO lo incluyera (precio * 0.19).
     Los precios de la tienda ya traen IVA, así que el IVA contenido es
     precio - precio / 1.19.
   - cotizarPedido() suponía que el costo era siempre la mitad del precio.
     Ahora recibe el costo real de cada producto.
   - Se evita dividir entre cero si el total es 0.
   =========================================================================== */

const TIENDA = "Ropa Llanera";
const IMPUESTO_IVA = 0.19;
const APLICA_ENVIO_GRATIS = true;

const PRECIO_SOMBRERO   = 150000;
const PRECIO_LIQUILIQUI = 280000;
const PRECIO_COTIZAS    = 60000;
const PRECIO_CINTURON   = 45000;

const COSTO_SOMBRERO   = 80000;
const COSTO_LIQUILIQUI = 160000;
const COSTO_COTIZAS    = 30000;
const COSTO_CINTURON   = 20000;

const formato = (n) => n.toLocaleString("es-CO", { maximumFractionDigits: 0 });

/* ---------------- PASO 1: Tipos de datos ---------------- */
console.log("=== PASO 1: Tipos de datos ===");
console.log("TIENDA es de tipo:", typeof TIENDA);
console.log("PRECIO_SOMBRERO es de tipo:", typeof PRECIO_SOMBRERO);
console.log("APLICA_ENVIO_GRATIS es de tipo:", typeof APLICA_ENVIO_GRATIS);
console.log("");

/* ---------------- PASO 2: Rentabilidad del liquiliqui ---------------- */
console.log("=== PASO 2: Cálculo de rentabilidad por producto (Liquiliqui) ===");

let costoProducto = COSTO_LIQUILIQUI;
const precioVenta = PRECIO_LIQUILIQUI;   // const: el precio no cambia

const EMPAQUE_LUJO = true;
if (EMPAQUE_LUJO) {
    costoProducto = costoProducto * 1.05;   // +5 % por empaque de lujo
}

// El precio YA incluye IVA: se separa la parte que es impuesto.
const precioSinIva     = precioVenta / (1 + IMPUESTO_IVA);
const impuestoAplicado = precioVenta - precioSinIva;
const utilidadNeta     = precioSinIva - costoProducto;

console.log("Precio venta (con IVA):  $", formato(precioVenta));
console.log("IVA incluido:            $", formato(impuestoAplicado));
console.log("Costo producción:        $", formato(costoProducto));
console.log("Utilidad neta:           $", formato(utilidadNeta));
console.log("");

/* ---------------- PASO 3: Clasificación del margen ---------------- */
console.log("=== PASO 3: Clasificación del margen ===");

/**
 * Clasifica un margen (0.25 = 25 %).
 * @param {number} m
 * @returns {string}
 */
function clasificarMargen(m) {
    if (m >= 0.35) return "Alta Rentabilidad";
    if (m >= 0.20) return "Rentabilidad Moderada";
    if (m > 0)     return "Margen Ajustado";
    return "Pérdida";
}

const margenNeto = utilidadNeta / precioSinIva;
// CORRECCIÓN: antes la misma clasificación estaba escrita dos veces
// (un if/else aquí y la función abajo). Ahora se usa solo la función.
const clasificacion = clasificarMargen(margenNeto);

console.log("Margen neto:", (margenNeto * 100).toFixed(1) + "%");
console.log("Clasificación del producto:", clasificacion);

if (APLICA_ENVIO_GRATIS && margenNeto >= 0.20) {
    console.log("Promoción: este producto califica para envío gratis.");
} else if (APLICA_ENVIO_GRATIS) {
    console.log("Promoción: cobrar costo de envío adicional.");
}
console.log("");

/* ---------------- PASO 4: Inventario ---------------- */
// (Aquí estaba el "/" suelto que rompía todo el archivo.)
console.log("=== PASO 4: Inventario y catálogo ===");

const inventario = [
    { nombre: "Sombrero Pelo e' Guama", precio: PRECIO_SOMBRERO,   costo: COSTO_SOMBRERO,   stock: 15 },
    { nombre: "Liquiliqui Completo",    precio: PRECIO_LIQUILIQUI, costo: COSTO_LIQUILIQUI, stock: 8 },
    { nombre: "Cotizas de Cuero",       precio: PRECIO_COTIZAS,    costo: COSTO_COTIZAS,    stock: 30 },
    { nombre: "Cinturón Llanero",       precio: PRECIO_CINTURON,   costo: COSTO_CINTURON,   stock: 25 }
];

console.log("Productos registrados en catálogo:", inventario.length);
console.log("El primer producto es:", inventario[0].nombre);

let valorTotalInventario = 0;
for (let i = 0; i < inventario.length; i++) {
    valorTotalInventario += inventario[i].precio * inventario[i].stock;
}
console.log("Valor total del inventario a la venta: $", formato(valorTotalInventario));

console.log("Precios por unidad de producto:");
for (const item of inventario) {
    console.log("  - " + item.nombre.padEnd(25) + ": $" + formato(item.precio));
}
console.log("");

/* ---------------- PASO 5: Cotizador ---------------- */
console.log("=== PASO 5: Cotizador de compras ===");

/**
 * Cotiza un pedido.
 * @param {number} precioUnitario  precio de venta (con IVA)
 * @param {number} costoUnitario   costo real de producción
 * @param {number} cantidad
 * @param {number} porcentajeDesc  0.10 = 10 % de descuento
 * @returns {object}
 */
function cotizarPedido(precioUnitario, costoUnitario, cantidad, porcentajeDesc = 0) {
    const subtotal  = precioUnitario * cantidad;
    const descuento = subtotal * porcentajeDesc;
    const total     = subtotal - descuento;
    const totalSinIva = total / (1 + IMPUESTO_IVA);
    const margen = total > 0
        ? (totalSinIva - costoUnitario * cantidad) / totalSinIva
        : 0;   // evita dividir entre cero

    return {
        subtotal,
        descuento,
        total,
        margen,
        estadoMargen: clasificarMargen(margen)
    };
}

const pedidoLiquiliqui = cotizarPedido(PRECIO_LIQUILIQUI, COSTO_LIQUILIQUI, 5, 0.10);

console.log("Cotización: 5 liquiliquis con 10 % de descuento");
console.log("Subtotal:  $", formato(pedidoLiquiliqui.subtotal));
console.log("Descuento: $", formato(pedidoLiquiliqui.descuento));
console.log("Total:     $", formato(pedidoLiquiliqui.total));
console.log("Margen:     " + (pedidoLiquiliqui.margen * 100).toFixed(1) + "% -> " + pedidoLiquiliqui.estadoMargen);
console.log("");

/* ---------------- Solución con métodos de arreglo ---------------- */
console.log("=== Solución alterna con métodos de arreglo ===");

const cotizaciones = inventario.map(item => cotizarPedido(item.precio, item.costo, 2, 0.05));
const totalVentaCatalogo = cotizaciones.reduce((suma, cot) => suma + cot.total, 0);

console.log("Venta proyectada de 2 unidades por producto: $", formato(totalVentaCatalogo));
