<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $dir = CEDIM_ROOT . '/data';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($dir . '/newsletter.txt', date('c') . "\t" . $email . "\n", FILE_APPEND | LOCK_EX);
    }
}

header('Location: ' . cedim_sef_url('index.php'));
exit;
