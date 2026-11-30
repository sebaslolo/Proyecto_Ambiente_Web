(() => {
    'use strict';

    const formulario = document.getElementById('formTipoActividad');
    const campo = (id) => formulario.querySelector('#' + id);
    const tbody = document.getElementById('listaTipos');
    const plantilla = document.getElementById('plantillaTipo');
    const buscador = document.getElementById('buscarTipo');
    const filtroEstado = document.getElementById('filtroEstado');
    const tituloFormulario = document.getElementById('tituloFormulario');
    const guardar = document.getElementById('guardarTipo');
    const normalizar = (texto) => String(texto || '').trim().normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('es-CR');

    const limpiarFormulario = () => {
        formulario.reset();
        campo('idTipoActividad').value = '';
        campo('idEstado').value = 'Activo';
        tituloFormulario.textContent = 'Nuevo tipo de actividad';
        guardar.querySelector('span').textContent = 'Guardar tipo';
        Utilidades.limpiarMensajes(formulario);
    };

    const editarTipo = (tipo) => {
        limpiarFormulario();
        ['idTipoActividad', 'nombreTipoActividad', 'descripcionTipoActividad', 'precioBase', 'duracionEstimada', 'imagenTipoActividad'].forEach((id) => {
            campo(id).value = tipo[id] ?? '';
        });
        campo('idEstado').value = tipo.estado;
        tituloFormulario.textContent = 'Editar tipo de actividad';
        guardar.querySelector('span').textContent = 'Guardar cambios';
        campo('nombreTipoActividad').focus();
    };

    const mostrarTipos = () => {
        const tipos = Datos.listar('tiposActividad');
        const busqueda = normalizar(buscador.value);
        const filtrados = tipos.filter((tipo) =>
            (!filtroEstado.value || tipo.estado === filtroEstado.value) &&
            normalizar(tipo.nombreTipoActividad + ' ' + tipo.descripcionTipoActividad).includes(busqueda)
        );
        Componentes.resumen(tipos, ['totalTipos', 'tiposActivos', 'tiposInactivos']);
        document.getElementById('resultadoTipos').textContent = filtrados.length + ' de ' + tipos.length + ' tipos de actividad';
        tbody.replaceChildren();
        filtrados.forEach((tipo) => {
            const fila = Utilidades.clonar(plantilla);
            const valores = { nombre: tipo.nombreTipoActividad, descripcion: tipo.descripcionTipoActividad, precio: Utilidades.moneda(tipo.precioBase), duracion: tipo.duracionEstimada, estado: tipo.estado };
            Object.entries(valores).forEach(([clave, valor]) => { fila.querySelector('[data-campo="' + clave + '"]').textContent = valor; });
            const estado = fila.querySelector('[data-campo="estado"]');
            estado.classList.toggle('status-active', tipo.estado === 'Activo');
            estado.classList.toggle('status-inactive', tipo.estado !== 'Activo');
            const editar = fila.querySelector('[data-editar]');
            editar.setAttribute('aria-label', 'Editar ' + tipo.nombreTipoActividad);
            editar.addEventListener('click', () => editarTipo(tipo));
            const eliminar = fila.querySelector('[data-eliminar]');
            eliminar.setAttribute('aria-label', 'Eliminar ' + tipo.nombreTipoActividad);
            eliminar.addEventListener('click', () => eliminarTipo(tipo));
            tbody.append(fila);
        });
        if (!filtrados.length) {
            const fila = document.createElement('tr');
            const celda = document.createElement('td');
            celda.colSpan = 5;
            celda.className = 'empty-row';
            celda.textContent = tipos.length ? 'No se encontraron tipos con estos filtros.' : 'No hay tipos de actividad registrados. Cree el primero con el formulario.';
            fila.append(celda);
            tbody.append(fila);
        }
    };

    const tieneActividades = (id) => Boolean(Datos.obtener('tiposActividad', id)?.tieneActividades);
    const eliminarTipo = async (tipo) => {
        if (tieneActividades(tipo.idTipoActividad)) {
            await Utilidades.notificar('No se puede eliminar', 'Este tipo tiene actividades asociadas. Edítelo y seleccione el estado Inactivo para conservar los datos.', 'error');
            return;
        }
        const resultado = await Utilidades.confirmar('¿Eliminar tipo de actividad?', 'Se eliminará "' + tipo.nombreTipoActividad + '". Esta acción no se puede deshacer.');
        if (!resultado.isConfirmed) return;
        // Se vuelve a comprobar después de la confirmación para proteger las relaciones.
        if (tieneActividades(tipo.idTipoActividad)) {
            await Utilidades.notificar('No se puede eliminar', 'El tipo ahora tiene actividades asociadas. Actualice el listado.', 'error');
            mostrarTipos();
            return;
        }
        if (!await Datos.mantener(guardar, 'activityType', 'tiposActividad', 'apiDelete/' + tipo.idTipoActividad)) return;
        if (Number(campo('idTipoActividad').value) === tipo.idTipoActividad) limpiarFormulario();
        mostrarTipos();
    };

    document.getElementById('nuevoTipo').addEventListener('click', () => { limpiarFormulario(); campo('nombreTipoActividad').focus(); });
    document.getElementById('cancelarTipo').addEventListener('click', limpiarFormulario);
    document.getElementById('filtrosTipos').addEventListener('submit', (evento) => { evento.preventDefault(); mostrarTipos(); });
    buscador.addEventListener('input', mostrarTipos);
    filtroEstado.addEventListener('change', mostrarTipos);
    formulario.addEventListener('submit', async (evento) => {
        evento.preventDefault();
        Utilidades.limpiarMensajes(formulario);
        const datos = Object.fromEntries(new FormData(formulario));
        const id = Number(datos.idTipoActividad) || null;
        const anterior = id ? Datos.obtener('tiposActividad', id) : null;
        if (id && !anterior) {
            await Utilidades.notificar('Tipo no encontrado', 'El registro ya no existe. Actualice el listado.', 'error');
            return;
        }
        let valido = true;
        const marcar = (idCampo, mensaje) => { Utilidades.error(campo(idCampo), mensaje); valido = false; };
        const nombre = datos.nombreTipoActividad.trim();
        const descripcion = datos.descripcionTipoActividad.trim();
        const duracion = datos.duracionEstimada.trim();
        const imagen = datos.imagenTipoActividad.trim();
        const precio = Number(datos.precioBase);
        if (!nombre || nombre.length > 100) marcar('nombreTipoActividad', 'Ingrese un nombre de hasta 100 caracteres.');
        else if (Datos.listar('tiposActividad').some((tipo) => tipo.idTipoActividad !== id && normalizar(tipo.nombreTipoActividad) === normalizar(nombre))) marcar('nombreTipoActividad', 'Ya existe un tipo de actividad con este nombre.');
        if (!descripcion || descripcion.length > 255) marcar('descripcionTipoActividad', 'Ingrese una descripción de hasta 255 caracteres.');
        if (!/^\d+(\.\d{1,2})?$/.test(datos.precioBase) || !Number.isFinite(precio) || precio < 0 || precio > 99999999.99) marcar('precioBase', 'Ingrese un precio entre 0 y 99 999 999,99 con hasta dos decimales.');
        if (!duracion || duracion.length > 50) marcar('duracionEstimada', 'Ingrese una duración de hasta 50 caracteres.');
        if (imagen.length > 500) marcar('imagenTipoActividad', 'La URL no puede superar los 500 caracteres.');
        else if (imagen) {
            try {
                const url = new URL(imagen);
                if (!['http:', 'https:'].includes(url.protocol)) throw new Error('Protocolo inválido');
            } catch { marcar('imagenTipoActividad', 'Ingrese una URL válida que comience con http:// o https://.'); }
        }
        if (!['Activo', 'Inactivo'].includes(datos.estado)) marcar('idEstado', 'Seleccione un estado válido.');
        if (!valido) { formulario.querySelector('[aria-invalid="true"]').focus(); return; }

        const accion = id ? 'apiUpdate/' + id : 'apiStore';
        if (!await Datos.mantener(guardar, 'activityType', 'tiposActividad', accion, datos)) return;
        limpiarFormulario();
        mostrarTipos();
    });

    limpiarFormulario();
    mostrarTipos();
    const editar = Datos.obtener('tiposActividad', new URLSearchParams(location.search).get('editar'));
    if (editar) editarTipo(editar);
})();
