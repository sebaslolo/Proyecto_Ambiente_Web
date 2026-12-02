<header class="menu">
            <div class="logo">
                <img src="<?= escapar(BASE_URL) ?>/img/logoAglo.png" alt="Logo AGLO">
                <h2>AGLO</h2>
            </div>
            <nav>
                <ul id="menu">
                    <li><a class="activo" href="<?= escapar(BASE_URL) ?>/">Inicio</a></li>
                    <li><a href="<?= escapar(BASE_URL) ?>/#nosotros">Sobre nosotros</a></li>
                    <li><a href="<?= escapar(BASE_URL) ?>/#mapa">Explora</a></li>
                <li><a href="<?= escapar(BASE_URL) ?>/activity/index">Actividades</a></li>
<li data-rol="CLIENTE" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'CLIENTE' ? '' : 'hidden' ?>><a href="<?= escapar(BASE_URL) ?>/reservation/index">Mis reservaciones</a></li>
<li data-rol="COLABORADOR" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'COLABORADOR' ? '' : 'hidden' ?>><a href="<?= escapar(BASE_URL) ?>/agenda/index">Mi agenda</a></li>
<li data-rol="ADMIN" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'ADMIN' ? '' : 'hidden' ?>><a href="<?= escapar(BASE_URL) ?>/dashboard/index">Panel</a></li>
<li data-rol="ADMIN" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'ADMIN' ? '' : 'hidden' ?>><a href="<?= escapar(BASE_URL) ?>/user/index">Usuarios</a></li>
<li data-rol="ADMIN" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'ADMIN' ? '' : 'hidden' ?>><a href="<?= escapar(BASE_URL) ?>/adminActivity/index">Administrar actividades</a></li>
<li data-rol="ADMIN" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'ADMIN' ? '' : 'hidden' ?>><a href="<?= escapar(BASE_URL) ?>/assignment/index">Asignaciones</a></li>
<li data-rol="AUTENTICADO" <?= $data['session'] ? '' : 'hidden' ?>><a href="#" data-cerrar-sesion>Cerrar sesión</a></li></ul>
            </nav>
            <div class="usuario">
                <select aria-label="Idioma" disabled>
                    <option value="es">Esp</option>
                    <option value="">Eng</option>
                    <option value="">Fr</option>
                    <option value="">It</option>
                    <option value="">Pt</option>
                </select>
                <button type="button" data-login="" data-rol="VISITANTE" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'VISITANTE' ? '' : 'hidden' ?>>Inicio Sesión</button>
            </div>
            <div id="bars" role="button" tabindex="0" aria-label="Mostrar navegación" aria-controls="menu" aria-expanded="false">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </div>
        </header>
<?php if ($data['session']): ?>
<form id="cerrarSesion" hidden method="post" action="<?= escapar(BASE_URL) ?>/auth/logout">
    <input type="hidden" name="csrf" value="<?= escapar($_SESSION['csrf']) ?>">
</form>
<?php endif; ?>
