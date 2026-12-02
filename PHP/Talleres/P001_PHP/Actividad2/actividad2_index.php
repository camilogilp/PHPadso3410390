<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividad 2 - Operaciones bancarias</title>
    <link rel="stylesheet" href="actividad2_style.css">
</head>
<body>
    <main class="page">
        <div class="card">
            <header class="card-header">
                <h1>Operaciones bancarias</h1>
                <p>Ingrese, retire, pague facturas o transfiera saldo de forma inmediata.</p>
            </header>

            <div class="card-body">
                <form id="form-cuenta" action="actividad2_procesar.php" method="post" novalidate>
                    <fieldset>
                        <legend>Datos de la cuenta</legend>
                        <div class="form-grid">
                            <div class="field">
                                <label for="numeroCuenta">Número de cuenta</label>
                                <input type="text" id="numeroCuenta" name="numeroCuenta" required
                                       placeholder="Ej. 001-2345">
                            </div>
                            <div class="field">
                                <label for="nombreTitular">Nombre del titular</label>
                                <input type="text" id="nombreTitular" name="nombreTitular" required
                                       placeholder="Ej. María Pérez">
                            </div>
                            <div class="field">
                                <label for="saldo">Saldo actual (COP)</label>
                                <input type="number" id="saldo" name="saldo"
                                       step="0.01" min="0" required placeholder="Ej.500000">
                            </div>
                            <div class="field">
                                <label for="tipoCuenta">Tipo de cuenta</label>
                                <select id="tipoCuenta" name="tipoCuenta" required>
                                    <option value="Ahorros">Ahorros</option>
                                    <option value="Corriente">Corriente</option>
                                </select>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Operación</legend>
                        <div class="form-grid">
                            <div class="field">
                                <label for="operacion">Acción a realizar</label>
                                <select id="operacion" name="operacion" required>
                                    <option value="ingresar">Ingresar dinero</option>
                                    <option value="retirar">Retirar dinero</option>
                                    <option value="pagar">Pagar factura</option>
                                    <option value="transferir">Transferir saldo</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="monto">Monto (COP)</label>
                                <input type="number" id="monto" name="monto"
                                       step="0.01" min="0" required placeholder="Ej.100000">
                            </div>
                            <div class="field full conditional" id="group-concepto">
                                <label for="concepto">Concepto de la factura</label>
                                <input type="text" id="concepto" name="concepto"
                                       placeholder="Ej. Servicios públicos">
                            </div>
                        </div>

                        <div id="saldo-preview" class="saldo-preview" style="display:none;">
                            <span>Saldo resultante</span>
                            <strong>$0</strong>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div id="group-destino" class="conditional">
                            <legend>Cuenta destino (transferencia)</legend>
                            <div class="form-grid">
                                <div class="field">
                                    <label for="numeroDestino">Número de cuenta destino</label>
                                    <input type="text" id="numeroDestino" name="numeroDestino"
                                           placeholder="Ej. 009-8765">
                                </div>
                                <div class="field">
                                    <label for="nombreDestino">Titular destino</label>
                                    <input type="text" id="nombreDestino" name="nombreDestino"
                                           placeholder="Ej. Carlos Ruiz">
                                </div>
                                <div class="field full">
                                    <label for="saldoDestino">Saldo actual del destino (COP)</label>
                                    <input type="number" id="saldoDestino" name="saldoDestino"
                                           step="0.01" min="0" value="0">
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <div class="actions">
                        <button type="submit" class="btn">Ejecutar operación</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="actividad2_app.js"></script>
</body>
</html>

