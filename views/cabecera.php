
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e(NOMBRE_RESTAURANTE) ?></title>

    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>

<header class="banner">

    <!-- Nombre del restaurante -->

    <a class="logo" href="index.php">
        <span class="marca">
            <?= e(NOMBRE_RESTAURANTE) ?>
        </span>
    </a>

    <div class="conexion">

        <?php if ($usuario !== null): ?>

            <!-- Usuario conectado -->

            <form method="post" action="index.php"
                  class="usuario-conectado">

                <img class="avatar"
                     src="<?= e(rutaAvatar($usuario['avatar'] ?? null)) ?>"
                     alt="Avatar de <?= e($usuario['username']) ?>">

                <span>
                    <?= e($usuario['nombre'] ?? $usuario['username']) ?>
                </span>

                <button type="submit"
                        name="accion"
                        value="logout">

                    Desconectar

                </button>

            </form>

        <?php else: ?>

            <!-- Formulario de conexión -->

            <form method="post"
                  action="index.php<?= $pagina !== 'error' ? '?pagina=' . e($pagina) : '' ?>"
                  class="form-login">

                <input type="text"
                       name="login_user"
                       placeholder="Usuario"
                       aria-label="Usuario"
                       required>

                <input type="password"
                       name="login_pass"
                       placeholder="Contraseña"
                       aria-label="Contraseña"
                       required>

                <button type="submit"
                        name="accion"
                        value="login">

                    Conectar

                </button>

            </form>

            <?php if ($errorLogin !== null): ?>

                <p class="error-login">
                    <?= e($errorLogin) ?>
                </p>

            <?php endif; ?>

        <?php endif; ?>

    </div>

</header>

<!-- Menú de navegación -->

<nav>

    <?php

    // Opciones disponibles según el usuario conectado
    $opciones = [
        ['inicio', 'Inicio', true],
        ['perfil', 'Perfil', true],
        ['pedido', 'Generar pedido', $usuario !== null],
        ['menu', 'Gestión de carta', $usuario !== null && $esAdmin],
        ['clientes', 'Mejores clientes', $usuario !== null],
    ];

    foreach ($opciones as [$destino, $texto, $activa]):

        if ($activa):
    ?>

        <a href="index.php?pagina=<?= e($destino) ?>"
           class="<?= $pagina === $destino ? 'actual' : '' ?>">

            <?= e($texto) ?>

        </a>

        <?php else: ?>

            <span class="desactivado"
                  aria-disabled="true"
                  title="Opción no disponible">

                <?= e($texto) ?>

            </span>

        <?php endif; ?>

    <?php endforeach; ?>

</nav>

<main>

    <!-- Mensajes de confirmación -->

    <?php if (!empty($mensaje) &&
        !in_array(
            $titulo ?? '',
            ['Error', 'Acceso denegado'],
            true
        )): ?>

        <p class="exito">
            <?= e($mensaje) ?>
        </p>

    <?php endif; ?>

    <!-- Mensajes de error -->

    <?php if (!empty($errores)): ?>

        <div class="errores">

            <strong>Hay errores:</strong>

            <ul>

                <?php foreach ($errores as $error): ?>

                    <li><?= e($error) ?></li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>
