<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Staff — CEDIM';
$activeNav = 'staff';
$content = cedim_load_partial('content/partials/staff.html');
require CEDIM_ROOT . '/includes/layout-inner.php';
