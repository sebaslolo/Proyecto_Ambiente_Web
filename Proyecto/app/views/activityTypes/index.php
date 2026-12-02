<?php
$title = 'Tipos de actividad | AGLO';
$styles = ['inicio.css', 'admin/operacion.css', 'admin/tipos-actividad-extra.css', 'admin/crud-extra.css', 'admin/bootstrap-theme.css'];
$pageScript = 'admin/tipos-actividad.js';
$bodyClass = 'admin-page tipos-actividad-page';
require_once '../app/views/layouts/header.php';
?>

    <?php require_once '../app/views/layouts/catalogNav.php'; ?>

    <main class="admin-main">
        <section class="admin-page-title" aria-labelledby="tituloPagina">
            <div>
                <p class="tipos-eyebrow">Configuración / Catálogo</p>
                <h1 id="tituloPagina">Tipos de actividad</h1>
                <p>Organice las experiencias de AGLO con su precio base, duración y estado.</p>
            </div>
            <a class="btn btn-light" id="nuevoTipo" href="#formTipoActividad">
                <i class="fa-solid fa-plus" aria-hidden="true"></i> Nuevo tipo
            </a>
        </section>

        <section class="summary-grid" aria-label="Resumen de tipos de actividad">
            <article class="summary-card"><span>Total de tipos</span><strong id="totalTipos">0</strong></article>
            <article class="summary-card"><span>Activos</span><strong id="tiposActivos">0</strong></article>
            <article class="summary-card"><span>Inactivos</span><strong id="tiposInactivos">0</strong></article>
        </section>

        <section class="admin-panel" aria-labelledby="tituloCatalogo">
            <div class="tipos-panel-heading">
                <div>
                    <h2 id="tituloCatalogo">Catálogo de tipos</h2>
                    <p id="resultadoTipos" role="status" aria-live="polite"></p>
                </div>
                <a class="btn btn-sm btn-outline-dark" href="<?= escapar(BASE_URL) ?>/adminActivity/index">Ver actividades <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <form class="search-form tipos-filtros" id="filtrosTipos" role="search">
                <div class="tipos-busqueda">
                    <label class="form-label" for="buscarTipo">Buscar tipo</label>
                    <input class="form-control" id="buscarTipo" name="q" type="search" placeholder="Nombre o descripción">
                </div>
                <div>
                    <label class="form-label" for="filtroEstado">Estado</label>
                    <select class="form-select" id="filtroEstado" name="estado">
                        <option value="">Todos los estados</option>
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>
                <button class="btn btn-outline-dark" type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Buscar</button>
            </form>
            <div class="table-responsive" tabindex="0" role="region" aria-label="Listado de tipos de actividad">
                <table class="table align-middle tipos-table table-hover">
                    <caption class="visually-hidden">Tipos de actividad, precio base en colones y acciones de administración</caption>
                    <thead>
                        <tr>
                            <th scope="col">Tipo de actividad</th>
                            <th scope="col">Precio base</th>
                            <th scope="col">Duración estimada</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="listaTipos"></tbody>
                </table>
            </div>
            <template id="plantillaTipo">
                <tr>
                    <td class="tipo-detalle"><strong data-campo="nombre"></strong><small data-campo="descripcion"></small></td>
                    <td class="tipo-precio" data-campo="precio"></td>
                    <td data-campo="duracion"></td>
                    <td><span class="activity-status" data-campo="estado"></span></td>
                    <td class="text-end">
                        <a class="btn btn-sm activity-action-btn btn-outline-secondary" href="#formTipoActividad" data-editar><i class="fa-solid fa-pen" aria-hidden="true"></i> Editar</a>
                        <button class="btn btn-sm delete-action-btn btn-outline-danger" type="button" data-eliminar><i class="fa-solid fa-trash-can" aria-hidden="true"></i> Eliminar</button>
                    </td>
                </tr>
            </template>
        </section>

        <section class="admin-panel tipos-editor" aria-labelledby="tituloFormulario">
            <div class="tipos-panel-heading">
                <div>
                    <h2 id="tituloFormulario">Nuevo tipo de actividad</h2>
                    <p>Complete los campos obligatorios marcados con *.</p>
                </div>
            </div>
            <form id="formTipoActividad" novalidate method="post" action="<?= escapar(BASE_URL) ?>/activityType/apiStore">
                <input type="hidden" id="idTipoActividad" name="idTipoActividad">
                <div class="form-grid">
                    <div class="full-row">
                        <label class="form-label" for="nombreTipoActividad">Nombre del tipo de actividad *</label>
                        <input class="form-control" id="nombreTipoActividad" name="nombreTipoActividad" type="text" maxlength="100" required aria-describedby="errorNombreTipoActividad" placeholder="Ej. Senderismo costero">
                        <small id="errorNombreTipoActividad" aria-live="polite"></small>
                    </div>
                    <div class="full-row">
                        <label class="form-label" for="descripcionTipoActividad">Descripción *</label>
                        <textarea class="form-control" id="descripcionTipoActividad" name="descripcionTipoActividad" rows="3" maxlength="255" required aria-describedby="errorDescripcionTipoActividad" placeholder="Describa en qué consiste esta experiencia."></textarea>
                        <small id="errorDescripcionTipoActividad" aria-live="polite"></small>
                    </div>
                    <div>
                        <label class="form-label" for="precioBase">Precio base (₡) *</label>
                        <input class="form-control" id="precioBase" name="precioBase" type="number" min="0" max="99999999.99" step="0.01" inputmode="decimal" required aria-describedby="errorPrecioBase" placeholder="0.00">
                        <small id="errorPrecioBase" aria-live="polite"></small>
                    </div>
                    <div>
                        <label class="form-label" for="duracionEstimada">Duración estimada *</label>
                        <input class="form-control" id="duracionEstimada" name="duracionEstimada" type="text" maxlength="50" required aria-describedby="errorDuracionEstimada" placeholder="Ej. 2 horas 30 minutos">
                        <small id="errorDuracionEstimada" aria-live="polite"></small>
                    </div>
                    <div>
                        <label class="form-label" for="imagenTipoActividad">URL de imagen (opcional)</label>
                        <input class="form-control" id="imagenTipoActividad" name="imagenTipoActividad" type="url" maxlength="500" aria-describedby="errorImagenTipoActividad" placeholder="https://ejemplo.com/imagen.jpg">
                        <small id="errorImagenTipoActividad" aria-live="polite"></small>
                    </div>
                    <div>
                        <label class="form-label" for="idEstado">Estado *</label>
                        <select class="form-select" id="idEstado" name="estado" required aria-describedby="errorIdEstado">
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                        <small id="errorIdEstado" aria-live="polite"></small>
                    </div>
                </div>
                <p class="tipos-form-note"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Si un tipo tiene actividades asociadas, puede marcarlo como inactivo para conservar sus datos.</p>
                <div class="form-actions">
                    <button class="btn btn-success" id="guardarTipo" type="submit"><i class="fa-solid fa-check" aria-hidden="true"></i> <span>Guardar tipo</span></button>
                    <button class="btn btn-outline-dark" id="cancelarTipo" type="button">Cancelar</button>
                </div>
            </form>
        </section>
    </main>

    <?php require_once '../app/views/layouts/catalogFooter.php'; ?>
</body>
</html>
