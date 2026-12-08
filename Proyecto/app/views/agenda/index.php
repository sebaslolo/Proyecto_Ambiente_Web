<?php
$title = 'Agenda de colaborador | AGLO';
$styles = ['inicio.css', 'admin/operacion.css', 'admin/crud-extra.css', 'admin/bootstrap-theme.css'];
$pageScript = 'agenda.js';
$bodyClass = 'admin-page';
require_once '../app/views/layouts/header.php';
?>

        <?php require_once '../app/views/layouts/accountNav.php'; ?>
        <main class="admin-main">
            <section class="admin-page-title">
                <div>
                    <h1>Agenda del colaborador</h1>
                    <p>Actividades turísticas asignadas.</p>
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
            <section class="filtros" id="filtrosAgenda"><button class="btn-filtro activo" data-categoria="Proximas">Próximas</button><button class="btn-filtro" data-categoria="Pasadas">Pasadas</button></section><section class="admin-panel">
                <div class="table-responsive">
                    <table class="table admin-table align-middle table-hover">
                        <thead>
                            <tr>
                                <th>Actividad</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-condicion="vacio">
                                <td colspan="5" class="empty-row">No hay actividades asignadas.</td>
                            </tr>
                            <template data-bucle="asignacion"><tr>
                                <td>Actividad</td>
                                <td>Inicio</td>
                                <td>Fin</td>
                                <td>Tipo</td>
                                <td>Activo</td>
                            </tr></template>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>

    <?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
