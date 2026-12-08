<?php
// Configuración de la base de datos
define('DB_HOST', getenv('AGLO_DB_HOST') ?: '127.0.0.1');
define('DB_USER', getenv('AGLO_DB_USER') ?: 'root');
define('DB_PASS', getenv('AGLO_DB_PASS') ?: 'Fidelitas$2026');
define('DB_NAME', getenv('AGLO_DB_NAME') ?: 'AGLO');
define('DB_PORT', (int)(getenv('AGLO_DB_PORT') ?: 3306));

// Configuración de la URL base
$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? '') == 443) ? "https://" : "http://";
$domainName = $_SERVER['HTTP_HOST'] ?? 'localhost';
$path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
define('BASE_URL', $protocol . $domainName . $path);

date_default_timezone_set('America/Costa_Rica');

function escapar($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function fechaLocal($valor, $conHora = true) {
    if (!$valor) {
        return 'Sin fecha';
    }
    return date($conHora ? 'd/m/Y H:i' : 'd/m/Y', strtotime($valor));
}

function moneda($valor) {
    return $valor === null ? 'Sin precio' : '₡' . number_format((float)$valor, 2, ',', ' ');
}
