<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Domande frequenti — CEDIM';
$activeNav = 'faq';
$content = cedim_load_partial('content/partials/faq.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
