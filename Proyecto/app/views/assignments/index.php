<?php
$title = 'Asignación de colaboradores | AGLO';
$styles = ['inicio.css', 'admin/operacion.css', 'admin/crud-extra.css', 'admin/bootstrap-theme.css'];
$pageScript = 'asignaciones.js';
$bodyClass = 'admin-page';
require_once '../app/views/layouts/header.php';
?>

        <?php require_once '../app/views/layouts/accountNav.php'; ?>
        <main class="admin-main">
            <section class="admin-page-title">
                <div>
                    <h1>Asignar colaboradores</h1>
                    <p>Actividad</p>
                </div>
                <a class="btn btn-light" href="<?= escapar(BASE_URL) ?>/adminActivity/index">Regresar</a>
            </section>
            <section class="summary-grid" aria-label="Resumen de asignaciones de la actividad seleccionada">
                <article class="summary-card"><span>Total de asignaciones</span><strong id="totalAsignaciones">0</strong></article>
                <article class="summary-card"><span>Activas</span><strong id="asignacionesActivas">0</strong></article>
                <article class="summary-card"><span>Inactivas</span><strong id="asignacionesInactivas">0</strong></article>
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
            <section class="admin-panel"><label class="form-label" for="actividadAsignacion">Actividad</label><select class="form-select" id="actividadAsignacion"></select><p id="estadoVacioActividades" hidden>No hay actividades para asignar.</p></section><section class="admin-panel">
                <form class="form-grid" method="post" novalidate id="formAsignacion" action="<?= escapar(BASE_URL) ?>/assignment/apiStore">
                    <div>
                        <label class="form-label" for="idGuia">colaborador</label>
                        <select class="form-select" id="idGuia" name="idGuia" required>
                            <option value="">Seleccione</option>
                            <option value="" data-opcion="guia">colaborador</option>
                        </select>
                    <small id="errorIdGuia"></small></div>
                    <div>
                        <label class="form-label" for="idEstado">Estado</label>
                        <select class="form-select" id="idEstado" name="idEstado" required>
                            <option value="">Seleccione</option>
                            <option value="" data-opcion="estado">Activo</option>
                        </select>
                    <small id="errorIdEstado"></small></div>
                    <div class="form-actions full-row">
                        <button class="btn btn-success" type="submit">
                            <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                            <span>Asignar</span>
                        </button>
                    </div>
                </form>
            </section>
            <section class="admin-panel">
                <div class="table-responsive">
                    <table class="table admin-table align-middle table-hover">
                        <thead>
                            <tr>
                                <th>colaborador</th>
                                <th>Fecha de asignación</th>
                                <th>Estado</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-condicion="vacio">
                                <td colspan="4" class="empty-row">No hay colaboradores asignados.</td>
                            </tr>
                            <template data-bucle="asignacion"><tr>
                                <td>colaborador</td>
                                <td>Fecha</td>
                                <td>Activo</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-danger" type="button" data-delete-field="idGuia" data-delete-action="" data-delete-id="" data-delete-name="">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                        <span>Remover</span>
                                    </button>
                                </td>
                            </tr></template>
                        </tbody>
                    </table>
                </div>
            </section>
        <section class="admin-panel" id="colaboradoresDisponibles"><h2>Colaboradores registrados</h2>
                <div class="table-responsive">
                    <table class="table admin-table align-middle table-hover">
                        <thead><tr><th>Usuario</th><th>Ingreso</th><th>Disponibilidad</th><th>Estado</th><th></th></tr></thead>
                        <tbody>
                            <tr data-condicion="vacio">
                                <td colspan="5" class="empty-row">No hay colaboradores registrados.</td>
                            </tr>
                            <template data-bucle="guia"><tr>
                                <td>colaborador</td>
                                <td>Fecha</td>
                                <td>Disponible</td>
                                <td>Activo</td>
                                <td class="text-end" hidden data-fuera="">
                                    <a class="btn btn-sm btn-outline-dark" href="#"><i class="fa-solid fa-pen" aria-hidden="true"></i> <span>Editar</span></a>
                                    <button class="btn btn-sm btn-outline-danger" type="button" data-delete-field="idGuia" data-delete-id="" data-delete-action="" data-delete-name="">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i> <span>Eliminar</span>
                                    </button>
                                </td>
                            </tr></template>
                        </tbody>
                    </table>
                </div>
            </section></main>
        <?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
