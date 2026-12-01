<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Privacy — CEDIM';
$activeNav = 'privacy';
$content = cedim_load_partial('content/partials/privacy-contattaci.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
