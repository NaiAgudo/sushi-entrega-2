<?php include __DIR__ . '/cabecera.php'; ?>

<section>

    <h2>
        <?= $esNuevo ? 'Crear nuevo usuario' : 'Mi perfil' ?>
    </h2>

    <?php if ($usuario !== null): ?>

        <p>

            <?php if ($esNuevo): ?>

                <a href="index.php?pagina=perfil">
                    ← Volver a editar mi perfil
                </a>

            <?php else: ?>

                <a href="index.php?pagina=perfil&amp;nuevo=1">
                    Crear y conectar un usuario nuevo
                </a>

            <?php endif; ?>

        </p>

    <?php endif; ?>

    <form method="post"
          action="index.php?pagina=perfil<?= $esNuevo && $usuario !== null ? '&amp;nuevo=1' : '' ?>"
          enctype="multipart/form-data"
          class="formulario">

        <label for="username">Usuario</label>

        <input type="text"
               id="username"
               name="username"
               value="<?= e($datos['username']) ?>"
               <?= $esNuevo ? 'required' : 'readonly' ?>>

        <label for="password">Contraseña</label>

        <input type="text"
               id="password"
               name="password"
               value="<?= e($datos['password']) ?>"
               required>

        <label for="nombre">Nombre completo</label>

        <input type="text"
               id="nombre"
               name="nombre"
               value="<?= e($datos['nombre']) ?>"
               required>

        <label for="pais">País</label>

        <select id="pais" name="pais" required>

            <option value="">Seleccionar país</option>

            <?php foreach ($paises as $pais): ?>

                <option value="<?= e($pais) ?>"
                    <?= $datos['pais'] === $pais ? 'selected' : '' ?>>

                    <?= e($pais) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <label for="telefono">Teléfono</label>

        <input type="text"
               id="telefono"
               name="telefono"
               value="<?= e($datos['telefono']) ?>"
               placeholder="9 cifras, empieza por 6, 7 o 9"
               required>

        <label for="correo">Correo electrónico</label>

        <input type="text"
               id="correo"
               name="correo"
               value="<?= e($datos['correo']) ?>"
               placeholder="usuario@dominio.com"
               required>

        <label for="rol">Rol del usuario</label>

        <input type="text"
               id="rol"
               name="rol"
               value="<?= e($datos['rol']) ?>"
               readonly>

        <span class="etiqueta">Avatar</span>

        <div class="avatares">

            <?php foreach ($avatares as $avatar): ?>

                <label class="opcion-avatar">

                    <input type="radio"
                           name="avatar"
                           value="<?= e($avatar) ?>"
                           <?= ($datos['avatar'] ?? AVATAR_DEFECTO) === $avatar ? 'checked' : '' ?>>

                    <img class="avatar grande"
                         src="<?= e(rutaAvatar($avatar)) ?>"
                         alt="Avatar <?= e($avatar) ?>">

                </label>

            <?php endforeach; ?>

        </div>

        <label for="avatar_subido">
            O sube uno propio (JPG, PNG, GIF o WEBP, máx. 2 MB)
        </label>

        <input type="file"
               id="avatar_subido"
               name="avatar_subido"
               accept="image/png,image/jpeg,image/gif,image/webp">

        <button type="submit"
                name="accion"
                value="guardar_perfil">

            <?= $esNuevo ? 'Crear usuario' : 'Confirmar datos' ?>

        </button>

    </form>

</section>

<?php include __DIR__ . '/pie.php'; ?>
