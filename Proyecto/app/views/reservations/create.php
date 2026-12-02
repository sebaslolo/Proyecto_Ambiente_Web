<?php
$title = 'Reservar actividad | AGLO';
$styles = ['inicio.css', 'catalogo.css'];
$pageScript = 'reservaciones/reservar.js';
$bodyClass = 'public-page';
require_once '../app/views/layouts/header.php';
?>
<?php require_once '../app/views/layouts/publicNav.php'; ?>
        <main class="public-main">
            <section class="public-page-title">
                <div>
                    <h1>Reservar actividad</h1>
                    <p>Actividad</p>
                </div>
                <a class="btn btn-light" href="#">Regresar</a>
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
            <section class="detail-layout">
                <article class="detail-panel">
                    <img class="detail-image" src="<?= escapar(BASE_URL) ?>/img/fondoliso.png" alt="">
                    <div class="detail-body">
                        <h2>Actividad</h2>
                        <div class="catalog-meta">
                            <span>Fecha</span>
                            <span>Precio</span>
                            <span>Cupo</span>
                        </div>
                    </div>
                </article>
                <section class="admin-panel">
                    <div class="alert alert-danger" hidden data-mensaje=""></div>
                    <form method="post" class="was-validated" novalidate id="formReservacion" action="<?= escapar(BASE_URL) ?>/reservation/apiStore/<?= (int)$data['id'] ?>">
                        <input type="hidden" id="idActividad" name="idActividad">
                        <div class="mb-3">
                            <label class="form-label" for="cantidadPersonas">Cantidad de personas</label>
                            <input class="form-control" type="number" min="1" required id="cantidadPersonas" name="cantidadPersonas">
                        <small id="errorCantidadPersonas" aria-live="polite"></small></div>
                        <button class="btn btn-success w-100" type="submit">Confirmar reservación</button><p>Subtotal: <strong id="subtotalReserva">₡0</strong></p><p>Total: <strong id="totalReserva">₡0</strong></p>
                    </form>
                </section>
            </section>
        </main>

    <?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
