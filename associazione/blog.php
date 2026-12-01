<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Blog — CEDIM';
$activeNav = 'blog';
$content = cedim_load_partial('content/partials/blog.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
