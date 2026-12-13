<?php include __DIR__ . '/cabecera.php'; ?>

<h2>Gestión de carta</h2>

<form method="post" action="index.php?pagina=menu">

    <div class="acciones">

        <button type="submit"
                name="accion"
                value="guardar"
                class="principal">

            Guardar

        </button>

        <button type="submit"
                name="accion"
                value="anadir"
                formnovalidate>

            Añadir plato

        </button>

    </div>

    <table class="editable">

        <thead>

            <tr>
                <th>Tipo</th>
                <th>Nombre</th>
                <th>Precio (€)</th>
                <th>Imagen</th>
                <th>Alérgenos (separados por comas)</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

        <?php foreach ($platos as $i => $plato): ?>

            <tr>

                <td>

                    <select name="plato[<?= (int)$i ?>][tipo]"
                            aria-label="Tipo">

                        <?php foreach ($tipos as $valor => $texto): ?>

                            <option value="<?= e($valor) ?>"
                                <?= $plato['tipo'] === $valor ? 'selected' : '' ?>>

                                <?= e($valor) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </td>

                <td>

                    <input type="text"
                           name="plato[<?= (int)$i ?>][nombre]"
                           value="<?= e($plato['nombre']) ?>"
                           aria-label="Nombre">

                </td>

                <td>

                    <input type="number"
                           step="0.01"
                           min="0"
                           name="plato[<?= (int)$i ?>][precio]"
                           value="<?= e(is_numeric($plato['precio']) ? (string)$plato['precio'] : '') ?>"
                           aria-label="Precio">

                </td>

                <td>

                    <input type="text"
                           name="plato[<?= (int)$i ?>][imagen]"
                           value="<?= e($plato['imagen']) ?>"
                           aria-label="Imagen">

                </td>

                <td>

                    <input type="text"
                           name="plato[<?= (int)$i ?>][alergenos]"
                           value="<?= e($plato['alergenos']) ?>"
                           aria-label="Alérgenos">

                </td>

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

    <div class="acciones">

        <button type="submit"
                name="accion"
                value="guardar"
                class="principal">

            Guardar

        </button>

        <button type="submit"
                name="accion"
                value="anadir"
                formnovalidate>

            Añadir plato

        </button>

    </div>

    <p class="nota">
        Añadir y eliminar modifican la tabla; los cambios
        no se guardan en el fichero hasta pulsar «Guardar».
        Las imágenes deben estar en la carpeta <code>img/</code>.
    </p>

</form>

<?php include __DIR__ . '/pie.php'; ?>