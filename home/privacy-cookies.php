<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
header('Location: ' . cedim_sef_url('contattaci/privacy-cookies.php'), true, 301);
exit;
