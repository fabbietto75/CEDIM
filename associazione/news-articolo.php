<?php
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$slug = preg_replace('/[^a-z0-9\-]/i', '', $slug);
if ($slug === '') {
    http_response_code(404);
    echo 'Articolo non trovato';
    exit;
}

$path = CEDIM_ROOT . '/content/partials/news-' . $slug . '.html';
if (!is_readable($path)) {
    http_response_code(404);
    echo 'Articolo non trovato';
    exit;
}

$content = cedim_rewrite_static_urls(file_get_contents($path));
$activeNav = 'news';
$mastheadArticleType = 'news';
$mastheadArticleSlug = $slug;
$key = 'news:' . $slug;
$catalog = cedim_articles_catalog();
$pageTitle = isset($catalog[$key])
    ? $catalog[$key]['title'] . ' — CEDIM'
    : 'News — CEDIM';
$__cn = cedim_absolute_canonical('associazione/news/' . $slug . '.html');
if ($__cn !== null) {
    $cedimCanonicalHref = $__cn;
}
require CEDIM_ROOT . '/includes/layout-inner.php';
