<?php
declare(strict_types=1);

/**
 * Router per php -S locale:
 * replica le rewrite principali di .htaccess per URL .html.
 */

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($uriPath) ? urldecode($uriPath) : '/';

if ($path === false || $path === '') {
    $path = '/';
}

$docRoot = $_SERVER['DOCUMENT_ROOT'] ?? __DIR__;
$docRoot = rtrim(str_replace('\\', '/', (string) $docRoot), '/');

$requestedFile = $docRoot . $path;
if (is_file($requestedFile)) {
    return false;
}

// Gestionale: file PHP serviti così come sono
if (str_starts_with($path, '/gestionale/') || $path === '/gestionale') {
    return false;
}

if ($path === '/' || $path === '/index.html') {
    require __DIR__ . '/index.php';
    return true;
}

if ($path === '/contattaci.html') {
    require __DIR__ . '/contatti-legacy/contatti.php';
    return true;
}

if (preg_match('#^/associazione/news/([^/]+)\.html$#', $path, $m) === 1) {
    $_GET['slug'] = $m[1];
    $_REQUEST['slug'] = $m[1];
    require __DIR__ . '/associazione/news-articolo.php';
    return true;
}

if (preg_match('#^/associazione/blog/([^/]+)\.html$#', $path, $m) === 1) {
    $_GET['slug'] = $m[1];
    $_REQUEST['slug'] = $m[1];
    require __DIR__ . '/associazione/blog-articolo.php';
    return true;
}

if (str_ends_with($path, '.html')) {
    $phpPath = substr($path, 0, -5) . '.php';
    $target = $docRoot . $phpPath;
    if (is_file($target)) {
        require $target;
        return true;
    }
}

http_response_code(404);
echo 'Not Found';
return true;
