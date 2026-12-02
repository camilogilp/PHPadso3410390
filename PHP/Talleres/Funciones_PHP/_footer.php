                <nav class="exercise-nav">
                    <a href="index.php">Índice</a>
                    <?php if (!empty($prev)): ?>
                        <a href="<?= $prev ?>">Anterior</a>
                    <?php endif; ?>
                    <?php if (!empty($next)): ?>
                        <a href="<?= $next ?>">Siguiente</a>
                    <?php endif; ?>
                </nav>
            </div>
        </article>
    </main>
</body>
</html>