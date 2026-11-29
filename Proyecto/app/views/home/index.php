<?php
$title = 'AGLO';
$styles = ['inicio.css', 'index-extra.css'];
$pageScript = 'index.js';
$bodyClass = '';
require_once '../app/views/layouts/header.php';
?>

        <div class="barraScroll">
            <div class="progreso"></div>
        </div>
        <?php require_once '../app/views/layouts/publicNav.php'; ?>
        <main>
            <section class="hero">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-line"></div>
                    <div class="hero-text">
                        <h1>Bienvenido a AGLO</h1>
                        <p>Trabajamos por la conservación de las tortugas marinas y el manejo responsable del turismo en Ostional, Costa Rica.</p>
                        <a href="#" class="hero-btn" id="abrirVideo">
                            <span>Ver video</span>
                            <i class="fa-solid fa-circle-play" aria-hidden="true"></i>
                        </a>
                        <div class="video-modal" id="videoModal">
                            <span class="cerrar" id="cerrarVideo">×</span>
                            <iframe src="" allowfullscreen title="Video de AGLO"></iframe>
                        </div>
                    </div>
                </div>
            </section>
            <section class="nosotros" id="nosotros">
                <div class="contenedor">
                    <div class="texto">
                        <span>SOBRE NOSOTROS</span>
                        <h2>Conservación, comunidad y turismo responsable</h2>
                        <p>Se crea en 2006 para mantener bajo control la actividad turística durante el fenómeno de arribada, logrando reducir el impacto negativo del turismo sobre las especies que anidan en el Refugio. La Asociación de colaboradores Locales de Ostional (AGLO) es una organización comunitaria en Ostional, Costa Rica, enfocada en gestionar y controlar el turismo para mitigar su impacto negativo en la vida silvestre local, particularmente en las tortugas lora. Ofrecen visitas guiadas para educar a los visitantes sobre el fenómeno de anidación de las tortugas y los esfuerzos de conservación vigentes. AGLO también contribuye a diversas actividades comunitarias y atiende las necesidades de quienes solicitan su asistencia. Su misión es mantener el control sobre las actividades turísticas durante la arribada (temporada de anidación de tortugas), con el objetivo de reducir el impacto negativo del turismo en las especies que anidan en el Refugio Nacional de Vida Silvestre Ostional.</p>
                    </div>
                    <div class="imagen">
                        <img src="https://wpapi.larepublica.net/wp-content/uploads/2018/09/20180926141859.trekking.jpg" alt="Sobre nosotros">
                    </div>
                </div>
            </section>
            <section class="actividades" id="actividades">
                <div class="contenedor">
                    <div class="titulo">
                        <span>DESCUBRE NUESTRAS</span>
                        <h2>Próximas actividades</h2>
                    </div>
                    <div class="slider">
                        <button class="anterior" type="button" aria-label="Actividad anterior">
                            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <div class="cards">
                            <div class="card" data-condicion="vacio">
                                <div class="info">
                                    <h3>No hay actividades próximas</h3>
                                    <p>Pronto publicaremos nuevas actividades turísticas.</p>
                                </div>
                            </div>
                            <template data-bucle="actividad"><div class="card">
                                <img src="<?= escapar(BASE_URL) ?>/img/fondoliso.png" alt="">
                                <div class="info">
                                    <h3>Actividad turística</h3>
                                    <p><i class="fa-regular fa-calendar" aria-hidden="true"></i> <span>Fecha por confirmar</span></p>
                                    <p><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <span>Playa Ostional</span></p>
                                    <p class="precio">₡10 000 por persona</p>
                                    <button class="btn-reserva" type="button" data-descripcion="" data-detalle="" data-reserva="">Reserva</button>
                                </div>
                            </div></template>
                        </div>
                        <button class="siguiente" type="button" aria-label="Actividad siguiente">
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </section>
            <div class="modal" id="modal">
                <div class="modal-contenido">
                    <span class="cerrar">×</span>
                    <h2 id="modalTitulo">Actividad</h2>
                    <p id="modalTexto">Información</p>
                    <p class="login-msg">
                        <a id="modalDetalle" href="<?= escapar(BASE_URL) ?>/activity/index">Ver detalle</a>
                        <a id="modalReserva" href="<?= escapar(BASE_URL) ?>/auth/index">Reservar</a>
                    </p>
                </div>
            </div>
            <section class="mapa" id="mapa">
                <div class="contenedor">
                    <span>UBICACIÓN</span>
                    <h2>Explora Ostional</h2>
                    <div class="mapaGoogle">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15716.935958733444!2d-85.71474416005128!3d9.997520823724368!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f9e5172a604ecfd%3A0xbdc62e49d1e8f6fd!2sPlaya%20del%20Ostional!5e0!3m2!1ses-419!2scr!4v1783147850789!5m2!1ses-419!2scr" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin" title="Mapa de Playa Ostional"></iframe>
                    </div>
                </div>
            </section>
        </main>
        <?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
