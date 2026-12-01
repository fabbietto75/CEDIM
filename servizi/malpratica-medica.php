<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Malpratica medica — CEDIM';
$activeNav = 'malpratica';
$content = cedim_load_partial('content/partials/malpratica-medica.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
