<?php
declare(strict_types=1);

if (!defined('CEDIM_ROOT')) {
    define('CEDIM_ROOT', dirname(__DIR__));
}

/**
 * Ricava il prefisso URL (es. /Cedim) confrontando percorso file dello script con SCRIPT_NAME.
 * Serve quando il sito non è sotto DOCUMENT_ROOT (Alias Apache) o MAMP punta a un path diverso dal Desktop.
 */
function cedim_guess_base_from_script(): string
{
    $root = realpath(CEDIM_ROOT);
    $scriptFile = (string) ($_SERVER['SCRIPT_FILENAME'] ?? '');
    if ($root === false || $scriptFile === '') {
        return '';
    }
    $root = str_replace('\\', '/', $root);
    $resolved = realpath($scriptFile);
    if ($resolved === false) {
        return '';
    }
    $resolved = str_replace('\\', '/', $resolved);
    if (!str_starts_with($resolved, $root)) {
        return '';
    }
    $relFs = substr($resolved, strlen($root));
    if ($relFs === '') {
        return '';
    }
    if ($relFs[0] !== '/') {
        $relFs = '/' . $relFs;
    }
    $scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
    $path = parse_url($scriptName, PHP_URL_PATH);
    if ($path === null || $path === false || $path === '') {
        $path = '/';
    }
    $path = str_replace('\\', '/', (string) $path);
    if (!str_ends_with(strtolower($path), strtolower($relFs))) {
        return '';
    }
    $base = substr($path, 0, -strlen($relFs));
    return rtrim($base, '/');
}

if (!defined('CEDIM_BASE')) {
    $base = '';
    $localBaseFile = CEDIM_ROOT . '/includes/cedim-base.local.php';
    $fromLocal = false;
    if (is_readable($localBaseFile)) {
        $loaded = require $localBaseFile;
        if (is_string($loaded)) {
            $base = rtrim(str_replace('\\', '/', $loaded), '/');
            $fromLocal = true;
        }
    }
    if (!$fromLocal) {
        $override = getenv('CEDIM_BASE');
        if (($override === false || $override === '') && isset($_SERVER['CEDIM_BASE'])) {
            $override = (string) $_SERVER['CEDIM_BASE'];
        }
        if ($override !== false && $override !== '') {
            $base = rtrim(str_replace('\\', '/', $override), '/');
        } else {
            $docRoot = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));
            $cedimRoot = realpath(CEDIM_ROOT);
            if ($docRoot !== false && $cedimRoot !== false && str_starts_with($cedimRoot, $docRoot)) {
                $rel = substr($cedimRoot, strlen($docRoot));
                $rel = str_replace('\\', '/', (string) $rel);
                $base = $rel === '' ? '' : $rel;
            }
            if ($base === '') {
                $base = cedim_guess_base_from_script();
            }
        }
    }
    define('CEDIM_BASE', $base);
}

require_once CEDIM_ROOT . '/includes/site-config.php';
require_once CEDIM_ROOT . '/includes/helpers.php';
