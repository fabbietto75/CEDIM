<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Funzionamento — CEDIM';
$activeNav = 'funzionamento';
$content = cedim_load_partial('content/partials/funzionamento.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
