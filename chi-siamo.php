<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Chi siamo — CEDIM';
$activeNav = 'chi-siamo';
$content = cedim_load_partial('content/partials/chi-siamo.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
