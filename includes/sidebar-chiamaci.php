<?php
declare(strict_types=1);
$__cedimContattiUrl = htmlspecialchars(cedim_sef_url('contatti-legacy/contatti.php'), ENT_QUOTES, 'UTF-8');
?>
<div class="chiamsub">
  <h3 class="text-center">Chiamaci subito: <strong>ti seguiremo in ogni fase</strong></h3>
  <p class="text-center chiamsub__lead">Clicca qui sotto per contattarci:</p>
  <p class="text-center chiamsub__cta">
    <a class="btn btn-success btn-chiam btn-spazio-sopra" href="<?php echo $__cedimContattiUrl; ?>">CONTATTACI SENZA IMPEGNO</a>
  </p>
  <p class="text-center chiamsub__phone-label">Oppure chiamaci al:</p>
  <div class="chiamsub__phone">
    <?php echo cedim_phone_logo_anchor('article', true); ?>
  </div>
  <?php echo cedim_asor_partner_block('sidebar'); ?>
</div>
