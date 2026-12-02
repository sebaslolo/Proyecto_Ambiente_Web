<header class="navbar">
                <div class="logo">
                    <img src="<?= escapar(BASE_URL) ?>/img/logoAglo.png" alt="Logo AGLO">
                    <h2>AGLO</h2>
                </div>
                <?php if ($view !== 'auth/denied'): ?>
                <nav>
                    <a href="<?= escapar(BASE_URL) ?>/auth/index" class="btnLogin">Iniciar sesión</a>
                    <a href="<?= escapar(BASE_URL) ?>/auth/register" class="btnRegistro">Registrarse</a>
                </nav>
                <?php endif; ?>
            </header>
