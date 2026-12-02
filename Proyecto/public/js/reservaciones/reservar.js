(() => {
    'use strict';

    const cliente = pagina.usuario;
    if (!cliente) return;

    const formulario = document.getElementById('formReservacion');
    const cantidad = document.getElementById('cantidadPersonas');
    const id = pagina.id;
    let actividad = Datos.obtener('actividades', id);
    let enviando = false;

    const mostrarTotal = () => {
        const monto = Number.isInteger(Number(cantidad.value)) && Number(cantidad.value) > 0 ? actividad.precioActual * Number(cantidad.value) : 0;

        document.getElementById('subtotalReserva').textContent = Utilidades.moneda(monto);
        document.getElementById('totalReserva').textContent = Utilidades.moneda(monto);
    };

    const mostrarActividad = () => {
        if (!actividad || actividad.precioActual == null || Number(actividad.precioActual) < 0 || actividad.estado !== 'Activo' || new Date(actividad.fechaHoraInicio) <= new Date()) {
            document.querySelector('.detail-layout').hidden = true;
            document.querySelector('.public-page-title p').textContent = 'Esta actividad no está disponible.';
            document.querySelector('.public-page-title a').href = BASE_URL + '/activity/index';

            return false;
        }

        document.querySelector('.public-page-title p').textContent = actividad.nombreActividad;
        document.querySelector('.public-page-title a').href = BASE_URL + '/activity/show/' + id;

        const imagen = document.querySelector('.detail-image');
        imagen.src = Utilidades.imagenSegura(actividad.imagenActividad);
        imagen.alt = actividad.nombreActividad;

        document.querySelector('.detail-body h2').textContent = actividad.nombreActividad;

        const metadatos = document.querySelectorAll('.catalog-meta span');

        [Utilidades.fechaHora(actividad.fechaHoraInicio), Utilidades.moneda(actividad.precioActual) + ' por persona', Datos.cuposDisponibles(id) + ' cupos disponibles'].forEach((texto, i) => {
            metadatos[i].textContent = texto;
        });

        document.getElementById('idActividad').value = id;

        cantidad.value = 1;
        cantidad.max = Datos.cuposDisponibles(id);
        mostrarTotal();

        if (Number(cantidad.max) === 0) {
            formulario.querySelector('button[type="submit"]').disabled = true;
            Utilidades.error(cantidad, 'No quedan cupos disponibles.');

            return false;
        }

        return true;
    };

    document.addEventListener('DOMContentLoaded', () => {
        if (!mostrarActividad()) return;

        cantidad.addEventListener('input', mostrarTotal);

        formulario.addEventListener('submit', async (evento) => {
            evento.preventDefault();

            if (enviando) return;

            const datos = new FormData(evento.target);
            const valores = Object.fromEntries(datos);

            Utilidades.limpiarMensajes(formulario);

            const personas = Number(valores.cantidadPersonas);

            if (!Number.isInteger(personas) || personas < 1 || personas > Datos.cuposDisponibles(id)) {
                Utilidades.error(cantidad, 'Ingrese una cantidad entera entre 1 y ' + Datos.cuposDisponibles(id) + '.');
                await Utilidades.notificar('Revise la cantidad', 'La cantidad supera el cupo o no es válida.', 'error');

                return;
            }

            enviando = true;
            formulario.querySelector('button[type="submit"]').disabled = true;

            try {
                const actual = pagina.usuario;
                if (!actual) return;

                const reserva = await Datos.solicitar('/reservation/apiStore/' + id, {
                    cantidadPersonas: personas,
                    token: pagina.token
                });

                evento.target.reset();
                location.assign(BASE_URL + '/reservation/pay/' + reserva.idReservacion);

            } catch (error) {
                enviando = false;
                formulario.querySelector('button[type="submit"]').disabled = false;

                await Utilidades.notificar('No se pudo reservar', error.message, 'error');
            }
        });
    });
})();