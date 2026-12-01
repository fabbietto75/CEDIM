<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Adesione — CEDIM';
$activeNav = 'adesione';
$content = cedim_load_partial('content/partials/adesione.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
