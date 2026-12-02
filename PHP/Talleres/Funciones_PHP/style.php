/* ============================================================
   TALLER FUNCIONES PHP - Tema "developer console"
   ============================================================ */
:root {
    --primary: #0f766e;
    --primary-600: #0d9488;
    --primary-400: #2dd4bf;
    --primary-50: #f0fdfa;
    --accent: #f59e0b;
    --accent-bg: #fef3c7;
    --text: #0f172a;
    --text-muted: #64748b;
    --border: #e2e8f0;
    --bg: #f8fafc;
    --surface: #ffffff;
    --code-bg: #1e293b;
    --code-text: #e2e8f0;
    --radius: 14px;
    --radius-sm: 10px;
    --shadow-lg: 0 20px 40px rgba(15, 118, 110, .15);
    --transition: 200ms cubic-bezier(.4, 0, .2, 1);
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    background:
        radial-gradient(1200px 600px at 0% 0%, #ccfbf1 0%, transparent 55%),
        radial-gradient(1000px 500px at 100% 100%, #99f6e4 0%, transparent 55%),
        var(--bg);
    min-height: 100vh;
    color: var(--text);
    line-height: 1.55;
    padding: 40px 20px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.page {
    width: 100%;
    max-width: 900px;
    animation: pageIn 450ms ease both;
}

@keyframes pageIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ---------- Card ---------- */
.card {
    background: var(--surface);
    border-radius: var(--radius);
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border);
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, #115e59 0%, var(--primary) 60%, var(--primary-600) 100%);
    color: #fff;
    padding: 30px 32px 26px;
    position: relative;
    overflow: hidden;
}

.card-header::after {
    content: "";
    position: absolute;
    right: -70px; top: -70px;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255,255,255,.18) 0%, transparent 70%);
    pointer-events: none;
}

.header-meta {
    display: flex;
    gap: 10px;
    align-items: center;
    margin-bottom: 10px;
    flex-wrap: wrap;
}

.exercise-num {
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(255,255,255,.18);
    color: #fff;
}

.function-badge {
    font-family: ui-monospace, "Cascadia Code", Menlo, Consolas, monospace;
    font-size: .78rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--accent-bg);
    color: #92400e;
    letter-spacing: .02em;
}

.card-header h1 {
    font-size: 1.45rem;
    font-weight: 700;
    letter-spacing: -.02em;
    margin-bottom: 6px;
    position: relative;
    z-index: 1;
}

.card-header .description {
    font-size: .92rem;
    opacity: .92;
    position: relative;
    z-index: 1;
}

.card-body { padding: 32px; }

/* ---------- Secciones del ejercicio ---------- */
.section {
    margin-bottom: 24px;
}

.section:last-child { margin-bottom: 0; }

.section-title {
    font-size: .78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: var(--text-muted);
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.section-title::before {
    content: "";
    width: 4px;
    height: 14px;
    border-radius: 2px;
    background: var(--primary-600);
}

/* ---------- Código inline ---------- */
code {
    font-family: ui-monospace, "Cascadia Code", Menlo, Consolas, monospace;
    font-size: .88em;
    padding: 2px 6px;
    border-radius: 5px;
    background: var(--primary-50);
    color: var(--primary);
    border: 1px solid #ccfbf1;
}

/* ---------- Code block (código PHP / entrada) ---------- */
.code-block {
    font-family: ui-monospace, "Cascadia Code", Menlo, Consolas, monospace;
    font-size: .85rem;
    line-height: 1.6;
    background: var(--code-bg);
    color: var(--code-text);
    padding: 16px 18px;
    border-radius: var(--radius-sm);
    overflow-x: auto;
    white-space: pre-wrap;
    word-break: break-word;
}

/* ---------- Output block (resultado) ---------- */
.output-block {
    font-family: ui-monospace, "Cascadia Code", Menlo, Consolas, monospace;
    font-size: .9rem;
    line-height: 1.7;
    background: var(--primary-50);
    color: var(--text);
    padding: 16px 18px;
    border-left: 4px solid var(--primary-600);
    border-radius: var(--radius-sm);
    white-space: pre-wrap;
    word-break: break-word;
    overflow-x: auto;
}

.output-block strong { color: var(--primary); }

/* ---------- Tabla ---------- */
table {
    width: 100%;
    border-collapse: collapse;
    font-size: .9rem;
    background: #fff;
    border-radius: var(--radius-sm);
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(15,23,42,.06);
}

thead th {
    background: var(--primary-50);
    color: var(--primary);
    text-align: left;
    font-size: .74rem;
    text-transform: uppercase;
    letter-spacing: .07em;
    padding: 11px 14px;
    border-bottom: 1px solid var(--border);
}

tbody td {
    padding: 11px 14px;
    border-bottom: 1px solid var(--border);
    color: var(--text);
    vertical-align: top;
}

tbody tr:last-child td { border-bottom: none; }
tbody tr:hover { background: #fbfefd; }

/* ---------- Nota / tip ---------- */
.note {
    display: flex;
    gap: 10px;
    padding: 12px 16px;
    background: #fffbeb;
    border-left: 4px solid var(--accent);
    border-radius: var(--radius-sm);
    font-size: .88rem;
    color: #78350f;
}

.note::before {
    content: "i";
    flex-shrink: 0;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--accent);
    color: #fff;
    font-weight: 700;
    font-size: .78rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-style: italic;
}

/* ---------- Formulario (ej. 20) ---------- */
.inline-form {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
    padding: 14px 16px;
    background: #f8fafc;
    border: 1px dashed var(--border);
    border-radius: var(--radius-sm);
    margin-bottom: 16px;
}

.inline-form label {
    font-size: .88rem;
    font-weight: 600;
}

.inline-form input {
    flex: 1;
    min-width: 180px;
    padding: 10px 12px;
    font-size: .92rem;
    font-family: inherit;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    outline: none;
    transition: border-color var(--transition), box-shadow var(--transition);
}

.inline-form input:focus {
    border-color: var(--primary-600);
    box-shadow: 0 0 0 4px rgba(13, 148, 136, .15);
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 20px;
    font-size: .88rem;
    font-weight: 600;
    font-family: inherit;
    color: #fff;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-600) 100%);
    border: none;
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: transform var(--transition), box-shadow var(--transition);
    box-shadow: 0 4px 14px rgba(13, 148, 136, .35);
    text-decoration: none;
}

.btn:hover { transform: translateY(-1px); box-shadow: 0 8px 22px rgba(13, 148, 136, .45); }
.btn:active { transform: translateY(0); }

/* ---------- Badge "existe / no existe" ---------- */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: .85rem;
    font-weight: 700;
    margin-top: 8px;
}

.status-badge::before {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: currentColor;
}

.status-ok   { background: #dcfce7; color: #15803d; }
.status-no   { background: #fee2e2; color: #b91c1c; }

/* ---------- Navegación inferior ---------- */
.exercise-nav {
    margin-top: 32px;
    padding-top: 20px;
    border-top: 1px solid var(--border);
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.exercise-nav a {
    font-size: .85rem;
    font-weight: 600;
    color: var(--primary);
    text-decoration: none;
    padding: 8px 14px;
    border-radius: var(--radius-sm);
    border: 1.5px solid var(--border);
    transition: background var(--transition), border-color var(--transition);
}

.exercise-nav a:hover {
    background: var(--primary-50);
    border-color: var(--primary-400);
}

/* ---------- Índice ---------- */
.index-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 14px;
    margin-top: 8px;
}

.index-item {
    display: block;
    padding: 16px 18px;
    border-radius: var(--radius-sm);
    background: #fff;
    border: 1px solid var(--border);
    text-decoration: none;
    color: var(--text);
    transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
}

.index-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 118, 110, .12);
    border-color: var(--primary-400);
}

.index-item .num {
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--primary);
    margin-bottom: 4px;
}

.index-item .ttl {
    font-size: .95rem;
    font-weight: 600;
    margin-bottom: 6px;
    color: var(--text);
}

.index-item .fn {
    display: inline-block;
    font-family: ui-monospace, "Cascadia Code", Menlo, Consolas, monospace;
    font-size: .74rem;
    padding: 2px 8px;
    border-radius: 999px;
    background: var(--accent-bg);
    color: #92400e;
    font-weight: 700;
}

@media (max-width: 600px) {
    .card-body { padding: 22px; }
    .card-header { padding: 24px 22px; }
    .inline-form { flex-direction: column; align-items: stretch; }
}