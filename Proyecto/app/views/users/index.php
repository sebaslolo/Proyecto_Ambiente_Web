<?php
$title = 'Usuarios | AGLO';
$styles = ['inicio.css', 'admin/operacion.css', 'admin/crud-extra.css', 'admin/bootstrap-theme.css'];
$pageScript = 'usuarios.js';
$bodyClass = 'admin-page';
require_once '../app/views/layouts/header.php';
?>

        <?php require_once '../app/views/layouts/accountNav.php'; ?>
        <main class="admin-main">
            <section class="admin-page-title">
                <div>
                    <h1>Usuarios</h1>
                    <p>Listado y mantenimiento de usuarios registrados.</p>
                </div>
                <a class="btn btn-light" href="<?= escapar(BASE_URL) ?>/user/index#formUsuario">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    <span>Crear usuario</span>
                </a>
            </section>
            <section class="summary-grid" aria-label="Resumen de usuarios">
                <article class="summary-card"><span>Total de usuarios</span><strong id="totalUsuarios">0</strong></article>
                <article class="summary-card"><span>Activos</span><strong id="usuariosActivos">0</strong></article>
                <article class="summary-card"><span>Inactivos</span><strong id="usuariosInactivos">0</strong></article>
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
            <section class="filtros" id="filtrosRol"></section><section class="admin-panel">
                <form class="search-form mb-3" method="get" novalidate>
                    <input class="form-control form-control-sm" type="search" name="q" placeholder="Buscar por nombre o correo">
                    <button class="btn btn-sm btn-outline-dark" type="submit" aria-label="Buscar">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    </button>
                </form>
                <div class="table-responsive">
                    <table class="table admin-table align-middle table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo electrónico</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Fecha de registro</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-condicion="vacio">
                                <td colspan="6" class="empty-row">No hay usuarios registrados.</td>
                            </tr>
                            <template data-bucle="usuario"><tr>
                                <td>Nombre</td>
                                <td>correo@aglo.cr</td>
                                <td>CLIENTE</td>
                                <td>Activo</td>
                                <td>01/01/2026</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-dark" href="<?= escapar(BASE_URL) ?>/user/index#formUsuario">
                                        <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                        <span>Editar</span>
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger" type="button" data-delete-field="idUsuario" data-delete-id="" data-delete-action="" data-delete-name="">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                        <span>Eliminar</span>
                                    </button>
                                </td>
                            </tr></template>
                        </tbody>
                    </table>
                </div>
            </section>
        <section class="admin-panel" data-formulario="">
                <form method="post" class="crud-form" novalidate id="formUsuario" action="<?= escapar(BASE_URL) ?>/user/apiStore">
                    <input type="hidden" id="idUsuario" name="idUsuario">
                    <div class="alert alert-danger form-errors" role="alert" hidden data-mensaje="">
                        <strong>Revise los datos indicados.</strong>
                        <ul class="mb-0 mt-2">
                            <template data-bucle="fieldError"><li>Error de validación</li></template>
                        </ul>
                    </div>
                    <div class="form-grid">
                        <div>
                            <label class="form-label" for="username">Usuario</label>
                            <input class="form-control" type="text" maxlength="30" required id="username" name="username"><small id="errorUsername" aria-live="polite"></small>
                            <div class="invalid-feedback" hidden data-mensaje=""></div>
                        </div>
                        <div>
                            <label class="form-label" for="password">Contraseña</label>
                            <input class="form-control" type="password" id="password" name="password" maxlength="512" placeholder=""><small id="errorPassword" aria-live="polite"></small>
                            <div class="invalid-feedback" hidden data-mensaje=""></div>
                        </div>
                        <div>
                            <label class="form-label" for="nombre">Nombre</label>
                            <input class="form-control" type="text" maxlength="20" required id="nombre" name="nombre"><small id="errorNombre" aria-live="polite"></small>
                            <div class="invalid-feedback" hidden data-mensaje=""></div>
                        </div>
                        <div>
                            <label class="form-label" for="apellidoPaterno">Apellido paterno</label>
                            <input class="form-control" type="text" maxlength="30" required id="apellidoPaterno" name="apellidoPaterno"><small id="errorApellidoPaterno" aria-live="polite"></small>
                            <div class="invalid-feedback" hidden data-mensaje=""></div>
                        </div>
                        <div>
                            <label class="form-label" for="apellidoMaterno">Apellido materno</label>
                            <input class="form-control" type="text" maxlength="30" id="apellidoMaterno" name="apellidoMaterno"><small id="errorApellidoMaterno" aria-live="polite"></small>
                        </div>
                        <div>
                            <label class="form-label" for="correo">Correo electrónico</label>
                            <input class="form-control" type="email" maxlength="75" id="correo" name="correo"><small id="errorCorreo" aria-live="polite"></small>
                            <div class="invalid-feedback" hidden data-mensaje=""></div>
                        </div>
                        <div>
                            <label class="form-label" for="telefono">Teléfono</label>
                            <input class="form-control" type="text" maxlength="25" id="telefono" name="telefono"><small id="errorTelefono" aria-live="polite"></small>
                        </div>
                        <div>
                            <label class="form-label" for="idEstado">Estado</label>
                            <select class="form-select" id="idEstado" name="estado.idEstado" required>
                                <option value="">Seleccione</option>
                                <option value="" data-opcion="estado">Activo</option>
                            </select><small id="errorIdEstado" aria-live="polite"></small>
                        </div>
                        <div class="full-row">
                            <label class="form-label" for="idRol">Rol</label>
                            <select class="form-select" id="idRol" name="idRol">
                                <option value="">Sin rol</option>
                                <option value="" data-opcion="rol">CLIENTE</option>
                            </select><small id="errorIdRol" aria-live="polite"></small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <a class="btn btn-outline-dark" href="<?= escapar(BASE_URL) ?>/user/index">Cancelar</a>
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
