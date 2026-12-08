/* ===========================================================================
   Ropa Llanera · validacion.js · VALIDACIÓN EN EL NAVEGADOR (panel.php)

   CORRECCIÓN: panel.php cargaba js/validacion.js pero el archivo no
   existía. Este valida el formulario "Agregar un producto" ANTES de
   enviarlo, con las MISMAS reglas que validarProducto() en datos.php.

   Recuerde: esto es solo comodidad para el usuario (le avisa rápido).
   La seguridad real está en el servidor, que vuelve a validar todo.
   =========================================================================== */

const form = document.getElementById('form-producto');

if (form) {
    const campos = {
        nombre:      document.getElementById('nombre'),
        descripcion: document.getElementById('descripcion'),
        precio:      document.getElementById('precio')
    };

    /**
     * Devuelve el mensaje de error de un campo, o '' si está bien.
     */
    function revisar(nombreCampo) {
        const valor = campos[nombreCampo].value.trim();

        if (nombreCampo === 'nombre') {
            if (valor === '')       return 'El nombre del producto es obligatorio.';
            if (valor.length < 3)   return 'Mínimo 3 caracteres.';
            if (valor.length > 60)  return 'Máximo 60 caracteres.';
        }

        if (nombreCampo === 'descripcion') {
            if (valor === '')       return 'La descripción es obligatoria.';
            if (valor.length < 5)   return 'Mínimo 5 caracteres.';
            if (valor.length > 150) return 'Máximo 150 caracteres.';
        }

        if (nombreCampo === 'precio') {
            const n = Number(valor);
            if (valor === '' || Number.isNaN(n) || n <= 0) return 'Escriba un precio mayor que cero.';
            if (n > 10000000) return 'El precio máximo es $10.000.000.';
        }

        return '';
    }

    /**
     * Muestra u oculta el error de un campo. Devuelve true si es válido.
     */
    function mostrar(nombreCampo) {
        const mensaje = revisar(nombreCampo);
        const span = document.getElementById('error-' + nombreCampo);
        span.textContent = mensaje;                 // textContent, nunca innerHTML
        campos[nombreCampo].setAttribute('aria-invalid', mensaje ? 'true' : 'false');
        return mensaje === '';
    }

    // Revisar cada campo cuando el usuario sale de él
    for (const nombreCampo in campos) {
        campos[nombreCampo].addEventListener('blur', () => mostrar(nombreCampo));
    }

    // Al enviar: si algo falla, se detiene el envío y se enfoca el primer error
    form.addEventListener('submit', (evento) => {
        let primerError = null;

        for (const nombreCampo in campos) {
            const valido = mostrar(nombreCampo);
            if (!valido && primerError === null) {
                primerError = campos[nombreCampo];
            }
        }

        if (primerError !== null) {
            evento.preventDefault();
            primerError.focus();
        }
    });
}
