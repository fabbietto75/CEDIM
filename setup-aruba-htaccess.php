<?php
declare(strict_types=1);

/**
 * Esegui UNA VOLTA dopo l’upload su Aruba, poi ELIMINA questo file.
 * Crea .htaccess nella root (utile se FTP non carica i file che iniziano con punto).
 */
$htaccess = file_get_contents(__DIR__ . '/.htaccess');
if ($htaccess === false || $htaccess === '') {
    $htaccess = "# Errore: .htaccess mancante nel pacchetto\n";
}

$target = __DIR__ . '/.htaccess';
$ok = file_put_contents($target, $htaccess) !== false;
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Setup .htaccess CEDIM</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 520px; margin: 40px auto; padding: 0 20px; line-height: 1.5; }
    .ok { color: #1b5e20; background: #e8f5e9; padding: 16px; border-radius: 8px; }
    .err { color: #b71c1c; background: #ffebee; padding: 16px; border-radius: 8px; }
  </style>
</head>
<body>
  <h1>Setup .htaccess</h1>
  <?php if ($ok): ?>
  <p class="ok"><strong>Fatto.</strong> File <code>.htaccess</code> creato in <?php echo htmlspecialchars(__DIR__, ENT_QUOTES, 'UTF-8'); ?>.</p>
  <p>Prova ora: <a href="/chi-siamo.html">/chi-siamo.html</a></p>
  <p><strong>Importante:</strong> elimina subito questo file (<code>setup-aruba-htaccess.php</code>) dal server per sicurezza.</p>
  <?php else: ?>
  <p class="err">Non sono riuscito a scrivere .htaccess. Controlla i permessi della cartella su Aruba.</p>
  <?php endif; ?>
</body>
</html>
