<?php
declare(strict_types=1);
$cedimTelHrefF = htmlspecialchars(cedim_phone_tel_attr(), ENT_QUOTES, 'UTF-8');
$cedimTelLabelF = htmlspecialchars(cedim_phone_display(), ENT_QUOTES, 'UTF-8');
$cedimWaF = cedim_whatsapp_url();
$cedimWaHrefF = $cedimWaF !== null ? htmlspecialchars($cedimWaF, ENT_QUOTES, 'UTF-8') : '';
?>
  <div id="back-to-top" class="hidden">
    <button type="button" aria-label="Torna su" title="Torna su"><span class="fas fa-arrow-up" aria-hidden="true"></span></button>
  </div>

  <footer id="t3-footer" class="wrap t3-footer">
    <div class="container">
      <div class="t3-footnav row">
        <div>
          <p><i class="far fa-clock" aria-hidden="true"></i> Da Lun a Ven: 09:00 - 20:30 / Sab: 09:00 - 13:00</p>
          <ul class="topbar-list">
            <li><?php echo cedim_phone_logo_anchor('compact', false); ?></li>
            <li>
              <i class="far fa-envelope" aria-hidden="true"></i>
              <a href="<?php echo htmlspecialchars(cedim_email_mailto_href(), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(cedim_email_address(), ENT_QUOTES, 'UTF-8'); ?></a>
            </li>
          </ul>
          <?php echo cedim_footer_social_list(); ?>
        </div>
        <div>
          <h3>Servizi</h3>
          <ul class="cedim-pro-footer-links">
            <li><a href="<?php echo htmlspecialchars(cedim_sef_url('servizi/malpratica-medica.php'), ENT_QUOTES, 'UTF-8'); ?>">Malpratica medica</a></li>
            <li><a href="<?php echo htmlspecialchars(cedim_sef_url('servizi/errata-diagnosi.php'), ENT_QUOTES, 'UTF-8'); ?>">Errata diagnosi</a></li>
            <li><a href="<?php echo htmlspecialchars(cedim_sef_url('servizi/risarcimento-da-trasfusione-sangue-infetto.php'), ENT_QUOTES, 'UTF-8'); ?>">Trasfusioni di sangue infetto</a></li>
            <li><a href="<?php echo htmlspecialchars(cedim_sef_url('domande-frequenti-f-a-q.php'), ENT_QUOTES, 'UTF-8'); ?>">Domande frequenti</a></li>
            <li><a href="<?php echo htmlspecialchars(cedim_sef_url('contatti-legacy/contatti.php'), ENT_QUOTES, 'UTF-8'); ?>">Contatti</a></li>
          </ul>
        </div>
        <div>
          <?php echo cedim_asor_partner_block('footer'); ?>
        </div>
      </div>
    </div>
    <section class="t3-copyright text-center">
      <div class="container">
        <h2>CEDIM</h2>
        <p>©2010–<?php echo date('Y'); ?> Associazione CEDIM. Tutti i diritti riservati.<br />C.F. e P.IVA 90048000666</p>
        <p>Via Romeo Romei, 27, 00136 Roma RM - ITALY</p>
        <p>Telefono: <a href="<?php echo $cedimTelHrefF; ?>"><?php echo $cedimTelLabelF; ?></a></p>
        <p class="cedim-footer-linkedin-line">
          <a class="cedim-footer-linkedin" href="https://www.linkedin.com/in/domenico-martinelli-98b375bb/" target="_blank" rel="noopener" title="Avv. Domenico Martinelli su LinkedIn" aria-label="Profilo LinkedIn dell&#39;Avv. Domenico Martinelli (si apre in una nuova finestra)" data-cedim-cta="linkedin_footer">
            <svg class="cedim-footer-linkedin__ico" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>
            <span>Avv. Domenico Martinelli su LinkedIn</span>
          </a>
        </p>
        <p class="fine-print">
          Immagini e video sono reperiti sul Web e appartengono ai rispettivi proprietari. Non sempre è stato possibile risalire alle fonti. Per ogni violazione di crediti o copyright CEDIM è disponibile rimuovere i contenuti. Potete usare il modulo contatti.
        </p>
      </div>
    </section>
  </footer>

  <div id="redim-cookiehint-bottom">
    <div id="redim-cookiehint">
      <div class="cookiecontent"><strong>Privacy e cookie.</strong> Usiamo cookie tecnici, necessari al sito, e, solo se accetti, cookie statistici di Google Analytics. Puoi cambiare idea in qualsiasi momento.</div>
      <div class="cookiebuttons">
        <a id="cookiehintsubmit" class="btn" href="#" role="button">Accetta</a>
        <a id="cookiehintsubmitno" class="btn" href="#" role="button">Rifiuta</a>
        <div id="cookiehintinfo">
          <a href="<?php echo htmlspecialchars(cedim_sef_url('contattaci/privacy-cookies.php'), ENT_QUOTES, 'UTF-8'); ?>">Informativa privacy e cookie</a>
        </div>
      </div>
    </div>
  </div>

  <div class="cedim-float-ctas" aria-label="Contatto rapido">
    <a href="<?php echo $cedimTelHrefF; ?>" class="cedim-call-fixed" aria-label="Chiama CEDIM" title="Chiama ora"><i class="fas fa-phone" aria-hidden="true"></i></a>
    <?php if ($cedimWaHrefF !== ''): ?>
    <a href="<?php echo $cedimWaHrefF; ?>" class="cedim-wa-fixed" rel="noopener noreferrer" target="_blank" aria-label="Scrivici su WhatsApp" title="WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
    <?php endif; ?>
  </div>

  <?php require __DIR__ . '/cedim-pro-cta.php'; ?>
  <script>window.CEDIM_BASE = "<?php echo htmlspecialchars(defined('CEDIM_BASE') ? (string) CEDIM_BASE : '', ENT_QUOTES, 'UTF-8'); ?>";</script>
  <script src="<?php echo htmlspecialchars(cedim_asset_versioned('js/main.js'), ENT_QUOTES, 'UTF-8'); ?>"></script>
  <script src="<?php echo htmlspecialchars(cedim_asset_versioned('js/cedim-animations.js'), ENT_QUOTES, 'UTF-8'); ?>"></script>
<script src="<?php echo htmlspecialchars(cedim_asset_versioned('js/cedim-assistente.js'), ENT_QUOTES, 'UTF-8'); ?>" data-wa="<?php echo htmlspecialchars(defined('CEDIM_WHATSAPP_WA_ME') ? (string) CEDIM_WHATSAPP_WA_ME : '', ENT_QUOTES, 'UTF-8'); ?>" defer></script>
<script src="<?php echo htmlspecialchars(cedim_asset_versioned('js/cedim-misura.js'), ENT_QUOTES, 'UTF-8'); ?>" defer></script>
</body>
</html>
