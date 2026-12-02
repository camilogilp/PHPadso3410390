/* ============================================================
   ACTIVIDAD 3 - Validación y campos dinámicos
   ============================================================ */
(function () {
    'use strict';

    // ----------------------------------------------------------
    // 1) Página principal: validación del formulario de creación
    // ----------------------------------------------------------
    const formCrear = document.getElementById('form-crear-cuenta');
    if (formCrear) {
        const numeroEl  = document.getElementById('numeroCuenta');
        const titularEl = document.getElementById('nombreTitular');
        const saldoEl   = document.getElementById('saldo');
        const submitBtn = formCrear.querySelector('button[type="submit"]');

        formCrear.addEventListener('submit', (e) => {
            let ok = true;

            if (numeroEl.value.trim().length < 3) {
                numeroEl.classList.add('is-invalid');
                ok = false;
            } else {
                numeroEl.classList.remove('is-invalid');
            }

            if (titularEl.value.trim().length < 3) {
                titularEl.classList.add('is-invalid');
                ok = false;
            } else {
                titularEl.classList.remove('is-invalid');
            }

            const saldo = parseFloat(saldoEl.value);
            if (isNaN(saldo) || saldo < 0) {
                saldoEl.classList.add('is-invalid');
                ok = false;
            } else {
                saldoEl.classList.remove('is-invalid');
            }

            if (!ok) {
                e.preventDefault();
                const primero = formCrear.querySelector('.is-invalid');
                if (primero) primero.focus();
                return;
            }

            submitBtn.classList.add('is-loading');
            submitBtn.disabled = true;
        });

        [numeroEl, titularEl, saldoEl].forEach((el) =>
            el.addEventListener('input', () => el.classList.remove('is-invalid'))
        );
    }

    // ----------------------------------------------------------
    // 2) Página de operaciones: campos condicionales + preview
    // ----------------------------------------------------------
    const formOp = document.getElementById('form-operacion');
    if (formOp) {
        const operacionEl   = document.getElementById('operacion');
        const montoEl       = document.getElementById('monto');
        const conceptoGroup = document.getElementById('group-concepto');
        const destinoGroup  = document.getElementById('group-destino');
        const conceptoEl    = document.getElementById('concepto');
        const submitBtn     = formOp.querySelector('button[type="submit"]');

        const saldoActual = parseFloat(formOp.dataset.saldo || '0');

        const formatCOP = (v) => '$' + new Intl.NumberFormat('es-CO').format(v);

        function actualizar() {
            const op = operacionEl.value;

            if (conceptoGroup) {
                conceptoGroup.classList.toggle('is-visible', op === 'pagar');
                if (conceptoEl) conceptoEl.required = (op === 'pagar');
            }

            if (destinoGroup) {
                destinoGroup.classList.toggle('is-visible', op === 'transferir');
            }

            const preview = document.getElementById('saldo-preview');
            if (!preview) return;

            const monto = parseFloat(montoEl.value) || 0;
            if (monto <= 0) {
                preview.style.display = 'none';
                return;
            }

            const nuevoSaldo = (op === 'ingresar')
                ? saldoActual + monto
                : saldoActual - monto;

            const negativo = nuevoSaldo < 0;

            preview.style.display = 'flex';
            preview.style.background = negativo ? 'var(--error-bg)' : 'var(--primary-50)';
            preview.style.borderColor = negativo ? 'var(--error)' : 'var(--primary-400)';
            preview.style.color = negativo ? 'var(--error)' : 'var(--primary)';
            preview.innerHTML =
                '<span>Saldo resultante' + (negativo ? ' (insuficiente)' : '') + '</span>' +
                '<strong>' + formatCOP(nuevoSaldo) + '</strong>';
        }

        operacionEl.addEventListener('change', actualizar);
        montoEl.addEventListener('input', actualizar);

        formOp.addEventListener('submit', (e) => {
            const monto = parseFloat(montoEl.value);
            if (isNaN(monto) || monto <= 0) {
                montoEl.classList.add('is-invalid');
                e.preventDefault();
                montoEl.focus();
                return;
            }
            submitBtn.classList.add('is-loading');
            submitBtn.disabled = true;
        });

        actualizar();
    }
})();
