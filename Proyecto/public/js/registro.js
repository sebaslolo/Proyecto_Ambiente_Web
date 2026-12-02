document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formRegistro');
    Utilidades.activarOjos(form);
    form.addEventListener('submit', (event) => {
        if (!Utilidades.validarUsuario(form, Object.fromEntries(new FormData(form)), null, true)) {
            event.preventDefault();
            form.querySelector('[aria-invalid="true"]')?.focus();
        }
    });
});
