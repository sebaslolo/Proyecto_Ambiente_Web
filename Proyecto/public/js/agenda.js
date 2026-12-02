(() => {
    'use strict';
    const colaborador = pagina.usuario;
    if (!colaborador) return;
    const tbody = document.querySelector('tbody');
    const plantilla = tbody.querySelector('template[data-bucle="asignacion"]');
    const vacio = tbody.querySelector('[data-condicion="vacio"]');
    const filtros = document.querySelectorAll('.btn-filtro');
    const asignaciones = Datos.listar('asignaciones');
    const mostrarAgenda = (filtradas) => {
        const lista = filtradas != null ? filtradas : asignaciones.filter((a) => new Date(a.fechaHoraInicio) >= new Date());
        tbody.innerHTML = '';
        lista.forEach((asignacion) => {
            const fila = Utilidades.clonar(plantilla); const actividad = asignacion;
            const valores = [actividad.nombreActividad, Utilidades.fechaHora(actividad.fechaHoraInicio), Utilidades.fechaHora(actividad.fechaHoraFin), actividad.nombreTipoActividad || 'Sin tipo', actividad.estadoActividad === 'Activo' ? asignacion.estado : 'Actividad inactiva'];
            fila.querySelectorAll('td').forEach((td, i) => { td.textContent = valores[i]; }); tbody.append(fila);
        });
        if (!lista.length) tbody.append(vacio);
    };
    const limpiarClaseActivo = () => filtros.forEach((b) => b.classList.remove('activo'));
    document.addEventListener('DOMContentLoaded', () => {
        filtros.forEach((boton) => boton.addEventListener('click', () => {
            limpiarClaseActivo(); boton.classList.add('activo');
            const proximas = boton.dataset.categoria === 'Proximas';
            mostrarAgenda(asignaciones.filter((a) => (new Date(a.fechaHoraInicio) >= new Date()) === proximas));
        }));
        mostrarAgenda();
    });
})();
