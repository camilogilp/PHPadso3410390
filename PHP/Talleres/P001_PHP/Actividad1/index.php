<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividad 1 - Registro de empleado</title>
    <link rel="stylesheet" href="actividad1_style.css">
</head>
<body>
    <main class="page">
        <div class="card">
            <header class="card-header">
                <h1>Registro de empleado</h1>
                <p>Complete el formulario para calcular impuestos y elegibilidad de voto.</p>
            </header>
            <div class="card-body">
                <form id="form-empleado" action="actividad1_procesardatos.php" method="post" novalidate>
                    <div class="form-grid">
                        <div class="field full">
                            <label for="nombre">Nombre completo</label>
                            <input type="text" id="nombre" name="nombre" required minlength="3" maxlength="100" autocomplete="name" placeholder="Ej. Fernando Gaitán">
                        </div>
                        <div class="field">
                            <label for="sueldo">Sueldo mensual (COP)</label>
                            <input type="number" id="sueldo" name="sueldo" step="0.01" min="0" required placeholder="Ej.2000000">
                            <span id="hint-sueldo" class="field-hint"></span>
                        </div>
                        <div class="field">
                            <label for="email">Correo electrónico</label>
                            <input type="email" id="email" name="email" required maxlength="150" autocomplete="email" placeholder="nombre@correo.com">
                            <span class="field-hint">Se usará para notificaciones.</span>
                        </div>
                        <div class="field">
                            <label for="fechaNacimiento">Fecha de nacimiento</label>
                            <input type="date" id="fechaNacimiento" name="fechaNacimiento" max="<?= date('Y-m-d') ?>" required>
                            <span id="hint-fecha" class="field-hint"></span>
                        </div>
                        <div class="field">
                            <label for="peso">Peso (kg)</label>
                            <input type="number" id="peso" name="peso" step="0.1" min="0.1" max="500" required placeholder="Ej.70.5">
                        </div>
                        <div class="field full">
                            <label for="altura">Altura (en metros)</label>
                            <input type="number" id="altura" name="altura" step="0.01" min="0.3" max="3" required placeholder="Ej.1.75">
                        </div>
                    </div>
                    <div class="actions">
                        <button type="submit" class="btn">Registrar empleado</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script src="actividad1_app.js" defer></script>
</body>
</html>
