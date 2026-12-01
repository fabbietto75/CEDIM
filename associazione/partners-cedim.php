<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Partners — CEDIM';
$activeNav = 'partners';
$content = cedim_load_partial('content/partials/partners.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
