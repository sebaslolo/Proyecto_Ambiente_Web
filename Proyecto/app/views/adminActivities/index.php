<?php
$title = 'Actividades | AGLO';
$styles = ['inicio.css', 'admin/operacion.css', 'admin/crud-extra.css', 'admin/bootstrap-theme.css'];
$pageScript = 'admin/actividades.js';
$bodyClass = 'admin-page';
require_once '../app/views/layouts/header.php';
?>

        <?php require_once '../app/views/layouts/accountNav.php'; ?>
        <main class="admin-main">
            <section class="admin-page-title">
                <div>
                    <h1>Actividades</h1>
                    <p>Oferta turística disponible para reservaciones.</p>
                </div>
                <a class="btn btn-light" href="<?= escapar(BASE_URL) ?>/adminActivity/index#formActividad">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    <span>Nueva actividad</span>
                </a>
            </section>
            <section class="summary-grid" aria-label="Resumen de actividades">
                <article class="summary-card"><span>Total de actividades</span><strong id="totalActividades">0</strong></article>
                <article class="summary-card"><span>Activas</span><strong id="actividadesActivas">0</strong></article>
                <article class="summary-card"><span>Inactivas</span><strong id="actividadesInactivas">0</strong></article>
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
            <section class="admin-panel">
                <form class="search-form mb-3" method="get" novalidate>
                    <input class="form-control form-control-sm" type="search" name="q" placeholder="Buscar actividad" aria-label="Buscar actividad">
                    <button class="btn btn-sm search-btn btn-outline-secondary" type="submit" aria-label="Buscar">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    </button>
                </form>
                <div class="table-responsive">
                    <table class="table admin-table activities-table align-middle table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Tipo de actividad</th>
                                <th>Fecha y hora de inicio</th>
                                <th>Fecha y hora de fin</th>
                                <th>Cupo máximo</th>
                                <th>Precio actual</th>
                                <th>Estado</th>
                                <th class="actions-header">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-condicion="vacio">
                                <td colspan="8" class="empty-row">No hay actividades registradas.</td>
                            </tr>
                            <template data-bucle="actividad"><tr>
                                <td class="activity-name">Tour</td>
                                <td>Tipo</td>
                                <td>15/08/2026 16:30</td>
                                <td>15/08/2026 18:30</td>
                                <td class="capacity-cell">20</td>
                                <td class="price-cell">₡0</td>
                                <td>
                                    <span class="activity-status">Activo</span>
                                </td>
                                <td class="activity-actions text-end">
                                    <a class="btn btn-sm activity-action-btn btn-outline-secondary" href="#">
                                        <i class="fa-solid fa-person-hiking" aria-hidden="true"></i>
                                        <span>colaboradores</span>
                                    </a>
                                    <a class="btn btn-sm activity-action-btn btn-outline-secondary" href="<?= escapar(BASE_URL) ?>/adminActivity/index#formActividad">
                                        <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                        <span>Editar</span>
                                    </a>
                                    <button class="btn btn-sm activity-action-btn delete-action-btn btn-outline-danger" type="button" data-delete-field="idActividad" data-delete-id="" data-delete-action="" data-delete-name="">
                                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                        <span>Eliminar</span>
                                    </button>
                                </td>
                            </tr></template>
                        </tbody>
                    </table>
                </div>
            </section>
        <section class="admin-panel" data-formulario="">
                <div class="alert alert-danger" hidden data-mensaje=""></div>
                <form method="post" class="crud-form" novalidate id="formActividad" action="<?= escapar(BASE_URL) ?>/adminActivity/apiStore">
                    <input type="hidden" id="idActividad" name="idActividad">
                    <div class="alert alert-danger form-errors" role="alert" hidden data-mensaje="">
                        <strong>Revise los datos indicados.</strong>
                        <ul class="mb-0 mt-2"><template data-bucle="fieldError"><li>Error de validación</li></template></ul>
                    </div>
                    <div class="form-grid">
                        <div class="full-row">
                            <label class="form-label" for="nombreActividad">Nombre de la actividad</label>
                            <input class="form-control" type="text" maxlength="100" required id="nombreActividad" name="nombreActividad"><small id="errorNombreActividad" aria-live="polite"></small>
                        </div>
                        <div>
                            <label class="form-label" for="idTipoActividad">Tipo de actividad</label>
                            <select class="form-select" id="idTipoActividad" name="tipoActividad.idTipoActividad" required>
                                <option value="">Seleccione</option>
                                <option value="" data-opcion="tipo">Tour</option>
                            </select><small id="errorIdTipoActividad" aria-live="polite"></small>
                        </div>
                        <div>
                            <label class="form-label" for="idEstado">Estado</label>
                            <select class="form-select" id="idEstado" name="estado.idEstado" required>
                                <option value="">Seleccione</option>
                                <option value="" data-opcion="estado">Activo</option>
                            </select><small id="errorIdEstado" aria-live="polite"></small>
                        </div>
                        <div>
                            <label class="form-label" for="fechaHoraInicio">Fecha y hora de inicio</label>
                            <input class="form-control" type="datetime-local" id="fechaHoraInicio" name="fechaHoraInicio" required><small id="errorFechaHoraInicio" aria-live="polite"></small>
                        </div>
                        <div>
                            <label class="form-label" for="fechaHoraFin">Fecha y hora de fin</label>
                            <input class="form-control" type="datetime-local" id="fechaHoraFin" name="fechaHoraFin" required><small id="errorFechaHoraFin" aria-live="polite"></small>
                        </div>
                        <div>
                            <label class="form-label" for="cupoMaximo">Cupo máximo</label>
                            <input class="form-control" type="number" min="1" required id="cupoMaximo" name="cupoMaximo"><small id="errorCupoMaximo" aria-live="polite"></small>
                        </div>
                        <div>
                            <label class="form-label" for="precioActual">Precio actual</label>
                            <input class="form-control" type="number" min="0" step="0.01" required id="precioActual" name="precioActual"><small id="errorPrecioActual" aria-live="polite"></small>
                        </div>
                        <div class="full-row">
                            <label class="form-label" for="imagenActividad">Imagen</label>
                            <input class="form-control" type="text" maxlength="500" id="imagenActividad" name="imagenActividad" placeholder="URL de imagen"><small id="errorImagenActividad" aria-live="polite"></small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <a class="btn btn-outline-dark" href="<?= escapar(BASE_URL) ?>/adminActivity/index">Cancelar</a>
                        <button class="btn btn-success" type="submit">
                            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                            <span>Guardar</span>
                        </button>
                    </div>
                </form>
            </section></main>
        <?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
