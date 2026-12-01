<?php
declare(strict_types=1);

/**
 * Fallback Aruba: se mod_rewrite non legge .htaccess, le URL .html finiscono qui (ErrorDocument 404).
 */
require __DIR__ . '/includes/bootstrap.php';

$uri = (string) ($_SERVER['REDIRECT_URL'] ?? $_SERVER['REQUEST_URI'] ?? '/');
$path = parse_url($uri, PHP_URL_PATH);
if (!is_string($path) || $path === '') {
    $path = '/';
}
$path = '/' . ltrim(str_replace('\\', '/', $path), '/');

if (str_ends_with(strtolower($path), '/cedim-fallback-router.php')) {
    http_response_code(404);
    echo 'Pagina non trovata';
    exit;
}

if (preg_match('#^/contattaci\.html$#i', $path)) {
    require CEDIM_ROOT . '/contatti-legacy/contatti.php';
    exit;
}

if (preg_match('#^/associazione/news/([^/]+)\.html$#i', $path, $m)) {
    $_GET['slug'] = $m[1];
    $_REQUEST['slug'] = $m[1];
    require CEDIM_ROOT . '/associazione/news-articolo.php';
    exit;
}

if (preg_match('#^/associazione/blog/([^/]+)\.html$#i', $path, $m)) {
    $_GET['slug'] = $m[1];
    $_REQUEST['slug'] = $m[1];
    require CEDIM_ROOT . '/associazione/blog-articolo.php';
    exit;
}

if (preg_match('#^/(.+)\.html$#i', $path, $m)) {
    $php = CEDIM_ROOT . '/' . $m[1] . '.php';
    if (is_file($php)) {
        require $php;
        exit;
    }
}

http_response_code(404);
echo 'Pagina non trovata';
