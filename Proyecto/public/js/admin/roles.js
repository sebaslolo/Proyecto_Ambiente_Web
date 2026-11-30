(() => {
    'use strict';
    const formulario = document.getElementById('formRol');
    const campo = (id) => formulario.querySelector('#' + id);
    const tbody = document.getElementById('listaRoles');
    const plantilla = document.getElementById('plantillaRol');
    const buscador = document.getElementById('buscarRol');
    const titulo = document.getElementById('tituloFormulario');
    const guardar = document.getElementById('guardarRol');
    const normalizar = (nombre) => String(nombre || '').trim().toUpperCase();
    const esSistema = (rol) => ['ADMIN', 'CLIENTE', 'COLABORADOR', 'GUIA'].includes(normalizar(rol.rol));
    const usuariosAsignados = (rol) => Number(rol.usuarios);

    const limpiarFormulario = () => {
        formulario.reset();
        campo('idRol').value = '';
        campo('rol').readOnly = false;
        titulo.textContent = 'Nuevo rol';
        guardar.querySelector('span').textContent = 'Guardar rol';
        Utilidades.limpiarMensajes(formulario);
    };

    const editarRol = (rol) => {
        limpiarFormulario();
        campo('idRol').value = rol.idRol;
        campo('rol').value = rol.rol;
        campo('rol').readOnly = esSistema(rol);
        titulo.textContent = 'Editar rol';
        guardar.querySelector('span').textContent = 'Guardar cambios';
        campo('rol').focus();
    };

    const mostrarRoles = () => {
        const roles = Datos.listar('roles');
        Componentes.resumen(roles, ['totalRoles', 'rolesAsignados', 'rolesSinAsignar'], (rol) => usuariosAsignados(rol) > 0);
        const filtrados = roles.filter((rol) => normalizar(rol.rol).includes(normalizar(buscador.value)));
        document.getElementById('resultadoRoles').textContent = filtrados.length + ' de ' + roles.length + ' roles';
        tbody.replaceChildren();
        filtrados.forEach((rol) => {
            const fila = Utilidades.clonar(plantilla);
            const valores = { nombre: rol.rol, usuarios: usuariosAsignados(rol), tipo: esSistema(rol) ? 'Sistema' : 'Personalizado', fecha: Utilidades.fecha(rol.fechaCreacion) };
            Object.entries(valores).forEach(([clave, valor]) => { fila.querySelector('[data-campo="' + clave + '"]').textContent = valor; });
            const editar = fila.querySelector('[data-editar]');
            editar.setAttribute('aria-label', 'Editar rol ' + rol.rol);
            editar.addEventListener('click', () => editarRol(rol));
            const eliminar = fila.querySelector('[data-eliminar]');
            eliminar.setAttribute('aria-label', 'Eliminar rol ' + rol.rol);
            eliminar.disabled = esSistema(rol);
            if (esSistema(rol)) eliminar.title = 'Los roles del sistema no se pueden eliminar.';
            eliminar.addEventListener('click', () => eliminarRol(rol));
            tbody.append(fila);
        });
        if (!filtrados.length) {
            const fila = document.createElement('tr');
            const celda = document.createElement('td');
            celda.colSpan = 5;
            celda.className = 'empty-row';
            celda.textContent = roles.length ? 'No se encontraron roles con esta búsqueda.' : 'No hay roles registrados. Cree uno con el formulario.';
            fila.append(celda);
            tbody.append(fila);
        }
    };

    const eliminarRol = async (rol) => {
        if (esSistema(rol) || usuariosAsignados(rol)) {
            await Utilidades.notificar('No se puede eliminar', esSistema(rol) ? 'Los roles del sistema no se pueden eliminar.' : 'Este rol tiene usuarios asignados. Reasigne esos usuarios antes de eliminarlo.', 'error');
            return;
        }
        const respuesta = await Utilidades.confirmar('¿Eliminar rol?', 'Se eliminará el rol "' + rol.rol + '". Esta acción no se puede deshacer.');
        if (!respuesta.isConfirmed) return;
        if (usuariosAsignados(rol)) {
            await Utilidades.notificar('No se puede eliminar', 'El rol ahora tiene usuarios asignados. Actualice el listado.', 'error');
            return;
        }
        if (!await Datos.mantener(guardar, 'role', 'roles', 'apiDelete/' + rol.idRol)) return;
        if (Number(campo('idRol').value) === rol.idRol) limpiarFormulario();
        mostrarRoles();
    };

    document.getElementById('nuevoRol').addEventListener('click', () => { limpiarFormulario(); campo('rol').focus(); });
    document.getElementById('cancelarRol').addEventListener('click', limpiarFormulario);
    buscador.addEventListener('input', mostrarRoles);
    document.getElementById('filtrosRoles').addEventListener('submit', (evento) => { evento.preventDefault(); mostrarRoles(); });
    formulario.addEventListener('submit', async (evento) => {
        evento.preventDefault();
        Utilidades.limpiarMensajes(formulario);
        const id = Number(campo('idRol').value) || null;
        const nombre = normalizar(campo('rol').value);
        const anterior = id ? Datos.obtener('roles', id) : null;
        let error = '';
        if (id && !anterior) error = 'El rol ya no existe. Actualice el listado.';
        else if (!nombre || nombre.length > 20) error = 'Ingrese un nombre de hasta 20 caracteres.';
        else if (nombre.startsWith('ROLE_')) error = 'Use el nombre sin el prefijo ROLE_.';
        else if (Datos.listar('roles').some((rol) => rol.idRol !== id && normalizar(rol.rol) === nombre)) error = 'Ya existe un rol con este nombre.';
        else if (anterior && normalizar(anterior.rol) !== nombre) {
            if (esSistema(anterior)) error = 'Los roles del sistema no se pueden renombrar.';
            else if (usuariosAsignados(anterior)) error = 'Reasigne los usuarios de este rol antes de renombrarlo.';
        }
        if (error) { Utilidades.error(campo('rol'), error); campo('rol').focus(); return; }
        const accion = id ? 'apiUpdate/' + id : 'apiStore';
        if (!await Datos.mantener(guardar, 'role', 'roles', accion, { rol: nombre })) return;
        limpiarFormulario();
        mostrarRoles();
    });

    limpiarFormulario();
    mostrarRoles();
    const editar = Datos.obtener('roles', new URLSearchParams(location.search).get('editar'));
    if (editar) editarRol(editar);
})();
