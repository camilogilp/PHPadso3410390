/* ============================================================
   ACTIVIDAD 1 - Validación, indicador de impuestos y edad
   ============================================================ */
(function () {
    'use strict';

    const UMBRAL_IMPUESTOS = 2000000;

    const form       = document.getElementById('form-empleado');
    if (!form) return;

    const nombreEl   = document.getElementById('nombre');
    const sueldoEl   = document.getElementById('sueldo');
    const emailEl    = document.getElementById('email');
    const fechaEl    = document.getElementById('fechaNacimiento');
    const pesoEl     = document.getElementById('peso');
    const alturaEl   = document.getElementById('altura');
    const submitBtn  = form.querySelector('button[type="submit"]');

    const hintSueldo = document.getElementById('hint-sueldo');
    const hintFecha  = document.getElementById('hint-fecha');

    // ---------- Helpers ----------
    const formatCOP = (v) =>
        '$' + new Intl.NumberFormat('es-CO').format(v);

    function calcularEdad(fechaStr) {
        if (!fechaStr) return null;
        const fecha = new Date(fechaStr + 'T00:00:00');
        if (isNaN(fecha)) return null;
        const hoy = new Date();
        let edad = hoy.getFullYear() - fecha.getFullYear();
        const m = hoy.getMonth() - fecha.getMonth();
        if (m < 0 || (m === 0 && hoy.getDate() < fecha.getDate())) edad--;
        return edad;
    }

    function setBadge(el, texto, tipo) {
        el.textContent = texto;
        el.className = 'badge badge-' + tipo;
    }

    function setInvalid(input, mensaje) {
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        return mensaje;
    }

    function setValid(input) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
    }

    // ---------- Sueldo: indicador de impuestos en vivo ----------
    sueldoEl.addEventListener('input', () => {
        const v = parseFloat(sueldoEl.value) || 0;
        hintSueldo.className = 'field-hint';

        if (v <= 0) {
            hintSueldo.textContent = '';
            sueldoEl.classList.remove('is-valid', 'is-invalid');
            return;
        }

        if (v > UMBRAL_IMPUESTOS) {
            hintSueldo.textContent = 'Paga impuestos (supera ' + formatCOP(UMBRAL_IMPUESTOS) + ')';
            hintSueldo.classList.add('badge', 'badge-error');
            setValid(sueldoEl);
        } else {
            hintSueldo.textContent = 'No paga impuestos (igual o por debajo de ' + formatCOP(UMBRAL_IMPUESTOS) + ')';
            hintSueldo.classList.add('badge', 'badge-success');
            setValid(sueldoEl);
        }
    });

    // ---------- Fecha: edad y voto en vivo ----------
    fechaEl.addEventListener('change', () => {
        const edad = calcularEdad(fechaEl.value);
        hintFecha.className = 'field-hint';

        if (edad === null) {
            hintFecha.textContent = '';
            fechaEl.classList.remove('is-valid', 'is-invalid');
            return;
        }

        if (edad < 0) {
            hintFecha.textContent = 'La fecha no puede ser futura.';
            hintFecha.classList.add('error');
            fechaEl.classList.add('is-invalid');
            return;
        }

        if (edad >= 18) {
            hintFecha.textContent = 'Tiene ' + edad + ' años. Puede votar.';
            hintFecha.classList.add('badge', 'badge-success');
            setValid(fechaEl);
        } else {
            hintFecha.textContent = 'Tiene ' + edad + ' años. No puede votar.';
            hintFecha.classList.add('badge', 'badge-error');
            setValid(fechaEl);
        }
    });

    // ---------- Validación general ----------
    function validarEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function validarFormulario() {
        let ok = true;

        if (nombreEl.value.trim().length < 3) {
            nombreEl.classList.add('is-invalid');
            ok = false;
        } else {
            setValid(nombreEl);
        }

        const sueldo = parseFloat(sueldoEl.value);
        if (isNaN(sueldo) || sueldo <= 0) {
            sueldoEl.classList.add('is-invalid');
            ok = false;
        } else {
            setValid(sueldoEl);
        }

        if (!validarEmail(emailEl.value.trim())) {
            emailEl.classList.add('is-invalid');
            ok = false;
        } else {
            setValid(emailEl);
        }

        if (calcularEdad(fechaEl.value) === null || calcularEdad(fechaEl.value) < 0) {
            fechaEl.classList.add('is-invalid');
            ok = false;
        }

        const peso = parseFloat(pesoEl.value);
        if (isNaN(peso) || peso <= 0) {
            pesoEl.classList.add('is-invalid');
            ok = false;
        } else {
            setValid(pesoEl);
        }

        const altura = parseFloat(alturaEl.value);
        if (isNaN(altura) || altura <= 0) {
            alturaEl.classList.add('is-invalid');
            ok = false;
        } else {
            setValid(altura);
        }

        return ok;
    }

    // ---------- Envío ----------
    form.addEventListener('submit', (e) => {
        if (!validarFormulario()) {
            e.preventDefault();
            const primero = form.querySelector('.is-invalid');
            if (primero) primero.focus();
            return;
        }
        submitBtn.classList.add('is-loading');
        submitBtn.disabled = true;
    });

    // ---------- Limpieza visual al corregir ----------
    [nombreEl, sueldoEl, emailEl, fechaEl, pesoEl, alturaEl].forEach((el) => {
        el.addEventListener('input', () => {
            if (el.classList.contains('is-invalid')) el.classList.remove('is-invalid');
        });
    });
})();
