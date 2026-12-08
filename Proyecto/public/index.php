<?php
require_once '../app/core/App.php';
require_once '../app/core/Controller.php';
require_once '../app/config/config.php';

session_start([
    'use_strict_mode' => 1,
    'cookie_httponly' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'cookie_samesite' => 'Lax'
]);

try {
    $app = new App();
} catch (Throwable $e) {
    $status = 500;
    $message = 'No se pudo completar la operación. Verifique la configuración del servidor.';
    if ($e instanceof DomainException) {
        $status = 422;
        $message = $e->getMessage();
    } elseif ($e instanceof PDOException) {
        $messages = [
            1062 => 'Ya existe un registro con esos datos.',
            1451 => 'El registro tiene información asociada.',
            1452 => 'El registro relacionado ya no está disponible.',
            1213 => 'Hubo otra operación simultánea. Vuelva a intentar.',
            1205 => 'La operación está ocupada. Vuelva a intentar.'
        ];
        $mysqlCode = $e->errorInfo[1] ?? null;
        if (isset($messages[$mysqlCode])) {
            $status = 409;
            $message = $messages[$mysqlCode];
        }
    }
    if ($status === 500) {
        error_log('AGLO: ' . get_class($e) . ' (' . $e->getCode() . ') en ' . basename($e->getFile()) . ':' . $e->getLine());
    }
    http_response_code($status);
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => $message]);
    } else {
        echo escapar($message);
    }
}
