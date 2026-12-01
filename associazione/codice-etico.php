<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Codice etico — CEDIM';
$activeNav = 'codice-etico';
$content = cedim_load_partial('content/partials/codice-etico.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
