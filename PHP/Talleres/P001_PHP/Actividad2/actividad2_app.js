/* ============================================================
   ACTIVIDAD 2 - Campos dinámicos y preview de saldo
   ============================================================ */
(function () {
    'use strict';

    const form = document.getElementById('form-cuenta');
    if (!form) return;

    const operacionEl   = document.getElementById('operacion');
    const montoEl       = document.getElementById('monto');
    const conceptoEl    = document.getElementById('concepto');
    const numDestinoEl  = document.getElementById('numeroDestino');
    const nomDestinoEl  = document.getElementById('nombreDestino');
    const saldoDestinoEl= document.getElementById('saldoDestino');

    const groupConcepto = document.getElementById('group-concepto');
    const groupDestino  = document.getElementById('group-destino');
    const previewEl     = document.getElementById('saldo-preview');

    const saldoOrigenEl = document.getElementById('saldo');
    const submitBtn     = form.querySelector('button[type="submit"]');

    const formatCOP = (v) => '$' + new Intl.NumberFormat('es-CO').format(v);

    function actualizarCampos() {
        const op = operacionEl.value;

        // Concepto: solo en pago de factura
        groupConcepto.classList.toggle('is-visible', op === 'pagar');
        conceptoEl.required = (op === 'pagar');

        // Destino: solo en transferencia
        groupDestino.classList.toggle('is-visible', op === 'transferir');
        [numDestinoEl, nomDestinoEl].forEach((el) => {
            el.required = (op === 'transferir');
        });

        actualizarPreview();
    }

    function actualizarPreview() {
        const op    = operacionEl.value;
        const monto = parseFloat(montoEl.value) || 0;
        const saldo = parseFloat(saldoOrigenEl.value) || 0;

        if (!op || monto <= 0 || saldo < 0) {
            previewEl.style.display = 'none';
            return;
        }

        let nuevoSaldo = saldo;
        let etiqueta   = '';

        switch (op) {
            case 'ingresar':
                nuevoSaldo = saldo + monto;
                etiqueta = 'Saldo resultante';
                break;
            case 'retirar':
                nuevoSaldo = saldo - monto;
                etiqueta = 'Saldo resultante';
                break;
            case 'pagar':
                nuevoSaldo = saldo - monto;
                etiqueta = 'Saldo resultante';
                break;
            case 'transferir':
                nuevoSaldo = saldo - monto;
                etiqueta = 'Saldo origen resultante';
                break;
        }

        previewEl.style.display = 'flex';

        const negativo = nuevoSaldo < 0;
        previewEl.style.background = negativo ? 'var(--error-bg)' : 'var(--primary-50)';
        previewEl.style.borderColor = negativo ? 'var(--error)' : 'var(--primary-400)';
        previewEl.style.color = negativo ? 'var(--error)' : 'var(--primary)';

        previewEl.innerHTML =
            '<span>' + etiqueta +
                (negativo ? ' (fondos insuficientes)' : '') + '</span>' +
            '<strong>' + formatCOP(nuevoSaldo) + '</strong>';
    }

    // ---------- Listeners ----------
    operacionEl.addEventListener('change', actualizarCampos);
    [montoEl, saldoOrigenEl].forEach((el) =>
        el.addEventListener('input', actualizarPreview)
    );

    // ---------- Validación ----------
    function validar() {
        let ok = true;
        form.querySelectorAll('input[required], select[required]').forEach((el) => {
            if (!el.value || (el.type === 'number' && parseFloat(el.value) < 0)) {
                el.classList.add('is-invalid');
                ok = false;
            } else {
                el.classList.remove('is-invalid');
            }
        });
        return ok;
    }

    form.addEventListener('submit', (e) => {
        if (!validar()) {
            e.preventDefault();
            const primero = form.querySelector('.is-invalid');
            if (primero) primero.focus();
            return;
        }
        submitBtn.classList.add('is-loading');
        submitBtn.disabled = true;
    });

    // ---------- Init ----------
    actualizarCampos();
})();