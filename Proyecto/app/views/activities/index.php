<?php
$title = 'Catálogo | AGLO';
$styles = ['inicio.css', 'catalogo.css'];
$pageScript = 'actividades.js';
$bodyClass = 'public-page';
require_once '../app/views/layouts/header.php';
?>
<?php require_once '../app/views/layouts/publicNav.php'; ?>
        <main class="public-main">
            <section class="public-page-title">
                <div>
                    <h1>Catálogo de actividades turísticas</h1>
                    <p>Actividades disponibles para visitar Playa Ostional.</p>
                </div>
                <div class="d-flex gap-2">
                    <a class="btn btn-light" href="<?= escapar(BASE_URL) ?>/">Inicio</a>

                    <a class="btn btn-outline-light" href="<?= escapar(BASE_URL) ?>/reservation/index">Mis reservaciones</a>

                    <a class="btn btn-outline-light" href="#" hidden data-fuera="" aria-disabled="true">
                        <i class="fa-solid fa-hands-helping"></i>
                        Mis voluntariados
                    </a>
                </div>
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
            <section class="filtros"><label for="buscarActividad">Buscar actividad</label><input id="buscarActividad" type="search" placeholder="Nombre de actividad"><div id="filtrosTipo" aria-label="Tipo de actividad"></div><p id="totalActividades" aria-live="polite"></p></section><section class="catalog-grid">
                <article class="catalog-card" data-condicion="vacio">
                    <div class="catalog-card-body">
                        <h2>No hay actividades disponibles</h2>
                        <p>Pronto publicaremos nuevas actividades.</p>
                    </div>
                </article>
                <template data-bucle="actividad"><article class="catalog-card">
                    <img src="<?= escapar(BASE_URL) ?>/img/fondoliso.png" alt="">
                    <div class="catalog-card-body">
                        <h2>Actividad</h2>
                        <div class="catalog-meta">
                            <span>Tipo</span>
                            <span>Fecha</span>
                            <span>Precio</span>
                            <span>Cupo</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-dark btn-sm" href="#">Detalle</a>
                            <a class="btn btn-success btn-sm" data-condicion="datos" href="#">Reservar</a>
                            <button class="btn btn-secondary btn-sm" type="button" disabled data-condicion="vacio">Actividad llena</button>
                        </div>
                    </div>
                </article></template>
            </section>
        </main>

<?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
