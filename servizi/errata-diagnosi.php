<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Errata diagnosi — CEDIM';
$activeNav = 'errata';
$content = cedim_load_partial('content/partials/errata-diagnosi.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
