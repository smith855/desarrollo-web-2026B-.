/* ===========================================================================
   Ropa Llanera · cotizador.js
   Calcula en vivo el total de la compra en cotizador.html.

   CORRECCIONES respecto a la versión anterior:
   - Sale del HTML a su propio archivo (separar estructura y comportamiento).
   - Los números negativos o con decimales ya no se cuentan: una cantidad
     de prendas siempre es un entero >= 0.
   - En vez de repetir cuatro veces el mismo código, se recorre una lista.
   =========================================================================== */

// Precios en COP. Deben coincidir con los de datos.php.
const PRODUCTOS = [
    { id: 'cantSombreros',  precio: 150000 },
    { id: 'cantLiquiliqui', precio: 280000 },
    { id: 'cantCotizas',    precio: 60000 },
    { id: 'cantCinturones', precio: 45000 }
];

const outPrendas = document.getElementById('out-prendas');
const outTotal   = document.getElementById('out-total');

// Formateador de moneda colombiana: se crea una sola vez, no en cada cálculo.
const formatoCOP = new Intl.NumberFormat('es-CO', {
    style: 'currency',
    currency: 'COP',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
});

/**
 * Lee un campo y devuelve una cantidad válida (entero entre 0 y 99).
 */
function leerCantidad(input) {
    const n = parseInt(input.value, 10);
    if (Number.isNaN(n) || n < 0) return 0;
    return Math.min(n, 99);
}

function calcularYMostrar() {
    let totalPrendas = 0;
    let totalPagar = 0;

    for (const producto of PRODUCTOS) {
        const input = document.getElementById(producto.id);
        const cantidad = leerCantidad(input);
        totalPrendas += cantidad;
        totalPagar += cantidad * producto.precio;
    }

    // textContent (no innerHTML): solo escribe texto, nunca HTML.
    outPrendas.textContent = totalPrendas;
    outTotal.textContent = formatoCOP.format(totalPagar);
}

// Un mismo "escuchador" para todos los campos
for (const producto of PRODUCTOS) {
    document.getElementById(producto.id).addEventListener('input', calcularYMostrar);
}

calcularYMostrar();   // cálculo inicial
