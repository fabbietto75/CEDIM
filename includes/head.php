<?php
declare(strict_types=1);
$desc = $metaDescription ?? 'Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altri danni di malpratica medica.';
$ogTitle = $cedimOgTitle ?? ($pageTitle ?? 'CEDIM');
$ogDesc = $cedimOgDescription ?? $desc;
$ogType = $cedimOgType ?? 'website';
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="<?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?>" />
  <title><?php echo htmlspecialchars($pageTitle ?? 'CEDIM', ENT_QUOTES, 'UTF-8'); ?></title>
  <?php
  $__canon = (isset($cedimCanonicalHref) && is_string($cedimCanonicalHref) && $cedimCanonicalHref !== '')
      ? $cedimCanonicalHref
      : cedim_canonical_href();
  if ($__canon !== null) {
      echo '<link rel="canonical" href="' . htmlspecialchars($__canon, ENT_QUOTES, 'UTF-8') . '" />' . "\n  ";
  }
  $ogUrl = $cedimOgUrl ?? $__canon;
  $ogImage = $cedimOgImage ?? null;
  ?>
  <meta property="og:locale" content="it_IT" />
  <meta property="og:site_name" content="CEDIM" />
  <meta property="og:type" content="<?php echo htmlspecialchars((string) $ogType, ENT_QUOTES, 'UTF-8'); ?>" />
  <meta property="og:title" content="<?php echo htmlspecialchars((string) $ogTitle, ENT_QUOTES, 'UTF-8'); ?>" />
  <meta property="og:description" content="<?php echo htmlspecialchars((string) $ogDesc, ENT_QUOTES, 'UTF-8'); ?>" />
  <?php if (is_string($ogUrl) && $ogUrl !== ''): ?>
  <meta property="og:url" content="<?php echo htmlspecialchars($ogUrl, ENT_QUOTES, 'UTF-8'); ?>" />
  <?php endif; ?>
  <?php if (is_string($ogImage) && $ogImage !== ''): ?>
  <meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>" />
  <?php endif; ?>
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?php echo htmlspecialchars((string) $ogTitle, ENT_QUOTES, 'UTF-8'); ?>" />
  <meta name="twitter:description" content="<?php echo htmlspecialchars((string) $ogDesc, ENT_QUOTES, 'UTF-8'); ?>" />
  <?php if (is_string($ogImage) && $ogImage !== ''): ?>
  <meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>" />
  <?php endif; ?>
  <?php if (isset($cedimStructuredDataJsonLd) && is_string($cedimStructuredDataJsonLd) && $cedimStructuredDataJsonLd !== ''): ?>
  <script type="application/ld+json"><?php echo $cedimStructuredDataJsonLd; ?></script>
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous" />
  <link rel="stylesheet" href="<?php echo htmlspecialchars(cedim_main_stylesheet_href(), ENT_QUOTES, 'UTF-8'); ?>" />
  <link rel="stylesheet" href="<?php echo htmlspecialchars(cedim_asset_versioned('css/cedim-pro-2026.css'), ENT_QUOTES, 'UTF-8'); ?>" />
  <link rel="stylesheet" href="<?php echo htmlspecialchars(cedim_asset_versioned('css/cedim-home-2026-12.css'), ENT_QUOTES, 'UTF-8'); ?>" />
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-ND1FVKVV96"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    /* GDPR: modalità di consenso di Google. Nessun cookie di Google finché il visitatore non clicca "Accetta". */
    (function () {
      var ok = false;
      try {
        var raw = window.localStorage.getItem('cedim_cookie_choice_v1');
        var c = raw ? JSON.parse(raw) : null;
        ok = !!(c && c.choice === 'accepted' && typeof c.ts === 'number' && Date.now() - c.ts < 182 * 24 * 3600 * 1000);
      } catch (e) {}
      var v = ok ? 'granted' : 'denied';
      gtag('consent', 'default', { ad_storage: v, analytics_storage: v, ad_user_data: v, ad_personalization: 'denied', functionality_storage: 'granted', security_storage: 'granted', wait_for_update: 500 });
      gtag('set', 'ads_data_redaction', true);
    })();
    gtag('js', new Date());
    gtag('config', 'G-ND1FVKVV96');
  </script>
<?php if (defined('CEDIM_ASSET_BUILD')): ?>
  <!-- CEDIM build <?php echo htmlspecialchars((string) CEDIM_ASSET_BUILD, ENT_QUOTES, 'UTF-8'); ?> -->
<?php endif; ?>
</head>
<body class="<?php echo htmlspecialchars(($activeNav ?? '') === 'home' ? 'cedim-page-home itemid-101' : 'cedim-page-inner', ENT_QUOTES, 'UTF-8'); ?>">
