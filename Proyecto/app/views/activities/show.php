<?php
$title = 'Detalle de actividad | AGLO';
$styles = ['inicio.css', 'catalogo.css'];
$pageScript = null;
$bodyClass = 'public-page';
$activity = $data['activity'];
require_once '../app/views/layouts/header.php';
require_once '../app/views/layouts/publicNav.php';
?>
<main class="public-main">
    <section class="public-page-title">
        <div>
            <h1><?= escapar($activity ? $activity['nombreActividad'] : 'Actividad no disponible') ?></h1>
            <p><?= escapar($activity['nombreTipoActividad'] ?? '') ?></p>
        </div>
        <a class="btn btn-light" href="<?= escapar(BASE_URL) ?>/activity/index">Regresar</a>
    </section>
    <?php if ($activity):
        $available = max(0, $activity['cupoMaximo'] - $activity['ocupados']);
        $future = $activity['fechaHoraInicio'] > date('Y-m-d H:i:s');
        $image = $activity['imagenActividad'] ?? '';
        if (!filter_var($image, FILTER_VALIDATE_URL) || !in_array(parse_url($image, PHP_URL_SCHEME), ['http', 'https'], true)) {
            $image = BASE_URL . '/img/' . (in_array($image, ['img/logoAglo.png', '../img/logoAglo.png'], true) ? 'logoAglo.png' : 'fondoliso.png');
        }
    ?>
        <section class="detail-layout">
            <article class="detail-panel">
                <img class="detail-image" src="<?= escapar($image) ?>" alt="<?= escapar($activity['nombreActividad']) ?>">
                <div class="detail-body">
                    <h2><?= escapar($activity['nombreActividad']) ?></h2>
                    <p><?= escapar($activity['descripcionTipoActividad'] ?: 'Actividad turística en Ostional.') ?></p>
                </div>
            </article>
            <aside class="admin-panel">
                <div class="catalog-meta">
                    <span><strong>Inicio</strong> <span><?= escapar(fechaLocal($activity['fechaHoraInicio'])) ?></span></span>
                    <span><strong>Fin</strong> <span><?= escapar(fechaLocal($activity['fechaHoraFin'])) ?></span></span>
                    <span><strong>Precio</strong> <span><?= escapar(moneda($activity['precioActual'])) ?></span></span>
                    <span><strong>Cupo disponible</strong> <span><?= (int)$available ?></span></span>
                </div>
                <h3 class="mt-4">Colaboradores asignados</h3>
                <ul class="list-unstyled">
                    <?php foreach ($data['guides'] as $guide): ?>
                        <li><?= escapar($guide['nombre'] . ' ' . $guide['apellidoPaterno']) ?></li>
                    <?php endforeach; ?>
                    <?php if (!$data['guides']): ?><li>Sin colaboradores asignados.</li><?php endif; ?>
                </ul>
                <?php if ($available && $future && $activity['precioActual'] !== null && $activity['precioActual'] >= 0): ?>
                    <a class="btn btn-success w-100" href="<?= escapar(BASE_URL) ?>/reservation/create/<?= (int)$activity['idActividad'] ?>">Reservar</a>
                <?php else: ?>
                    <button class="btn btn-secondary w-100" type="button" disabled><?= !$future ? 'Actividad finalizada' : ($available ? 'Reserva no disponible' : 'Actividad llena') ?></button>
                <?php endif; ?>
            </aside>
        </section>
    <?php endif; ?>
</main>
<?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
