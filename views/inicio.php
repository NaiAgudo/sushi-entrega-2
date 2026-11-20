<?php include __DIR__ . '/cabecera.php'; ?>

<section>
    <h2>Bienvenido a <?= e(NOMBRE_RESTAURANTE) ?></h2>
    <p>Sushi por encargo, preparado al momento. Usa el menú superior para acceder a las opciones de la aplicación.</p>

    <?php if ($usuario !== null): ?>
        <p>Hola, <strong><?= e($usuario['nombre'] ?? $usuario['username']) ?></strong>. Ya puedes generar un pedido.</p>
    <?php else: ?>
        <p>Conéctate con tu usuario y contraseña (arriba a la derecha) o crea un usuario nuevo desde <a href="index.php?pagina=perfil">Perfil</a>.</p>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/pie.php'; ?>