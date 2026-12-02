<?php
$title = 'Pago simulado | AGLO';
$styles = ['inicio.css', 'catalogo.css'];
$pageScript = 'reservaciones/pago.js';
$bodyClass = 'public-page';
require_once '../app/views/layouts/header.php';
?>
<?php require_once '../app/views/layouts/publicNav.php'; ?><main class="public-main"><section class="public-page-title"><div><h1>Pago simulado</h1><p>Complete su reservación con una tarjeta de prueba.</p></div><a class="btn btn-light" href="<?= escapar(BASE_URL) ?>/reservation/index">Mis reservaciones</a></section>
<section class="detail-layout"><article class="admin-panel" id="resumenPago"><h2>Resumen de la reservación</h2><p id="numeroPago"></p><p id="actividadPago"></p><p id="fechaPago"></p><p id="personasPago"></p><strong id="montoPago"></strong><p>Simulación: utilice únicamente datos de prueba.</p></article>
<section class="admin-panel"><form id="formPago" method="post" action="<?= escapar(BASE_URL) ?>/reservation/apiConfirm/<?= (int)$data['id'] ?>" novalidate autocomplete="off">
<div class="mb-3"><label class="form-label" for="titular">Titular</label><input class="form-control" id="titular" maxlength="100" required><small id="errorTitular" aria-live="polite"></small></div>
<div class="mb-3"><label class="form-label" for="tarjeta">Número de tarjeta</label><input class="form-control" id="tarjeta" inputmode="numeric" maxlength="23" placeholder="4242 4242 4242 4242" required><small id="errorTarjeta" aria-live="polite"></small></div>
<div class="form-grid"><div><label class="form-label" for="vencimiento">Vencimiento MM/AA</label><input class="form-control" id="vencimiento" inputmode="numeric" maxlength="5" placeholder="MM/AA" required><small id="errorVencimiento" aria-live="polite"></small></div>
<div><label class="form-label" for="cvv">CVV</label><input class="form-control" id="cvv" type="password" inputmode="numeric" maxlength="4" required><small id="errorCvv" aria-live="polite"></small></div></div>
<button class="btn btn-success w-100" type="submit" disabled>Pagar y confirmar</button></form></section></section></main><?php require_once '../app/views/layouts/footer.php'; ?>
</body>
</html>
