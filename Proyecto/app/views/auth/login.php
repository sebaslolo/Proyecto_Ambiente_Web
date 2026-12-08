<?php
$title = 'Iniciar sesión | AGLO';
$styles = ['inicioSesion.css', 'cuenta.css'];
$pageScript = 'inicio-sesion.js';
$bodyClass = '';
require_once '../app/views/layouts/header.php';
?>

        <section class="fondo">
            <div class="overlay"></div>
            <?php require_once '../app/views/layouts/authNav.php'; ?>
            <main class="contenedor">
                <div class="cardRegistro">
                    <h1>Iniciar sesión</h1>
                    <div class="alert alert-danger" role="alert" <?= empty($data['error']) ? 'hidden' : '' ?>><?= escapar($data['error'] ?? '') ?></div>
                    <div class="alert alert-success" role="alert" <?= empty($data['success']) ? 'hidden' : '' ?>>Cuenta creada. Ya puede iniciar sesión.</div>
                    <form id="formLogin" method="post" novalidate action="<?= escapar(BASE_URL) ?>/auth/login">
<input type="hidden" name="csrf" value="<?= escapar($_SESSION['csrf']) ?>">
                        <div class="grupo">
                            <label for="username">Correo electrónico</label>
                            <input type="text" id="username" name="username" value="<?= escapar($data['old']['username'] ?? '') ?>" placeholder="nombre@ejemplo.com">
                            <small id="errorUsername"></small>
                        </div>
                        <div class="grupo">
                            <label for="password">Contraseña</label>
                            <div class="inputPassword">
                                <input type="password" id="password" placeholder="********" name="password">
                                <i class="fa-regular fa-eye-slash ojo" aria-hidden="true"></i>
                            </div>
                            <small id="errorPassword"></small>
                        </div>
                        <button type="submit" class="btnCrear">Iniciar sesión</button>

                        <p class="login">
                            <a href="#" data-recuperar="">¿Olvidaste tu contraseña?</a>
                        </p>
                        <p class="login">
                            <span>¿No tienes cuenta?</span>
                            <a href="<?= escapar(BASE_URL) ?>/auth/register">Regístrate</a>
                        </p>
                    </form>
                </div>
            </main>

            <a href="<?= escapar(BASE_URL) ?>/" class="flecha" aria-label="Volver al inicio">
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </a>
        </section>

    <?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
