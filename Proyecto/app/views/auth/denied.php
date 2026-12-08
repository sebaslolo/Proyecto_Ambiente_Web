<?php
$title = 'Acceso denegado | AGLO';
$styles = ['inicioSesion.css', 'cuenta.css'];
$pageScript = null;
$bodyClass = '';
require_once '../app/views/layouts/header.php';
?>

        <section class="fondo">
            <div class="overlay"></div>
            <?php require_once '../app/views/layouts/authNav.php'; ?>
            <main class="contenedor">
                <div class="cardRegistro">
                    <h1>Acceso denegado</h1>
                    <p>No cuenta con permisos para acceder a esta página.</p>
                    <p class="login"><a href="<?= escapar(BASE_URL) ?>/">Volver al inicio</a></p>
                </div>
            </main>
        </section>

    <?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
