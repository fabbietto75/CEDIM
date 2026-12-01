<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Contatti — CEDIM';
$activeNav = 'contatti';
$content = cedim_load_partial('content/partials/contatti.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
