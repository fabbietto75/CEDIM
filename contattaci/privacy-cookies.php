<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Privacy e Cookie | CEDIM – Corte Europea dei Diritti del Malato';
$metaDescription = 'Informativa privacy e cookie dell\'Associazione CEDIM: titolare, dati trattati, finalità, tempi di conservazione, diritti dell\'interessato e cookie.';
$activeNav = 'privacy';
$content = cedim_load_partial('content/partials/privacy-cedim.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
