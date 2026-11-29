<?php
$title = 'Confirmación | AGLO';
$styles = ['inicio.css', 'catalogo.css'];
$pageScript = null;
$bodyClass = 'public-page';
$reservation = $data['reservation'];
require_once '../app/views/layouts/header.php';
require_once '../app/views/layouts/publicNav.php';
?>
<main class="public-main">
    <section class="public-page-title">
        <div><h1>Confirmación de reservación</h1><p>Resumen de la reservación realizada.</p></div>
        <a class="btn btn-light" href="<?= escapar(BASE_URL) ?>/activity/index">Catálogo</a>
    </section>
    <section class="admin-panel">
        <h2 id="numeroReservacion">Reservación #<?= (int)$reservation['idReservacion'] ?></h2>
        <div class="summary-grid">
            <div class="summary-card"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i>
                <span>Fecha</span><strong><?= escapar(fechaLocal($reservation['fechaReservacion'], false)) ?></strong>
            </div>
            <div class="summary-card"><i class="fa-solid fa-money-bill" aria-hidden="true"></i>
                <span>Monto</span><strong><?= escapar(moneda($reservation['montoTotal'])) ?></strong>
            </div>
            <div class="summary-card"><i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <span>Estado</span><strong><?= escapar($reservation['estado']) ?></strong>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead><tr><th>Actividad</th><th>Personas</th><th>Precio unitario</th><th>Subtotal</th></tr></thead>
                <tbody>
                    <?php foreach ($data['details'] as $detail): ?>
                        <tr>
                            <td><?= escapar($detail['nombreActividad']) ?><br><small><?= escapar(fechaLocal($detail['fechaHoraInicio'])) ?></small></td>
                            <td><?= (int)$detail['cantidadPersonas'] ?></td>
                            <td><?= escapar(moneda($detail['precioUnitario'])) ?></td>
                            <td><?= escapar(moneda($detail['subtotal'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$data['details']): ?><tr><td colspan="4" class="empty-row">Sin actividades registradas.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="form-actions">
            <?php if ($data['session']['rol'] === 'ADMIN'): ?>
                <a class="btn btn-outline-dark" href="<?= escapar(BASE_URL) ?>/dashboard/index">Volver al panel</a>
            <?php else: ?>
                <a class="btn btn-outline-dark" href="<?= escapar(BASE_URL) ?>/reservation/index">Mis reservaciones</a>
                <?php if ($reservation['estado'] === 'Pendiente'): ?>
                    <a class="btn btn-success" href="<?= escapar(BASE_URL) ?>/reservation/pay/<?= (int)$reservation['idReservacion'] ?>">Pagar reservación</a>
                <?php endif; ?>
            <?php endif; ?>
            <a class="btn btn-success" href="<?= escapar(BASE_URL) ?>/activity/index">Reservar otra actividad</a>
        </div>
    </section>
</main>
<?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
