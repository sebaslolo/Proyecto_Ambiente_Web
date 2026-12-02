(() => {
    'use strict';
    const contenedor = document.querySelector('.catalog-grid');
    const plantilla = contenedor.querySelector('template[data-bucle="actividad"]');
    const vacio = contenedor.querySelector('[data-condicion="vacio"]');
    const buscador = document.getElementById('buscarActividad');
    const filtros = document.getElementById('filtrosTipo');
    let actividades = Datos.listar('actividades').filter((a) => a.estado === 'Activo' && new Date(a.fechaHoraInicio) > new Date());
    let tipoFiltro = 'Todos';
    const mostrarActividades = (filtradas) => {
        const lista = filtradas != null ? filtradas : actividades;
        contenedor.innerHTML = '';
        lista.forEach((actividad) => {
            const tarjeta = Utilidades.clonar(plantilla);
            const tipo = Datos.obtener('tiposActividad', actividad.idTipoActividad);
            const img = tarjeta.querySelector('img'); img.src = Utilidades.imagenSegura(actividad.imagenActividad); img.alt = actividad.nombreActividad;
            img.addEventListener('error', () => { img.src = BASE_URL + '/img/fondoliso.png'; }, { once: true });
            tarjeta.querySelector('h2').textContent = actividad.nombreActividad;
            const metadatos = tarjeta.querySelectorAll('.catalog-meta span');
            [tipo?.nombreTipoActividad || 'Actividad turística', Utilidades.fechaHora(actividad.fechaHoraInicio), Utilidades.moneda(actividad.precioActual), Datos.cuposDisponibles(actividad.idActividad) + ' cupos disponibles'].forEach((texto, i) => { metadatos[i].textContent = texto; });
            const enlaces = tarjeta.querySelectorAll('a');
            enlaces[0].href = BASE_URL + '/activity/show/' + actividad.idActividad;
            enlaces[1].href = BASE_URL + '/reservation/create/' + actividad.idActividad;
            enlaces[1].hidden = Datos.cuposDisponibles(actividad.idActividad) <= 0;
            tarjeta.querySelector('button').hidden = !enlaces[1].hidden;
            contenedor.append(tarjeta);
        });
        if (!lista.length) contenedor.append(vacio);
        document.getElementById('totalActividades').innerText = lista.length + ' actividades';
    };
    const filtrarActividades = () => mostrarActividades(actividades.filter((a) => (tipoFiltro === 'Todos' || String(a.idTipoActividad) === tipoFiltro) && (a.nombreActividad || '').toLocaleLowerCase('es-CR').includes(buscador.value.toLocaleLowerCase('es-CR'))));
    document.addEventListener('DOMContentLoaded', () => {
        Utilidades.filtros(filtros, [['Todos', 'Todas'], ...Datos.listar('tiposActividad').map((t) => [String(t.idTipoActividad), t.nombreTipoActividad])], (tipo) => { tipoFiltro = tipo; filtrarActividades(); });
        buscador.addEventListener('input', filtrarActividades); mostrarActividades();
    });
})();
