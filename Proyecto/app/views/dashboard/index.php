<?php
$title = 'Panel administrativo | AGLO';
$styles = ['inicio.css', 'dashboard-extra.css', 'admin/crud-extra.css', 'admin/bootstrap-theme.css'];
$pageScript = 'dashboard.js';
$bodyClass = 'admin-page dashboard-page';
require_once '../app/views/layouts/header.php';
?>

        <?php require_once '../app/views/layouts/accountNav.php'; ?>
        <main class="admin-main admin-content">
            <section class="dashboard-page-heading">
                <div>
                    <p class="dashboard-eyebrow">AGLO</p>
                    <h1>Panel de control</h1>
                    <p>Resumen administrativo del sistema.</p>
                </div>
                <a class="dashboard-primary-action" href="<?= escapar(BASE_URL) ?>/adminActivity/index#formActividad">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    <span>Nueva actividad</span>
                </a>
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
            <section class="dashboard-kpi-grid" aria-label="Indicadores principales">
                <a class="dashboard-kpi-card dashboard-kpi-card--users" href="<?= escapar(BASE_URL) ?>/user/index">
                    <span class="dashboard-kpi-icon" aria-hidden="true"><i class="fa-solid fa-users"></i></span>
                    <span class="dashboard-kpi-copy">
                        <span>Usuarios registrados</span>
                        <strong>0</strong>
                    </span>
                    <i class="fa-solid fa-arrow-up-right-from-square dashboard-kpi-link" aria-hidden="true"></i>
                </a>
                <a class="dashboard-kpi-card dashboard-kpi-card--activities" href="<?= escapar(BASE_URL) ?>/adminActivity/index">
                    <span class="dashboard-kpi-icon" aria-hidden="true"><i class="fa-solid fa-calendar-days"></i></span>
                    <span class="dashboard-kpi-copy">
                        <span>Actividades próximas</span>
                        <strong>0</strong>
                    </span>
                    <i class="fa-solid fa-arrow-up-right-from-square dashboard-kpi-link" aria-hidden="true"></i>
                </a>
                <a class="dashboard-kpi-card dashboard-kpi-card--reservations" href="<?= escapar(BASE_URL) ?>/dashboard/index#reservacionesRecientes">
                    <span class="dashboard-kpi-icon" aria-hidden="true"><i class="fa-solid fa-calendar-check"></i></span>
                    <span class="dashboard-kpi-copy">
                        <span>Reservaciones registradas</span>
                        <strong>0</strong>
                    </span>
                    <i class="fa-solid fa-arrow-up-right-from-square dashboard-kpi-link" aria-hidden="true"></i>
                </a>
                <article class="dashboard-kpi-card dashboard-kpi-card--revenue">
                    <span class="dashboard-kpi-icon" aria-hidden="true"><i class="fa-solid fa-coins"></i></span>
                    <span class="dashboard-kpi-copy">
                        <span>Monto reservado</span>
                        <strong>₡0</strong>
                    </span>
                </article>
            </section>
            <section class="dashboard-insights-grid" aria-label="Resumen de reservaciones">
                <article class="dashboard-panel dashboard-chart-panel dashboard-chart-panel--trend">
                    <div class="dashboard-panel-heading">
                        <div>
                            <span class="dashboard-panel-icon" aria-hidden="true"><i class="fa-solid fa-chart-line"></i></span>
                            <h2>Reservaciones por mes</h2>
                        </div>
                    </div>
                    <div class="dashboard-chart-wrap" data-condicion="datos">
                        <canvas id="reservationsMonthlyChart" role="img" aria-label="Tendencia mensual de reservaciones"></canvas>
                    </div>
                    <p class="dashboard-empty-state" data-condicion="datos">
                        <i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i>
                        <span>No hay reservaciones registradas.</span>
                    </p>
                </article>
                <article class="dashboard-panel dashboard-chart-panel dashboard-chart-panel--status">
                    <div class="dashboard-panel-heading">
                        <div>
                            <span class="dashboard-panel-icon" aria-hidden="true"><i class="fa-solid fa-chart-pie"></i></span>
                            <h2>Estado de las reservaciones</h2>
                        </div>
                    </div>
                    <div class="dashboard-chart-wrap dashboard-chart-wrap--doughnut" data-condicion="datos">
                        <canvas id="reservationsStatusChart" role="img" aria-label="Distribución de reservaciones por estado"></canvas>
                    </div>
                    <p class="dashboard-empty-state" data-condicion="datos">
                        <i class="fa-regular fa-chart-bar" aria-hidden="true"></i>
                        <span>No hay reservaciones registradas.</span>
                    </p>
                </article>
            </section>
            <section class="dashboard-panel"><h2>Monto confirmado por tipo de actividad</h2><div class="dashboard-chart-wrap"><canvas id="incomeTypeChart" role="img" aria-label="Monto de reservaciones confirmadas por tipo de actividad"></canvas></div><p class="dashboard-empty-state" id="sinIngresos">No hay reservaciones confirmadas.</p><p id="graficosNoDisponibles" hidden>Los gráficos requieren conexión al CDN. Los indicadores y tablas siguen disponibles.</p></section><section class="dashboard-guide-card" aria-label="Disponibilidad de colaboradores">
                <div class="dashboard-guide-icon" aria-hidden="true"><i class="fa-solid fa-person-hiking"></i></div>
                <div class="dashboard-guide-content">
                    <span>colaboradores disponibles</span>
                    <strong>
                        <span>0</span>
                        <small>/ <span>0</span></small>
                    </strong>
                </div>
                <div class="dashboard-guide-meter" role="progressbar" aria-valuemin="0" aria-label="Proporción de colaboradores disponibles" aria-valuenow="0" aria-valuemax="0">
                    <span></span>
                </div>
                <a class="dashboard-text-action" href="<?= escapar(BASE_URL) ?>/assignment/index">
                    <span>Ver todas</span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </section>
            <section class="dashboard-lists-grid" id="reservacionesRecientes">
                <article class="dashboard-panel dashboard-list-panel">
                    <div class="dashboard-panel-heading">
                        <div>
                            <span class="dashboard-panel-icon" aria-hidden="true"><i class="fa-solid fa-route"></i></span>
                            <h2>Próximas actividades</h2>
                        </div>
                        <a class="dashboard-text-action" href="<?= escapar(BASE_URL) ?>/adminActivity/index">
                            <span>Ver todas</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="dashboard-activity-list" data-condicion="vacio">
                        <template data-bucle="actividad"><a class="dashboard-activity-item" href="<?= escapar(BASE_URL) ?>/adminActivity/index#formActividad">
                            <span class="dashboard-activity-date">01 Ene</span>
                            <span class="dashboard-activity-copy">
                                <strong>Actividad</strong>
                                <small></small>
                            </span>
                            <span class="dashboard-activity-cupo">
                                <i class="fa-solid fa-users" aria-hidden="true"></i>
                                <span>0</span>
                            </span>
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        </a></template>
                    </div>
                    <p class="dashboard-empty-state" data-condicion="vacio">
                        <i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i>
                        <span>No hay actividades próximas.</span>
                    </p>
                </article>
                <article class="dashboard-panel dashboard-list-panel">
                    <div class="dashboard-panel-heading">
                        <div>
                            <span class="dashboard-panel-icon" aria-hidden="true"><i class="fa-solid fa-receipt"></i></span>
                            <h2>Reservaciones recientes</h2>
                        </div>
                        <a class="dashboard-text-action" href="<?= escapar(BASE_URL) ?>/dashboard/index#reservacionesRecientes">
                            <span>Ver todas</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="table-responsive" data-condicion="vacio">
                        <table class="table dashboard-reservations-table align-middle mb-0 table-hover">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Monto</th>
                                    <th>Estado</th>
                                    <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template data-bucle="reservacion"><tr>
                                    <td>
                                        <strong>Usuario</strong>
                                        <small></small>
                                    </td>
                                    <td>₡0</td>
                                    <td>
                                        <span class="dashboard-status">Pendiente</span>
                                    </td>
                                    <td class="text-end">
                                        <a class="dashboard-detail-link" href="#" title="Ver detalle">
                                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                            <span class="visually-hidden">Ver detalle</span>
                                        </a>
                                    </td>
                                </tr></template>
                            </tbody>
                        </table>
                    </div>
                    <p class="dashboard-empty-state" data-condicion="vacio">
                        <i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i>
                        <span>No hay reservaciones registradas.</span>
                    </p>
                </article>
            </section>
        </main>



    <?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
