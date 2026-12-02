<?php
$title = 'Mis reservaciones | AGLO';
$styles = ['inicio.css', 'catalogo.css'];
$pageScript = 'reservaciones/mis-reservaciones.js';
$bodyClass = 'public-page';
require_once '../app/views/layouts/header.php';
?>
<?php require_once '../app/views/layouts/publicNav.php'; ?>
        <main class="public-main">
            <section class="public-page-title">
                <div>
                    <h1>Mis reservaciones</h1>
                    <p>Historial de reservaciones realizadas.</p>
                </div>
                <a class="btn btn-light" href="<?= escapar(BASE_URL) ?>/activity/index">Catálogo</a>
            </section>
            <section>
    <div class="admin-alerts" aria-live="polite">
        <div class="alert alert-success alert-dismissible fade show" role="status" hidden data-mensaje="">
            <span>Operación realizada.</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
        <div class="alert alert-danger alert-dismissible fade show" role="alert" hidden data-mensaje="">
            <span>Error.</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    </div>
</section>
            <section class="summary-grid"><div class="summary-card">Reservaciones<strong id="totalReservaciones">0</strong></div><div class="summary-card">Monto acumulado<strong id="montoAcumulado">₡0</strong></div></section><section class="filtros"><label for="buscarReservacion">Buscar reservación</label><input id="buscarReservacion" type="search"><div id="filtrosEstado"></div></section><section class="admin-panel">
                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Monto</th>
                                <th>Estado</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-condicion="vacio">
                                <td colspan="4" class="empty-row">No hay reservaciones registradas.</td>
                            </tr>
                            <template data-bucle="reservacion"><tr>
                                <td>Fecha</td>
                                <td>₡0</td>
                                <td>Pendiente</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-dark" href="#">Detalle</a>
                                </td>
                            </tr></template>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>

    <?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
