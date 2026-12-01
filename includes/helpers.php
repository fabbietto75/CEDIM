<?php
declare(strict_types=1);

function cedim_url(string $path): string
{
    $path = '/' . ltrim($path, '/');
    $base = defined('CEDIM_BASE') ? (string) CEDIM_BASE : '';
    $base = rtrim(str_replace('\\', '/', $base), '/');
    if ($base === '') {
        return $path;
    }
    return $base . $path;
}

function cedim_asset(string $path): string
{
    return cedim_url('assets/' . ltrim($path, '/'));
}

/** CSS/JS con ?v=timestamp per evitare cache browser dopo upload. */
function cedim_asset_versioned(string $path): string
{
    $rel = 'assets/' . ltrim($path, '/');
    $file = (defined('CEDIM_ROOT') ? CEDIM_ROOT : dirname(__DIR__)) . '/' . $rel;
    $v = is_file($file) ? (string) filemtime($file) : (string) time();
    if (defined('CEDIM_ASSET_BUILD')) {
        $v .= '-' . CEDIM_ASSET_BUILD;
    }
    return cedim_asset($path) . '?v=' . rawurlencode($v);
}

/** Foglio di stile unico: assets/css/main.css (+ variables.css via @import). */
function cedim_main_stylesheet_href(): string
{
    return cedim_asset_versioned('css/main.css');
}

/** Estensione URL pubblici: "php" (Aruba affidabile) o "html" (con mod_rewrite). */
function cedim_public_link_ext(): string
{
    $ext = defined('CEDIM_PUBLIC_LINK_EXT') ? (string) CEDIM_PUBLIC_LINK_EXT : 'php';
    return $ext === 'html' ? 'html' : 'php';
}

/**
 * Link pubblici (menu, form, PHP).
 * Con CEDIM_PUBLIC_LINK_EXT=php i link funzionano anche senza .htaccess su Aruba.
 */
function cedim_sef_url(string $internalPhpPath): string
{
    $raw = str_replace('\\', '/', $internalPhpPath);
    $query = '';
    if (str_contains($raw, '?')) {
        $parts = explode('?', $raw, 2);
        $raw = $parts[0];
        $query = '?' . $parts[1];
    }
    $p = ltrim($raw, '/');
    $ext = cedim_public_link_ext();
    $aliasesHtml = [
        'contatti-legacy/contatti.php' => 'contattaci.html',
    ];
    $aliasesPhp = [
        'contatti-legacy/contatti.php' => 'contatti-legacy/contatti.php',
    ];
    $aliases = $ext === 'html' ? $aliasesHtml : $aliasesPhp;

    if (isset($aliases[$p])) {
        return cedim_url($aliases[$p]) . $query;
    }
    if ($p === '' || $p === 'index.php') {
        $u = cedim_url('/');
        if ($query !== '' && $query !== '?') {
            $sep = str_contains($u, '?') ? '&' : '?';
            $u .= $sep . ltrim($query, '?');
        }
        return $u;
    }
    if (str_ends_with($p, '.php')) {
        $public = $ext === 'html' ? substr($p, 0, -4) . '.html' : $p;
        return cedim_url($public) . $query;
    }
    return cedim_url($p) . $query;
}

/** URL pubblico articolo News. */
function cedim_sef_news_article_url(string $slug): string
{
    $slug = preg_replace('/[^a-z0-9\-]/i', '', $slug);
    if (cedim_public_link_ext() === 'html') {
        return cedim_url('associazione/news/' . $slug . '.html');
    }
    return cedim_url('associazione/news-articolo.php?slug=' . rawurlencode($slug));
}

/** URL pubblico articolo Blog. */
function cedim_sef_blog_article_url(string $slug): string
{
    $slug = preg_replace('/[^a-z0-9\-]/i', '', $slug);
    if (cedim_public_link_ext() === 'html') {
        return cedim_url('associazione/blog/' . $slug . '.html');
    }
    return cedim_url('associazione/blog-articolo.php?slug=' . rawurlencode($slug));
}

/**
 * URL assoluto per <link rel="canonical"> (origine + path con CEDIM_BASE).
 * $path es. "associazione/news/48-....html"
 */
function cedim_absolute_canonical(string $path): ?string
{
    if (!defined('CEDIM_PUBLIC_ORIGIN') || CEDIM_PUBLIC_ORIGIN === '') {
        return null;
    }
    $path = '/' . ltrim(str_replace('\\', '/', $path), '/');
    return rtrim((string) CEDIM_PUBLIC_ORIGIN, '/') . cedim_url($path);
}

/** Logo intestazione (sigillo CEDIM), non il demo JA “Law Firm”. */
function cedim_header_logo_src(): string
{
    return cedim_asset('images/logo-CEDIM-solo-simbolo-200px.png');
}

/**
 * URL canonical della pagina corrente (stesso path .html del sito Joomla).
 */
function cedim_canonical_href(): ?string
{
    if (!defined('CEDIM_PUBLIC_ORIGIN') || CEDIM_PUBLIC_ORIGIN === '') {
        return null;
    }
    $origin = rtrim((string) CEDIM_PUBLIC_ORIGIN, '/');
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $script = '/' . ltrim(str_replace('\\', '/', $script), '/');
    if ($script === '/index.php') {
        return $origin . '/';
    }
    if (preg_match('#/contatti-legacy/contatti\.php$#', $script)) {
        return $origin . '/contattaci.html';
    }
    if (str_ends_with($script, '.php')) {
        return $origin . substr($script, 0, -4) . '.html';
    }
    return $origin . $script;
}

/**
 * Rende assoluti rispetto al dominio i link interni (href/src/action) nei frammenti HTML
 * caricati da file statici, così funzionano anche in sottocartella (es. /Cedim/ su MAMP).
 */
function cedim_rewrite_static_urls(string $html): string
{
    if (cedim_public_link_ext() === 'php') {
        $html = preg_replace_callback(
            '#\b(href|action)=(["\'])(/associazione/(news|blog)/([a-z0-9\-]+))\.html\2#i',
            static function (array $m): string {
                $type = $m[4] === 'news' ? 'news' : 'blog';
                $slug = $m[5];
                $target = cedim_url('associazione/' . $type . '-articolo.php?slug=' . rawurlencode($slug));
                return $m[1] . '=' . $m[2] . $target . $m[2];
            },
            $html
        ) ?? $html;

        $html = preg_replace_callback(
            '#\b(href|action)=(["\'])(/contattaci)\.html\2#i',
            static fn(array $m): string => $m[1] . '=' . $m[2] . cedim_url('contatti-legacy/contatti.php') . $m[2],
            $html
        ) ?? $html;

        $html = preg_replace(
            '#\b(href|action)=(["\'])(/[^"\']+?)\.html\2#i',
            '$1=$2$3.php$2',
            $html
        ) ?? $html;
    }

    if (!defined('CEDIM_BASE') || CEDIM_BASE === '' || CEDIM_BASE === '/') {
        return $html;
    }
    $prefix = rtrim(str_replace('\\', '/', (string) CEDIM_BASE), '/');
    return preg_replace_callback(
        '/\b(href|src|action)\s*=\s*([\'"])(\/?[^\'"]*)\2/i',
        static function (array $m) use ($prefix): string {
            $url = $m[3];
            if ($url === '' || $url === '#' || str_starts_with($url, '//') || preg_match('#^(https?:|mailto:|tel:)#i', $url)) {
                return $m[0];
            }
            if (str_starts_with($url, $prefix . '/') || $url === $prefix) {
                return $m[0];
            }
            return $m[1] . '=' . $m[2] . $prefix . $url . $m[2];
        },
        $html
    ) ?? $html;
}

function cedim_load_partial(string $relativePath): string
{
    $full = CEDIM_ROOT . '/' . ltrim($relativePath, '/');
    $html = file_get_contents($full);
    return cedim_rewrite_static_urls($html);
}

function cedim_nav_active(string $key, ?string $current): string
{
    return $key === $current ? 'active' : '';
}

function cedim_phone_tel_attr(): string
{
    $p = (string) CEDIM_PHONE_TEL;
    if (str_starts_with($p, 'tel:')) {
        return $p;
    }
    if (str_starts_with($p, '+')) {
        return 'tel:' . $p;
    }
    return 'tel:+' . ltrim($p, '+');
}

function cedim_phone_display(): string
{
    return (string) CEDIM_PHONE_DISPLAY;
}

function cedim_email_address(): string
{
    return defined('CEDIM_EMAIL') ? (string) CEDIM_EMAIL : 'info@associazionecedim.it';
}

function cedim_email_mailto_href(): string
{
    return 'mailto:' . cedim_email_address();
}

/** Messaggio esito invio form contatti home (?contact=ok|error). */
function cedim_contact_form_notice(): string
{
    $status = isset($_GET['contact']) ? (string) $_GET['contact'] : '';
    if ($status === 'ok') {
        return '<p class="cedim-form-notice cedim-form-notice--ok" role="status">'
            . 'Grazie! Il tuo messaggio è stato inviato. Ti risponderemo al più presto all’indirizzo indicato.'
            . '</p>';
    }
    if ($status === 'error') {
        return '<p class="cedim-form-notice cedim-form-notice--error" role="alert">'
            . 'Non è stato possibile inviare il messaggio. Controlla i campi obbligatori, '
            . 'accetta la privacy policy e riprova. In alternativa scrivi a '
            . '<a href="' . htmlspecialchars(cedim_email_mailto_href(), ENT_QUOTES, 'UTF-8') . '">'
            . htmlspecialchars(cedim_email_address(), ENT_QUOTES, 'UTF-8') . '</a>.'
            . '</p>';
    }
    return '';
}

/** URL wa.me oppure null se non configurato. */
function cedim_whatsapp_url(): ?string
{
    $digits = preg_replace('/\D/', '', (string) CEDIM_WHATSAPP_WA_ME);
    return $digits !== '' ? 'https://wa.me/' . $digits : null;
}

/**
 * Logo immagine del numero (PNG blu). Varianti: compact (topbar/footer), article (articoli), hero (CTA home), inline (modulo).
 *
 * @param bool $wrap se false, solo il link (es. dentro <li>)
 */
function cedim_phone_logo_anchor(string $variant = 'article', bool $wrap = true): string
{
    $allowed = ['compact', 'article', 'hero', 'inline'];
    if (!in_array($variant, $allowed, true)) {
        $variant = 'article';
    }
    $href = htmlspecialchars(cedim_phone_tel_attr(), ENT_QUOTES, 'UTF-8');
    $disp = htmlspecialchars(cedim_phone_display(), ENT_QUOTES, 'UTF-8');
    $aria = 'Chiama CEDIM al numero ' . $disp;
    $alt = 'Telefono CEDIM ' . $disp;
    $src = htmlspecialchars(cedim_asset('images/numero-cedim-blu-logo.png'), ENT_QUOTES, 'UTF-8');
    $inner = '<a href="' . $href . '" class="cedim-numero-logo-link cedim-numero-logo-link--' . $variant . '" aria-label="' . htmlspecialchars($aria, ENT_QUOTES, 'UTF-8') . '"><img src="' . $src . '" class="cedim-numero-logo-img cedim-numero-logo-img--' . $variant . '" alt="' . htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') . '" width="1024" height="469" loading="lazy" decoding="async" /></a>';
    if ($wrap) {
        return '<span class="cedim-numero-logo-wrap cedim-numero-logo-wrap--' . $variant . '">' . $inner . '</span>';
    }
    return $inner;
}

/**
 * Icone social nel footer (sotto email). Omette le reti senza URL in site-config.
 */
function cedim_footer_social_list(): string
{
    $networks = [
        [
            'url' => defined('CEDIM_SOCIAL_FACEBOOK') ? (string) CEDIM_SOCIAL_FACEBOOK : '',
            'label' => 'Facebook',
            'icon' => 'fab fa-facebook-f',
            'class' => 'facebook',
        ],
        [
            'url' => defined('CEDIM_SOCIAL_TWITTER') ? (string) CEDIM_SOCIAL_TWITTER : '',
            'label' => 'Twitter',
            'icon' => 'fab fa-twitter',
            'class' => 'twitter',
        ],
        [
            'url' => defined('CEDIM_SOCIAL_INSTAGRAM') ? (string) CEDIM_SOCIAL_INSTAGRAM : '',
            'label' => 'Instagram',
            'icon' => 'fab fa-instagram',
            'class' => 'instagram',
        ],
    ];

    $items = '';
    foreach ($networks as $net) {
        $url = trim($net['url']);
        if ($url === '') {
            continue;
        }
        $items .= '<li><a class="' . htmlspecialchars($net['class'], ENT_QUOTES, 'UTF-8') . '" href="'
            . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" title="'
            . htmlspecialchars($net['label'], ENT_QUOTES, 'UTF-8') . '" aria-label="'
            . htmlspecialchars($net['label'], ENT_QUOTES, 'UTF-8')
            . '" rel="noopener noreferrer" target="_blank"><i class="'
            . htmlspecialchars($net['icon'], ENT_QUOTES, 'UTF-8') . '" aria-hidden="true"></i></a></li>';
    }

    if ($items === '') {
        return '';
    }

    return '<ul class="social-list cedim-footer-social" aria-label="Social CEDIM">' . $items . '</ul>';
}

/**
 * Logo partner A.SO.R — Avvocati Solidali Riuniti (footer o sidebar).
 */
function cedim_asor_partner_block(string $context = 'footer'): string
{
    $image = defined('CEDIM_ASOR_IMAGE') ? (string) CEDIM_ASOR_IMAGE : 'images/asor-logo-200.png';
    $src = htmlspecialchars(cedim_asset($image), ENT_QUOTES, 'UTF-8');
    $title = 'Avvocati Solidali Riuniti — A.SO.R';
    $url = defined('CEDIM_ASOR_URL') ? trim((string) CEDIM_ASOR_URL) : '';

    $inner = '<img class="cedim-asor-partner__logo" src="' . $src . '" alt="" width="120" height="120" loading="lazy" decoding="async" />'
        . '<span class="cedim-asor-partner__name">'
        . '<span class="cedim-asor-partner__line">Avvocati Solidali</span>'
        . '<span class="cedim-asor-partner__line">Riuniti</span>'
        . '</span>';

    if ($url !== '') {
        $inner = '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8')
            . '" class="cedim-asor-partner__link" rel="noopener noreferrer" target="_blank" title="'
            . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '">' . $inner . '</a>';
    }

    if ($context === 'sidebar') {
        return '<div class="cedim-asor-partner cedim-asor-partner--sidebar">' . $inner . '</div>';
    }

    return '<ul class="cedim-asor-partner cedim-asor-partner--footer"><li>' . $inner . '</li></ul>';
}

/**
 * Indice articoli news/blog da partial HTML (titolo, immagine intro, URL).
 *
 * @return array<string, array{type: string, slug: string, id: int, title: string, image: string, url: string}>
 */
function cedim_articles_catalog(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $cache = [];
    $dir = CEDIM_ROOT . '/content/partials';
    foreach (['news', 'blog'] as $type) {
        $files = glob($dir . '/' . $type . '-*.html') ?: [];
        foreach ($files as $path) {
            $base = basename($path, '.html');
            if (!preg_match('/^' . $type . '-(\d+)-(.+)$/', $base, $m)) {
                continue;
            }
            $id = (int) $m[1];
            $slug = $m[1] . '-' . $m[2];
            $html = @file_get_contents($path);
            if ($html === false) {
                continue;
            }
            $title = $slug;
            if (preg_match('/<h1[^>]*>.*?<a[^>]*title="([^"]*)"/si', $html, $tm)) {
                $title = html_entity_decode(trim($tm[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            } elseif (preg_match('/<h1[^>]*>.*?<a[^>]*>\s*([^<]+)/si', $html, $tm)) {
                $title = html_entity_decode(trim($tm[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            } elseif (preg_match('/<h2[^>]*>.*?<a[^>]*title="([^"]*)"/si', $html, $tm)) {
                $title = html_entity_decode(trim($tm[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
            $image = '';
            if (preg_match('/<img[^>]+src="([^"]+)"/i', $html, $im)) {
                $image = $im[1];
            }
            $url = $type === 'news'
                ? cedim_sef_news_article_url($slug)
                : cedim_sef_blog_article_url($slug);
            $key = $type . ':' . $slug;
            $cache[$key] = [
                'type' => $type,
                'slug' => $slug,
                'id' => $id,
                'title' => $title,
                'image' => $image,
                'url' => $url,
            ];
        }
    }

    return $cache;
}

/** @return list<string> Chiavi catalogo (news:slug) per «Più letti» — ordine Joomla. */
function cedim_sidebar_most_read_keys(): array
{
    return [
        'news:43-rieti-donna-mori-dopo-diagnosi-errata-asl-condannata-a-risarcire-i-familiari',
        'news:46-operata-errore-dei-medici-forbici-nell-addome-per-9-anni',
        'news:45-lo-stato-condannato-per-i-ritardi-dei-risarcimenti',
        'news:47-malata-di-epatite-dopo-la-trasfusione',
        'news:48-muore-in-ospedale-maxi-risarcimento-da-1-milione-di-euro-alla-famiglia',
    ];
}

/** @return list<array{type: string, slug: string, id: int, title: string, image: string, url: string}> */
function cedim_sidebar_most_read_items(): array
{
    $catalog = cedim_articles_catalog();
    $items = [];
    foreach (cedim_sidebar_most_read_keys() as $key) {
        if (isset($catalog[$key])) {
            $items[] = $catalog[$key];
        }
    }
    return $items;
}

/** @return list<array{type: string, slug: string, id: int, title: string, image: string, url: string}> */
function cedim_sidebar_latest_items(int $limit = 5): array
{
    $all = array_values(cedim_articles_catalog());
    usort($all, static fn(array $a, array $b): int => $b['id'] <=> $a['id']);
    return array_slice($all, 0, max(1, $limit));
}

/**
 * Lista sidebar stile Joomla (mod_articles_popular / mod_articles_latest).
 *
 * @param list<array{type: string, slug: string, id: int, title: string, image: string, url: string}> $items
 */
function cedim_render_sidebar_article_list(array $items, string $listClass): string
{
    if ($items === []) {
        return '';
    }
    $out = '<ul class="' . htmlspecialchars($listClass, ENT_QUOTES, 'UTF-8') . '">';
    foreach ($items as $item) {
        $href = htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8');
        $title = htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8');
        $img = trim($item['image']);
        $imgTag = '';
        if ($img !== '') {
            $src = htmlspecialchars($img, ENT_QUOTES, 'UTF-8');
            $imgTag = '<img src="' . $src . '" alt="" width="120" height="80" loading="lazy" decoding="async" />';
        }
        $out .= '<li class="clearfix">' . $imgTag
            . '<a href="' . $href . '" itemprop="url"><span itemprop="name">' . $title . '</span></a></li>';
    }
    $out .= '</ul>';
    return $out;
}

/** Modulo sidebar «Più letti» + «Ultimi articoli». */
function cedim_render_sidebar_article_modules(): string
{
    $most = cedim_sidebar_most_read_items();
    $latest = cedim_sidebar_latest_items(5);
    if ($most === [] && $latest === []) {
        return '';
    }

    $html = '<div class="t3-sidebar cedim-sidebar-articles">';
    if ($most !== []) {
        $html .= '<div class="t3-module module">';
        $html .= '<div class="module-inner">';
        $html .= '<h3 class="module-title">Più letti</h3>';
        $html .= '<div class="module-ct">' . cedim_render_sidebar_article_list($most, 'mostread') . '</div>';
        $html .= '</div></div>';
    }
    if ($latest !== []) {
        $html .= '<div class="t3-module module">';
        $html .= '<div class="module-inner">';
        $html .= '<h3 class="module-title">Ultimi articoli</h3>';
        $html .= '<div class="module-ct">' . cedim_render_sidebar_article_list($latest, 'latestnews') . '</div>';
        $html .= '</div></div>';
    }
    $html .= '</div>';
    return $html;
}
