<?php include __DIR__ . '/cabecera.php'; ?>

<section>
    <h2>Mejores clientes</h2>

    <?php if (empty($ranking)): ?>
        <p>Todavía no hay ningún cliente con pedidos.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Puesto</th><th>Usuario</th><th>Nombre</th><th>Pedidos</th><th>Total gastado</th></tr>
            </thead>
            <tbody>
            <?php foreach ($ranking as $posicion => $cliente): ?>
                <tr>
                    <td class="num"><?= $posicion + 1 ?></td>
                    <td><?= e($cliente['usuario']) ?></td>
                    <td><?= e($cliente['nombre']) ?></td>
                    <td class="num"><?= (int)$cliente['pedidos'] ?></td>
                    <td class="num ticket"><?= e(formatoTicket($cliente['total'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/pie.php'; ?>