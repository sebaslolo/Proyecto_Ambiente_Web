(() => {
    'use strict';
    const tbody = document.querySelector('tbody');
    const plantilla = tbody.querySelector('template[data-bucle="actividad"]');
    const vacio = tbody.querySelector('[data-condicion="vacio"]');
    const formulario = document.getElementById('formActividad');
    const buscador = document.querySelector('input[name="q"]');
    const campo = (id) => formulario.querySelector('#' + id);
    let actividades = Datos.listar('actividades');
    const mostrarActividades = (filtradas) => {
        Componentes.resumen(actividades, ['totalActividades', 'actividadesActivas', 'actividadesInactivas']);
        const lista = filtradas != null ? filtradas : actividades;
        tbody.innerHTML = '';
        lista.forEach((actividad) => {
            const fila = Utilidades.clonar(plantilla);
            const valores = [actividad.nombreActividad, Datos.obtener('tiposActividad', actividad.idTipoActividad)?.nombreTipoActividad || 'Sin tipo', Utilidades.fechaHora(actividad.fechaHoraInicio), Utilidades.fechaHora(actividad.fechaHoraFin), actividad.cupoMaximo, Utilidades.moneda(actividad.precioActual)];
            fila.querySelectorAll('td').forEach((td, i) => { if (i < 6) td.textContent = valores[i]; });
            const estado = fila.querySelector('.activity-status'); estado.textContent = actividad.estado; estado.classList.toggle('status-active', actividad.estado === 'Activo'); estado.classList.toggle('status-inactive', actividad.estado !== 'Activo');
            const enlaces = fila.querySelectorAll('a');
            enlaces[0].href = BASE_URL + '/assignment/index?actividad=' + actividad.idActividad;
            enlaces[1].href = '#formActividad'; enlaces[1].dataset.id = actividad.idActividad; enlaces[1].addEventListener('click', () => editarActividad(actividad));
            const eliminar = fila.querySelector('button'); eliminar.dataset.id = actividad.idActividad; eliminar.dataset.deleteId = actividad.idActividad; eliminar.dataset.deleteName = actividad.nombreActividad;
            eliminar.addEventListener('click', () => eliminarActividad(actividad)); tbody.append(fila);
        });
        if (!lista.length) tbody.append(vacio);
    };
    const filtrarActividades = () => mostrarActividades(actividades.filter((a) => (a.nombreActividad || '').toLocaleLowerCase('es-CR').includes(buscador.value.toLocaleLowerCase('es-CR'))));
    const limpiarFormulario = () => { formulario.reset(); campo('idActividad').value = ''; campo('idEstado').value = 'Activo'; Utilidades.limpiarMensajes(formulario); };
    const editarActividad = (actividad) => {
        limpiarFormulario();
        ['idActividad', 'nombreActividad', 'cupoMaximo', 'precioActual', 'imagenActividad'].forEach((k) => { campo(k).value = actividad[k] ?? ''; });
        campo('idTipoActividad').value = actividad.idTipoActividad; campo('idEstado').value = actividad.estado;
        campo('fechaHoraInicio').value = Utilidades.fechaInput(actividad.fechaHoraInicio); campo('fechaHoraFin').value = Utilidades.fechaInput(actividad.fechaHoraFin);
        campo('nombreActividad').focus();
    };
    const eliminarActividad = async (actividad) => {
        const tieneReservas = Boolean(actividad.tieneReservas);
        const resultado = await Utilidades.confirmar(tieneReservas ? '¿Marcar como inactiva?' : '¿Eliminar actividad?', tieneReservas ? 'Tiene reservaciones asociadas. Se conservará el historial y se marcará Inactiva.' : 'También se retirarán sus asignaciones.', tieneReservas ? 'Desactivar' : 'Eliminar');
        if (!resultado.isConfirmed) return;
        const boton = tbody.querySelector('button[data-id="' + actividad.idActividad + '"]');
        if (!await Datos.mantener(boton, 'adminActivity', 'actividades', 'apiDelete/' + actividad.idActividad)) return;
        actividades = Datos.listar('actividades');
        limpiarFormulario();
        filtrarActividades();
    };
    document.addEventListener('DOMContentLoaded', () => {
        Utilidades.opciones(campo('idTipoActividad'), Datos.listar('tiposActividad'), 'idTipoActividad', (t) => t.nombreTipoActividad);
        Utilidades.opciones(campo('idEstado'), ['Activo', 'Inactivo'].map((estado) => ({ estado })), 'estado', (e) => e.estado, 'Activo');
        document.querySelector('.admin-page-title a').addEventListener('click', limpiarFormulario);
        formulario.querySelector('.form-actions a').href = '#formActividad'; formulario.querySelector('.form-actions a').addEventListener('click', limpiarFormulario);
        buscador.addEventListener('input', filtrarActividades);
        document.querySelector('.search-form').addEventListener('submit', (e) => { e.preventDefault(); filtrarActividades(); });
        formulario.addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = new FormData(e.target); const object = Object.fromEntries(data);
            Utilidades.limpiarMensajes(formulario);
            let valido = true;
            const inicio = Utilidades.desdeInput(object.fechaHoraInicio); const fin = Utilidades.desdeInput(object.fechaHoraFin);
            const marcar = (id, mensaje) => { Utilidades.error(campo(id), mensaje); valido = false; };
            const id = Number(object.idActividad) || null;
            const tipo = Number(object['tipoActividad.idTipoActividad']);
            const estado = object['estado.idEstado'];
            const cupo = Number(object.cupoMaximo); const precio = Number(object.precioActual);
            if (!object.nombreActividad.trim() || object.nombreActividad.trim().length > 100) marcar('nombreActividad', 'Nombre obligatorio, máximo 100 caracteres.');
            if (!Datos.obtener('tiposActividad', tipo)) marcar('idTipoActividad', 'Seleccione un tipo válido.');
            if (!['Activo', 'Inactivo'].includes(estado)) marcar('idEstado', 'Seleccione un estado válido.');
            if (!Number.isFinite(inicio.getTime()) || inicio < new Date()) marcar('fechaHoraInicio', 'El inicio no puede ser anterior al momento actual.');
            if (!Number.isFinite(fin.getTime()) || fin <= inicio) marcar('fechaHoraFin', 'El fin debe ser posterior al inicio.');
            if (!object.cupoMaximo || !Number.isInteger(cupo) || cupo < 1) marcar('cupoMaximo', 'Ingrese un cupo entero mayor que cero.');
            const anterior = id ? Datos.obtener('actividades', id) : null;
            if (anterior && cupo < anterior.cupoMaximo - Datos.cuposDisponibles(id)) marcar('cupoMaximo', 'El cupo no puede ser menor que las personas ya reservadas.');
            if (object.precioActual === '' || !Number.isFinite(precio) || precio < 0) marcar('precioActual', 'Ingrese un precio mayor o igual a cero.');
            if (object.imagenActividad.length > 500 || (object.imagenActividad.trim() && !/^https?:\/\/[^\s]+$/i.test(object.imagenActividad.trim()))) marcar('imagenActividad', 'Use una URL http/https de hasta 500 caracteres.');
            if (!valido) { await Utilidades.notificar('Revise los datos', 'Corrija los campos indicados.', 'error'); return; }
            if (id && !anterior) { await Utilidades.notificar('Actividad no encontrada', 'Recargue el listado.', 'error'); return; }
            const boton = formulario.querySelector('button[type="submit"]');
            const accion = id ? 'apiUpdate/' + id : 'apiStore';
            if (!await Datos.mantener(boton, 'adminActivity', 'actividades', accion, { ...object, estado, idTipoActividad: tipo })) return;
            actividades = Datos.listar('actividades');
            limpiarFormulario();
            filtrarActividades();
        });
        limpiarFormulario(); mostrarActividades();
        const editar = Datos.obtener('actividades', new URLSearchParams(location.search).get('editar'));
        if (editar) editarActividad(editar);
    });
})();
