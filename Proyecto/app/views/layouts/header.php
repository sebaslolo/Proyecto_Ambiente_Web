<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapar($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php if (str_contains($bodyClass, 'admin-page')): ?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script defer src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <?php endif; ?>
    <?php foreach ($styles as $style): ?>
        <link rel="stylesheet" href="<?= escapar(BASE_URL . '/css/' . $style) ?>">
    <?php endforeach; ?>
    <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.2/dist/sweetalert2.all.min.js"></script>
    <?php if ($pageScript === 'dashboard.js'): ?>
        <script defer src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
    <?php endif; ?>
    <script id="pagina" type="application/json"><?= json_encode([
        'base' => BASE_URL, 'usuario' => $data['session'], 'csrf' => $_SESSION['csrf'],
        'id' => $data['id'] ?? null, 'token' => $data['token'] ?? null, 'registros' => $data['records'] ?? []
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR) ?></script>
    <script defer src="<?= escapar(BASE_URL) ?>/js/datos.js"></script>
    <script defer src="<?= escapar(BASE_URL) ?>/js/utilidades.js"></script>
    <script defer src="<?= escapar(BASE_URL) ?>/js/componentes.js"></script>
    <?php if ($pageScript): ?>
        <script defer src="<?= escapar(BASE_URL . '/js/' . $pageScript) ?>"></script>
    <?php endif; ?>
</head>
<body class="<?= escapar($bodyClass) ?>">
