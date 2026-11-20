<?php include __DIR__ . '/cabecera.php'; ?>

<section>
    <h2>Error</h2>
    <p class="mensaje-error"><?= e($mensaje ?? 'Se ha producido un error.') ?></p>
    <p><a class="boton" href="index.php">Volver al inicio</a></p>
</section>

<?php include __DIR__ . '/pie.php'; ?>