<?php
$title = 'Roles | AGLO';
$styles = ['inicio.css', 'admin/operacion.css', 'admin/crud-extra.css', 'admin/bootstrap-theme.css'];
$pageScript = 'admin/roles.js';
$bodyClass = 'admin-page roles-page';
require_once '../app/views/layouts/header.php';
?>

    <?php require_once '../app/views/layouts/catalogNav.php'; ?>

    <main class="admin-main">
        <section class="admin-page-title" aria-labelledby="tituloPagina">
            <div>
                <p class="crud-eyebrow">Configuración / Catálogo</p>
                <h1 id="tituloPagina">Roles</h1>
                <p>Administre los roles disponibles para los usuarios de AGLO.</p>
            </div>
            <a class="btn btn-light" id="nuevoRol" href="#formRol"><i class="fa-solid fa-plus" aria-hidden="true"></i> Nuevo rol</a>
        </section>

        <section class="summary-grid" aria-label="Resumen de roles">
            <article class="summary-card"><span>Total de roles</span><strong id="totalRoles">0</strong></article>
            <article class="summary-card"><span>Asignados</span><strong id="rolesAsignados">0</strong></article>
            <article class="summary-card"><span>Sin asignar</span><strong id="rolesSinAsignar">0</strong></article>
        </section>

        <section class="admin-panel" aria-labelledby="tituloCatalogo">
            <div class="crud-panel-heading">
                <div>
                    <h2 id="tituloCatalogo">Catálogo de roles</h2>
                    <p id="resultadoRoles" role="status" aria-live="polite"></p>
                </div>
                <a class="btn btn-sm btn-outline-dark" href="<?= escapar(BASE_URL) ?>/user/index">Ver usuarios <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <form class="search-form crud-search" id="filtrosRoles" role="search">
                <div>
                    <label class="form-label" for="buscarRol">Buscar rol</label>
                    <input class="form-control" id="buscarRol" type="search" name="q" placeholder="Nombre del rol">
                </div>
                <button class="btn btn-outline-dark" type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Buscar</button>
            </form>
            <div class="table-responsive" tabindex="0" role="region" aria-label="Listado de roles">
                <table class="table align-middle crud-table table-hover">
                    <caption class="visually-hidden">Roles y usuarios asignados</caption>
                    <thead>
                        <tr>
                            <th scope="col">Rol</th>
                            <th scope="col">Usuarios asignados</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Fecha de creación</th>
                            <th scope="col" class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="listaRoles"></tbody>
                </table>
            </div>
            <template id="plantillaRol">
                <tr>
                    <td data-campo="nombre"></td>
                    <td data-campo="usuarios"></td>
                    <td data-campo="tipo"></td>
                    <td data-campo="fecha"></td>
                    <td class="text-end">
                        <a class="btn btn-sm activity-action-btn btn-outline-secondary" href="#formRol" data-editar><i class="fa-solid fa-pen" aria-hidden="true"></i> Editar</a>
                        <button class="btn btn-sm delete-action-btn btn-outline-danger" type="button" data-eliminar><i class="fa-solid fa-trash-can" aria-hidden="true"></i> Eliminar</button>
                    </td>
                </tr>
            </template>
        </section>

        <section class="admin-panel" aria-labelledby="tituloFormulario">
            <div class="crud-panel-heading">
                <div>
                    <h2 id="tituloFormulario">Nuevo rol</h2>
                    <p>Complete el campo obligatorio marcado con *.</p>
                </div>
            </div>
            <form id="formRol" class="crud-form" novalidate method="post" action="<?= escapar(BASE_URL) ?>/role/apiStore">
                <input type="hidden" id="idRol" name="idRol">
                <label class="form-label" for="rol">Nombre del rol *</label>
                <input class="form-control" id="rol" name="rol" type="text" maxlength="20" required aria-describedby="errorRol" placeholder="Ej. VOLUNTARIO">
                <small id="errorRol" aria-live="polite"></small>
                <p class="crud-note">Los roles del sistema no se pueden renombrar ni eliminar. Para renombrar o eliminar un rol personalizado, primero reasigne sus usuarios.</p>
                <div class="form-actions">
                    <button class="btn btn-success" id="guardarRol" type="submit"><i class="fa-solid fa-check" aria-hidden="true"></i> <span>Guardar rol</span></button>
                    <button class="btn btn-outline-dark" id="cancelarRol" type="button">Cancelar</button>
                </div>
            </form>
        </section>
    </main>

    <?php require_once '../app/views/layouts/catalogFooter.php'; ?>
</body>
</html>
