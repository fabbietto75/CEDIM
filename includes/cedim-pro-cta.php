<?php
declare(strict_types=1);
/**
 * CEDIM – contatti rapidi e menu fisso (novembre 2026, stesso stile del sito ASOR)
 * - Telefono e tablet: barra fissa in basso Chiama / WhatsApp / Scrivici
 * - Computer: barra menu fissa quando si scorre, con pulsante Chiama
 * - Ogni clic su telefono / WhatsApp / modulo viene inviato a Google Analytics (evento cta_click)
 * Il numero WhatsApp si imposta in includes/site-config.php (CEDIM_WHATSAPP_WA_ME).
 */
$__pTel = htmlspecialchars(cedim_phone_tel_attr(), ENT_QUOTES, 'UTF-8');
$__pDisp = htmlspecialchars(cedim_phone_display(), ENT_QUOTES, 'UTF-8');
$__pWa = cedim_whatsapp_url();
$__pWaHref = $__pWa !== null ? htmlspecialchars($__pWa, ENT_QUOTES, 'UTF-8') : '';
$__pIsHome = (($activeNav ?? '') === 'home');
$__pForm = $__pIsHome ? '#ja-form' : htmlspecialchars(cedim_sef_url('contatti-legacy/contatti.php'), ENT_QUOTES, 'UTF-8');
$__pLogo = htmlspecialchars(cedim_asset('images/logo-CEDIM-solo-simbolo-200px.png'), ENT_QUOTES, 'UTF-8');
?>
  <nav class="cedim-pro-actionbar" aria-label="Contatti rapidi">
    <a class="cedim-pro-actionbar__btn cedim-pro-actionbar__btn--call" href="<?php echo $__pTel; ?>" data-cedim-cta="call_bar"><i class="fas fa-phone" aria-hidden="true"></i><span>Chiama</span></a>
<?php if ($__pWaHref !== ''): ?>
    <a class="cedim-pro-actionbar__btn cedim-pro-actionbar__btn--wa" href="<?php echo $__pWaHref; ?>" target="_blank" rel="noopener" data-cedim-cta="whatsapp_bar"><i class="fab fa-whatsapp" aria-hidden="true"></i><span>WhatsApp</span></a>
<?php endif; ?>
    <a class="cedim-pro-actionbar__btn cedim-pro-actionbar__btn--form" href="<?php echo $__pForm; ?>" data-cedim-cta="form_bar"><i class="far fa-envelope" aria-hidden="true"></i><span>Scrivici</span></a>
  </nav>
  <div class="cedim-pro-sticky" aria-hidden="true" data-logo="<?php echo $__pLogo; ?>" data-tel="<?php echo $__pTel; ?>" data-disp="<?php echo $__pDisp; ?>" data-home="<?php echo htmlspecialchars(cedim_sef_url('index.php'), ENT_QUOTES, 'UTF-8'); ?>"></div>
  <script>
  (function () {
    // 1) Misura i clic su telefono, WhatsApp e modulo (GA4: evento "cta_click")
    document.addEventListener('click', function (e) {
      var a = e.target.closest ? e.target.closest('a[href^="tel:"], a[href*="wa.me/"], [data-cedim-cta]') : null;
      if (!a || typeof window.gtag !== 'function') return;
      var k = a.getAttribute('data-cedim-cta') || (a.href.indexOf('tel:') === 0 ? 'call_link' : (a.href.indexOf('wa.me') > -1 ? 'whatsapp_link' : 'link'));
      window.gtag('event', 'cta_click', { cta_type: k, page_path: location.pathname });
    }, true);

    // 2) Menu: evidenzia la voce della pagina aperta (anche dentro i sottomenu)
    (function () {
      var path = location.pathname.replace(/index\.(php|html)$/, '').replace(/\.(php|html)$/, '');
      if (path === '/' || path === '') return;
      var items = document.querySelectorAll('#t3-mainnav .nav-level0 > li'), best = null, bestLen = 0;
      items.forEach(function (li) {
        li.querySelectorAll('a[href]').forEach(function (a) {
          var h = (a.getAttribute('href') || '').replace(/index\.(php|html)$/, '').replace(/\.(php|html)$/, '').replace(/[?#].*$/, '');
          if (h.charAt(0) !== '/' || h === '/') return;
          if ((path === h || path.indexOf(h + '/') === 0) && h.length > bestLen) { best = li; bestLen = h.length; }
        });
      });
      if (!best) return;
      items.forEach(function (li) { li.classList.remove('active'); });
      best.classList.add('active');
    })();

    // 3) Barra menu fissa su computer (da 1100 px) quando si scorre la pagina
    var bar = document.querySelector('.cedim-pro-sticky');
    var src = document.querySelector('#t3-mainnav .nav-level0');
    if (!bar || !src || !window.matchMedia) return;
    var mq = window.matchMedia('(min-width: 1100px)');
    var inner = document.createElement('div');
    inner.className = 'cedim-pro-sticky__inner';
    inner.innerHTML = '<a class="cedim-pro-sticky__brand" href="' + bar.getAttribute('data-home') + '" tabindex="-1"><img src="' + bar.getAttribute('data-logo') + '" alt="" width="40" height="40"><span>CEDIM<small>Diritti del Malato</small></span></a>' +
      '<nav class="cedim-pro-sticky__nav"></nav>' +
      '<a class="cedim-pro-sticky__call cedim-pro-btn cedim-pro-btn--gold" href="' + bar.getAttribute('data-tel') + '" data-cedim-cta="call_sticky" tabindex="-1" aria-label="Chiama ' + bar.getAttribute('data-disp') + '"><i class="fas fa-phone" aria-hidden="true"></i><span class="cedim-pro-sticky__num">' + bar.getAttribute('data-disp') + '</span></a>';
    var clone = src.cloneNode(true);
    clone.querySelectorAll('a').forEach(function (a) { a.setAttribute('tabindex', '-1'); });
    inner.querySelector('nav').appendChild(clone);
    bar.appendChild(inner);
    var shown = false, ticking = false;
    function update() {
      ticking = false;
      var y = Math.max(window.pageYOffset || 0, document.documentElement.scrollTop || 0, document.body.scrollTop || 0);
      var show = mq.matches && y > 420;
      if (show === shown) return;
      shown = show;
      bar.classList.toggle('is-visible', show);
      bar.setAttribute('aria-hidden', show ? 'false' : 'true');
      bar.querySelectorAll('a').forEach(function (x) { show ? x.removeAttribute('tabindex') : x.setAttribute('tabindex', '-1'); });
    }
    document.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true, capture: true });
    window.addEventListener('resize', update);
    update();
  })();
  </script>
