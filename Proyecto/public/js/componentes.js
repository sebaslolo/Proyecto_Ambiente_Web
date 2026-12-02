const Componentes = (() => {
    'use strict';
    const resumen = (registros, ids, esActivo = (registro) => registro.estado === 'Activo') => {
        const activos = registros.filter(esActivo).length;
        [registros.length, activos, registros.length - activos].forEach((cantidad, indice) => {
            const contador = document.getElementById(ids[indice]);
            if (contador) contador.textContent = cantidad;
        });
    };
    const actualizar = () => {
        const rol = pagina.usuario?.rol || 'VISITANTE';
        document.querySelectorAll('[data-rol]').forEach((n) => { n.hidden = !(n.dataset.rol === 'AUTENTICADO' ? pagina.usuario : n.dataset.rol.split(' ').includes(rol)) || n.hasAttribute('data-fuera'); });
        document.querySelectorAll('header a[href]').forEach((enlace) => {
            const destino = new URL(enlace.getAttribute('href'), location.href);
            const activo = destino.pathname === location.pathname && !destino.hash;
            enlace.classList.toggle('active', activo); enlace.classList.toggle('activo', activo);
            if (activo) enlace.setAttribute('aria-current', 'page'); else enlace.removeAttribute('aria-current');
        });
        document.querySelectorAll('[data-cerrar-sesion]').forEach((enlace) => enlace.addEventListener('click', (evento) => {
            evento.preventDefault();
            document.getElementById('cerrarSesion').requestSubmit();
        }));
        document.querySelectorAll('[data-login]').forEach((n) => n.addEventListener('click', () => { location.assign(BASE_URL + '/auth/index'); }));
        const bars = document.getElementById('bars');
        const menu = document.getElementById(bars?.getAttribute('aria-controls') || 'menu');
        const collapseBootstrap = Boolean(window.bootstrap?.Collapse && bars?.getAttribute('data-bs-toggle') === 'collapse');
        if (bars && menu && !collapseBootstrap) {
            const alternar = () => { const abierto = bars.getAttribute('aria-expanded') !== 'true'; bars.setAttribute('aria-expanded', String(abierto)); menu.classList.toggle('abierto', abierto); };
            bars.addEventListener('click', alternar);
            if (bars.tagName !== 'BUTTON') bars.addEventListener('keydown', (e) => { if (['Enter', ' '].includes(e.key)) { e.preventDefault(); alternar(); } });
        }
        document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach((boton) => {
            if (window.bootstrap?.Dropdown) return;
            boton.addEventListener('click', (e) => {
                e.preventDefault();
                const lista = boton.nextElementSibling;
                const mostrar = boton.getAttribute('aria-expanded') !== 'true';
                document.querySelectorAll('.dropdown-menu.abierto').forEach((n) => n.classList.remove('abierto'));
                document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach((n) => n.setAttribute('aria-expanded', 'false'));
                boton.setAttribute('aria-expanded', String(mostrar)); lista.classList.toggle('abierto', mostrar);
            });
        });
        document.addEventListener('click', (e) => {
            if (window.bootstrap?.Dropdown) return;
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.abierto').forEach((n) => n.classList.remove('abierto'));
                document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach((n) => n.setAttribute('aria-expanded', 'false'));
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (collapseBootstrap && menu?.classList.contains('show')) window.bootstrap.Collapse.getOrCreateInstance(menu, { toggle: false }).hide();
                document.querySelectorAll('.abierto').forEach((n) => n.classList.remove('abierto'));
                if (!window.bootstrap?.Dropdown) document.querySelectorAll('[data-bs-toggle="dropdown"][aria-expanded="true"]').forEach((n) => n.setAttribute('aria-expanded', 'false'));
                if (!collapseBootstrap && bars) bars.setAttribute('aria-expanded', 'false');
            }
        });
        if (!window.bootstrap?.Alert) document.querySelectorAll('[data-bs-dismiss="alert"]').forEach((n) => n.addEventListener('click', () => { n.closest('.alert').hidden = true; }));
        document.querySelectorAll('img').forEach((img) => img.addEventListener('error', () => { if (!img.src.endsWith('/img/fondoliso.png')) img.src = BASE_URL + '/img/fondoliso.png'; }));
    };
    document.addEventListener('DOMContentLoaded', actualizar);
    return { actualizar, resumen };
})();
