<?php
$title = 'Crear cuenta | AGLO';
$styles = ['login.css', 'cuenta.css'];
$pageScript = 'registro.js';
$bodyClass = '';
require_once '../app/views/layouts/header.php';
?>

        <section class="fondo">
            <div class="overlay"></div>

            <?php require_once '../app/views/layouts/authNav.php'; ?>
            <main class="contenedor">
                <div class="cardRegistro">
                    <h1>Crear cuenta</h1>
                    <div class="alert alert-danger" role="alert" <?= empty($data['error']) ? 'hidden' : '' ?>><?= escapar($data['error'] ?? '') ?></div>
                    <form id="formRegistro" method="post" novalidate action="<?= escapar(BASE_URL) ?>/auth/register">
<input type="hidden" name="csrf" value="<?= escapar($_SESSION['csrf']) ?>">
                        <div class="grupo">
                            <label for="username">Usuario</label>
                            <input type="text" id="username" maxlength="30" name="username" value="<?= escapar($data['old']['username'] ?? '') ?>" placeholder="Ej. maria.lopez">
                            <small id="errorUsername"></small>
                        </div>
                        <div class="grupo">
                            <label for="nombre">Nombre</label>
                            <input type="text" id="nombre" maxlength="20" name="nombre" value="<?= escapar($data['old']['nombre'] ?? '') ?>" placeholder="Ingrese su nombre">
                            <small id="errorNombre"></small>
                        </div>
                        <div class="grupo">
                            <label for="apellidoPaterno">Apellido paterno</label>
                            <input type="text" id="apellidoPaterno" maxlength="30" name="apellidoPaterno" value="<?= escapar($data['old']['apellidoPaterno'] ?? '') ?>" placeholder="Ingrese su primer apellido">
                            <small id="errorApellidoPaterno"></small>
                        </div>
                        <div class="grupo">
                            <label for="apellidoMaterno">Apellido materno</label>
                            <input type="text" id="apellidoMaterno" maxlength="30" name="apellidoMaterno" value="<?= escapar($data['old']['apellidoMaterno'] ?? '') ?>" placeholder="Opcional">
                            <small id="errorApellidoMaterno"></small>
                        </div>
                        <div class="grupo">
                            <label for="correo">Correo electrónico</label>
                            <input type="email" id="correo" maxlength="75" name="correo" value="<?= escapar($data['old']['correo'] ?? '') ?>" placeholder="Ingrese su correo">
                            <small id="errorCorreo"></small>
                        </div>
                        <div class="grupo">
                            <label for="telefono">Teléfono</label>
                            <input type="tel" id="telefono" maxlength="25" name="telefono" value="<?= escapar($data['old']['telefono'] ?? '') ?>" placeholder="Opcional">
                            <small id="errorTelefono"></small>
                        </div>
                        <div class="grupo">
                            <label for="password">Contraseña</label>
                            <div class="inputPassword">
                                <input type="password" id="password" placeholder="********" name="password">
                                <i class="fa-regular fa-eye-slash ojo" aria-hidden="true"></i>
                            </div>
                            <small id="errorPassword"></small>
                        </div>
                        <div class="grupo">
                            <label for="confirmar">Confirmar contraseña</label>
                            <div class="inputPassword">
                                <input type="password" id="confirmar" placeholder="********" name="confirmar">
                                <i class="fa-regular fa-eye-slash ojo" aria-hidden="true"></i>
                            </div>
                            <small id="errorConfirmar"></small>
                        </div>
                        <button type="submit" class="btnCrear">Registrarse</button>

                        <p class="login">
                            <span>¿Ya tienes cuenta?</span>
                            <a href="<?= escapar(BASE_URL) ?>/auth/index">Inicia sesión</a>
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
