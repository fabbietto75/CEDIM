<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Sedi operative — CEDIM';
$activeNav = 'sedi';
$content = cedim_load_partial('content/partials/sedi-operative.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
