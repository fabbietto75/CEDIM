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

$path = CEDIM_ROOT . '/content/partials/blog-' . $slug . '.html';
if (!is_readable($path)) {
    http_response_code(404);
    echo 'Articolo non trovato';
    exit;
}

$content = cedim_rewrite_static_urls(file_get_contents($path));
$seoBySlug = [
    '33-diritto-ad-un-giusto-risarcimento' => [
        'title' => 'Diritto ad un giusto risarcimento',
        'description' => 'Diritti della vittima di malasanita e percorso corretto per ottenere un risarcimento giusto con supporto medico-legale.',
    ],
    '34-risarcimento-del-danno-per-errata-diagnosi' => [
        'title' => 'Risarcimento del danno per errata diagnosi',
        'description' => 'Errata diagnosi: quando si puo chiedere il risarcimento, quali prove servono e come impostare la richiesta in modo efficace.',
    ],
    '35-per-le-vittime-di-malasanita' => [
        'title' => 'Per le vittime di malasanita',
        'description' => 'Guida per le vittime di malasanita: tutela dei diritti, documenti necessari e azioni utili per ottenere giustizia.',
    ],
    '36-danno-biologico-risarcimento-guida-completa' => [
        'title' => 'Danno biologico e risarcimento: guida completa',
        'description' => 'Danno biologico: come funziona il risarcimento danni, quali documenti preparare e come velocizzare la pratica.',
    ],
    '37-risarcimento-danni-malasanita-come-ottenere' => [
        'title' => 'Risarcimento danni malasanita: come ottenerlo',
        'description' => 'Risarcimento danni malasanita: tempi, prove e strategia per impostare una richiesta completa e credibile.',
    ],
    '38-errore-medico-cosa-fare-subito' => [
        'title' => 'Errore medico: cosa fare subito',
        'description' => 'Errore medico: primi passi, cartella clinica, prove utili e consigli pratici per tutelare i tuoi diritti.',
    ],
    '39-trasfusione-sangue-infetto-risarcimento' => [
        'title' => 'Trasfusione sangue infetto: risarcimento e diritti',
        'description' => 'Trasfusione sangue infetto: differenza tra indennizzo e risarcimento, documenti necessari e tempi da rispettare.',
    ],
    '40-risarcimento-danni-sanitari-guida-pratica' => [
        'title' => 'Risarcimento danni sanitari: guida pratica completa',
        'description' => 'Come ottenere il risarcimento danni sanitari con prove corrette, perizia medico-legale e strategia operativa.',
    ],
    '41-avvocati-per-malasanita-quando-contattarli' => [
        'title' => 'Avvocati per malasanita: quando contattarli e perche',
        'description' => 'Quando rivolgersi ad avvocati per malasanita e quali documenti portare per una tutela efficace.',
    ],
    '42-errore-medico-risarcimento-cosa-dimostrare' => [
        'title' => 'Errore medico risarcimento: cosa dimostrare per vincere',
        'description' => 'Guida pratica su prove, perizia e nesso causale nei casi di errore medico con richiesta di risarcimento.',
    ],
    '43-trasfusioni-sangue-infetto-risarcimento-tempi' => [
        'title' => 'Trasfusioni sangue infetto: risarcimento, tempi e diritti',
        'description' => 'Trasfusioni sangue infetto: differenze tra indennizzo e risarcimento, tempi e documenti necessari.',
    ],
    '44-malasanita-a-chi-rivolgersi-subito' => [
        'title' => 'Malasanita: a chi rivolgersi subito per tutelarsi',
        'description' => 'Malasanita a chi rivolgersi: percorso pratico per raccogliere prove e impostare la richiesta risarcitoria.',
    ],
    '45-perizia-medico-legale-risarcimento-guida' => [
        'title' => 'Perizia medico legale risarcimento: guida essenziale',
        'description' => 'Perizia medico legale: come funziona e perche e decisiva nei casi di risarcimento sanitario.',
    ],
    '46-risarcimento-epatite-c-da-trasfusione' => [
        'title' => 'Risarcimento epatite C da trasfusione: cosa sapere',
        'description' => 'Epatite C da trasfusione: prove, nesso causale e voci di danno per una richiesta risarcitoria completa.',
    ],
    '47-denuncia-per-malasanita-come-fare' => [
        'title' => 'Denuncia per malasanita: come fare senza errori',
        'description' => 'Come presentare una denuncia per malasanita evitando errori e scegliendo la tutela piu adatta.',
    ],
    '48-risarcimento-danno-biologico-e-morale' => [
        'title' => 'Risarcimento danno biologico e morale: guida operativa',
        'description' => 'Criteri pratici per quantificare danno biologico e morale nei casi di responsabilita sanitaria.',
    ],
    '49-risarcimento-danni-ospedale-responsabilita' => [
        'title' => 'Risarcimento danni ospedale: responsabilita e prove',
        'description' => 'Quando risponde l ospedale e come impostare una richiesta di risarcimento con documenti solidi.',
    ],
];

// Articoli pubblicati dal gestionale (scritti con Claude e approvati)
$__gest = is_readable(CEDIM_ROOT . '/content/partials/blog-gestionale.json') ? json_decode((string) file_get_contents(CEDIM_ROOT . '/content/partials/blog-gestionale.json'), true) : null;
if (is_array($__gest)) {
    foreach ($__gest as $__k => $__v) {
        $seoBySlug[$__k] = ['title' => (string) ($__v['title'] ?? $__k), 'description' => (string) ($__v['description'] ?? '')];
    }
}
$seo = $seoBySlug[$slug] ?? null;
$pageTitle = ($seo['title'] ?? 'Blog') . ' — CEDIM';
if (is_array($seo) && isset($seo['description'])) {
    $metaDescription = $seo['description'];
}
$articleTitleBySlug = [];
foreach ($seoBySlug as $k => $v) {
    $articleTitleBySlug[$k] = (string) ($v['title'] ?? $k);
}
$activeNav = 'blog';
$mastheadArticleType = 'blog';
$mastheadArticleSlug = $slug;
$mastheadTitle = is_array($seo) ? (string) ($seo['title'] ?? '') : null;
if ($mastheadTitle === '') {
    $mastheadTitle = null;
}
$__cn = cedim_absolute_canonical('associazione/blog/' . $slug . '.html');
if ($__cn !== null) {
    $cedimCanonicalHref = $__cn;
}
$keywordsBySlug = [
    '40-risarcimento-danni-sanitari-guida-pratica' => ['risarcimento danni', 'risarcimento del danno', 'danno biologico'],
    '41-avvocati-per-malasanita-quando-contattarli' => ['avvocati per malasanita', 'risarcimento malasanita', 'malasanita risarcimento danni'],
    '42-errore-medico-risarcimento-cosa-dimostrare' => ['errore medico', 'errore medico risarcimento danni', 'errori medici'],
    '43-trasfusioni-sangue-infetto-risarcimento-tempi' => ['risarcimento danni', 'risarcimento del danno', 'trasfusioni sangue infetto'],
    '44-malasanita-a-chi-rivolgersi-subito' => ['malasanita risarcimento', 'risarcimento danni malasanita', 'danno biologico permanente'],
    '45-perizia-medico-legale-risarcimento-guida' => ['risarcimento del danno', 'danno biologico', 'risarcimento danni'],
    '46-risarcimento-epatite-c-da-trasfusione' => ['risarcimento danni', 'risarcimento del danno', 'risarcimento malasanita'],
    '47-denuncia-per-malasanita-come-fare' => ['risarcimento danni malasanita', 'malasanita risarcimento danni', 'errore medico'],
    '48-risarcimento-danno-biologico-e-morale' => ['risarcimento danno biologico', 'danno biologico', 'risarcimento del danno'],
    '49-risarcimento-danni-ospedale-responsabilita' => ['risarcimento danni', 'errore medico', 'risarcimento danni per negligenza medica'],
];
if (is_array($__gest)) {
    foreach ($__gest as $__k => $__v) {
        if (!empty($__v['keywords'])) {
            $keywordsBySlug[$__k] = (array) $__v['keywords'];
        }
    }
}
$matches = [];
if (preg_match('/<img[^>]+src="([^"]+)"/i', $content, $matches)) {
    $imgPath = ltrim($matches[1], '/');
    $imgCanonical = cedim_absolute_canonical($imgPath);
    if (is_string($imgCanonical) && $imgCanonical !== '') {
        $cedimOgImage = $imgCanonical;
    }
}
$cedimOgType = 'article';
$cedimOgTitle = $pageTitle;
$cedimOgDescription = $metaDescription ?? '';
$cedimOgUrl = $__cn;
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $seo['title'] ?? 'Blog CEDIM',
    'description' => $metaDescription ?? '',
    'inLanguage' => 'it-IT',
    'mainEntityOfPage' => $__cn,
    'author' => [
        '@type' => 'Organization',
        'name' => 'CEDIM',
    ],
    'publisher' => [
        '@type' => 'Organization',
        'name' => 'CEDIM',
    ],
    'datePublished' => '2026-04-19',
    'dateModified' => date('Y-m-d'),
];
if (isset($cedimOgImage) && is_string($cedimOgImage) && $cedimOgImage !== '') {
    $schema['image'] = [$cedimOgImage];
}
if (isset($keywordsBySlug[$slug])) {
    $schema['keywords'] = implode(', ', $keywordsBySlug[$slug]);
}
$faqBySlug = [
    '33-diritto-ad-un-giusto-risarcimento' => [
        ['q' => 'Quando nasce il diritto al risarcimento?', 'a' => 'Quando sono dimostrati errore sanitario, nesso causale e danno conseguente.'],
        ['q' => 'Il danno biologico e sempre risarcibile?', 'a' => 'E risarcibile se la documentazione medico-legale prova l impatto clinico e funzionale.'],
    ],
    '35-per-le-vittime-di-malasanita' => [
        ['q' => 'A chi rivolgersi dopo un caso di malasanita?', 'a' => 'A un team medico-legale e legale che valuti subito documenti, tempi e strategia.'],
        ['q' => 'Si puo risolvere senza tribunale?', 'a' => 'In alcuni casi e possibile tentare prima una trattativa stragiudiziale strutturata.'],
    ],
    '40-risarcimento-danni-sanitari-guida-pratica' => [
        ['q' => 'Quali documenti servono per il risarcimento danni sanitari?', 'a' => 'Cartella clinica completa, referti, prescrizioni, spese e relazione medico-legale.'],
    ],
    '42-errore-medico-risarcimento-cosa-dimostrare' => [
        ['q' => 'Cosa devo dimostrare in un caso di errore medico?', 'a' => 'Condotta sanitaria non corretta, nesso causale e danno conseguente documentato.'],
    ],
];
$graph = [$schema];
if ($__cn !== null) {
    $graph[] = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => cedim_absolute_canonical(''),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Blog',
                'item' => cedim_absolute_canonical('associazione/blog.html'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $seo['title'] ?? 'Articolo',
                'item' => $__cn,
            ],
        ],
    ];
}
if (isset($faqBySlug[$slug])) {
    $mainEntity = [];
    foreach ($faqBySlug[$slug] as $qa) {
        $mainEntity[] = [
            '@type' => 'Question',
            'name' => $qa['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $qa['a'],
            ],
        ];
    }
    $graph[] = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $mainEntity,
    ];
}
$cedimStructuredDataJsonLd = json_encode(['@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

// Articoli correlati per aumentare linking interno e tempo pagina.
$allSlugs = array_keys($seoBySlug);
$idx = array_search($slug, $allSlugs, true);
$related = [];
if ($idx !== false) {
    for ($i = 1; $i <= 3; $i++) {
        $k = $allSlugs[($idx + $i) % count($allSlugs)];
        $related[] = $k;
    }
}
if ($related !== []) {
    $content .= '<section class="cedim-related-posts"><h2>Articoli correlati</h2><ul>';
    foreach ($related as $rSlug) {
        $rTitle = htmlspecialchars($articleTitleBySlug[$rSlug] ?? $rSlug, ENT_QUOTES, 'UTF-8');
        $rUrl = htmlspecialchars(cedim_sef_blog_article_url($rSlug), ENT_QUOTES, 'UTF-8');
        $content .= '<li><a href="' . $rUrl . '">' . $rTitle . '</a></li>';
    }
    $content .= '</ul></section>';
}
require CEDIM_ROOT . '/includes/layout-inner.php';
