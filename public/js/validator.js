/**
 * FLOCK — Agenda Cultural Municipal
 * validator.js: Validación dinámica de formularios en cliente (Issue #13 / DWC RA2 & RA4)
 *
 * Soporta formularios con atributo data-validate="inscripcion" o data-validate="evento".
 * Utiliza clases nativas de Bootstrap 5 (is-invalid / is-valid / .invalid-feedback)
 * sin anular la validación en servidor.
 */

const FlockValidator = (() => {
    const REGEX = {
        nombre: /^[\p{L}\p{M}][\p{L}\p{M} .'-]{1,99}$/u,
        email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
        telefono: /^\+?[0-9\s().-]{7,20}$/,
        soloDigitos: /\d/g,
        hora: /^([01]\d|2[0-3]):[0-5]\d$/
    };

    /**
     * Obtiene o crea el contenedor .invalid-feedback asociado al campo.
     */
    function buscarFeedbackElement(campo) {
        const contenedor = campo.closest('.input-group')
            ? campo.closest('.input-group').parentElement
            : campo.parentElement;

        return contenedor.querySelector(`.invalid-feedback[data-for="${campo.id || campo.name}"]`)
            || contenedor.querySelector('.invalid-feedback');
    }

    function obtenerFeedbackElement(campo) {
        const contenedor = campo.closest('.input-group')
            ? campo.closest('.input-group').parentElement
            : campo.parentElement;
        let feedback = buscarFeedbackElement(campo);

        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            if (campo.closest('.input-group')) {
                campo.closest('.input-group').insertAdjacentElement('afterend', feedback);
            } else {
                campo.insertAdjacentElement('afterend', feedback);
            }
        }
        feedback.dataset.for = campo.id || campo.name;
        return feedback;
    }

    /**
     * Aplica o limpia el estado visual de validación sobre un campo.
     */
    function aplicarEstado(campo, mensajeError) {
        const feedback = obtenerFeedbackElement(campo);

        if (mensajeError) {
            campo.classList.remove('is-valid');
            campo.classList.add('is-invalid');
            campo.setAttribute('aria-invalid', 'true');
            feedback.textContent = mensajeError;
            feedback.style.display = 'block';
            return false;
        }

        campo.classList.remove('is-invalid');
        campo.classList.add('is-valid');
        campo.setAttribute('aria-invalid', 'false');
        feedback.textContent = '';
        feedback.style.display = '';
        return true;
    }

    /**
     * Limpia el estado de error mientras el usuario corrige el valor.
     */
    function limpiarError(campo) {
        if (!campo.classList.contains('is-invalid')) {
            return;
        }
        campo.classList.remove('is-invalid');
        campo.removeAttribute('aria-invalid');
        const feedback = buscarFeedbackElement(campo);
        if (feedback) {
            feedback.textContent = '';
            feedback.style.display = '';
        }
    }

    /**
     * Reglas de validación para el formulario de inscripción (#11).
     */
    function validarCampoInscripcion(campo) {
        const valor = campo.value.trim();

        switch (campo.name) {
            case 'nombre':
                if (valor === '') {
                    return 'El nombre y apellidos son obligatorios.';
                }
                if (valor.length < 2 || valor.length > 100) {
                    return 'El nombre debe tener entre 2 y 100 caracteres.';
                }
                if (!REGEX.nombre.test(valor)) {
                    return 'El nombre contiene caracteres no permitidos.';
                }
                return '';

            case 'email':
                if (valor === '') {
                    return 'El correo electrónico es obligatorio.';
                }
                if (valor.length > 120 || !REGEX.email.test(valor)) {
                    return 'Introduce un correo electrónico válido (ejemplo@dominio.com).';
                }
                return '';

            case 'telefono': {
                if (valor === '') {
                    return 'El teléfono de contacto es obligatorio.';
                }
                const digitos = (valor.match(REGEX.soloDigitos) || []).length;
                if (!REGEX.telefono.test(valor) || digitos < 7) {
                    return 'Introduce un teléfono válido con al menos 7 dígitos.';
                }
                return '';
            }

            case 'plazas': {
                const plazas = Number(valor);
                const maxPlazas = Number.parseInt(campo.dataset.maxPlazas || '5', 10);
                if (!Number.isInteger(plazas) || plazas < 1 || plazas > maxPlazas) {
                    return `Selecciona un número de plazas válido (entre 1 y ${maxPlazas}).`;
                }
                return '';
            }

            case 'observaciones':
                if (valor.length > 1000) {
                    return 'Las observaciones no pueden superar los 1000 caracteres.';
                }
                return '';

            default:
                return '';
        }
    }

    /**
     * Reglas preparadas para formularios de creación/edición de eventos (#9).
     */
    function validarCampoEvento(campo) {
        const valor = campo.value.trim();

        switch (campo.name) {
            case 'titulo':
                if (valor === '') {
                    return 'El título es obligatorio.';
                }
                if (valor.length > 150) {
                    return 'El título no puede superar los 150 caracteres.';
                }
                return '';

            case 'descripcion':
                if (valor === '') {
                    return 'La descripción es obligatoria.';
                }
                return '';

            case 'fecha':
            case 'fechaHora': {
                if (valor === '') {
                    return 'La fecha del evento es obligatoria.';
                }
                const fechaEvento = new Date(valor);
                const fechaOriginalPasadaSinCambios = campo.dataset.originalDate !== undefined
                    && valor === campo.dataset.originalDate;
                if (Number.isNaN(fechaEvento.getTime())
                    || (fechaEvento <= new Date() && !fechaOriginalPasadaSinCambios)) {
                    return 'La fecha y hora del evento deben ser futuras.';
                }
                return '';
            }

            case 'hora':
                if (!REGEX.hora.test(valor)) {
                    return 'Introduce una hora válida (HH:MM).';
                }
                return '';

            case 'aforo_total':
            case 'aforo': {
                const aforo = Number(valor);
                if (!Number.isInteger(aforo) || aforo < 1) {
                    return 'El aforo debe ser un número entero mayor que 0.';
                }
                return '';
            }

            case 'precio': {
                if (valor === '') {
                    return 'El precio del evento es obligatorio.';
                }
                const precio = Number.parseFloat(valor);
                if (!/^\d+(\.\d{1,2})?$/.test(valor)
                    || Number.isNaN(precio)
                    || precio < 0
                    || precio > 9999.99) {
                    return 'Introduce un precio entre 0 y 9999.99, con un máximo de dos decimales.';
                }
                return '';
            }

            default:
                if (campo.required && valor === '') {
                    return 'Este campo es obligatorio.';
                }
                return '';
        }
    }

    /**
     * Vincula eventos de validación en tiempo real y al enviar sobre un formulario.
     */
    function inicializarFormulario(form, validadorCampo) {
        const campos = Array.from(form.querySelectorAll('input:not([type="hidden"]), select, textarea'));

        campos.forEach((campo) => {
            campo.addEventListener('blur', () => {
                campo.dataset.touched = 'true';
                aplicarEstado(campo, validadorCampo(campo));
            });

            const eventoCorreccion = campo.tagName === 'SELECT' ? 'change' : 'input';
            campo.addEventListener(eventoCorreccion, () => {
                limpiarError(campo);
                if (campo.dataset.touched === 'true') {
                    aplicarEstado(campo, validadorCampo(campo));
                }
            });
        });

        form.addEventListener('submit', (event) => {
            let primerCampoInvalido = null;

            campos.forEach((campo) => {
                campo.dataset.touched = 'true';
                const esValido = aplicarEstado(campo, validadorCampo(campo));
                if (!esValido && !primerCampoInvalido) {
                    primerCampoInvalido = campo;
                }
            });

            if (primerCampoInvalido) {
                event.preventDefault();
                event.stopPropagation();
                primerCampoInvalido.focus();
            }
        });
    }

    function init() {
        document.querySelectorAll('form[data-validate="inscripcion"]').forEach((form) => {
            inicializarFormulario(form, validarCampoInscripcion);
        });

        document.querySelectorAll('form[data-validate="evento"]').forEach((form) => {
            inicializarFormulario(form, validarCampoEvento);
        });
    }

    return { init, validarCampoInscripcion, validarCampoEvento };
})();

document.addEventListener('DOMContentLoaded', () => {
    FlockValidator.init();
});
