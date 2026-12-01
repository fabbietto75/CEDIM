<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Normativa — CEDIM';
$activeNav = 'normativa';
$content = cedim_load_partial('content/partials/normativa.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
