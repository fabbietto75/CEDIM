<?php
declare(strict_types=1);

/**
 * Genera file .html di REINDIRIZZAMENTO verso .php (NON codice PHP dentro .html).
 * Su Aruba i .html con <?php non vengono eseguiti e i link restano rotti.
 *
 * Esegui: php tools/generate-html-stubs.php
 */
$root = dirname(__DIR__);

$skip = [
    'index.php',
    'router.php',
    'contact-handler.php',
    'newsletter.php',
    'cedim-fallback-router.php',
    'setup-aruba-htaccess.php',
    'associazione/news-articolo.php',
    'associazione/blog-articolo.php',
];

$aliases = [
    'contatti-legacy/contatti.php' => ['html' => 'contattaci.html', 'target' => 'contatti-legacy/contatti.php'],
];

function cedim_stub_html(string $targetPhp): string
{
    $targetPhp = ltrim(str_replace('\\', '/', $targetPhp), '/');
    $esc = htmlspecialchars($targetPhp, ENT_QUOTES, 'UTF-8');
    return <<<HTML
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="refresh" content="0;url={$esc}" />
  <meta name="robots" content="noindex" />
  <title>Reindirizzamento…</title>
  <script>location.replace("{$esc}");</script>
</head>
<body>
  <p><a href="{$esc}">Continua sul sito CEDIM</a></p>
</body>
</html>
HTML;
}

$created = 0;
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $rel = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
    if (str_starts_with($rel, 'includes/')
        || str_starts_with($rel, 'tools/')
        || str_starts_with($rel, 'content/')
        || str_starts_with($rel, 'contatti-legacy/')) {
        continue;
    }
    if (in_array($rel, $skip, true)) {
        continue;
    }

    $htmlRel = preg_replace('/\.php$/', '.html', $rel);
    $targetPhp = $rel;
    foreach ($aliases as $php => $info) {
        if ($rel === $php) {
            $htmlRel = $info['html'];
            $targetPhp = $info['target'];
            break;
        }
    }
    if ($htmlRel === null) {
        continue;
    }

    $htmlPath = $root . '/' . $htmlRel;
    $htmlDir = dirname($htmlPath);
    if ($htmlDir !== $root && !is_dir($htmlDir)) {
        mkdir($htmlDir, 0755, true);
    }

    $stubDir = dirname($htmlRel);
    if ($stubDir === '.' || $stubDir === '') {
        $requirePath = $targetPhp;
    } else {
        $requirePath = basename($targetPhp);
    }

    $stub = cedim_stub_html($requirePath);
    if (file_put_contents($htmlPath, $stub) !== false) {
        $created++;
        echo "OK {$htmlRel} → {$requirePath}\n";
    }
}

$contattaci = $root . '/contattaci.html';
file_put_contents($contattaci, cedim_stub_html('contatti-legacy/contatti.php'));
echo "OK contattaci.html → contatti-legacy/contatti.php\n";
$created++;

echo "\nCreati/aggiornati {$created} redirect .html (senza codice PHP)\n";
