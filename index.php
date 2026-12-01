<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'CEDIM - Corte Europea dei Diritti del Malato';
$metaDescription = 'Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altri danni di malpratica medica.';
$activeNav = 'home';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
ob_start();
require __DIR__ . '/includes/home-content.php';
echo cedim_rewrite_static_urls(ob_get_clean());
require __DIR__ . '/includes/footer.php';
