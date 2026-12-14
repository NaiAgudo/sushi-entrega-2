<?php include __DIR__ . '/cabecera.php'; ?>

<section>

    <h2>Gestión de carta</h2>

    <p>
        Administra los productos disponibles en
        <?= e(NOMBRE_RESTAURANTE) ?>.
        Puedes añadir, modificar y eliminar platos.
    </p>

    <form method="post" action="index.php?pagina=menu">

        <div class="tabla-carta">

            <table class="editable">

                <thead>

                    <tr>
                        <th>Tipo</th>
                        <th>Nombre</th>
                        <th>Precio (€)</th>
                        <th>Imagen</th>
                        <th>Alérgenos</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                <?php foreach ($platos as $i => $plato): ?>

                    <tr>

                        <!-- TIPO DE PRODUCTO -->

                        <td>

                            <select
                                name="plato[<?= (int)$i ?>][tipo]"
                                aria-label="Tipo">

                                <?php foreach ($tipos as $valor => $texto): ?>

                                    <option
                                        value="<?= e($valor) ?>"
                                        <?= $plato['tipo'] === $valor
                                            ? 'selected' : '' ?>>

                                        <?= e($valor) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </td>

                        <!-- NOMBRE -->

                        <td>

                            <input type="text"
                                   name="plato[<?= (int)$i ?>][nombre]"
                                   value="<?= e($plato['nombre']) ?>"
                                   placeholder="Nombre del plato"
                                   aria-label="Nombre"
                                   required>

                        </td>

                        <!-- PRECIO -->

                        <td>

                            <input type="number"
                                   step="0.01"
                                   min="0.01"
                                   name="plato[<?= (int)$i ?>][precio]"
                                   value="<?= e(is_numeric($plato['precio']) ? (string)$plato['precio'] : '') ?>"
                                   placeholder="0.00"
                                   aria-label="Precio"
                                   required>

                        </td>

                        <!-- IMAGEN -->

                        <td>

                            <input type="text"
                                   name="plato[<?= (int)$i ?>][imagen]"
                                   value="<?= e($plato['imagen']) ?>"
                                   placeholder="imagen.jpg"
                                   aria-label="Imagen"
                                   required>

                        </td>

                        <!-- ALÉRGENOS -->

                        <td>

                            <input type="text"
                                   name="plato[<?= (int)$i ?>][alergenos]"
                                   value="<?= e($plato['alergenos']) ?>"
                                   placeholder="Separados por comas"
                                   aria-label="Alérgenos">

                        </td>

                        <!-- BOTÓN ELIMINAR -->

                        <td>

                            <button type="submit"
                                    name="accion"
                                    value="eliminar:<?= (int)$i ?>"
                                    class="peligro"
                                    formnovalidate>

                                Eliminar

                            </button>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <!-- BOTONES DEBAJO DE LA TABLA -->

        <div class="acciones">

            <button type="submit"
                    name="accion"
                    value="anadir"
                    class="anadir"
                    formnovalidate>

                + Añadir producto

            </button>

            <button type="submit"
                    name="accion"
                    value="guardar"
                    class="principal">

                Guardar cambios

            </button>

        </div>

        <p class="nota">
            Pulsa Añadir producto para incorporar una nueva fila.
            Utiliza Eliminar para quitar un producto de la carta.
        </p>

        <p class="nota">
            Los cambios no serán definitivos hasta pulsar
            Guardar cambios.
        </p>

        <p class="nota">
            Las imágenes de los productos deben estar guardadas
            en la carpeta <code>img/</code>.
        </p>

    </form>

</section>

<?php include __DIR__ . '/pie.php'; ?>
