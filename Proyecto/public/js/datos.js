const pagina = JSON.parse(document.getElementById('pagina').textContent);
const BASE_URL = pagina.base;

const Datos = (() => {
    'use strict';
    const claves = { actividades: 'idActividad', tiposActividad: 'idTipoActividad', usuarios: 'idUsuario', roles: 'idRol', reservaciones: 'idReservacion' };
    // MySQL entrega las fechas locales sin zona. La interfaz formatea en Costa Rica.
    const fechasLocales = (filas) => {
        for (const fila of filas) {
            for (const campo of ['fechaHoraInicio', 'fechaHoraFin', 'fechaCreacion', 'fechaReservacion', 'fechaAsignacion', 'fechaIngreso']) {
                if (fila[campo]) {
                    const valor = fila[campo].replace(' ', 'T');
                    fila[campo] = (valor.length === 10 ? valor + 'T00:00:00' : valor) + '-06:00';
                }
            }
        }
        return filas;
    };
    Object.values(pagina.registros).filter(Array.isArray).forEach(fechasLocales);
    const listar = (coleccion) => pagina.registros[coleccion] || [];
    const obtener = (coleccion, id) => listar(coleccion).find((fila) => Number(fila[claves[coleccion]]) === Number(id));
    const cuposDisponibles = (id) => {
        const actividad = obtener('actividades', id);
        return actividad ? Math.max(0, actividad.cupoMaximo - actividad.ocupados) : 0;
    };
    const solicitar = async (ruta, datos) => {
        const opciones = { headers: { Accept: 'application/json' } };
        if (datos !== undefined) {
            opciones.method = 'POST';
            opciones.headers['X-CSRF-Token'] = pagina.csrf;
            opciones.headers['Content-Type'] = 'application/json';
            opciones.body = JSON.stringify(datos);
        }
        const respuesta = await fetch(BASE_URL + ruta, opciones);
        if (!respuesta.headers.get('Content-Type')?.includes('application/json')) {
            throw new Error('El servidor no pudo atender la solicitud. Recargue la página.');
        }
        const resultado = await respuesta.json();
        if (!respuesta.ok || resultado.success === false) throw new Error(resultado.message || 'No se pudo completar la operación.');
        return resultado;
    };
    const mantener = async (boton, controlador, coleccion, accion, datos = {}) => {
        if (boton.dataset.enviando) return false;
        boton.dataset.enviando = '1';
        boton.disabled = true;
        try {
            const resultado = await solicitar('/' + controlador + '/' + accion, datos);
            try {
                pagina.registros[coleccion] = fechasLocales(await solicitar('/' + controlador + '/apiList'));
            } catch {
                await Utilidades.notificar('Cambios guardados', 'Recargue la página para actualizar el listado.', 'info');
                location.reload();
                return false;
            }
            await Utilidades.notificar('Operación realizada', resultado.message);
            return true;
        } catch (error) {
            await Utilidades.notificar('No se pudo completar', error.message, 'error');
            return false;
        } finally {
            delete boton.dataset.enviando;
            boton.disabled = false;
        }
    };
    return { listar, obtener, cuposDisponibles, solicitar, mantener };
})();
