#!/usr/bin/env php
<?php
/** Genera le pagine PHP interne (esegui una volta: php tools/gen_inner_pages.php) */
$root = dirname(__DIR__);
$pages = [
    ['chi-siamo.php', 'chi-siamo.html', 'Chi siamo — CEDIM', 'chi-siamo', ''],
    ['funzionamento.php', 'funzionamento.html', 'Funzionamento — CEDIM', 'funzionamento', ''],
    ['domande-frequenti-f-a-q.php', 'faq.html', 'Domande frequenti — CEDIM', 'faq', ''],
    ['associazione/adesione.php', 'adesione.html', 'Adesione — CEDIM', 'adesione', '../'],
    ['associazione/codice-etico.php', 'codice-etico.html', 'Codice etico — CEDIM', 'codice-etico', '../'],
    ['associazione/staff-tecnico-scientifico.php', 'staff.html', 'Staff — CEDIM', 'staff', '../'],
    ['associazione/sedi-operative.php', 'sedi-operative.html', 'Sedi operative — CEDIM', 'sedi', '../'],
    ['associazione/partners-cedim.php', 'partners.html', 'Partners — CEDIM', 'partners', '../'],
    ['associazione/normativa.php', 'normativa.html', 'Normativa — CEDIM', 'normativa', '../'],
    ['associazione/blog.php', 'blog.html', 'Blog — CEDIM', 'blog', '../'],
    ['associazione/news.php', 'news.html', 'News — CEDIM', 'news', '../'],
    ['servizi/malpratica-medica.php', 'malpratica-medica.html', 'Malpratica medica — CEDIM', 'malpratica', '../'],
    ['servizi/errata-diagnosi.php', 'errata-diagnosi.html', 'Errata diagnosi — CEDIM', 'errata', '../'],
    ['servizi/risarcimento-da-trasfusione-sangue-infetto.php', 'trasfusione.html', 'Trasfusione — CEDIM', 'trasfusione', '../'],
    ['contatti-legacy/contatti.php', 'contatti.html', 'Contatti — CEDIM', 'contatti', '../'],
    ['contattaci/privacy-cookies.php', 'privacy-contattaci.html', 'Privacy — CEDIM', 'privacy', '../'],
    ['home/privacy-cookies.php', 'privacy-home.html', 'Privacy — CEDIM', 'privacy', '../'],
];

$tpl = <<<'PHP'
<?php
declare(strict_types=1);

require __DIR__ . '/BOOTSTRAP';

$pageTitle = 'TITLE';
$activeNav = 'NAV';
$content = file_get_contents(CEDIM_ROOT . '/content/partials/PARTIAL');
require CEDIM_ROOT . '/includes/layout-inner.php';

PHP;

foreach ($pages as $row) {
    [$file, $partial, $title, $nav, $bootPrefix] = $row;
    $bootstrap = $bootPrefix === '' ? 'includes/bootstrap.php' : $bootPrefix . 'includes/bootstrap.php';
    $code = str_replace(
        ['BOOTSTRAP', 'TITLE', 'NAV', 'PARTIAL'],
        [$bootstrap, addslashes($title), $nav, $partial],
        $tpl
    );
    $path = $root . '/' . $file;
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents($path, $code);
    echo "Wrote $file\n";
}
