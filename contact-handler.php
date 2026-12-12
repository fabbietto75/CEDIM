<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . cedim_sef_url('index.php'));
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$subject = trim((string) ($_POST['subject'] ?? ''));
$text = trim((string) ($_POST['text'] ?? ''));
$terms = isset($_POST['term_condition']);

if ($name === '' || $email === '' || $text === '' || !$terms || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ' . cedim_sef_url('index.php?contact=error#ja-form'));
    exit;
}

$dir = CEDIM_ROOT . '/data';
if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
    header('Location: ' . cedim_sef_url('index.php?contact=error#ja-form'));
    exit;
}

$safeName = trim(preg_replace('/[\r\n]+/', ' ', $name)) ?: 'Utente sito';
$safeEmail = trim(preg_replace('/[\r\n]+/', '', $email));
$safeSubject = trim(preg_replace('/[\r\n]+/', ' ', $subject));
if ($safeSubject === '') {
    $safeSubject = 'Messaggio dal sito CEDIM';
}

$line = date('c') . "\t" . $safeEmail . "\t" . $safeName . "\t" . $safeSubject . "\t"
    . str_replace(["\r", "\n"], ' ', $text) . "\n";
$saved = file_put_contents($dir . '/messaggi.txt', $line, FILE_APPEND | LOCK_EX);

if ($saved === false) {
    header('Location: ' . cedim_sef_url('index.php?contact=error#ja-form'));
    exit;
}

$mailTo = cedim_email_address();
$mailSubjectRaw = '[CEDIM] ' . $safeSubject;
$mailSubject = function_exists('mb_encode_mimeheader')
    ? mb_encode_mimeheader($mailSubjectRaw, 'UTF-8', 'B', "\r\n")
    : $mailSubjectRaw;

$mailBody = "Nuovo messaggio dal form contatti CEDIM\r\n\r\n"
    . "Nome: {$safeName}\r\n"
    . "Email: {$safeEmail}\r\n"
    . "Oggetto: {$safeSubject}\r\n"
    . "Data: " . date('Y-m-d H:i:s') . "\r\n\r\n"
    . "Messaggio:\r\n{$text}\r\n";

$fromEmail = cedim_email_address();
$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'From: CEDIM <' . $fromEmail . '>',
    'Reply-To: ' . $safeName . ' <' . $safeEmail . '>',
];

$mailSent = @mail($mailTo, $mailSubject, $mailBody, implode("\r\n", $headers));

// Gestionale: salva il contatto con la fonte della visita (non blocca mai l'invio)
if (is_file(__DIR__ . '/gestionale/lib/hook-contatti.php')) {
    require_once __DIR__ . '/gestionale/lib/hook-contatti.php';
    $g = fn($k) => trim(preg_replace('/[\r\n]+/', ' ', (string) ($_POST[$k] ?? '')));
    g_salva_contatto_dal_sito([
        'nome' => $safeName, 'telefono' => $g('phone'), 'email' => $safeEmail, 'oggetto' => $safeSubject, 'messaggio' => $text,
        'fonte' => $g('g_fonte'), 'landing' => $g('g_landing'), 'termine' => $g('g_termine'),
        'gclid' => preg_replace('/[^A-Za-z0-9_\-]/', '', (string) ($_POST['g_gclid'] ?? '')),
    ]);
}
if (!$mailSent) {
    file_put_contents(
        $dir . '/messaggi-mail-error.txt',
        date('c') . "\t" . $safeEmail . "\tmail_failed\n",
        FILE_APPEND | LOCK_EX
    );
}

header('Location: ' . cedim_sef_url('index.php?contact=ok#ja-form'));
exit;
