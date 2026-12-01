<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Trasfusione — CEDIM';
$activeNav = 'trasfusione';
$content = cedim_load_partial('content/partials/trasfusione.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
