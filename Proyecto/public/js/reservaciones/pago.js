(() => {
    'use strict';

    const cliente = pagina.usuario;

    if (!cliente) return;

    const id = pagina.id;
    const formulario = document.getElementById('formPago');
    const tarjeta = document.getElementById('tarjeta');
    const vencimiento = document.getElementById('vencimiento');

    let procesando = false;

    function luhn(numero) {
        let suma = 0;
        let duplicar = false;

        for (let i = numero.length - 1; i >= 0; i--) {
            let digito = Number(numero[i]);

            if (duplicar) {
                digito *= 2;

                if (digito > 9) {
                    digito -= 9;
                }
            }

            suma += digito;
            duplicar = !duplicar;
        }

        return suma > 0 && suma % 10 === 0;
    }

    function mostrarPago() {
        const reserva = Datos.obtener('reservaciones', id);

        if (!reserva || reserva.idUsuario !== cliente.idUsuario) {
            location.replace(BASE_URL + '/auth/denied');
            return false;
        }

        if (reserva.estado === 'Confirmada') {
            location.replace(BASE_URL + '/reservation/show/' + id);
            return false;
        }

        if (reserva.estado !== 'Pendiente') {
            location.replace(BASE_URL + '/reservation/index');
            return false;
        }

        const detalles = Datos.listar('detalles').filter(d => d.idReservacion === id);

        document.getElementById('numeroPago').textContent = 'Reservación #' + id;
        document.getElementById('actividadPago').textContent = detalles.map(d => d.nombreActividad || 'Actividad no disponible').join(', ');
        document.getElementById('fechaPago').textContent = detalles.map(d => Utilidades.fechaHora(d.fechaHoraInicio)).join(', ');
        document.getElementById('montoPago').textContent = Utilidades.moneda(reserva.montoTotal);

        let personas = 0;

        detalles.forEach(detalle => {
            personas += detalle.cantidadPersonas;
        });

        document.getElementById('personasPago').textContent = personas + ' personas';

        const disponible = detalles.length > 0 && detalles.every(d =>
            d.estadoActividad === 'Activo' && new Date(d.fechaHoraInicio) > new Date()
        );

        if (!disponible) {
            formulario.hidden = true;

            document.querySelector('.public-page-title p').textContent =
                'La actividad ya pasó o fue desactivada. Esta reservación no se puede pagar.';
        }

        return disponible;
    }

    function validarPago(datos) {
        Utilidades.limpiarMensajes(formulario);

        let valido = true;
        const numero = datos.tarjeta.replace(/\s/g, '');

        if (!datos.titular.trim() || datos.titular.trim().length > 100) {
            Utilidades.error(document.getElementById('titular'), 'Ingrese el titular (máximo 100 caracteres).');
            valido = false;
        }

        if (!/^\d{13,19}$/.test(numero) || !luhn(numero)) {
            Utilidades.error(tarjeta, 'Ingrese una tarjeta de prueba válida (Luhn).');
            valido = false;
        }

        const partes = /^(0[1-9]|1[0-2])\/(\d{2})$/.exec(datos.vencimiento);

        const hoy = new Intl.DateTimeFormat('sv-SE', {
            timeZone: 'America/Costa_Rica',
            year: 'numeric',
            month: '2-digit'
        }).format(new Date()).replace('-', '');

        if (!partes || String(2000 + Number(partes[2])) + partes[1] < hoy) {
            Utilidades.error(vencimiento, 'Use MM/AA y una tarjeta no vencida.');
            valido = false;
        }

        if (!/^\d{3,4}$/.test(datos.cvv)) {
            Utilidades.error(document.getElementById('cvv'), 'Ingrese entre 3 y 4 dígitos.');
            valido = false;
        }

        return { valido, numero };
    }

    document.addEventListener('DOMContentLoaded', () => {

        if (!mostrarPago()) return;

        formulario.querySelector('button[type="submit"]').disabled = false;

        tarjeta.addEventListener('input', () => {
            tarjeta.value = tarjeta.value.replace(/\D/g, '').slice(0, 19).replace(/(.{4})/g, '$1 ').trim();
        });

        vencimiento.addEventListener('input', () => {
            vencimiento.value = vencimiento.value.replace(/\D/g, '').slice(0, 4).replace(/(\d{2})(\d)/, '$1/$2');
        });

        document.getElementById('cvv').addEventListener('input', (evento) => {
            evento.target.value = evento.target.value.replace(/\D/g, '').slice(0, 4);
        });

        formulario.addEventListener('submit', async (evento) => {
            evento.preventDefault();

            if (procesando) return;

            const datos = {
                titular: document.getElementById('titular').value,
                tarjeta: tarjeta.value,
                vencimiento: vencimiento.value,
                cvv: document.getElementById('cvv').value
            };

            const validacion = validarPago(datos);

            if (!validacion.valido) {
                await Utilidades.notificar('Revise los datos', 'Corrija los campos indicados.', 'error');
                return;
            }

            const ultimos4 = validacion.numero.slice(-4);

            validacion.numero = '';
            datos.tarjeta = '';
            datos.cvv = '';

            procesando = true;

            const boton = formulario.querySelector('button[type="submit"]');
            boton.disabled = true;

            try {
                await Utilidades.procesar();

                if (ultimos4 === '0000') {
                    await Utilidades.notificar('Pago rechazado', 'La tarjeta de prueba fue rechazada. Su reservación sigue Pendiente; puede intentar con otra tarjeta.', 'error');
                    return;
                }

                const usuario = pagina.usuario;

                if (!usuario) return;

                await Datos.solicitar('/reservation/apiConfirm/' + id, {});

                formulario.reset();

                await Utilidades.notificar('Pago aprobado', 'Su reservación fue confirmada.');

                location.assign(BASE_URL + '/reservation/show/' + id);

            } catch (error) {
                await Utilidades.notificar('No se pudo procesar el pago', error.message, 'error');

            } finally {
                procesando = false;
                boton.disabled = false;
            }
        });
    });
})();