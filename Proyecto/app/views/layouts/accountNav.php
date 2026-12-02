<header class="admin-navbar navbar navbar-expand-xl" data-bs-theme="dark">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand admin-brand" data-rol="ADMIN" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'ADMIN' ? '' : 'hidden' ?> href="<?= escapar(BASE_URL) ?>/dashboard/index">
            <img alt="Logo AGLO" src="<?= escapar(BASE_URL) ?>/img/logoAglo.png">
            <span>AGLO</span>
        </a>
        <a class="navbar-brand admin-brand" data-rol="COLABORADOR" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'COLABORADOR' ? '' : 'hidden' ?> href="<?= escapar(BASE_URL) ?>/agenda/index">
            <img alt="Logo AGLO" src="<?= escapar(BASE_URL) ?>/img/logoAglo.png">
            <span>AGLO</span>
        </a>
        <button class="navbar-toggler admin-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Mostrar navegación" id="bars">
            <span class="navbar-toggler-icon"></span>
        </button>
        <nav class="collapse navbar-collapse" id="adminNavbar" aria-label="Navegación de cuenta">
            <ul class="navbar-nav me-auto mb-2 mb-xl-0 admin-links">
                <li class="nav-item" data-rol="ADMIN" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'ADMIN' ? '' : 'hidden' ?>>
                    <a class="nav-link" href="<?= escapar(BASE_URL) ?>/dashboard/index">
                        <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                        <span>Panel</span>
                    </a>
                </li>
                <li class="nav-item" data-rol="COLABORADOR" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'COLABORADOR' ? '' : 'hidden' ?>>
                    <a class="nav-link" href="<?= escapar(BASE_URL) ?>/agenda/index">
                        <i class="fa-solid fa-calendar-check" aria-hidden="true"></i>
                        <span>Agenda</span>
                    </a>
                </li>
                <li class="nav-item dropdown" data-rol="ADMIN" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'ADMIN' ? '' : 'hidden' ?>>
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                        <span>Operación</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/adminActivity/index">
                                Actividades
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/dashboard/index#reservacionesRecientes">
                                Reservaciones
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/assignment/index">
                                colaboradores
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">
                                Retroalimentación
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item dropdown" data-rol="ADMIN" data-fuera="" hidden>
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-water" aria-hidden="true"></i>
                        <span>Conservación</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Monitoreos</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Avistamientos</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Tortugas</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Nidos</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Nacimientos</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown" data-rol="ADMIN" data-fuera="" hidden>
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i>
                        <span>Recursos</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Herramientas</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Préstamos</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown" data-rol="ADMIN" <?= ($data['session']['rol'] ?? 'VISITANTE') === 'ADMIN' ? '' : 'hidden' ?>>
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                        <span>Configuración</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/user/index">Usuarios</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Roles por usuario</a></li>
                        <li><a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/role/index">Roles</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/activityType/index">Tipos de actividad</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Estados</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Rutas</a></li>
                    </ul>
                </li>
            </ul>
            <div class="admin-actions">
                <div class="dropdown" data-fuera="" hidden>
                    <button class="btn language-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Esp</button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Español</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Inglés</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Francés</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Italiano</a></li>
                        <li><a class="dropdown-item" href="#" data-fuera="" hidden aria-disabled="true">Portugués</a></li>
                    </ul>
                </div>
                <form method="post" class="d-inline" action="<?= escapar(BASE_URL) ?>/auth/logout">
<input type="hidden" name="csrf" value="<?= escapar($_SESSION['csrf']) ?>">

                    <button class="btn logout-btn btn-outline-light" type="submit">Cerrar Sesión</button>
                </form>
            </div>
        </nav>
    </div>
</header>
