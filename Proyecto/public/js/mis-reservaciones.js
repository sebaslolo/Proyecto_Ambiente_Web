(() => {
    'use strict';
    const cliente = pagina.usuario;
    if (!cliente) return;
    const tbody = document.querySelector('tbody');
    const plantilla = tbody.querySelector('template[data-bucle="reservacion"]');
    const vacio = tbody.querySelector('[data-condicion="vacio"]');
    const buscar = document.getElementById('buscarReservacion');
    let reservaciones = Datos.listar('reservaciones').filter((r) => r.idUsuario === cliente.idUsuario).sort((a, b) => new Date(b.fechaReservacion) - new Date(a.fechaReservacion));
    let estadoFiltro = 'Todos';
    const resumen = (reserva) => Datos.listar('detalles').filter((d) => d.idReservacion === reserva.idReservacion).map((d) => {
        const actividad = d;
        return (actividad?.nombreActividad || 'Sin actividad') + ' · ' + Utilidades.fechaHora(actividad?.fechaHoraInicio) + ' · ' + d.cantidadPersonas + ' personas';
    }).join('; ');
    const mostrarReservaciones = (filtradas) => {
        const lista = filtradas != null ? filtradas : reservaciones;
        tbody.innerHTML = '';
        lista.forEach((reserva) => {
            const fila = Utilidades.clonar(plantilla); const celdas = fila.querySelectorAll('td');
            celdas[0].textContent = '#' + reserva.idReservacion + ' · ' + resumen(reserva);
            const fecha = document.createElement('small'); fecha.textContent = 'Registrada: ' + Utilidades.fechaHora(reserva.fechaReservacion); celdas[0].append(document.createElement('br'), fecha);
            celdas[1].textContent = Utilidades.moneda(reserva.montoTotal); celdas[2].textContent = reserva.estado;
            const enlace = fila.querySelector('a'); enlace.href = (reserva.estado === 'Pendiente' ? BASE_URL + '/reservation/pay/' : BASE_URL + '/reservation/show/') + reserva.idReservacion;
            if (reserva.estado === 'Pendiente') enlace.textContent = 'Pagar';
            tbody.append(fila);
        });
        if (!lista.length) tbody.append(vacio);
        document.getElementById('totalReservaciones').innerText = reservaciones.length;
        document.getElementById('montoAcumulado').innerText = Utilidades.moneda(reservaciones.filter((r) => r.estado !== 'Cancelada').reduce((total, r) => total + Number(r.montoTotal), 0));
    };
    const filtrarReservaciones = () => mostrarReservaciones(reservaciones.filter((r) => (estadoFiltro === 'Todos' || r.estado === estadoFiltro) && ('#' + r.idReservacion + ' ' + resumen(r)).toLocaleLowerCase('es-CR').includes(buscar.value.toLocaleLowerCase('es-CR'))));
    document.addEventListener('DOMContentLoaded', () => {
        Utilidades.filtros(document.getElementById('filtrosEstado'), [['Todos', 'Todas'], ['Pendiente', 'Pendientes'], ['Confirmada', 'Confirmadas'], ['Cancelada', 'Canceladas']], (estado) => { estadoFiltro = estado; filtrarReservaciones(); });
        buscar.addEventListener('input', filtrarReservaciones); mostrarReservaciones();
    });
})();
