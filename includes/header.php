<?php
declare(strict_types=1);
$nav = $activeNav ?? '';
?>
  <div class="ja-topbar clearfix">
    <div class="container">
      <div class="topbar-left">
        <div class="customtopbar-min913px">
          <p><i class="far fa-clock" aria-hidden="true"></i> Da Lun a Ven: 09:00 - 20:30 / Sab: 09:00 - 13:00</p>
        </div>
        <div class="mobile-topbar-extra">
          <p><i class="far fa-clock" aria-hidden="true"></i> Da Lun a Ven: 09:00 - 20:30 / Sab: 09:00 - 13:00</p>
        </div>
      </div>
      <div class="cedim-topbar-numero-desktop" aria-label="Chiama CEDIM">
        <?php echo cedim_phone_logo_anchor('compact', true); ?>
      </div>
      <div class="topbar-right">
        <ul class="topbar-list">
          <li>
            <i class="far fa-envelope" aria-hidden="true"></i>
            <a href="<?php echo htmlspecialchars(cedim_email_mailto_href(), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(cedim_email_address(), ENT_QUOTES, 'UTF-8'); ?></a>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <header id="t3-header" class="t3-header">
    <div class="cedim-mobile-nav-backdrop" id="cedim-mobile-nav-backdrop" hidden></div>
    <div class="container">
      <div class="row">
        <div class="logo col-sm-3">
          <div class="logo-image">
            <a href="<?php echo htmlspecialchars(cedim_sef_url('index.php'), ENT_QUOTES, 'UTF-8'); ?>" title="CEDIM — Corte Europea dei Diritti del Malato">
              <img class="logo-img" src="<?php echo htmlspecialchars(cedim_header_logo_src(), ENT_QUOTES, 'UTF-8'); ?>" alt="CEDIM — Corte Europea dei Diritti del Malato" />
              <span>CEDIM — Corte Europea dei Diritti del Malato</span>
            </a>
          </div>
        </div>
        <div class="cedim-header-meta-mobile" aria-label="Orario e contatti">
          <div class="cedim-header-meta-mobile__stack">
            <p class="cedim-header-meta-mobile__orario">
              <i class="far fa-clock" aria-hidden="true"></i>
              <span class="cedim-header-meta-mobile__orario-text">Lun–Ven: 9:00–20:30 / Sab: 9:00–13:00</span>
            </p>
            <p class="cedim-header-meta-mobile__email-row">
              <i class="far fa-envelope" aria-hidden="true"></i>
              <a href="<?php echo htmlspecialchars(cedim_email_mailto_href(), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(cedim_email_address(), ENT_QUOTES, 'UTF-8'); ?></a>
            </p>
          </div>
        </div>
        <nav id="t3-mainnav" class="navbar t3-mainnav col-sm-9" aria-label="Menu principale">
          <div class="navbar-header">
            <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="main-menu" aria-label="Apri menu di navigazione">
              <span class="nav-toggle__box" aria-hidden="true">
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
              </span>
            </button>
          </div>
          <div class="t3-navbar" id="main-menu">
            <div class="cedim-mobile-menu-head">
              <span class="cedim-mobile-menu-head__title" id="cedim-mobile-menu-title">Sidebar</span>
              <button type="button" class="cedim-mobile-menu-head__close" id="nav-close" aria-label="Chiudi menu">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="cedim-mobile-menu-scroll">
            <ul class="nav-level0">
              <li class="<?php echo cedim_nav_active('home', $nav); ?>">
                <a href="<?php echo htmlspecialchars(cedim_sef_url('index.php'), ENT_QUOTES, 'UTF-8'); ?>">Home</a>
              </li>
              <li class="<?php echo cedim_nav_active('chi-siamo', $nav); ?>">
                <a href="<?php echo htmlspecialchars(cedim_sef_url('chi-siamo.php'), ENT_QUOTES, 'UTF-8'); ?>">Chi siamo</a>
              </li>
              <li>
                <a href="<?php echo htmlspecialchars(cedim_sef_url('funzionamento.php'), ENT_QUOTES, 'UTF-8'); ?>">Funzionamento <em class="caret"></em></a>
                <ul class="nav-child">
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('funzionamento.php'), ENT_QUOTES, 'UTF-8'); ?>">Come Funziona</a></li>
                </ul>
              </li>
              <li>
                <span class="sep">Associazione <em class="caret"></em></span>
                <ul class="nav-child">
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('associazione/adesione.php'), ENT_QUOTES, 'UTF-8'); ?>">Adesione</a></li>
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('associazione/codice-etico.php'), ENT_QUOTES, 'UTF-8'); ?>">Codice etico</a></li>
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('associazione/staff-tecnico-scientifico.php'), ENT_QUOTES, 'UTF-8'); ?>">Staff Tecnico Scientifico</a></li>
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('associazione/sedi-operative.php'), ENT_QUOTES, 'UTF-8'); ?>">Sedi Operative</a></li>
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('associazione/partners-cedim.php'), ENT_QUOTES, 'UTF-8'); ?>">Partners CEDIM</a></li>
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('associazione/normativa.php'), ENT_QUOTES, 'UTF-8'); ?>">Normativa</a></li>
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('associazione/blog.php'), ENT_QUOTES, 'UTF-8'); ?>">Blog</a></li>
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('associazione/news.php'), ENT_QUOTES, 'UTF-8'); ?>">News</a></li>
                </ul>
              </li>
              <li>
                <span class="sep">Servizi <em class="caret"></em></span>
                <ul class="nav-child">
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('servizi/malpratica-medica.php'), ENT_QUOTES, 'UTF-8'); ?>">Malpratica Medica</a></li>
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('servizi/errata-diagnosi.php'), ENT_QUOTES, 'UTF-8'); ?>">Errata Diagnosi</a></li>
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('servizi/risarcimento-da-trasfusione-sangue-infetto.php'), ENT_QUOTES, 'UTF-8'); ?>">Risarcimento da Trasfusione Sangue Infetto</a></li>
                </ul>
              </li>
              <li class="<?php echo cedim_nav_active('faq', $nav); ?>">
                <a href="<?php echo htmlspecialchars(cedim_sef_url('domande-frequenti-f-a-q.php'), ENT_QUOTES, 'UTF-8'); ?>">F.A.Q.</a>
              </li>
              <li>
                <a href="<?php echo htmlspecialchars(cedim_sef_url('contatti-legacy/contatti.php'), ENT_QUOTES, 'UTF-8'); ?>">Contattaci <em class="caret"></em></a>
                <ul class="nav-child">
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('contatti-legacy/contatti.php'), ENT_QUOTES, 'UTF-8'); ?>">Contatti e Messaggi</a></li>
                  <li><a href="<?php echo htmlspecialchars(cedim_sef_url('contattaci/privacy-cookies.php'), ENT_QUOTES, 'UTF-8'); ?>">Privacy &amp; Cookies</a></li>
                </ul>
              </li>
            </ul>
            </div>
          </div>
        </nav>
      </div>
    </div>
  </header>
  <div class="cedim-post-header-phone" aria-label="Chiama CEDIM">
    <div class="container cedim-post-header-phone__inner">
      <?php echo cedim_phone_logo_anchor('compact', true); ?>
    </div>
  </div>
