(() => {
    'use strict';
    const cards = document.querySelector('.cards');
    const plantilla = cards.querySelector('template[data-bucle="actividad"]');
    const vacio = cards.querySelector('[data-condicion="vacio"]');
    const modal = document.getElementById('modal');
    const videoModal = document.getElementById('videoModal');
    const video = videoModal.querySelector('iframe');
    const progreso = document.querySelector('.progreso');
    let actividades = Datos.listar('actividades');
    let origenModal = null;
    const cerrarModal = () => { modal.style.display = 'none'; modal.setAttribute('aria-hidden', 'true'); origenModal?.focus(); };
    const abrirModal = (actividad, boton) => {
        origenModal = boton; modal.style.display = 'flex'; modal.setAttribute('aria-hidden', 'false');
        document.getElementById('modalTitulo').textContent = actividad.nombreActividad;
        document.getElementById('modalTexto').textContent = actividad.descripcionTipoActividad || 'Actividad turística en Ostional.';
        document.getElementById('modalDetalle').href = BASE_URL + '/activity/show/' + actividad.idActividad;
        document.getElementById('modalReserva').href = BASE_URL + '/reservation/create/' + actividad.idActividad;
        modal.querySelector('.cerrar').focus();
    };
    const mostrarActividades = (filtradas) => {
        const lista = filtradas != null ? filtradas : actividades.filter((a) => a.estado === 'Activo' && new Date(a.fechaHoraInicio) > new Date());
        cards.innerHTML = '';
        lista.forEach((actividad) => {
            const tarjeta = Utilidades.clonar(plantilla);
            const img = tarjeta.querySelector('img'); img.src = Utilidades.imagenSegura(actividad.imagenActividad); img.alt = actividad.nombreActividad;
            img.addEventListener('error', () => { img.src = BASE_URL + '/img/fondoliso.png'; }, { once: true });
            tarjeta.querySelector('h3').textContent = actividad.nombreActividad;
            tarjeta.querySelector('.fa-calendar').nextElementSibling.textContent = Utilidades.fechaHora(actividad.fechaHoraInicio);
            tarjeta.querySelector('.precio').textContent = Utilidades.moneda(actividad.precioActual) + ' por persona';
            const boton = tarjeta.querySelector('.btn-reserva'); boton.dataset.id = actividad.idActividad;
            boton.addEventListener('click', () => abrirModal(actividad, boton)); cards.append(tarjeta);
        });
        if (!lista.length) cards.append(vacio);
    };
    document.addEventListener('DOMContentLoaded', () => {
        mostrarActividades();
        modal.setAttribute('role', 'dialog'); modal.setAttribute('aria-modal', 'true'); modal.setAttribute('aria-labelledby', 'modalTitulo'); modal.setAttribute('aria-hidden', 'true');
        [modal, videoModal].forEach((n) => {
            const cerrar = n.querySelector('.cerrar');
            cerrar.setAttribute('tabindex', '0'); cerrar.setAttribute('role', 'button'); cerrar.setAttribute('aria-label', 'Cerrar');
            const accion = () => { if (n === modal) cerrarModal(); else { videoModal.style.display = 'none'; video.src = ''; document.getElementById('abrirVideo').focus(); } };
            cerrar.addEventListener('click', accion);
            cerrar.addEventListener('keydown', (e) => { if (['Enter', ' '].includes(e.key)) { e.preventDefault(); accion(); } });
            n.addEventListener('click', (e) => { if (e.target === n) accion(); });
            n.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') accion();
                if (e.key === 'Tab') {
                    const enfocables = [...n.querySelectorAll('a, iframe, [tabindex="0"]')];
                    const primero = enfocables[0]; const ultimo = enfocables[enfocables.length - 1];
                    if (e.shiftKey && document.activeElement === primero) { e.preventDefault(); ultimo.focus(); }
                    else if (!e.shiftKey && document.activeElement === ultimo) { e.preventDefault(); primero.focus(); }
                }
            });
        });
        videoModal.setAttribute('role', 'dialog'); videoModal.setAttribute('aria-modal', 'true'); videoModal.setAttribute('aria-label', 'Video de Ostional');
        document.getElementById('abrirVideo').addEventListener('click', (e) => { e.preventDefault(); videoModal.style.display = 'flex'; video.src = 'https://www.youtube.com/embed/KEQqgQ42OIM?autoplay=1&start=45'; videoModal.querySelector('.cerrar').focus(); });
        document.querySelector('.anterior').addEventListener('click', () => cards.scrollBy({ left: -(cards.querySelector('.card')?.offsetWidth || 300) - 30, behavior: 'smooth' }));
        document.querySelector('.siguiente').addEventListener('click', () => cards.scrollBy({ left: (cards.querySelector('.card')?.offsetWidth || 300) + 30, behavior: 'smooth' }));
        const actualizarProgreso = () => { const alto = document.documentElement.scrollHeight - innerHeight; progreso.style.width = (alto > 0 ? scrollY / alto * 100 : 0) + '%'; };
        window.addEventListener('scroll', actualizarProgreso, { passive: true }); actualizarProgreso();
    });
})();
