<header class="admin-navbar navbar navbar-expand-xl" data-bs-theme="dark">
        <div class="container-fluid px-3 px-lg-4">
            <a class="navbar-brand admin-brand" href="<?= escapar(BASE_URL) ?>/dashboard/index">
                <img src="<?= escapar(BASE_URL) ?>/img/logoAglo.png" alt="Logo AGLO">
                <span>AGLO</span>
            </a>
            <button class="navbar-toggler admin-toggler" id="bars" type="button" aria-controls="adminNavbar" aria-expanded="false" aria-label="Mostrar navegación" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon" aria-hidden="true"></span>
            </button>
            <nav class="collapse navbar-collapse" id="adminNavbar" aria-label="Navegación de cuenta">
                <ul class="navbar-nav me-auto mb-2 mb-xl-0 admin-links">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= escapar(BASE_URL) ?>/dashboard/index"><i class="fa-solid fa-gauge-high" aria-hidden="true"></i> Panel</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-calendar-days" aria-hidden="true"></i> Operación
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/adminActivity/index">Actividades</a></li>
                            <li><a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/dashboard/index#reservacionesRecientes">Reservaciones</a></li>
                            <li><a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/assignment/index">Colaboradores</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-sliders" aria-hidden="true"></i> Configuración
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/user/index">Usuarios</a></li>
                            <li><a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/role/index">Roles</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= escapar(BASE_URL) ?>/activityType/index">Tipos de actividad</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="admin-actions">
                    <form method="post" class="d-inline" action="<?= escapar(BASE_URL) ?>/auth/logout">
<input type="hidden" name="csrf" value="<?= escapar($_SESSION['csrf']) ?>">
                        <button class="btn logout-btn btn-outline-light" type="submit">Cerrar sesión</button>
                    </form>
                </div>
            </nav>
        </div>
    </header>
