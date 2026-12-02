(() => {
    'use strict';
    const admin = pagina.usuario;
    if (!admin) return;
    const tbody = document.querySelector('tbody');
    const plantilla = tbody.querySelector('template[data-bucle="usuario"]');
    const vacio = tbody.querySelector('[data-condicion="vacio"]');
    const formulario = document.getElementById('formUsuario');
    const buscador = document.querySelector('input[name="q"]');
    const campo = (id) => formulario.querySelector('#' + id);
    let usuarios = Datos.listar('usuarios');
    let rolFiltro = 'Todos';
    const nombresRol = { ADMIN: 'Administrador', CLIENTE: 'Cliente', COLABORADOR: 'Colaborador', GUIA: 'Guía' };
    const etiquetas = Object.fromEntries(Datos.listar('roles').map(({ rol }) => [rol, nombresRol[rol] || rol]));
    const mostrarUsuarios = (filtrados) => {
        Componentes.resumen(usuarios, ['totalUsuarios', 'usuariosActivos', 'usuariosInactivos']);
        const lista = filtrados != null ? filtrados : usuarios;
        tbody.innerHTML = '';
        lista.forEach((usuario) => {
            const fila = Utilidades.clonar(plantilla);
            const valores = [usuario.nombre + ' ' + usuario.apellidoPaterno, usuario.correo || 'Sin correo', etiquetas[usuario.rol], usuario.estado, Utilidades.fecha(usuario.fechaCreacion)];
            fila.querySelectorAll('td').forEach((td, i) => { if (i < 5) td.textContent = valores[i]; });
            const editar = fila.querySelector('a'); const eliminar = fila.querySelector('button');
            editar.dataset.id = usuario.idUsuario; editar.href = '#formUsuario';
            eliminar.dataset.id = usuario.idUsuario; eliminar.dataset.deleteId = usuario.idUsuario; eliminar.dataset.deleteName = usuario.nombre;
            editar.addEventListener('click', () => editarUsuario(usuario));
            eliminar.addEventListener('click', () => eliminarUsuario(usuario));
            tbody.append(fila);
        });
        if (!lista.length) tbody.append(vacio);
    };
    const filtrarUsuarios = () => mostrarUsuarios(usuarios.filter((u) => (rolFiltro === 'Todos' || u.rol === rolFiltro) && (u.nombre + ' ' + u.apellidoPaterno + ' ' + (u.correo || '')).toLocaleLowerCase('es-CR').includes(buscador.value.toLocaleLowerCase('es-CR'))));
    const limpiarFormulario = () => {
        formulario.reset(); campo('idUsuario').value = ''; campo('password').placeholder = 'Mínimo 8 caracteres y un dígito'; campo('password').required = true;
        campo('idRol').value = 'CLIENTE'; campo('idEstado').value = 'Activo'; Utilidades.limpiarMensajes(formulario);
    };
    const editarUsuario = (usuario) => {
        limpiarFormulario();
        ['idUsuario', 'username', 'nombre', 'apellidoPaterno', 'apellidoMaterno', 'correo', 'telefono'].forEach((id) => { campo(id).value = usuario[id] || ''; });
        campo('idRol').value = usuario.rol; campo('idEstado').value = usuario.estado;
        campo('password').required = false; campo('password').placeholder = 'Dejar vacío para conservarla'; campo('username').focus();
    };
    const eliminarUsuario = async (usuario) => {
        if (usuario.idUsuario === admin.idUsuario) { await Utilidades.notificar('Operación no permitida', 'No puede eliminarse a sí mismo.', 'error'); return; }
        const respuesta = await Utilidades.confirmar('¿Eliminar usuario?', usuario.nombre + ' será eliminado.');
        if (!respuesta.isConfirmed) return;
        const boton = tbody.querySelector('button[data-id="' + usuario.idUsuario + '"]');
        if (!await Datos.mantener(boton, 'user', 'usuarios', 'apiDelete/' + usuario.idUsuario)) return;
        usuarios = Datos.listar('usuarios');
        if (Number(campo('idUsuario').value) === usuario.idUsuario) limpiarFormulario();
        filtrarUsuarios();
    };
    document.addEventListener('DOMContentLoaded', () => {
        Utilidades.opciones(campo('idRol'), Object.entries(etiquetas).map(([rol, etiqueta]) => ({ rol, etiqueta })), 'rol', (r) => r.etiqueta, 'CLIENTE');
        Utilidades.opciones(campo('idEstado'), ['Activo', 'Inactivo'].map((estado) => ({ estado })), 'estado', (e) => e.estado, 'Activo');
        Utilidades.filtros(document.getElementById('filtrosRol'), [['Todos', 'Todos'], ...Object.entries(etiquetas)], (rol) => { rolFiltro = rol; filtrarUsuarios(); });
        buscador.addEventListener('input', filtrarUsuarios);
        document.querySelector('.search-form').addEventListener('submit', (e) => { e.preventDefault(); filtrarUsuarios(); });
        document.querySelector('.admin-page-title a').addEventListener('click', limpiarFormulario);
        formulario.querySelector('.form-actions a').href = '#formUsuario';
        formulario.querySelector('.form-actions a').addEventListener('click', limpiarFormulario);
        formulario.addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = new FormData(e.target); const object = Object.fromEntries(data);
            const id = Number(object.idUsuario) || null;
            if (!Utilidades.validarUsuario(formulario, object, id)) { await Utilidades.notificar('Revise los datos', 'Corrija los campos indicados.', 'error'); return; }
            const rol = object.idRol; const estado = object['estado.idEstado'];
            if (!Object.keys(etiquetas).includes(rol) || !['Activo', 'Inactivo'].includes(estado)) { Utilidades.error(campo('idRol'), 'Seleccione un rol y un estado válidos.'); return; }
            if (id === admin.idUsuario && (rol !== 'ADMIN' || estado !== 'Activo')) { await Utilidades.notificar('Operación no permitida', 'Conserve su rol Administrador y estado Activo durante esta sesión.', 'error'); return; }
            const anterior = id ? Datos.obtener('usuarios', id) : null;
            if (id && !anterior) { await Utilidades.notificar('Usuario no encontrado', 'Recargue el listado.', 'error'); return; }
            const boton = formulario.querySelector('button[type="submit"]');
            const accion = id ? 'apiUpdate/' + id : 'apiStore';
            if (!await Datos.mantener(boton, 'user', 'usuarios', accion, { ...object, rol, estado })) return;
            usuarios = Datos.listar('usuarios');
            limpiarFormulario();
            filtrarUsuarios();
        });
        limpiarFormulario(); mostrarUsuarios();
    });
})();
