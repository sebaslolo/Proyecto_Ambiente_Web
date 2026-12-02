const Utilidades = (() => {
    'use strict';
    const zona = 'America/Costa_Rica';
    const moneda = (monto) => monto == null ? 'Sin monto' : new Intl.NumberFormat('es-CR', { style: 'currency', currency: 'CRC' }).format(Number(monto || 0));
    const fechaHora = (valor) => valor ? new Date(valor).toLocaleString('es-CR', { timeZone: zona, day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: false }) : 'Sin fecha';
    const fecha = (valor) => valor ? new Date(valor).toLocaleDateString('es-CR', { timeZone: zona, day: '2-digit', month: '2-digit', year: 'numeric' }) : 'Sin fecha';
    const escaparHTML = (valor) => String(valor ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[c]);
    const imagenSegura = (url) => {
        if (/^https?:\/\//i.test(url || '')) return url;
        const archivo = /^(?:\.\.\/)?img\/(fondoliso|logoAglo)\.png$/.exec(url || '');
        return BASE_URL + '/img/' + (archivo ? archivo[1] : 'fondoliso') + '.png';
    };
    const limpiarMensajes = (formulario) => {
        formulario.querySelectorAll('small[id^="error"]').forEach((n) => { n.textContent = ''; });
        formulario.querySelectorAll('.inputError, .inputCorrecto').forEach((n) => { n.classList.remove('inputError', 'inputCorrecto'); n.removeAttribute('aria-invalid'); });
    };
    const error = (input, mensaje) => {
        if (!input) return;
        input.classList.remove('inputCorrecto'); input.classList.add('inputError'); input.setAttribute('aria-invalid', 'true');
        const ayuda = document.getElementById('error' + input.id.charAt(0).toUpperCase() + input.id.slice(1));
        if (ayuda) { ayuda.textContent = mensaje; input.setAttribute('aria-describedby', ayuda.id); }
    };
    const correcto = (input) => { input.classList.remove('inputError'); input.classList.add('inputCorrecto'); };
    // Respaldo local si no hay conexión con el CDN.
    const dialogoLocal = (opciones) => new Promise((resolve) => {
        const dialogo = document.createElement('dialog');
        dialogo.className = 'aviso-local';
        const titulo = document.createElement('h2'); const parrafo = document.createElement('p');
        titulo.textContent = opciones.title || 'AGLO'; parrafo.textContent = opciones.text || '';
        dialogo.append(titulo, parrafo);
        const cerrar = (confirmado) => { dialogo.close(); dialogo.remove(); resolve({ isConfirmed: confirmado }); };
        const aceptar = document.createElement('button');
        aceptar.className = 'btn btn-success'; aceptar.textContent = opciones.confirmButtonText || 'Aceptar';
        aceptar.addEventListener('click', () => cerrar(true)); dialogo.append(aceptar);
        if (opciones.showCancelButton) {
            const cancelar = document.createElement('button');
            cancelar.className = 'btn btn-outline-dark'; cancelar.textContent = 'Cancelar';
            cancelar.addEventListener('click', () => cerrar(false)); dialogo.append(cancelar);
        }
        dialogo.addEventListener('cancel', (e) => { e.preventDefault(); cerrar(false); });
        document.body.append(dialogo); dialogo.showModal(); aceptar.focus();
    });
    const aviso = (opciones) => window.Swal ? window.Swal.fire(opciones) : dialogoLocal(opciones);
    const notificar = (title, text, icon = 'success') => aviso({ title, text, icon });
    const confirmar = (title, text, confirmButtonText = 'Eliminar') => aviso({ title, text, icon: 'warning', showCancelButton: true, confirmButtonText, cancelButtonText: 'Cancelar' });
    const procesar = async () => {
        if (window.Swal) {
            window.Swal.fire({ title: 'Procesando...', text: 'Confirmando el pago simulado.', allowOutsideClick: false, allowEscapeKey: false, didOpen: () => window.Swal.showLoading() });
            await new Promise((resolve) => setTimeout(resolve, 1500)); window.Swal.close();
        } else {
            const estado = document.createElement('div'); estado.className = 'procesando'; estado.setAttribute('role', 'status'); estado.textContent = 'Procesando pago simulado...';
            document.body.append(estado); await new Promise((resolve) => setTimeout(resolve, 1500)); estado.remove();
        }
    };
    const clonar = (plantilla) => {
        const muestra = plantilla.content.firstElementChild;
        const nodo = document.createElement(muestra.tagName);
        [...muestra.attributes].forEach((a) => nodo.setAttribute(a.name, a.value));
        nodo.innerHTML = muestra.innerHTML;
        return nodo;
    };
    const opciones = (select, lista, campo, etiqueta, predeterminado = '') => {
        const muestra = select.querySelector('[data-opcion]');
        const original = muestra ? muestra.cloneNode(true) : document.createElement('option');
        select.innerHTML = '';
        const vacia = document.createElement('option'); vacia.value = ''; vacia.textContent = 'Seleccione'; select.append(vacia);
        lista.forEach((item) => { const opcion = original.cloneNode(true); opcion.value = item[campo]; opcion.textContent = etiqueta(item); select.append(opcion); });
        select.value = predeterminado;
    };
    const filtros = (contenedor, categorias, alFiltrar) => {
        let categoria = categorias[0][0];
        const limpiarClaseActivo = () => contenedor.querySelectorAll('.btn-filtro').forEach((b) => b.classList.remove('activo'));
        contenedor.innerHTML = '';
        categorias.forEach(([valor, etiqueta], indice) => {
            const boton = document.createElement('button');
            boton.type = 'button'; boton.className = 'btn-filtro' + (indice === 0 ? ' activo' : '');
            boton.dataset.categoria = valor; boton.textContent = etiqueta;
            boton.addEventListener('click', () => { limpiarClaseActivo(); boton.classList.add('activo'); categoria = boton.dataset.categoria; alFiltrar(categoria); });
            contenedor.append(boton);
        });
        return () => categoria;
    };
    const validarUsuario = (formulario, datos, idActual = null, registro = false) => {
        limpiarMensajes(formulario);
        let valido = true;
        const reglas = { username: [30, true], nombre: [20, true], apellidoPaterno: [30, true], apellidoMaterno: [30, false], correo: [75, registro], telefono: [25, false] };
        Object.entries(reglas).forEach(([campo, [maximo, requerido]]) => {
            const input = formulario.querySelector('#' + campo);
            const valor = String(datos[campo] || '').trim();
            if ((requerido && !valor) || valor.length > maximo) { error(input, requerido && !valor ? 'Este campo es obligatorio.' : 'Máximo ' + maximo + ' caracteres.'); valido = false; } else correcto(input);
        });
        const usuarios = Datos.listar('usuarios');
        ['username', 'correo'].forEach((campo) => {
            const valor = String(datos[campo] || '').trim().toLocaleLowerCase('es-CR');
            if (valor && usuarios.some((u) => u.idUsuario !== idActual && String(u[campo] || '').toLocaleLowerCase('es-CR') === valor)) {
                error(formulario.querySelector('#' + campo), campo === 'correo' ? 'El correo ya existe.' : 'El usuario ya existe.'); valido = false;
            }
        });
        if (datos.correo && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(datos.correo.trim())) { error(formulario.querySelector('#correo'), 'Ingrese un correo válido.'); valido = false; }
        const password = String(datos.password || '');
        if ((!idActual || password) && (password.length < 8 || password.length > 512 || !/\d/.test(password) || !password.trim())) { error(formulario.querySelector('#password'), 'Use entre 8 y 512 caracteres e incluya un dígito.'); valido = false; }
        if (registro && (!datos.confirmar || datos.confirmar !== password)) { error(formulario.querySelector('#confirmar'), 'Las contraseñas no coinciden.'); valido = false; }
        return valido;
    };
    const activarOjos = (formulario) => formulario.querySelectorAll('.ojo').forEach((ojo) => {
        const input = ojo.previousElementSibling;
        ojo.setAttribute('role', 'button'); ojo.setAttribute('tabindex', '0'); ojo.setAttribute('aria-label', 'Mostrar contraseña'); ojo.removeAttribute('aria-hidden');
        const cambiar = () => { const visible = input.type === 'password'; input.type = visible ? 'text' : 'password'; ojo.classList.toggle('fa-eye', visible); ojo.classList.toggle('fa-eye-slash', !visible); ojo.setAttribute('aria-label', visible ? 'Ocultar contraseña' : 'Mostrar contraseña'); };
        ojo.addEventListener('click', cambiar); ojo.addEventListener('keydown', (e) => { if (['Enter', ' '].includes(e.key)) { e.preventDefault(); cambiar(); } });
    });
    const fechaInput = (valor) => {
        if (!valor || !Number.isFinite(new Date(valor).getTime())) return '';
        const partes = new Intl.DateTimeFormat('sv-SE', { timeZone: zona, year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }).formatToParts(new Date(valor));
        const obj = Object.fromEntries(partes.map((p) => [p.type, p.value]));
        return obj.year + '-' + obj.month + '-' + obj.day + 'T' + obj.hour + ':' + obj.minute;
    };
    const desdeInput = (valor) => new Date(valor + ':00-06:00');
    return { moneda, fechaHora, fecha, escaparHTML, imagenSegura, limpiarMensajes, error, correcto, aviso, notificar, confirmar, procesar, clonar, opciones, filtros, validarUsuario, activarOjos, fechaInput, desdeInput };
})();
