document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formLogin');
    Utilidades.activarOjos(form);
    document.querySelector('[data-recuperar]').addEventListener('click', (event) => {
        event.preventDefault();
        Utilidades.notificar('Recuperación de contraseña', 'Contacte a la administración de AGLO para recuperar el acceso.', 'info');
    });
    form.addEventListener('submit', (event) => {
        Utilidades.limpiarMensajes(form);
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.elements.username.value.trim())) {
            event.preventDefault();
            Utilidades.error(form.elements.username, 'Ingrese un correo válido.');
        }
        if (!form.elements.password.value.trim()) {
            event.preventDefault();
            Utilidades.error(form.elements.password, 'Ingrese su contraseña.');
        }
    });
});
