<?php include __DIR__ . '/cabecera.php'; ?>

<section class="bienvenida">

    <h2>
        Bienvenido a <?= e(NOMBRE_RESTAURANTE) ?>
    </h2>

    <p>
        Descubre el auténtico sabor de Japón.
        Sushi preparado al momento, ingredientes seleccionados
        y una carta pensada para los amantes del sushi.
    </p>

    <p>
        Nigiris, makis, temakis, sashimi y mucho más.
        Elige tus favoritos y disfruta de nuestras ofertas.
    </p>

    <?php if ($usuario !== null): ?>

        <p>

            ¡Hola,

            <strong>
                <?= e($usuario['nombre'] ?? $usuario['username']) ?>
            </strong>!

        </p>

        <p>
            Ya puedes disfrutar de nuestra carta
            y realizar tus pedidos.
        </p>

        <a class="boton boton-inicio"
           href="index.php?pagina=pedido">

            Realizar mi pedido

        </a>

    <?php else: ?>

        <p>

            Inicia sesión para descubrir nuestra carta
            y realizar tus pedidos.

        </p>

        <a class="boton boton-inicio"
           href="index.php?pagina=perfil">

            Crear una cuenta

        </a>

    <?php endif; ?>

</section>

<?php include __DIR__ . '/pie.php'; ?>
