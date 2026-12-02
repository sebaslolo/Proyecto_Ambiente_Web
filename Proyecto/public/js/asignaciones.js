(() => {
    'use strict';
    const actividadSelect = document.getElementById('actividadAsignacion');
    const colaboradorSelect = document.getElementById('idGuia');
    const formulario = document.getElementById('formAsignacion');
    const tbody = document.querySelector('tbody');
    const plantilla = tbody.querySelector('template[data-bucle="asignacion"]');
    const vacio = tbody.querySelector('[data-condicion="vacio"]');
    const roster = document.getElementById('colaboradoresDisponibles');
    const plantillaColaborador = roster.querySelector('template[data-bucle="guia"]');
    const vacioColaboradores = roster.querySelector('[data-condicion="vacio"]');
    const asignaciones = Datos.listar('asignaciones');
    const modificar = async (boton, ruta, datos, actividad) => {
        if (boton.disabled) return;
        boton.disabled = true;
        try {
            const resultado = await Datos.solicitar(ruta, datos);
            await Utilidades.notificar('Operación realizada', resultado.message);
            location.assign(BASE_URL + '/assignment/index?actividad=' + actividad);
        } catch (error) {
            boton.disabled = false;
            await Utilidades.notificar('No se pudo completar', error.message, 'error');
        }
    };
    const mostrarColaboradores = () => {
        const colaboradores = Datos.listar('guias');
        const cuerpo = roster.querySelector('tbody'); cuerpo.innerHTML = '';
        colaboradores.forEach((u) => {
            const fila = Utilidades.clonar(plantillaColaborador);
            const ocupado = asignaciones.some((a) => a.idColaborador === u.idUsuario && a.estado === 'Activo' && new Date(Datos.obtener('actividades', a.idActividad)?.fechaHoraInicio) > new Date());
            const valores = [u.nombre + ' ' + u.apellidoPaterno, Utilidades.fecha(u.fechaIngreso), u.estado === 'Activo' && u.estadoGuia === 'Activo' && u.disponibilidad && !ocupado ? 'Disponible' : 'No disponible', u.estado];
            fila.querySelectorAll('td').forEach((td, i) => { if (i < 4) td.textContent = valores[i]; }); cuerpo.append(fila);
        });
        if (!colaboradores.length) cuerpo.append(vacioColaboradores);
    };
    const mostrarAsignaciones = (filtradas) => {
        const idActividad = Number(actividadSelect.value);
        const actividad = Datos.obtener('actividades', idActividad);
        document.querySelector('.admin-page-title p').textContent = actividad?.nombreActividad || 'Seleccione una actividad.';
        const lista = filtradas != null ? filtradas : asignaciones.filter((a) => a.idActividad === idActividad);
        Componentes.resumen(lista, ['totalAsignaciones', 'asignacionesActivas', 'asignacionesInactivas']);
        tbody.innerHTML = '';
        lista.forEach((asignacion) => {
            const fila = Utilidades.clonar(plantilla); const u = asignacion;
            const valores = [u ? u.nombre + ' ' + u.apellidoPaterno : 'Sin usuario', Utilidades.fechaHora(asignacion.fechaAsignacion), asignacion.estado];
            fila.querySelectorAll('td').forEach((td, i) => { if (i < 3) td.textContent = valores[i]; });
            const boton = fila.querySelector('button'); boton.dataset.id = asignacion.idColaborador; boton.dataset.deleteId = asignacion.idColaborador;
            boton.addEventListener('click', async () => {
                const resultado = await Utilidades.confirmar('¿Quitar colaborador?', 'Se retirará la asignación a esta actividad.', 'Quitar');
                if (!resultado.isConfirmed) return;
                await modificar(boton, '/assignment/apiDelete/' + idActividad + '/' + asignacion.idGuia, {}, idActividad);
            });
            tbody.append(fila);
        });
        if (!lista.length) tbody.append(vacio);
        Utilidades.opciones(colaboradorSelect, Datos.listar('guias').filter((u) => u.estadoGuia === 'Activo' && u.estado === 'Activo' && u.disponibilidad && !lista.some((a) => a.idGuia === u.idGuia)), 'idGuia', (u) => u.nombre + ' ' + u.apellidoPaterno);
        formulario.querySelector('button[type="submit"]').disabled = !actividad;
        mostrarColaboradores();
    };
    document.addEventListener('DOMContentLoaded', () => {
        const actividades = Datos.listar('actividades');
        const parametro = Number(new URLSearchParams(location.search).get('actividad'));
        Utilidades.opciones(actividadSelect, actividades, 'idActividad', (a) => a.nombreActividad, actividades.some((a) => a.idActividad === parametro) ? parametro : actividades[0]?.idActividad || '');
        document.getElementById('estadoVacioActividades').hidden = actividades.length > 0;
        Utilidades.opciones(document.getElementById('idEstado'), [{ estado: 'Activo' }], 'estado', (e) => e.estado, 'Activo');
        actividadSelect.addEventListener('change', () => mostrarAsignaciones());
        formulario.addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = new FormData(e.target); const object = Object.fromEntries(data);
            Utilidades.limpiarMensajes(formulario);
            const idActividad = Number(actividadSelect.value);
            if (!colaboradorSelect.value) {
                Utilidades.error(colaboradorSelect, 'Seleccione un colaborador activo.');
                return;
            }
            await modificar(formulario.querySelector('button[type="submit"]'), '/assignment/apiStore',
                { idActividad, idGuia: Number(object.idGuia), idEstado: object.idEstado }, idActividad);
        });
        mostrarAsignaciones();
    });
})();
