<?php
declare(strict_types=1);
$__cedimWaUrl = cedim_whatsapp_url();
$__cedimWaHref = $__cedimWaUrl !== null ? htmlspecialchars($__cedimWaUrl, ENT_QUOTES, 'UTF-8') : '';
?>
  <section class="wrap t3-slideshow">
    <div class="slideshow-top">
      <div class="img-bg">
        <img src="/assets/images/foto-di-sfondo-slideshow-home.jpg" alt="" />
      </div>
      <div class="slider-content">
        <div class="slider-content-inner container">
          <img class="hero-logo" src="/assets/images/logo-CEDIM-solo-simbolo-200px.png" alt="" />
          <h1 class="item-title">
            <span class="line-cedim">CEDIM</span>
            Corte Europea dei Diritti del Malato
          </h1>
          <p class="item-desc cedim-pro-hero-sub">
            Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altri danni di malpratica medica. Disponiamo di esperti avvocati, medici, psicologi.
          </p>
          <div class="cedim-pro-hero-ctas">
            <a class="cedim-pro-btn cedim-pro-btn--gold" href="<?php echo htmlspecialchars(cedim_phone_tel_attr(), ENT_QUOTES, 'UTF-8'); ?>" data-cedim-cta="call_hero"><i class="fas fa-phone" aria-hidden="true"></i> Chiama <?php echo htmlspecialchars(cedim_phone_display(), ENT_QUOTES, 'UTF-8'); ?></a>
            <a class="cedim-pro-btn cedim-pro-btn--ghost" href="#ja-form" data-cedim-cta="form_hero">Raccontaci il tuo caso</a>
          </div>
          <ul class="cedim-pro-hero-trust">
            <li>Avvocati, medici e psicologi</li>
            <li>Via Romeo Romei 27, Roma</li>
            <li>Lun&ndash;Ven 9:00&ndash;20:30 &middot; Sab 9:00&ndash;13:00</li>
          </ul>
          <div class="home-hero-cta">
            <?php if ($__cedimWaHref !== ''): ?>
            <a class="btn-cedim-wa" href="<?php echo $__cedimWaHref; ?>" rel="noopener noreferrer" target="_blank"><i class="fab fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="container home-numero-banner-wrap">
    <?php echo cedim_phone_logo_anchor('article', true); ?>
  </div>

  <!-- Joomla #129: 4 anteprime (solo card — una sola copia, no duplicati) -->
  <section id="cedim-home-cards-module" class="acm-features style-1 cedim-home-cards-module cedim-home-features-block" aria-label="Servizi in evidenza">
    <div class="cedim-home-cards" id="cedim-home-cards">
      <div class="swiper-row cedim-home-cards__track" id="cedim-home-cards-track">
        <div class="feature-card">
          <a class="features-image" href="<?php echo htmlspecialchars(cedim_sef_url('servizi/malpratica-medica.php'), ENT_QUOTES, 'UTF-8'); ?>" title="Malpratica Medica">
            <img src="/assets/images/4-immagini-principali-home/malpratica_medica-art1-home-big.jpg" alt="Malpratica Medica" width="400" height="270" loading="lazy" decoding="async" />
          </a>
          <div class="features-item">
            <h3 class="features-title"><a href="<?php echo htmlspecialchars(cedim_sef_url('servizi/malpratica-medica.php'), ENT_QUOTES, 'UTF-8'); ?>">Malpratica Medica</a></h3>
          </div>
          <span class="count" aria-hidden="true">1</span>
        </div>
        <div class="feature-card">
          <a class="features-image" href="<?php echo htmlspecialchars(cedim_sef_url('servizi/risarcimento-da-trasfusione-sangue-infetto.php'), ENT_QUOTES, 'UTF-8'); ?>" title="Risarcimento da Trasfusione">
            <img src="/assets/images/4-immagini-principali-home/risarcimento_trasfusione_sangue_art3-home-big.jpg" alt="Risarcimento da Trasfusione" width="400" height="270" loading="lazy" decoding="async" />
          </a>
          <div class="features-item">
            <h3 class="features-title"><a href="<?php echo htmlspecialchars(cedim_sef_url('servizi/risarcimento-da-trasfusione-sangue-infetto.php'), ENT_QUOTES, 'UTF-8'); ?>">Risarcimento da Trasfusione</a></h3>
          </div>
          <span class="count" aria-hidden="true">2</span>
        </div>
        <div class="feature-card">
          <a class="features-image" href="<?php echo htmlspecialchars(cedim_sef_url('servizi/errata-diagnosi.php'), ENT_QUOTES, 'UTF-8'); ?>" title="Errata Diagnosi">
            <img src="/assets/images/4-immagini-principali-home/errata_diagnosi_medica-art3-home-big.jpg" alt="Errata Diagnosi" width="400" height="270" loading="lazy" decoding="async" />
          </a>
          <div class="features-item">
            <h3 class="features-title"><a href="<?php echo htmlspecialchars(cedim_sef_url('servizi/errata-diagnosi.php'), ENT_QUOTES, 'UTF-8'); ?>">Errata Diagnosi</a></h3>
          </div>
          <span class="count" aria-hidden="true">3</span>
        </div>
        <div class="feature-card">
          <a class="features-image" href="<?php echo htmlspecialchars(cedim_sef_url('domande-frequenti-f-a-q.php'), ENT_QUOTES, 'UTF-8'); ?>" title="Domande Frequenti / F.A.Q.">
            <img src="/assets/images/4-immagini-principali-home/faq-art4-home-big.jpg" alt="Domande Frequenti / F.A.Q." width="400" height="270" loading="lazy" decoding="async" />
          </a>
          <div class="features-item">
            <h3 class="features-title"><a href="<?php echo htmlspecialchars(cedim_sef_url('domande-frequenti-f-a-q.php'), ENT_QUOTES, 'UTF-8'); ?>">Domande Frequenti / F.A.Q.</a></h3>
          </div>
          <span class="count" aria-hidden="true">4</span>
        </div>
      </div>
      <div class="cedim-home-cards__dots" id="cedim-home-cards-dots" role="tablist" aria-label="Scorri i servizi"></div>
    </div>
  </section>

  <!-- Joomla #92: testo storia (senza swiper duplicato) -->
  <section id="cedim-home-story-module" class="acm-features style-1 cedim-home-story-module">
    <div class="container cedim-home-story-wrap">
      <div class="story-block">
        <p class="short-title">Una storia unica</p>
        <h3 class="block-title">10 anni di esperienza in casi di malasanità</h3>
        <p class="block-intro">
          Quotidianamente nel nostro paese numerosi pazienti perdono la vita o sono vittima di errori medici gravi, questi cittadini per la incompleta o mancata conoscenza dei propri diritti o per essere stati consigliati e seguiti in maniera inadeguata, restano privi di giustizia e vedono negato l'accesso ad un giusto risarcimento. Per tutelare i propri diritti è fondamentale ottenere informazioni corrette ed aggiornate, occorre sapere che le procedure da seguire sono estremamente complesse ed in continua evoluzione, essenziale quindi, rivolgersi da una associazione come CEDIM che garantisce l'erogazione di tutti i suggerimenti più appropriati alla risoluzione del singolo caso.
        </p>
      </div>
    </div>
  </section>

  <!-- Ultime novità -->
  <div class="acm-features style-2" id="novita">
    <div class="container">
      <p class="short-title">resta informato sui temi della malasanità</p>
      <h3 class="block-title">Ultime novità</h3>
      <ul class="nav-tabs" role="tablist">
        <li class="active"><a href="#tab-news" role="tab" data-tab="news">News</a></li>
        <li><a href="#tab-normativa" role="tab" data-tab="normativa">Normativa</a></li>
        <li><a href="#tab-blog" role="tab" data-tab="blog">Blog</a></li>
      </ul>
      <div class="tab-content">
        <div id="tab-news" class="tab-pane active" data-pane="news">
          <div class="features-tab-grid features-item-wrap">
            <div class="features-item">
              <span class="features-icon" aria-hidden="true"><i class="far fa-newspaper"></i></span>
              <div class="features-image visible-mobile-only" aria-hidden="true">
                <img src="/assets/images/notizie-malasanita.jpg" alt="" width="682" height="557" loading="lazy" decoding="async" />
              </div>
              <h3 class="features-title">Notizie sulla malasanità</h3>
              <p>In questa sezione puoi leggere i principali aggiornamenti sulla malasanità, le cause legali attinenti, i casi di trasfusione infetta e negligenza medica</p>
              <a class="btn btn-primary" href="<?php echo htmlspecialchars(cedim_sef_url('associazione/news.php'), ENT_QUOTES, 'UTF-8'); ?>">Scopri di più</a>
            </div>
            <div class="features-image">
              <?php /* Modulo Joomla #94: images/notizie-malasanita.jpg */ ?>
              <img src="/assets/images/notizie-malasanita.jpg" alt="Notizie sulla malasanità" width="682" height="557" loading="lazy" decoding="async" />
            </div>
          </div>
        </div>
        <div id="tab-normativa" class="tab-pane" data-pane="normativa" hidden>
          <div class="features-tab-grid features-item-wrap">
            <div class="features-item">
              <span class="features-icon" aria-hidden="true"><i class="fas fa-balance-scale"></i></span>
              <div class="features-image visible-mobile-only" aria-hidden="true">
                <img src="/assets/images/mano-che-scrive-con-bilancia.jpg" alt="" width="821" height="559" loading="lazy" decoding="async" />
              </div>
              <h3 class="features-title">Notizie su leggi e norme</h3>
              <p>Aggiornamenti sulle ultime norme legali in tema di malasanità e temi annessi</p>
              <a class="btn btn-primary" href="<?php echo htmlspecialchars(cedim_sef_url('associazione/normativa.php'), ENT_QUOTES, 'UTF-8'); ?>">Scopri di più</a>
            </div>
            <div class="features-image">
              <img src="/assets/images/mano-che-scrive-con-bilancia.jpg" alt="Avvocato che esamina un atto, con bilancia e martelletto della giustizia" width="821" height="559" loading="lazy" decoding="async" />
            </div>
          </div>
        </div>
        <div id="tab-blog" class="tab-pane" data-pane="blog" hidden>
          <div class="features-tab-grid features-item-wrap">
            <div class="features-item">
              <span class="features-icon" aria-hidden="true"><i class="fas fa-feather-alt"></i></span>
              <div class="features-image visible-mobile-only" aria-hidden="true">
                <img src="/assets/images/mani-intorno-a-logo-CEDIM.jpg" alt="" width="586" height="478" loading="lazy" decoding="async" />
              </div>
              <h3 class="features-title">I nostri articoli</h3>
              <p>Articoli per orientarsi e informarsi nel mondo della malasanità e i risarcimenti dei danni</p>
              <a class="btn btn-primary" href="<?php echo htmlspecialchars(cedim_sef_url('associazione/blog.php'), ENT_QUOTES, 'UTF-8'); ?>">Scopri di più</a>
            </div>
            <div class="features-image">
              <img src="/assets/images/mani-intorno-a-logo-CEDIM.jpg" alt="Mani che proteggono il simbolo di CEDIM" width="586" height="478" loading="lazy" decoding="async" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Perché affidarsi -->
  <div class="acm-features style-3 has-bg">
    <div class="container">
      <p class="short-title">Siamo unici</p>
      <h3 class="block-title">Perché affidarsi a noi?</h3>
      <div class="three-cols">
        <div class="features-item">
          <div class="features-item-inner">
            <span class="features-icon"><i class="far fa-newspaper" aria-hidden="true"></i></span>
            <h3 class="features-title">Serietà</h3>
            <p>Mettiamo il massimo impegno nel rappresentare i nostri associati, la professionalità è alla base del nostro agire quotidiano</p>
          </div>
        </div>
        <div class="features-item">
          <div class="features-item-inner">
            <span class="features-icon"><i class="far fa-file-alt" aria-hidden="true"></i></span>
            <h3 class="features-title">Affidabilità</h3>
            <p>Gestiamo i rapporti con i nostri associati in maniera chiara e trasparente</p>
          </div>
        </div>
        <div class="features-item">
          <div class="features-item-inner">
            <span class="features-icon"><i class="fas fa-gavel" aria-hidden="true"></i></span>
            <h3 class="features-title">Esperienza</h3>
            <p>Affidiamo i nostri associati a professionisti altamente specializzati con al loro attivo decine di casi risolti</p>
          </div>
        </div>
      </div>
      <div class="block-bg">
        <img src="/assets/images/logo-CEDIM-solo-simbolo-3D-oro-micro.png" alt="Perché affidarsi a noi?" />
      </div>
    </div>
  </div>

  <!-- Form -->
  <div class="section-inner style1" id="ja-form">
    <div class="container">
      <div class="ja-contact-form">
        <div class="form-info">
          <h3 class="block-title">Raccontaci il tuo caso</h3>
          <p class="form-info-phone"><?php echo cedim_phone_logo_anchor('inline', true); ?></p>
        </div>
        <?php echo cedim_contact_form_notice(); ?>
        <form action="<?php echo htmlspecialchars(cedim_url('contact-handler.php'), ENT_QUOTES, 'UTF-8'); ?>" method="post" id="ja_quicks_contact" class="form-validate">
          <ul class="form-list">
            <li><input id="contact_name" type="text" name="name" placeholder="Il tuo nome" aria-label="Il tuo nome" required autocomplete="name" /></li>
            <li><input id="contact_email" type="email" name="email" placeholder="La tua email" aria-label="La tua email" required autocomplete="email" /></li>
            <li><input id="contact_subject" type="text" name="subject" placeholder="Oggetto" value="Messaggio dal sito CEDIM" aria-label="Oggetto" /></li>
            <li><textarea id="contact_text" name="text" rows="5" placeholder="Descrivi il tuo problema o la tua richiesta" aria-label="Messaggio" required></textarea></li>
            <li>
              <label><input type="checkbox" name="term_condition" id="term_condition" value="1" required /> Ho letto e accettato la <a href="<?php echo htmlspecialchars(cedim_sef_url('contattaci/privacy-cookies.php'), ENT_QUOTES, 'UTF-8'); ?>">privacy policy</a></label>
            </li>
            <li class="text-center">
              <button type="submit" class="btn-send" id="ac-submit"><span>INVIA</span></button>
            </li>
          </ul>
        </form>
      </div>
    </div>
  </div>

  <!-- Come lavoriamo (sostituisce le statistiche non verificabili) -->
  <div class="uber-stats style-1 cedim-pro-trust">
    <div class="container">
      <ul class="stats-list">
        <li>
          <span class="stats-item-icon"><i class="fas fa-balance-scale" aria-hidden="true"></i></span>
          <div><span class="cedim-pro-trust__title">Avvocati</span><span class="stats-subject">esperti in responsabilità medica</span></div>
        </li>
        <li>
          <span class="stats-item-icon"><i class="fas fa-user-md" aria-hidden="true"></i></span>
          <div><span class="cedim-pro-trust__title">Medici legali</span><span class="stats-subject">per la valutazione del caso</span></div>
        </li>
        <li>
          <span class="stats-item-icon"><i class="far fa-handshake" aria-hidden="true"></i></span>
          <div><span class="cedim-pro-trust__title">Psicologi</span><span class="stats-subject">accanto a pazienti e famiglie</span></div>
        </li>
        <li>
          <span class="stats-item-icon"><i class="far fa-comments" aria-hidden="true"></i></span>
          <div><span class="cedim-pro-trust__title">Primo contatto</span><span class="stats-subject">senza impegno</span></div>
        </li>
      </ul>
    </div>
  </div>


  <!-- CTA hero -->
  <nav class="wrap t3-navhelper" aria-label="Contatti rapidi">
    <div class="acm-hero">
      <div class="hero-bg">
        <img src="/assets/images/stretta-di-mano-footer.jpg" alt="" />
      </div>
      <div class="overlay-dark"></div>
      <div class="container riduzione-altezza">
        <div class="hero-content aumento-altezza">
          <div class="hero-icon hidden-xs"><i class="fas fa-phone-volume" aria-hidden="true"></i></div>
          <div class="hero-content-inner">
            <div class="hero-line-1">Chiamaci subito: ti seguiremo in ogni fase</div>
            <?php echo cedim_phone_logo_anchor('hero', true); ?>
            <p class="hero-bottom-cta-row">
              <?php if ($__cedimWaHref !== ''): ?>
              <a class="btn-cedim-wa btn-cedim-wa--light" href="<?php echo $__cedimWaHref; ?>" rel="noopener noreferrer" target="_blank"><i class="fab fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
              <?php endif; ?>
            </p>
            <p style="text-align:center;font-weight:bold;margin:16px 0 0;">
              <a class="btn-success btn-lg btn-chiam-bottom btn-spazio-sopra btn-success-lg" href="<?php echo htmlspecialchars(cedim_sef_url('contatti-legacy/contatti.php'), ENT_QUOTES, 'UTF-8'); ?>">Contattaci senza impegno</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </nav>
