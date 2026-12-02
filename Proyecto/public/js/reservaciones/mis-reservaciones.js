(() => {
    'use strict';

    const cliente = pagina.usuario;

    if (!cliente) return;

    const tbody = document.querySelector('tbody');
    const plantilla = tbody.querySelector('template[data-bucle="reservacion"]');
    const vacio = tbody.querySelector('[data-condicion="vacio"]');
    const buscar = document.getElementById('buscarReservacion');

    let reservaciones = Datos.listar('reservaciones').filter(r => r.idUsuario === cliente.idUsuario);

    reservaciones.sort((a, b) => new Date(b.fechaReservacion) - new Date(a.fechaReservacion));

    let estadoFiltro = 'Todos';

    document.addEventListener('DOMContentLoaded', () => {
        Utilidades.filtros(document.getElementById('filtrosEstado'), [
            ['Todos', 'Todas'],
            ['Pendiente', 'Pendientes'],
            ['Confirmada', 'Confirmadas'],
            ['Cancelada', 'Canceladas']
        ], (estado) => {
            estadoFiltro = estado;
            filtrarReservaciones();
        });

        buscar.addEventListener('input', filtrarReservaciones);

        mostrarReservaciones();
    });

    function resumen(reserva) {
        const detalles = Datos.listar('detalles').filter(d => d.idReservacion === reserva.idReservacion);

        return detalles.map(detalle => {
            const nombre = detalle.nombreActividad || 'Sin actividad';
            const fecha = Utilidades.fechaHora(detalle.fechaHoraInicio);

            return nombre + ' · ' + fecha + ' · ' + detalle.cantidadPersonas + ' personas';
        }).join('; ');
    }

    function mostrarReservaciones(filtradas) {
        const lista = filtradas != null ? filtradas : reservaciones;

        tbody.innerHTML = '';

        lista.forEach(reserva => {
            const fila = Utilidades.clonar(plantilla);
            const celdas = fila.querySelectorAll('td');

            celdas[0].textContent = '#' + reserva.idReservacion + ' · ' + resumen(reserva);

            const fecha = document.createElement('small');
            fecha.textContent = 'Registrada: ' + Utilidades.fechaHora(reserva.fechaReservacion);

            celdas[0].append(document.createElement('br'), fecha);
            celdas[1].textContent = Utilidades.moneda(reserva.montoTotal);
            celdas[2].textContent = reserva.estado;

            const enlace = fila.querySelector('a');

            if (reserva.estado === 'Pendiente') {
                enlace.href = BASE_URL + '/reservation/pay/' + reserva.idReservacion;
                enlace.textContent = 'Pagar';
            } else {
                enlace.href = BASE_URL + '/reservation/show/' + reserva.idReservacion;
            }

            tbody.append(fila);
        });

        if (lista.length === 0) {
            tbody.append(vacio);
        }

        document.getElementById('totalReservaciones').innerText = reservaciones.length;

        let montoAcumulado = 0;

        reservaciones.forEach(reserva => {
            if (reserva.estado !== 'Cancelada') {
                montoAcumulado += Number(reserva.montoTotal);
            }
        });

        document.getElementById('montoAcumulado').innerText = Utilidades.moneda(montoAcumulado);
    }

    function filtrarReservaciones() {
        const texto = buscar.value.toLocaleLowerCase('es-CR');

        const filtradas = reservaciones.filter(reserva => {
            const coincideEstado = estadoFiltro === 'Todos' || reserva.estado === estadoFiltro;
            const informacion = '#' + reserva.idReservacion + ' ' + resumen(reserva);
            const coincideBusqueda = informacion.toLocaleLowerCase('es-CR').includes(texto);

            return coincideEstado && coincideBusqueda;
        });

        mostrarReservaciones(filtradas);
    }
})();