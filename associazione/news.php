<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'News — CEDIM';
$activeNav = 'news';
$content = cedim_load_partial('content/partials/news.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
