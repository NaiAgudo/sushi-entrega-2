<?php include __DIR__ . '/cabecera.php'; ?>

<section class="factura">
    <h2>Factura</h2>
    <p>
        <strong>Cliente:</strong> <?= e($factura['nombre']) ?> (<?= e($factura['usuario']) ?>)<br>
        <strong>Fecha:</strong> <?= e($factura['fecha']) ?>
    </p>

    <table>
        <thead>
            <tr><th>Concepto</th><th>Cantidad</th><th>Precio</th><th>Importe</th></tr>
        </thead>
        <tbody>
        <?php foreach ($factura['resumen']['lineas'] as $linea): ?>
            <tr>
                <td><?= e($linea['tipo'] . ' · ' . $linea['nombre']) ?></td>
                <td class="num"><?= (int)$linea['cantidad'] ?></td>
                <td class="num ticket"><?= e(formatoTicket($linea['precio'])) ?></td>
                <td class="num ticket"><?= e(formatoTicket($linea['importe'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="3">Subtotal</td><td class="num ticket"><?= e(formatoTicket($factura['resumen']['subtotal'])) ?></td></tr>
            <?php foreach ($factura['resumen']['ofertas'] as $oferta): ?>
                <tr class="oferta">
                    <td colspan="3">Descuento <?= e($oferta['concepto']) ?> ×<?= (int)$oferta['cantidad'] ?> (25 %)</td>
                    <td class="num ticket"><?= e(formatoTicket($oferta['descuento'])) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="total"><td colspan="3">TOTAL</td><td class="num ticket"><?= e(formatoTicket($factura['resumen']['total'])) ?></td></tr>
        </tfoot>
    </table>

    <p><a class="boton" href="index.php">Volver al inicio</a></p>
</section>

<?php include __DIR__ . '/pie.php'; ?>