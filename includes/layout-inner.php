<?php
declare(strict_types=1);
/** @var string $content HTML principale */
/** @var string $pageTitle */
/** @var string|null $activeNav */
/** @var string|null $metaDescription */

require __DIR__ . '/head.php';
require __DIR__ . '/header.php';
?>
<main class="page-main">
  <div class="container page-inner-wrap">
    <div class="row">
      <div class="col-md-9 page-inner-main">
        <?php
        $__s = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
        if (strpos($__s, '/servizi/') !== false || strpos($__s, '-articolo.php') !== false || strpos($__s, 'domande-frequenti') !== false):
        ?>
        <div class="cedim-pro-cta-box">
          <div class="cedim-pro-cta-box__text">
            <strong>Parla subito con CEDIM</strong>
            <span>Lun&ndash;Ven 09:00&ndash;20:30 &middot; Sab 09:00&ndash;13:00 &middot; Via Romeo Romei 27, Roma</span>
          </div>
          <div class="cedim-pro-cta-box__actions">
            <a class="cedim-pro-btn cedim-pro-btn--gold" href="<?php echo htmlspecialchars(cedim_phone_tel_attr(), ENT_QUOTES, 'UTF-8'); ?>" data-cedim-cta="call_inner_top"><i class="fas fa-phone" aria-hidden="true"></i> Chiama <?php echo htmlspecialchars(cedim_phone_display(), ENT_QUOTES, 'UTF-8'); ?></a>
            <a class="cedim-pro-btn cedim-pro-btn--outline" href="<?php echo htmlspecialchars(cedim_sef_url('contatti-legacy/contatti.php'), ENT_QUOTES, 'UTF-8'); ?>" data-cedim-cta="form_inner_top">Raccontaci il tuo caso</a>
          </div>
        </div>
        <?php endif; ?>
        <div class="cedim-article blog">
          <?php echo $content; ?>
        </div>
      </div>
      <aside class="col-md-3 page-inner-sidebar">
        <?php require __DIR__ . '/sidebar-chiamaci.php'; ?>
        <?php require __DIR__ . '/sidebar-articles.php'; ?>
      </aside>
    </div>
  </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
