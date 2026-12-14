<?php include __DIR__ . '/cabecera.php'; ?>

<h2>Generar pedido</h2>

<p>
    Selecciona tus productos favoritos de
    <?= e(NOMBRE_RESTAURANTE) ?>.
</p>

<form method="post" action="index.php?pagina=pedido">

    <?php foreach (TIPOS_MENU as $tipo => $tituloSeccion):

        $esSushi = in_array($tipo, TIPOS_SUSHI, true);

        $porPieza = $esSushi || $tipo === 'Sashimi';

        // Todas las cantidades aumentan de una en una
        $paso = 1;

        $maximo = $porPieza ? MAX_PIEZAS : MAX_UNIDADES;

    ?>

        <section>

            <h3><?= e($tituloSeccion) ?></h3>

            <?php if ($esSushi): ?>

                <p class="nota">
                    Selecciona las piezas de una en una.
                    La cantidad final debe ser par,
                    hasta <?= MAX_PIEZAS ?> piezas por sabor.
                </p>

            <?php elseif ($tipo === 'Sashimi'): ?>

                <p class="nota">
                    Hasta <?= MAX_PIEZAS ?> piezas por sabor.
                </p>

            <?php endif; ?>

            <?php if (empty($productos[$tipo])): ?>

                <p class="nota">
                    No hay productos disponibles en esta sección.
                </p>

            <?php endif; ?>

            <div class="productos">

                <?php foreach ($productos[$tipo] ?? [] as $id => $producto): ?>

                    <article class="producto">

                        <!-- Imagen del producto -->

                        <img class="foto"
                             src="<?= e(IMG_URL . $producto['imagen']) ?>"
                             alt="<?= e($producto['nombre']) ?>">

                        <!-- Nombre -->

                        <h4><?= e($producto['nombre']) ?></h4>

                        <!-- Precio -->

                        <p class="precio">

                            <?= e(number_format(
                                $producto['precio'], 2, ',', '.'
                            )) ?> €

                            <?= $porPieza ? ' / pieza' : '' ?>

                        </p>

                        <!-- Alérgenos -->

                        <div class="alergenos">

                            <?php foreach ($producto['alergenos_lista'] as $alergeno): ?>

                                <img src="<?= e(IMG_URL . imagenAlergeno($alergeno)) ?>"
                                     alt="<?= e($alergeno) ?>"
                                     title="<?= e($alergeno) ?>">

                            <?php endforeach; ?>

                        </div>

                        <!-- Selector de cantidad -->

                        <label>

                            Cantidad

                            <input type="number"
                                   name="cant[<?= (int)$id ?>]"
                                   min="0"
                                   max="<?= $maximo ?>"
                                   step="<?= $paso ?>"
                                   value="<?= e($cantidades[$id] ?? 0) ?>">

                        </label>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endforeach; ?>

    <!-- RESUMEN DEL PEDIDO -->

    <?php if ($resumen !== null): ?>

        <section class="resumen">

            <h3>
                Resumen del pedido (última comprobación)
            </h3>

            <table>

                <thead>

                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Importe</th>
                    </tr>

                </thead>

                <tbody>

                <?php foreach ($resumen['lineas'] as $linea): ?>

                    <tr>

                        <td>
                            <?= e($linea['tipo'] . ' · ' . $linea['nombre']) ?>
                        </td>

                        <td class="num">
                            <?= (int)$linea['cantidad'] ?>
                        </td>

                        <td class="num ticket">
                            <?= e(formatoTicket($linea['precio'])) ?>
                        </td>

                        <td class="num ticket">
                            <?= e(formatoTicket($linea['importe'])) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

                <tfoot>

                    <!-- Subtotal -->

                    <tr>

                        <td colspan="3">Subtotal</td>

                        <td class="num ticket">

                            <?= e(formatoTicket($resumen['subtotal'])) ?>

                        </td>

                    </tr>

                    <!-- Ofertas aplicadas -->

                    <?php foreach ($resumen['ofertas'] as $oferta): ?>

                        <tr class="oferta">

                            <td colspan="3">

                                Oferta:

                                <?= e($oferta['concepto']) ?>

                                ×<?= (int)$oferta['cantidad'] ?>

                                (25 % dto.)

                            </td>

                            <td class="num ticket">

                                <?= e(formatoTicket($oferta['descuento'])) ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <!-- Si no hay ofertas -->

                    <?php if (!$resumen['ofertas']): ?>

                        <tr>

                            <td colspan="4" class="nota">

                                No hay ofertas aplicables
                                en este pedido.

                            </td>

                        </tr>

                    <?php endif; ?>

                    <!-- Total -->

                    <tr class="total">

                        <td colspan="3">Total</td>

                        <td class="num ticket">

                            <?= e(formatoTicket($resumen['total'])) ?>

                        </td>

                    </tr>

                </tfoot>

            </table>

        </section>

    <?php endif; ?>

    <!-- BOTONES DEL PEDIDO -->

    <div class="acciones">

        <button type="submit"
                name="accion"
                value="comprobar">

            Comprobar ofertas

        </button>

        <?php if ($puedeFinalizar): ?>

            <button type="submit"
                    name="accion"
                    value="finalizar"
                    class="principal"
                    formnovalidate>

                Finalizar pedido

            </button>

        <?php endif; ?>

    </div>

    <?php if ($puedeFinalizar): ?>

        <p class="nota">

            Finalizar pedido confirma el pedido tal y como
            quedó en la última comprobación de ofertas.

        </p>

    <?php endif; ?>

</form>

<?php include __DIR__ . '/pie.php'; ?>
