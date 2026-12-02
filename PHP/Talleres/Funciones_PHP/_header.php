<?php
/**
 * Cabecera común. Espera que se definan antes de incluir:
 *   $num, $titulo, $funcion, $descripcion, $prev, $next
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio <?= $num ?? '?' ?> - Taller Funciones PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <article class="card">
            <header class="card-header">
                <div class="header-meta">
                    <span class="exercise-num">Ejercicio <?= $num ?? '?' ?></span>
                    <?php if (!empty($funcion)): ?>
                        <span class="function-badge"><?= htmlspecialchars($funcion) ?></span>
                    <?php endif; ?>
                </div>
                <h1><?= htmlspecialchars($titulo ?? '') ?></h1>
                <?php if (!empty($descripcion)): ?>
                    <p class="description"><?= htmlspecialchars($descripcion) ?></p>
                <?php endif; ?>
            </header>
            <div class="card-body"></div>