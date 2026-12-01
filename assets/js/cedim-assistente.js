/**
 * CEDIM – Assistente virtuale (dicembre 2026, Cavalieri Design)
 * Stesso assistente del sito ASOR, con domande e risposte su CEDIM, malasanità,
 * errata diagnosi, trasfusioni e risarcimento, ricerca che tollera errori e sinonimi,
 * ricerca in pagine e articoli del sito e saluto automatico in base alla pagina.
 * Funziona senza server e senza intelligenza artificiale; non invia né salva
 * ciò che l'utente scrive (ricorda solo, per la visita, se il saluto è già apparso).
 *
 * Domande e risposte: elenco FAQ. Collegamenti scritti come sul sito vero.
 * L'elenco INDICE si rigenera con scripts/cedim-assistente-indice.py
 */
(function () {
  'use strict';
  if (window.__cedimAssistente) return;
  window.__cedimAssistente = true;

  /* ---------- Impostazioni ---------- */
  var me = document.currentScript || document.querySelector('script[src*="cedim-assistente.js"]');
  var src = me ? me.getAttribute('src') || '' : '';
  var BASE = src.split('/assets/')[0] || '';              // '' sul sito vero, '/CEDIM' sull'anteprima GitHub
  if (/^https?:/.test(BASE)) BASE = BASE.replace(/^https?:\/\/[^/]+/, '');
  var STATIC = BASE !== '';                                // anteprima: le pagine sono .html
  var WA = ((me && me.getAttribute('data-wa')) || '').replace(/\D/g, '');
  var TEL = '+390686872978', TEL_TXT = '06 8687 2978', MAIL = 'info@associazionecedim.it';
  var SALUTO_DOPO_MS = 7000;                               // dopo quanto compare il fumetto "Posso aiutarti?"

  function url(p) {
    if (/^(https?:|tel:|mailto:|#)/.test(p)) return p;
    if (STATIC) {
      p = p.replace(/^\/associazione\/(news|blog)-articolo\.php\?slug=([a-z0-9-]+)/, '/associazione/$1/$2.html')
           .replace(/^\/contatti-legacy\/contatti\.php/, '/contattaci.html')
           .replace(/\.php(?=$|[?#])/, '.html');
    }
    return BASE + p;
  }

  /* ---------- Domande e risposte CEDIM ---------- */
  var L = function (t, h) { return { t: t, h: h }; };
  var MODULO = '/#ja-form';
  var CONTATTI = [L('Chiama ' + TEL_TXT, 'tel:' + TEL), L('Raccontaci il tuo caso', MODULO)];

  var FAQ = [
    /* --- L'associazione --- */
    { c: 'cedim', q: 'Che cos’è CEDIM?', k: 'cedim cos chi siete associazione corte europea diritti malato',
      a: 'CEDIM – Corte Europea dei Diritti del Malato è un’associazione nata per tutelare chi ha subito un danno ingiusto per “mal pratica medica” da parte di strutture sanitarie pubbliche o private o di singoli medici.',
      l: [L('Chi siamo', '/chi-siamo.php'), L('Come funziona', '/funzionamento.php')] },
    { c: 'cedim', q: 'Perché un’associazione per i pazienti?', k: 'perche associazione sindacato paziente danneggiato tutela solo debole',
      a: 'Il paziente vittima di malasanità spesso si trova solo davanti ad ASL, cliniche e strutture. CEDIM nasce come una sorta di “sindacato del paziente danneggiato”: unire le persone per difenderle meglio e definire la strategia più adatta.',
      l: [L('Chi siamo', '/chi-siamo.php')] },
    { c: 'cedim', q: 'Chi fa parte dello staff?', k: 'staff team avvocati medici legali psicologi professionisti martinelli esperti',
      a: 'CEDIM si avvale di avvocati (tra cui l’Avv. Domenico Martinelli), medici legali e psicologi, che hanno sottoscritto il codice etico dell’associazione.',
      l: [L('Staff tecnico scientifico', '/associazione/staff-tecnico-scientifico.php'), L('Codice etico', '/associazione/codice-etico.php')] },
    { c: 'cedim', q: 'Dove si trovano le sedi?', k: 'dove sede sedi indirizzo roma pescara napoli firenze avezzano carsoli ufficio',
      a: 'La sede principale è a Roma, in Via Romeo Romei (zona 00136). Ci sono sedi provinciali a Pescara, Napoli e Firenze, una sede zonale ad Avezzano e la sede legale a Carsoli (AQ).',
      l: [L('Sedi operative', '/associazione/sedi-operative.php'), L('Apri in Google Maps', 'https://www.google.com/maps/search/?api=1&query=Via+Romeo+Romei+27+Roma')] },
    { c: 'cedim', q: 'Che legame c’è con lo studio ASOR?', k: 'asor avvocati solidali riuniti studio martinelli collegamento',
      a: 'Tra gli avvocati di CEDIM c’è l’Avv. Domenico Martinelli, che guida anche lo studio legale ASOR – Avvocati Solidali Riuniti a Roma.',
      l: [L('Sito ASOR', 'https://asor.info/'), L('Staff tecnico scientifico', '/associazione/staff-tecnico-scientifico.php')] },
    { c: 'cedim', q: 'Che cos’è il codice etico?', k: 'codice etico regole correttezza trasparenza principi',
      a: 'È l’insieme dei principi di onestà, trasparenza e correttezza che associati, professionisti e collaboratori di CEDIM si impegnano a rispettare.',
      l: [L('Codice etico', '/associazione/codice-etico.php')] },
    { c: 'cedim', q: 'Con chi collabora CEDIM?', k: 'partner partners collaborazioni enti associazioni',
      a: 'Trovi l’elenco dei partner dell’associazione nella pagina dedicata.',
      l: [L('Partners', '/associazione/partners-cedim.php')] },
    /* --- Contatti e come funziona --- */
    { c: 'contatti', q: 'Come posso contattarvi?', k: 'contatto contattare telefono numero chiamare email mail scrivere',
      a: 'Puoi chiamare lo ' + TEL_TXT + ', scrivere a ' + MAIL + ' oppure compilare il modulo “Raccontaci il tuo caso”.',
      l: [L('Chiama ' + TEL_TXT, 'tel:' + TEL), L('Scrivi una email', 'mailto:' + MAIL), L('Raccontaci il tuo caso', MODULO)] },
    { c: 'contatti', q: 'Quali sono gli orari?', k: 'orari orario aperti quando sabato apertura',
      a: 'Dal lunedì al venerdì dalle 9:00 alle 20:30, il sabato dalle 9:00 alle 13:00.',
      l: CONTATTI },
    { c: 'contatti', q: 'Come funziona il primo contatto?', k: 'primo contatto funziona procedura come si fa iniziare istruttoria',
      a: 'Ci invii i dati principali del tuo caso. Dopo averli analizzati ricevi una risposta via email (con eventuali richieste di approfondimento) e vieni contattato da un operatore. Al termine di questa prima valutazione ti viene indicata la soluzione che riteniamo migliore.',
      l: [L('Come funziona', '/funzionamento.php')].concat(CONTATTI) },
    { c: 'contatti', q: 'Quanto costa? Devo iscrivermi subito?', k: 'costo costa prezzo pagare quota iscrizione gratis gratuito tariffe',
      a: 'No: prima viene valutato il tuo caso. Solo dopo, se vuoi proseguire con l’assistenza, puoi aderire all’associazione. Modalità e costi ti vengono spiegati con chiarezza prima di decidere.',
      l: [L('Come funziona', '/funzionamento.php'), L('Adesione', '/associazione/adesione.php')] },
    { c: 'contatti', q: 'Come si aderisce a CEDIM?', k: 'aderire adesione iscrizione iscriversi socio associato modulo consiglio direttivo',
      a: 'Si compila in ogni parte il modulo di adesione e lo si invia all’associazione. Essere associati permette di confrontarsi con i professionisti convenzionati per la strategia più adatta.',
      l: [L('Modulo di adesione', '/associazione/adesione.php'), L('Come funziona', '/funzionamento.php')] },
    { c: 'contatti', q: 'Cosa scrivo nel modulo? E la privacy?', k: 'privacy dati riservatezza riservato modulo scrivere cookie',
      a: 'Nel modulo basta descrivere in breve il problema e lasciare un recapito: i dettagli clinici si affrontano poi con i professionisti.',
      l: [L('Privacy e cookie', '/contattaci/privacy-cookies.php'), L('Raccontaci il tuo caso', MODULO)] },
    { c: 'contatti', q: 'Posso scrivervi su WhatsApp?', k: 'whatsapp whats app messaggio chat',
      a: WA ? 'Sì, puoi scriverci su WhatsApp: indica in breve il problema e quando preferisci essere ricontattato.'
            : 'Per ora il modo più rapido è la telefonata allo ' + TEL_TXT + ' oppure il modulo “Raccontaci il tuo caso”.',
      l: WA ? [L('Scrivi su WhatsApp', 'https://wa.me/' + WA)].concat(CONTATTI) : CONTATTI },
    /* --- Malasanità --- */
    { c: 'malasanita', q: 'Che cos’è la malpratica medica?', k: 'malpratica malasanita cos errore medico negligenza imperizia',
      a: 'Si parla di malpratica quando un intervento, una terapia o una diagnosi eseguiti con imperizia, negligenza o imprudenza peggiorano la salute del paziente o causano una nuova patologia. In questi casi si può chiedere il risarcimento dei danni.',
      l: [L('Malpratica medica', '/servizi/malpratica-medica.php'), L('Domande frequenti', '/domande-frequenti-f-a-q.php')] },
    { c: 'malasanita', q: 'Penso di aver subito un errore medico: cosa faccio?', k: 'errore medico subito cosa fare dubbio sospetto peggioramento',
      a: 'Raccogli tutta la documentazione medica e chiedi copia della cartella clinica. Il caso va poi valutato da un medico legale, con l’assistenza di un avvocato: la perizia dirà se ci sono stati errori.',
      l: [L('Errore medico: cosa fare subito', '/associazione/blog-articolo.php?slug=38-errore-medico-cosa-fare-subito'), L('Domande frequenti', '/domande-frequenti-f-a-q.php')].concat(CONTATTI) },
    { c: 'malasanita', q: 'Chi è responsabile: il medico o l’ospedale?', k: 'responsabile responsabilita medico ospedale struttura asl clinica chi paga',
      a: 'La richiesta di risarcimento può riguardare il medico, la struttura sanitaria in cui opera e, per le strutture pubbliche, anche l’ASL competente.',
      l: [L('Responsabilità dell’ospedale', '/associazione/blog-articolo.php?slug=49-risarcimento-danni-ospedale-responsabilita'), L('Domande frequenti', '/domande-frequenti-f-a-q.php')] },
    { c: 'malasanita', q: 'Cosa devo dimostrare per ottenere il risarcimento?', k: 'dimostrare prova prove nesso causale onere',
      a: 'Il paziente deve provare di essersi rivolto a quel medico o a quella struttura, di aver subito un danno dopo il trattamento e il collegamento tra danno ed errore. Spetta poi al medico o alla struttura dimostrare di aver agito correttamente.',
      l: [L('Errore medico: cosa dimostrare', '/associazione/blog-articolo.php?slug=42-errore-medico-risarcimento-cosa-dimostrare')] },
    { c: 'malasanita', q: 'A cosa serve la perizia medico-legale?', k: 'perizia medico legale consulenza valutazione danno percentuale',
      a: 'Il medico legale esamina la documentazione e scrive una perizia che conferma o esclude l’errore e valuta il danno. È il punto di partenza di ogni richiesta di risarcimento.',
      l: [L('Perizia medico-legale: guida', '/associazione/blog-articolo.php?slug=45-perizia-medico-legale-risarcimento-guida')] },
    { c: 'malasanita', q: 'Bisogna andare per forza in tribunale?', k: 'tribunale causa giudice conciliazione mediazione accordo assicurazione stragiudiziale',
      a: 'Non sempre: spesso la pratica si chiude con un accordo con l’assicurazione della struttura o del medico. Se non si trova un accordo, prima del giudice la legge prevede un tentativo obbligatorio di conciliazione.',
      l: [L('Domande frequenti', '/domande-frequenti-f-a-q.php'), L('Come ottenere il risarcimento', '/associazione/blog-articolo.php?slug=37-risarcimento-danni-malasanita-come-ottenere')] },
    { c: 'malasanita', q: 'Come si fa una denuncia per malasanità?', k: 'denuncia querela penale procura carabinieri denunciare',
      a: 'L’errore del medico può avere anche conseguenze penali (ad esempio lesioni colpose). L’articolo spiega come presentare una denuncia e cosa preparare.',
      l: [L('Denuncia per malasanità', '/associazione/blog-articolo.php?slug=47-denuncia-per-malasanita-come-fare')] },
    { c: 'malasanita', q: 'Un familiare è morto in ospedale', k: 'morto deceduto morte familiare decesso ospedale lutto parente',
      a: 'Siamo vicini a chi vive questo momento. I familiari possono avere diritto al risarcimento: è importante chiedere subito la cartella clinica completa e far valutare il caso.',
      l: [L('Responsabilità dell’ospedale', '/associazione/blog-articolo.php?slug=49-risarcimento-danni-ospedale-responsabilita')].concat(CONTATTI) },
    { c: 'malasanita', q: 'Danni durante il parto o al neonato', k: 'parto neonato nascita bambino ostetrico sala parto gravidanza',
      a: 'Anche gli errori in sala parto e i danni al neonato rientrano nella responsabilità medica. Si parte dalla documentazione del parto e dalla valutazione di un medico legale.',
      l: [L('Malpratica medica', '/servizi/malpratica-medica.php')].concat(CONTATTI) },
    { c: 'malasanita', q: 'Entro quando devo agire?', k: 'tempo termini prescrizione entro quando scadenza anni',
      a: 'I termini dipendono dal tipo di responsabilità e dal caso concreto. Per non rischiare di perdere un diritto conviene far valutare la situazione il prima possibile.',
      l: CONTATTI },
    { c: 'malasanita', q: 'Come ottengo la cartella clinica?', k: 'cartella clinica copia richiesta documenti referti ospedale',
      a: 'Si chiede alla struttura sanitaria, di solito all’ufficio cartelle cliniche, anche per conto di un familiare con delega. È il primo documento da avere.',
      l: [L('Malasanità: a chi rivolgersi subito', '/associazione/blog-articolo.php?slug=44-malasanita-a-chi-rivolgersi-subito')] },
    /* --- Errata diagnosi --- */
    { c: 'diagnosi', q: 'Cosa si intende per errata diagnosi?', k: 'errata diagnosi sbagliata errore diagnostico',
      a: 'Quando una diagnosi sbagliata, dovuta a imperizia, negligenza o imprudenza, causa un danno al paziente. Può riguardare anche la scelta degli esami o degli strumenti diagnostici.',
      l: [L('Errata diagnosi', '/servizi/errata-diagnosi.php'), L('Risarcimento per errata diagnosi', '/associazione/blog-articolo.php?slug=34-risarcimento-del-danno-per-errata-diagnosi')] },
    { c: 'diagnosi', q: 'E se la diagnosi è arrivata in ritardo?', k: 'diagnosi ritardata ritardo tardiva esami omessi non fatti',
      a: 'Anche una diagnosi ritardata, o esami non fatti che avrebbero chiarito la situazione, possono dare diritto al risarcimento se il ritardo ha peggiorato le condizioni del paziente.',
      l: [L('Errata diagnosi', '/servizi/errata-diagnosi.php')] },
    /* --- Trasfusioni --- */
    { c: 'trasfusioni', q: 'Ho contratto un’infezione da trasfusione', k: 'trasfusione sangue infetto contagio hcv hbv hiv epatite emoderivati',
      a: 'Per i contagi da HCV, HBV o HIV dovuti a trasfusioni o emoderivati si possono attivare due strade: l’indennizzo previsto dalla legge 210 del 1992 e l’azione per il risarcimento del danno, anche per i familiari.',
      l: [L('Risarcimento da trasfusione', '/servizi/risarcimento-da-trasfusione-sangue-infetto.php'), L('Trasfusione di sangue infetto', '/associazione/blog-articolo.php?slug=39-trasfusione-sangue-infetto-risarcimento')] },
    { c: 'trasfusioni', q: 'Epatite C dopo una trasfusione', k: 'epatite hcv fegato trasfusione',
      a: 'L’epatite C da trasfusione è uno dei casi più frequenti: l’articolo spiega indennizzo, risarcimento e documenti necessari.',
      l: [L('Risarcimento epatite C da trasfusione', '/associazione/blog-articolo.php?slug=46-risarcimento-epatite-c-da-trasfusione')] },
    { c: 'trasfusioni', q: 'Quanto tempo ci vuole per le trasfusioni?', k: 'tempi durata quanto tempo trasfusioni domanda asl',
      a: 'Si parte con una domanda amministrativa all’ASL; se non arriva risposta si può procedere per vie legali. L’articolo spiega le tempistiche.',
      l: [L('Trasfusioni: tempi del risarcimento', '/associazione/blog-articolo.php?slug=43-trasfusioni-sangue-infetto-risarcimento-tempi')] },
    /* --- Risarcimento --- */
    { c: 'risarcimento', q: 'Cos’è il danno biologico?', k: 'danno biologico salute invalidita lesione',
      a: 'È il danno alla salute, cioè alla integrità fisica o psichica, valutato dal medico legale. La guida spiega come funziona il risarcimento.',
      l: [L('Danno biologico: guida', '/associazione/blog-articolo.php?slug=36-danno-biologico-risarcimento-guida-completa'), L('Danno biologico e morale', '/associazione/blog-articolo.php?slug=48-risarcimento-danno-biologico-e-morale')] },
    { c: 'risarcimento', q: 'Come si ottiene il risarcimento per malasanità?', k: 'risarcimento ottenere come danni malasanita indennizzo soldi',
      a: 'Servono la documentazione medica, una perizia medico-legale e una richiesta ai responsabili. Le guide spiegano i passaggi uno per uno.',
      l: [L('Come ottenere il risarcimento', '/associazione/blog-articolo.php?slug=37-risarcimento-danni-malasanita-come-ottenere'), L('Guida pratica ai danni sanitari', '/associazione/blog-articolo.php?slug=40-risarcimento-danni-sanitari-guida-pratica'), L('Diritto a un giusto risarcimento', '/associazione/blog-articolo.php?slug=33-diritto-ad-un-giusto-risarcimento')] },
    { c: 'risarcimento', q: 'Quando conviene rivolgersi a un avvocato?', k: 'avvocato avvocati quando contattare rivolgersi legale',
      a: 'Il prima possibile, già quando nasce il dubbio: l’avvocato, insieme al medico legale, aiuta a raccogliere le prove giuste e a non perdere i termini.',
      l: [L('Avvocati per malasanità: quando contattarli', '/associazione/blog-articolo.php?slug=41-avvocati-per-malasanita-quando-contattarli')].concat(CONTATTI) },
    { c: 'risarcimento', q: 'L’assicurazione dell’ospedale mi offre poco', k: 'assicurazione offerta bassa compagnia liquidazione visita riscontro',
      a: 'Di solito l’assicurazione fa una visita medico-legale di riscontro e poi propone una cifra. Prima di accettare conviene far valutare l’offerta dai tuoi professionisti.',
      l: [L('Diritto a un giusto risarcimento', '/associazione/blog-articolo.php?slug=33-diritto-ad-un-giusto-risarcimento')].concat(CONTATTI) },
    /* --- Articoli --- */
    { c: 'articoli', q: 'Dove trovo news, blog e normativa?', k: 'articoli news notizie blog normativa leggi guide approfondimenti',
      a: 'Nella sezione “Associazione” trovi le notizie sui casi di malasanità, il blog con le guide e gli aggiornamenti sulla normativa.',
      l: [L('News', '/associazione/news.php'), L('Blog', '/associazione/blog.php'), L('Normativa', '/associazione/normativa.php'), L('Domande frequenti', '/domande-frequenti-f-a-q.php')] },
    { c: 'articoli', q: 'Ci sono casi di risarcimento recenti?', k: 'casi sentenze condanna risarcimenti notizie cronaca esempi',
      a: 'Nelle News raccogliamo casi di cronaca su errori medici e risarcimenti decisi dai giudici.',
      l: [L('News', '/associazione/news.php')] }
  ];

  var TEMI = [
    ['cedim', 'L’associazione'], ['contatti', 'Contatti e adesione'], ['malasanita', 'Errori medici'],
    ['diagnosi', 'Errata diagnosi'], ['trasfusioni', 'Trasfusioni'], ['risarcimento', 'Risarcimento'], ['articoli', 'Articoli']
  ];

  /* ---------- Indice di articoli e pagine del sito (per la ricerca) ---------- */
  var INDICE = [{"t": "Chi siamo", "u": "/chi-siamo.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "L'associazione", "b": "CEDIM (Corte Europea per i Diritti del Malato) è un' associazione nata al fine di tutelare tutti coloro che hanno subito un danno ingiusto causato da eventi di \"mal pratica medica\" posti in essere da strutture sanitarie pubbliche o private "}, {"t": "Come funziona", "u": "/funzionamento.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "L'associazione", "b": "Dalla home page è possibile accedere direttamente al servizio richiesto, in questa fase verranno richiesti i dati principali relativi al vostro specifico problema. Nel giro di qualche giorno, dopo aver analizzato i vostri dati, verrà inviat"}, {"t": "Domande frequenti", "u": "/domande-frequenti-f-a-q.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "Domande frequenti", "b": "Danni da errore del medico L'errore medico consiste nella somministrazione di una terapia sbagliata (anche causata eventualmente da una diagnosi non corretta) che comporta un peggioramento delle condizioni di salute del paziente. L'errore l"}, {"t": "Malpratica medica", "u": "/servizi/malpratica-medica.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "Servizi", "b": "Il diritto al risarcimento del danno da \"Malasanità\" sorge quando in seguito a un intervento medico sanitario / clinico (ad es. ricovero ospedaliero, operazione ecc.) effettuato con imperizia e/o negligenza da una struttura sanitaria / equi"}, {"t": "Errata diagnosi", "u": "/servizi/errata-diagnosi.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "Servizi", "b": "Capita sempre più spesso di avere a che fare con casi di diagnosi errate che causano danni più o meno seri, sino ad arrivare, nelle situazioni più gravi, alla perdita della vita. Le tipologie di errori medici che possono arrecare danno alla"}, {"t": "Risarcimento da trasfusione di sangue infetto", "u": "/servizi/risarcimento-da-trasfusione-sangue-infetto.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "Servizi", "b": "In afferenza ai numerosi casi di contagio da HCV, HBV, HIV derivanti da trattamento medico ascrivibile a : operazione chirurgica con trasfusione di sangue ; operazione chirurgica senza trasfusione di sangue ; trasfusione di sangue o emoderi"}, {"t": "Adesione", "u": "/associazione/adesione.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "L'associazione", "b": "Per aderire alla Associazione CEDIM, in difesa del malato, occorre compilare in ogni sua parte il modulo di adesione ed inviarlo direttamente cliccando sull'apposito tasto. Scarica Modulo Adesione Qui"}, {"t": "Codice etico", "u": "/associazione/codice-etico.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "L'associazione", "b": "Con il presente Codice Etico, l'Associazione CEDIM intende formalmente adottare i principi di legittimità, congruità, trasparenza e comportamento cui improntare la propria condotta. Tale impegno è diretto a determinare importanti riflessi s"}, {"t": "Sedi operative", "u": "/associazione/sedi-operative.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "L'associazione", "b": "Elenco delle principali sedi operative della Corte Europea dei Diritti del Malato (CEDIM) Sede principale - Roma (RM) , Via Romeo Romei n. 26, CAP 00136, Tel. 06 8687 2978 Sede provinciale - Pescara (PE) , V.le Pindaro n. 238, CAP 65127, Te"}, {"t": "Staff tecnico scientifico", "u": "/associazione/staff-tecnico-scientifico.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "L'associazione", "b": "Principali membri del team tecnico-scientifico dell'Associazione CEDIM per i diritti del malato. AREA LEGALE: Avv. Domenico Martinelli Avv. Massimiliano De Luca Avv. Antonello Lucangeli Avv. Vincenzo Dragone AREA MEDICO-LEGALE: Dott. Prof. "}, {"t": "Partners di CEDIM", "u": "/associazione/partners-cedim.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "L'associazione", "b": "Enti ed associazioni di caratura nazionale hanno aderito al progetto CEDIM fornendo supporto di carattere tecnico-scientifico ed organizzativo. Tra i principali sostenitori dell'associazione riteniamo opportuno menzionare: ESAARCO CISAL FAS"}, {"t": "Normativa", "u": "/associazione/normativa.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "Normativa", "b": "Il Ministero della salute, attraverso l’Ufficio 4 della Direzione generale della vigilanza sugli enti e della sicurezza della cure, eroga gli indennizzi ai soggetti danneggiati in modo irreversibile da vaccinazioni, trasfusioni e somministr"}, {"t": "News", "u": "/associazione/news.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "News", "b": "Muore in ospedale, maxi risarcimento da 1 milione di euro alla famiglia \"Inadeguata assistenza post intervento\" . L'Ulss 4 Alto Vicentino «è stata condannata dal Tribunale di Verona a risarcire la famiglia di un paziente, morto in seguito a"}, {"t": "Blog", "u": "/associazione/blog.php", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "Blog", "b": "Risarcimento danni sanitari: guida pratica completa Scopri come richiedere il risarcimento danni sanitari: documenti, tempi, perizia medico-legale e strategia per tutelare i tuoi diritti. Leggi tutto: Risarcimento danni sanitari: guida prat"}, {"t": "Muore dopo l’intervento, chiesti 900 mila euro di risarcimento al medico", "u": "/associazione/news-articolo.php?slug=31-muore-dopo-l-intervento-chiesti-900-mila-euro-di-risarcimento-al-medico", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "News", "b": "La procura contabile chiede al medico di risarcire l'azienda sanitaria L’Asl2, chiamata a rispondere in solido dal giudice penale, aveva pagato la provvisionale di 900 mila euro prima della sentenza d’appello . Ora, la procura contabile chi"}, {"t": "900 mila euro il maxi risarcimento richiesto dalla procura della Corte dei Conti della Liguria", "u": "/associazione/news-articolo.php?slug=40-900-mila-euro-il-maxi-risarcimento-richiesto-dalla-procura-della-corte-dei-conti-della-liguria", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "News", "b": "Cairo Montenotte. Ammonta a 900 mila euro il maxi risarcimento richiesto dalla procura della Corte dei Conti della Liguria ad Andrea Piccardo, all’epoca dei fatti primario all’ospedale di Cario Montenotte, che lo scorso dicembre è stato con"}, {"t": "Neonato disabile \"colpa dei medici\". Risarcimento da un milione di euro", "u": "/associazione/news-articolo.php?slug=41-neonato-disabile-colpa-dei-medici-risarcimento-da-un-milione-di-euro", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "News", "b": "Il bimbo era nato a Novi in arresto cardiaco per via del cordone stretto al collo Otterranno un milione di euro come risarcimento i genitori di un neonato che venne alla luce nel 2006 all'ospedale di Novi Ligure con un grave handicap. Soldi"}, {"t": "Manager invalido, dopo l'intervento. Medico risarcisce", "u": "/associazione/news-articolo.php?slug=42-manager-invalido-dopo-l-intervento-medico-risarcisce", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "News", "b": "VICENZA. Un medico e la struttura privata sono stati condannati a risarcire con poco meno di 100 mila euro un manager vicentino, rimasto parzialmente invalido dopo un intervento chirurgico. Lo ha stabilito il tribunale di Vicenza, che ha ra"}, {"t": "Rieti, donna morì dopo diagnosi errata: Asl condannata a risarcire i familiari", "u": "/associazione/news-articolo.php?slug=43-rieti-donna-mori-dopo-diagnosi-errata-asl-condannata-a-risarcire-i-familiari", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "News", "b": "RIETI - Morì nel 2010 per le complicazioni insorte dopo una diagnosi errata che la costrinse ad affrontare tre interventi chirurgici e un calvario ospedaliero durato due anni. Per quella vicenda, risalente al maggio del 2008, il tribunale d"}, {"t": "Trani, meningite: ASL risarcisce 2 milioni", "u": "/associazione/news-articolo.php?slug=44-trani-meningite-asl-risarcisce-2-milioni", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "News", "b": "Il ragazzo è morto a 34 anni nel 2005, dopo una vita trascorsa in stato vegetativo. Una precedente sentenza aveva stabilito il nesso tra la vaccinazione antivaiolo riconoscendo la negligenza dei medici di GIOVANNI DI BENEDETTO Articolo del "}, {"t": "Lo Stato condannato per i ritardi dei risarcimenti", "u": "/associazione/news-articolo.php?slug=45-lo-stato-condannato-per-i-ritardi-dei-risarcimenti", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "News", "b": ": dovrà oltre 10 milioni di euro a chi è stato contagiato da Hiv, epatiti B e C dopo emotrasfusioni. Monchiero, Sc: \"Sentenza va applicata, ora le autorità competenti paghino\". Il ministero della Salute: \"Strasburgo ha riconosciuto il nostr"}, {"t": "Operata, errore dei medici forbici nell'addome per 9 anni", "u": "/associazione/news-articolo.php?slug=46-operata-errore-dei-medici-forbici-nell-addome-per-9-anni", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "News", "b": "ROMA - Per nove anni è vissuta con un paio di forbici chirurgiche nella pancia. Anna Maria Giornello, romana di 63 anni, si è portata dentro diciotto centimetri di acciaio tedesco ben affilato e rotto su un lato, che avrebbe potuto ucciderl"}, {"t": "Malata di epatite dopo la trasfusione", "u": "/associazione/news-articolo.php?slug=47-malata-di-epatite-dopo-la-trasfusione", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "News", "b": "«Il Ministero paghi 400mila euro» Il dicastero condannato in primo grado per danni morali e materiali. Sarebbero settemila i contagiati da sangue infetto tra gli anni ‘70 e ‘90 in attesa di risarcimento Quattrocentomila euro: tanto potrebbe"}, {"t": "Muore in ospedale, maxi risarcimento da 1 milione di euro alla famiglia", "u": "/associazione/news-articolo.php?slug=48-muore-in-ospedale-maxi-risarcimento-da-1-milione-di-euro-alla-famiglia", "d": "Associazione per la difesa medica e legale dei diritti del malato e delle vittime di malasanità, negligenza medica, trasfusioni infette, diagnosi errata, e altr", "c": "News", "b": "\"Inadeguata assistenza post intervento\" . L'Ulss 4 Alto Vicentino «è stata condannata dal Tribunale di Verona a risarcire la famiglia di un paziente, morto in seguito a un intervento chirurgico, per oltre un milione di euro . Non onorando l"}, {"t": "Diritto ad un giusto risarcimento", "u": "/associazione/blog-articolo.php?slug=33-diritto-ad-un-giusto-risarcimento", "d": "Diritti della vittima di malasanita e percorso corretto per ottenere un risarcimento giusto con supporto medico-legale.", "c": "Blog", "b": "Quotidianamente molti pazienti subiscono conseguenze gravi a causa di errori in ambito sanitario. In questi casi, conoscere il diritto ad un giusto risarcimento e fondamentale per ottenere tutela concreta, sia sul piano personale sia sul pi"}, {"t": "Risarcimento del danno per errata diagnosi", "u": "/associazione/blog-articolo.php?slug=34-risarcimento-del-danno-per-errata-diagnosi", "d": "Errata diagnosi: quando si puo chiedere il risarcimento, quali prove servono e come impostare la richiesta in modo efficace.", "c": "Blog", "b": "Capita sempre più spesso di avere a che fare con casi di diagnosi errate che causano danni più o meno seri, sino ad arrivare, nelle situazioni più gravi, alla perdita della vita. Le tipologie di errori medici che possono arrecare danno alla"}, {"t": "Per le vittime di malasanita", "u": "/associazione/blog-articolo.php?slug=35-per-le-vittime-di-malasanita", "d": "Guida per le vittime di malasanita: tutela dei diritti, documenti necessari e azioni utili per ottenere giustizia.", "c": "Blog", "b": "Questo articolo e dedicato alle vittime di malasanita e alle loro famiglie. Dopo un evento sanitario grave, e normale sentirsi confusi e disorientati, ma conoscere i propri diritti aiuta a trasformare una fase di sofferenza in un percorso d"}, {"t": "Danno biologico e risarcimento: guida completa", "u": "/associazione/blog-articolo.php?slug=36-danno-biologico-risarcimento-guida-completa", "d": "Danno biologico: come funziona il risarcimento danni, quali documenti preparare e come velocizzare la pratica.", "c": "Blog", "b": "Il danno biologico e il relativo risarcimento danni sono tra i temi piu richiesti da chi subisce conseguenze fisiche o psichiche dopo un errore sanitario. In questa guida trovi un percorso pratico per capire quando spetta il risarcimento e "}, {"t": "Risarcimento danni malasanita: come ottenerlo", "u": "/associazione/blog-articolo.php?slug=37-risarcimento-danni-malasanita-come-ottenere", "d": "Risarcimento danni malasanita: tempi, prove e strategia per impostare una richiesta completa e credibile.", "c": "Blog", "b": "Il risarcimento danni malasanita richiede metodo, prove corrette e una strategia chiara. Molte pratiche si bloccano non per mancanza di ragioni, ma per impostazione incompleta della domanda. Quando e possibile chiedere il risarcimento In pr"}, {"t": "Errore medico: cosa fare subito", "u": "/associazione/blog-articolo.php?slug=38-errore-medico-cosa-fare-subito", "d": "Errore medico: primi passi, cartella clinica, prove utili e consigli pratici per tutelare i tuoi diritti.", "c": "Blog", "b": "Dopo un errore medico , i primi giorni sono cruciali. Agire in modo ordinato permette di tutelare i tuoi diritti ed evitare che elementi utili vadano persi. Primi 5 passi operativi richiedi copia integrale della cartella clinica; conserva r"}, {"t": "Trasfusione sangue infetto: risarcimento e diritti", "u": "/associazione/blog-articolo.php?slug=39-trasfusione-sangue-infetto-risarcimento", "d": "Trasfusione sangue infetto: differenza tra indennizzo e risarcimento, documenti necessari e tempi da rispettare.", "c": "Blog", "b": "I casi di trasfusione sangue infetto richiedono una gestione legale e medico-legale precisa. Oltre al profilo sanitario, e centrale distinguere tra indennizzo pubblico e vero risarcimento del danno. Indennizzo e risarcimento: non sono la st"}, {"t": "Risarcimento danni sanitari: guida pratica completa", "u": "/associazione/blog-articolo.php?slug=40-risarcimento-danni-sanitari-guida-pratica", "d": "Come ottenere il risarcimento danni sanitari con prove corrette, perizia medico-legale e strategia operativa.", "c": "Blog", "b": "La richiesta di risarcimento danni sanitari richiede una preparazione precisa. Quando un paziente subisce un peggioramento per errore, ritardo diagnostico o trattamento inadeguato, e fondamentale costruire un percorso tecnico solido fin dal"}, {"t": "Avvocati per malasanita: quando contattarli e perche", "u": "/associazione/blog-articolo.php?slug=41-avvocati-per-malasanita-quando-contattarli", "d": "Quando rivolgersi ad avvocati per malasanita e quali documenti portare per una tutela efficace.", "c": "Blog", "b": "Molte famiglie cercano avvocati per malasanita solo dopo mesi di incertezza. In realta, una consulenza precoce aiuta a evitare errori nella raccolta prove e migliora la qualita della richiesta risarcitoria. Avvocati per malasanita e strateg"}, {"t": "Errore medico risarcimento: cosa dimostrare per vincere", "u": "/associazione/blog-articolo.php?slug=42-errore-medico-risarcimento-cosa-dimostrare", "d": "Guida pratica su prove, perizia e nesso causale nei casi di errore medico con richiesta di risarcimento.", "c": "Blog", "b": "Quando si parla di errore medico risarcimento, la domanda principale e una: cosa bisogna dimostrare davvero. Non basta un esito negativo: serve provare la condotta sanitaria non corretta e il nesso con il danno subito. Errore medico: prove "}, {"t": "Trasfusioni sangue infetto: risarcimento, tempi e diritti", "u": "/associazione/blog-articolo.php?slug=43-trasfusioni-sangue-infetto-risarcimento-tempi", "d": "Trasfusioni sangue infetto: differenze tra indennizzo e risarcimento, tempi e documenti necessari.", "c": "Blog", "b": "Nei casi di trasfusioni sangue infetto, i profili sanitari e legali si intrecciano in modo complesso. Capire subito differenze tra indennizzo e risarcimento e il primo passo per non perdere diritti importanti. Risarcimento del danno da tras"}, {"t": "Malasanita: a chi rivolgersi subito per tutelarsi", "u": "/associazione/blog-articolo.php?slug=44-malasanita-a-chi-rivolgersi-subito", "d": "Malasanita a chi rivolgersi: percorso pratico per raccogliere prove e impostare la richiesta risarcitoria.", "c": "Blog", "b": "Una delle ricerche piu frequenti e malasanita a chi rivolgersi. In momenti di stress e facile affidarsi al primo parere, ma per tutelarsi serve una valutazione integrata medico legale e giuridica. Malasanita: a chi rivolgersi per il risarci"}, {"t": "Perizia medico legale risarcimento: guida essenziale", "u": "/associazione/blog-articolo.php?slug=45-perizia-medico-legale-risarcimento-guida", "d": "Perizia medico legale: come funziona e perche e decisiva nei casi di risarcimento sanitario.", "c": "Blog", "b": "La perizia medico legale e spesso il cuore di una pratica di risarcimento. Un documento ben costruito traduce il linguaggio clinico in elementi utili per giudice, assicurazione o struttura sanitaria. Quali elementi servono per una pratica c"}, {"t": "Risarcimento epatite C da trasfusione: cosa sapere", "u": "/associazione/blog-articolo.php?slug=46-risarcimento-epatite-c-da-trasfusione", "d": "Epatite C da trasfusione: prove, nesso causale e voci di danno per una richiesta risarcitoria completa.", "c": "Blog", "b": "Nei casi di risarcimento epatite C da trasfusione, la prova medica e la gestione dei tempi hanno un peso decisivo. Una pratica impostata correttamente aumenta le probabilita di riconoscimento del danno. Quali elementi servono per una pratic"}, {"t": "Denuncia per malasanita: come fare senza errori", "u": "/associazione/blog-articolo.php?slug=47-denuncia-per-malasanita-come-fare", "d": "Come presentare una denuncia per malasanita evitando errori e scegliendo la tutela piu adatta.", "c": "Blog", "b": "La denuncia per malasanita non e un passaggio automatico uguale per tutti. Prima di agire bisogna capire obiettivi, prove disponibili e strada piu adatta tra tutela penale, civile o stragiudiziale. Quali elementi servono per una pratica cre"}, {"t": "Risarcimento danno biologico e morale: guida operativa", "u": "/associazione/blog-articolo.php?slug=48-risarcimento-danno-biologico-e-morale", "d": "Criteri pratici per quantificare danno biologico e morale nei casi di responsabilita sanitaria.", "c": "Blog", "b": "Nel contenzioso sanitario si parla spesso di risarcimento danno biologico e morale, ma i due profili vanno distinti e documentati con metodo per ottenere una valutazione completa. Quali elementi servono per una pratica credibile Per ottener"}, {"t": "Risarcimento danni ospedale: responsabilita e prove", "u": "/associazione/blog-articolo.php?slug=49-risarcimento-danni-ospedale-responsabilita", "d": "Quando risponde l ospedale e come impostare una richiesta di risarcimento con documenti solidi.", "c": "Blog", "b": "Quando il danno nasce da carenze organizzative, ritardi o errori di reparto, il tema centrale e la responsabilita della struttura. Una strategia documentale chiara rafforza la richiesta di risarcimento danni ospedale. Quali elementi servono"}];

  /* ---------- Ricerca: errori di battitura, sinonimi, radici delle parole ---------- */
  function norm(s) {
    return (s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '')
      .replace(/[’']/g, ' ').replace(/[^a-z0-9 ]+/g, ' ').replace(/\s+/g, ' ').trim();
  }
  var STOP = {};
  ('il lo la i gli le un uno una di a da in con su per tra fra e ed o od che non mi ti si ci vi ne del dello della dei degli delle al allo alla ai agli alle ' +
   'dal dallo dalla dai dagli dalle nel nello nella nei negli nelle sul sullo sulla sui sugli sulle come cosa sono ho ha hai abbiamo hanno devo deve posso puo ' +
   'vorrei voglio mio mia miei mie tuo tua suo sua quale quali quando chi perche fare faccio fatto essere stato stata sto sta molto tanto anche ma se ' +
   'nell dell all sull dall coll questo questa quello quella cui gia ancora poi piu meno bene buongiorno salve ciao grazie prego aiuto aiutare informazioni info vorremmo avere avete fate ' +
   'qualcosa qualcuno niente nulla tutto tutti era sia sei siamo siete io tu lui lei noi voi loro me te una uno ad ieri oggi domani').split(' ').forEach(function (w) { STOP[w] = 1; });

  /* parole diverse con lo stesso significato -> parola usata nelle domande */
  var SINONIMI = {
    assicurazioni: 'assicurazione', compagnia: 'assicurazione', polizza: 'assicurazione',
    dottore: 'medico', medici: 'medico', chirurgo: 'medico', ospedali: 'ospedale', clinica: 'ospedale', operazione: 'intervento', operato: 'intervento', sbagliata: 'errore', sbaglio: 'errore', errori: 'errore',
    costi: 'costo', prezzi: 'costo', prezzo: 'costo', parcella: 'costo', onorario: 'costo', pagare: 'costo', gratuito: 'costo', gratis: 'costo', tariffa: 'costo',
    telefonare: 'chiamare', chiamo: 'chiamare', telefono: 'chiamare', cellulare: 'chiamare', numero: 'chiamare',
    aperti: 'orari', apertura: 'orari', chiusi: 'orari', ore: 'orari', orario: 'orari',
    indirizzo: 'dove', trovate: 'dove', sede: 'dove', ufficio: 'dove', arrivare: 'dove',
    whatsup: 'whatsapp', watsapp: 'whatsapp', wapp: 'whatsapp', messaggio: 'whatsapp',
    morta: 'morto', morti: 'morto', deceduta: 'morto', decesso: 'morto', mancato: 'morto', scomparso: 'morto',
    eredi: 'eredita', erede: 'eredita', testamento: 'eredita', successione: 'eredita',
    socio: 'adesione', iscrivermi: 'adesione', iscriversi: 'adesione', aderire: 'adesione', tessera: 'adesione', quota: 'adesione',
    sangue: 'trasfusione', trasfusioni: 'trasfusione', infetto: 'trasfusione', infettato: 'contagio', contagiato: 'contagio', hiv: 'contagio', hbv: 'contagio',
    hcv: 'epatite', diagnosticato: 'diagnosi', diagnostico: 'diagnosi', ritardo: 'ritardata', tardi: 'ritardata',
    infermiere: 'medico', infermieri: 'medico', sanitari: 'medico', sanitario: 'medico', ginecologo: 'medico', dentista: 'medico', pediatra: 'medico',
    asl: 'ospedale', policlinico: 'ospedale', reparto: 'ospedale', ricovero: 'ospedale', ricoverato: 'ospedale',
    perito: 'perizia', consulente: 'perizia', neonata: 'neonato', nato: 'neonato', gravidanza: 'parto',
    malpractice: 'malpratica', negligenza: 'malpratica', imperizia: 'malpratica', indennizzo: 'risarcimento', rimborso: 'risarcimento', risarcire: 'risarcimento'
  };

  function radice(w) {
    if (w.length <= 4) return w;
    return w.replace(/(zioni|zione|menti|mento|mente|ando|endo|ato|ata|ati|ate|ito|ita|iti|ite|are|ere|ire|i|e|a|o)$/, '');
  }
  function lev(a, b, max) {
    if (Math.abs(a.length - b.length) > max) return max + 1;
    var prev = [], cur, i, j;
    for (j = 0; j <= b.length; j++) prev[j] = j;
    for (i = 1; i <= a.length; i++) {
      cur = [i];
      var best = i;
      for (j = 1; j <= b.length; j++) {
        cur[j] = Math.min(prev[j] + 1, cur[j - 1] + 1, prev[j - 1] + (a.charAt(i - 1) === b.charAt(j - 1) ? 0 : 1));
        if (cur[j] < best) best = cur[j];
      }
      if (best > max) return max + 1;
      prev = cur;
    }
    return prev[b.length];
  }
  function parole(s) {
    return norm(s).split(' ').filter(function (w) { return w.length > 1 && !STOP[w]; });
  }
  function prepara(testo) {
    var set = {};
    parole(testo).forEach(function (w) {
      set[w] = 1; set[radice(w)] = 1;
      if (SINONIMI[w]) { set[SINONIMI[w]] = 1; set[radice(SINONIMI[w])] = 1; }
    });
    return set;
  }
  FAQ.forEach(function (f) { f.forte = prepara(f.q + ' ' + f.k); f.debole = prepara(f.a); });
  INDICE.forEach(function (p) { p.forte = prepara(p.t); p.medio = prepara(p.d); p.debole = prepara(p.b); });

  /* quanto una parola cercata corrisponde a un insieme di parole */
  function vale(w, set) {
    if (set[w]) return 1;
    var r = radice(w);
    if (r.length > 3 && set[r]) return 0.9;
    if (w.length < 5) return 0;
    var max = w.length >= 8 ? 2 : 1, k;
    for (k in set) {
      if (k.length < 4) continue;
      if (lev(w, k, max) <= max) return 0.7;
    }
    return 0;
  }
  /* vocabolario dell'assistente: serve a correggere le parole scritte male */
  var VOCAB = {};
  FAQ.forEach(function (f) { parole(f.q + ' ' + f.k).forEach(function (w) { VOCAB[w] = 1; }); });
  Object.keys(SINONIMI).forEach(function (w) { VOCAB[w] = 1; VOCAB[SINONIMI[w]] = 1; });
  function correggi(w) {
    if (VOCAB[w] || w.length < 4 || /\d/.test(w)) return w;
    var max = w.length >= 8 ? 2 : 1, best = w, bestD = max + 1, k, d;
    for (k in VOCAB) {
      if (k.length < 4) continue;
      d = lev(w, k, max);
      if (d < bestD) { bestD = d; best = k; }
    }
    return best;
  }
  function chiavi(testo) {
    var out = [];
    parole(testo).forEach(function (w) {
      w = correggi(w);
      var s = SINONIMI[w] || w;
      if (out.indexOf(s) < 0) out.push(s);
    });
    return out;
  }
  function cercaFaq(testo) {
    var q = chiavi(testo);
    if (!q.length) return [];
    return FAQ.map(function (f) {
      var p = 0, trovate = 0;
      q.forEach(function (w) {
        var v = Math.max(vale(w, f.forte) * 3, vale(w, f.debole));
        if (v > 0) trovate++;
        p += v;
      });
      p = p * (0.6 + 0.4 * trovate / q.length);
      return { f: f, p: p };
    }).filter(function (r) { return r.p >= 2; }).sort(function (a, b) { return b.p - a.p; }).slice(0, 3);
  }
  function cercaArticoli(testo, escludi) {
    var q = chiavi(testo);
    if (!q.length) return [];
    escludi = escludi || [];
    return INDICE.map(function (a) {
      var p = 0;
      q.forEach(function (w) { p += Math.max(vale(w, a.forte) * 3, vale(w, a.medio) * 2, vale(w, a.debole)); });
      return { a: a, p: p };
    }).filter(function (r) { return r.p >= 2.4 && escludi.indexOf(r.a.u) < 0; })
      .sort(function (x, y) { return y.p - x.p; }).slice(0, 4);
  }

  /* ---------- Domande suggerite in base alla pagina ---------- */
  function temaPagina() {
    var p = (location.pathname || '').toLowerCase();
    var mappa = [
      [/trasfusion|epatite|sangue/, 'trasfusioni'],
      [/diagnosi/, 'diagnosi'],
      [/danno-biologico|risarcimento|perizia|avvocati-per/, 'risarcimento'],
      [/malpratica|malasanita|errore-medico|denuncia|ospedale|news/, 'malasanita'],
      [/adesione|contatt|privacy|funzionamento/, 'contatti'],
      [/chi-siamo|codice-etico|sedi|staff|partners/, 'cedim'],
      [/domande-frequenti/, 'malasanita']
    ];
    for (var i = 0; i < mappa.length; i++) if (mappa[i][0].test(p)) return mappa[i][1];
    return '';
  }
  var IN_EVIDENZA = ['Penso di aver subito un errore medico: cosa faccio?', 'Come funziona il primo contatto?', 'Ho contratto un\u2019infezione da trasfusione'];
  function domandePagina() {
    var t = temaPagina();
    var lista = t ? FAQ.filter(function (f) { return f.c === t; }) : FAQ.filter(function (f) { return IN_EVIDENZA.indexOf(f.q) >= 0; });
    return lista.slice(0, 3);
  }

  /* ---------- Stile ---------- */
  var css = '' +
    '.cedim-va{--va-navy:#1c2b3a;--va-gold:#b8862b;--va-ink:#1f2933;--va-muted:#5b6672;position:fixed;right:22px;bottom:58px;z-index:99990;font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;transition:opacity .25s ease,transform .25s ease}' +
    '.cedim-va *{box-sizing:border-box}' +
    '.cedim-va .va-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}' +
    '.cedim-va__launcher{display:flex;align-items:center;gap:10px;border:2px solid var(--va-gold);background:var(--va-navy);color:#fff;border-radius:999px;padding:8px 18px 8px 8px;cursor:pointer;box-shadow:0 10px 28px rgba(16,24,33,.35);font:600 14px/1 Poppins,system-ui,sans-serif;transition:transform .2s ease;margin-left:auto}' +
    '.cedim-va__launcher:hover{transform:translateY(-2px)}' +
    '.cedim-va__launcher:focus-visible,.cedim-va button:focus-visible,.cedim-va a:focus-visible,.cedim-va input:focus-visible{outline:3px solid #f2c46d;outline-offset:2px}' +
    '.cedim-va__avatar{width:40px;height:40px;border-radius:50%;background:#fff url(' + JSON.stringify(url('/assets/images/logo-CEDIM-solo-simbolo-200px.png')) + ') center/88% no-repeat;flex:0 0 auto}' +
    '.cedim-va__panel{position:absolute;right:0;bottom:0;width:390px;max-width:calc(100vw - 24px);height:min(620px,calc(100vh - 90px));background:#fff;border-radius:14px;box-shadow:0 24px 60px rgba(16,24,33,.38);display:none;flex-direction:column;overflow:hidden;border:1px solid rgba(28,43,58,.12)}' +
    '.cedim-va.is-open .cedim-va__panel{display:flex}.cedim-va.is-open .cedim-va__launcher,.cedim-va.is-open .cedim-va__bubble{display:none}' +
    '.cedim-va__head{background:var(--va-navy);color:#fff;padding:14px 14px 12px 16px;display:flex;align-items:center;gap:12px;border-bottom:3px solid var(--va-gold)}' +
    '.cedim-va__head strong{display:block;font:400 19px/1.2 "Playfair Display",Georgia,serif;color:#fff}' +
    '.cedim-va__head span{display:block;font-size:12px;color:rgba(255,255,255,.78);margin-top:2px}' +
    '.cedim-va__close{margin-left:auto;background:transparent;border:0;color:#fff;font-size:26px;line-height:1;cursor:pointer;padding:4px 8px}' +
    '.cedim-va__body{flex:1;overflow-y:auto;padding:14px;background:#f6f4ef;-webkit-overflow-scrolling:touch}' +
    '.cedim-va__msg{max-width:92%;margin:0 0 10px;padding:10px 13px;border-radius:12px;font-size:14px;line-height:1.5;color:var(--va-ink);background:#fff;box-shadow:0 1px 2px rgba(0,0,0,.06)}' +
    '.cedim-va__msg--me{margin-left:auto;background:var(--va-navy);color:#fff}' +
    '.cedim-va__msg b{color:var(--va-navy)}' +
    '.cedim-va__links{display:flex;flex-wrap:wrap;gap:6px;margin-top:9px}' +
    '.cedim-va__links a{display:inline-block;padding:6px 10px;border-radius:6px;border:1px solid var(--va-gold);color:var(--va-navy)!important;background:#fffaf0;font-size:12.5px;font-weight:600;text-decoration:none!important;line-height:1.3}' +
    '.cedim-va__links a:hover{background:var(--va-gold);color:#fff!important}' +
    '.cedim-va__arts{list-style:none;margin:8px 0 0;padding:0}' +
    '.cedim-va__arts li{margin:0 0 6px;padding:0;list-style:none}' +
    '.cedim-va__arts a{display:block;padding:8px 10px;border-radius:8px;background:#fbfaf7;border:1px solid #e6e1d6;text-decoration:none!important;color:var(--va-ink)!important}' +
    '.cedim-va__arts a:hover{border-color:var(--va-gold);background:#fffaf0}' +
    '.cedim-va__arts small{display:block;font-size:10.5px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--va-gold)}' +
    '.cedim-va__arts span{display:block;font-size:13px;font-weight:600;line-height:1.35;color:var(--va-navy)}' +
    '.cedim-va__chips{display:flex;flex-wrap:wrap;gap:6px;margin:4px 0 10px}' +
    '.cedim-va__chip{border:1px solid rgba(28,43,58,.25);background:#fff;color:var(--va-navy);border-radius:999px;padding:6px 11px;font:600 12.5px/1.25 Poppins,system-ui,sans-serif;cursor:pointer;text-align:left}' +
    '.cedim-va__chip:hover{border-color:var(--va-gold);background:#fffaf0}' +
    '.cedim-va__chip--q{border-radius:8px;width:100%;font-weight:500}' +
    '.cedim-va__form{display:flex;gap:8px;padding:10px;border-top:1px solid #e6e1d6;background:#fff}' +
    '.cedim-va__form input{flex:1;min-width:0;border:1px solid #cfd5db;border-radius:8px;padding:10px 12px;font:16px/1.2 Poppins,system-ui,sans-serif;color:var(--va-ink)}' +
    '.cedim-va__form button{border:0;background:var(--va-gold);color:#fff;border-radius:8px;padding:0 14px;font:600 14px Poppins,system-ui,sans-serif;cursor:pointer}' +
    '.cedim-va__note{font-size:11px;color:var(--va-muted);text-align:center;padding:0 10px 8px;background:#fff}' +
    /* fumetto di saluto */
    '.cedim-va__bubble{position:absolute;right:0;bottom:calc(100% + 12px);width:300px;max-width:calc(100vw - 24px);background:#fff;border-radius:14px;box-shadow:0 16px 40px rgba(16,24,33,.30);border:1px solid rgba(28,43,58,.12);padding:14px 14px 10px;display:none;animation:cedimVaIn .35s ease}' +
    '.cedim-va__bubble::after{content:"";position:absolute;right:26px;bottom:-8px;width:16px;height:16px;background:#fff;transform:rotate(45deg);border-right:1px solid rgba(28,43,58,.12);border-bottom:1px solid rgba(28,43,58,.12)}' +
    '.cedim-va.has-bubble .cedim-va__bubble{display:block}' +
    '.cedim-va__bubble p{margin:0 22px 8px 0;font-size:14px;line-height:1.45;color:var(--va-ink)}' +
    '.cedim-va__bubble p b{color:var(--va-navy)}' +
    '.cedim-va__bubble .cedim-va__chips{margin:0}' +
    '.cedim-va__bubble-x{position:absolute;top:6px;right:6px;border:0;background:transparent;color:var(--va-muted);font-size:20px;line-height:1;cursor:pointer;padding:4px 7px}' +
    '@keyframes cedimVaIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}' +
    '@media (max-width:912px){.cedim-va{right:12px;bottom:84px}.cedim-va__launcher{padding:6px}.cedim-va__launcher-label{display:none}.cedim-va__panel{position:fixed;right:8px;left:8px;bottom:80px;width:auto;max-width:none;height:min(560px,calc(100vh - 100px))}.cedim-va__bubble{width:min(290px,calc(100vw - 30px))}.cedim-va__bubble .cedim-va__chip--q:nth-child(n+3){display:none}}' +
    '@media (min-width:913px) and (max-width:1499px),(min-width:913px) and (max-height:859px){.cedim-va__launcher{padding:6px}.cedim-va__launcher .cedim-va__launcher-label{display:none}.cedim-va__launcher:hover .cedim-va__launcher-label{display:inline;padding-right:10px}}' +
    '.cedim-va.is-attesa:not(.is-open){opacity:0;pointer-events:none;transform:translateY(12px)}' +
    '@media (prefers-reduced-motion:reduce){.cedim-va,.cedim-va__bubble,.cedim-va__launcher{animation:none!important;transition:none!important}}' +
    '@media print{.cedim-va{display:none!important}}';

  /* ---------- Interfaccia ---------- */
  function el(tag, cls, html) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (html != null) e.innerHTML = html;
    return e;
  }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function memoria(k, v) {
    try {
      if (v === undefined) return window.sessionStorage.getItem('cedimVa_' + k);
      window.sessionStorage.setItem('cedimVa_' + k, v);
    } catch (e) { return null; }
    return null;
  }

  function init() {
    var st = el('style'); st.textContent = css; document.head.appendChild(st);

    var root = el('div', 'cedim-va');
    root.innerHTML =
      '<div class="cedim-va__bubble" role="dialog" aria-label="Suggerimenti dell’assistente CEDIM">' +
        '<button type="button" class="cedim-va__bubble-x" aria-label="Chiudi suggerimenti">&times;</button>' +
        '<p><b>Posso aiutarti?</b> Ecco le domande più frequenti:</p><div class="cedim-va__chips"></div></div>' +
      '<button type="button" class="cedim-va__launcher" aria-expanded="false" aria-controls="cedim-va-panel">' +
        '<span class="cedim-va__avatar" aria-hidden="true"></span><span class="cedim-va__launcher-label">Hai una domanda?</span>' +
        '<span class="va-sr">Apri l’assistente virtuale CEDIM</span>' +
      '</button>' +
      '<div class="cedim-va__panel" id="cedim-va-panel" role="dialog" aria-label="Assistente virtuale CEDIM">' +
        '<div class="cedim-va__head"><span class="cedim-va__avatar" aria-hidden="true"></span>' +
          '<div><strong>Assistente CEDIM</strong><span>Risposte rapide su associazione, malasanit\u00e0 e articoli</span></div>' +
          '<button type="button" class="cedim-va__close" aria-label="Chiudi">&times;</button></div>' +
        '<div class="cedim-va__body" aria-live="polite"></div>' +
        '<form class="cedim-va__form" autocomplete="off"><label class="va-sr" for="cedim-va-q">Scrivi la tua domanda</label>' +
          '<input id="cedim-va-q" type="text" placeholder="Scrivi una domanda o un argomento…" maxlength="160" />' +
          '<button type="submit">Invia</button></form>' +
        '<div class="cedim-va__note">Assistente automatico: non sostituisce il parere di avvocati e medici.</div>' +
      '</div>';
    document.body.appendChild(root);

    var body = root.querySelector('.cedim-va__body');
    var input = root.querySelector('input');
    var launcher = root.querySelector('.cedim-va__launcher');
    var bubble = root.querySelector('.cedim-va__bubble');
    var started = false;

    function scroll() { body.scrollTop = body.scrollHeight; }
    function linksHtml(l) {
      if (!l || !l.length) return '';
      return '<div class="cedim-va__links">' + l.map(function (x) {
        var h = url(x.h), ext = /^https?:/.test(h);
        return '<a href="' + esc(h) + '"' + (ext ? ' target="_blank" rel="noopener"' : '') + ' data-cedim-cta="assistente">' + esc(x.t) + '</a>';
      }).join('') + '</div>';
    }
    function artsHtml(lista) {
      return '<ul class="cedim-va__arts">' + lista.map(function (r) {
        return '<li><a href="' + esc(url(r.a.u)) + '" data-cedim-cta="assistente_articolo"><small>' + esc(r.a.c) + '</small><span>' + esc(r.a.t) + '</span></a></li>';
      }).join('') + '</ul>';
    }
    function bot(html) { var m = el('div', 'cedim-va__msg', html); body.appendChild(m); scroll(); return m; }
    function io(text) { body.appendChild(el('div', 'cedim-va__msg cedim-va__msg--me', esc(text))); scroll(); }
    function chips(list, cls, dove) {
      var w = dove || el('div', 'cedim-va__chips');
      w.innerHTML = '';
      list.forEach(function (it) {
        var b = el('button', 'cedim-va__chip' + (cls ? ' ' + cls : ''), esc(it.label));
        b.type = 'button';
        b.addEventListener('click', it.go);
        w.appendChild(b);
      });
      if (!dove) { body.appendChild(w); scroll(); }
    }
    function chipDomanda(f) { return { label: f.q, go: function () { apri(true); io(f.q); rispondi(f); } }; }
    function rispondi(f, scritto) {
      bot('<b>' + esc(f.q) + '</b><br>' + esc(f.a) + linksHtml(f.l));
      var gia = (f.l || []).map(function (x) { return x.h; });
      var arts = scritto ? cercaArticoli(scritto, gia) : [];
      cercaArticoli(f.q + ' ' + f.k, gia).forEach(function (r) {
        if (!arts.some(function (x) { return x.a.u === r.a.u; })) arts.push(r);
      });
      arts = arts.slice(0, 2);
      if (arts.length) bot('Articoli che possono esserti utili:' + artsHtml(arts));
      altro();
    }
    function altro() {
      chips([{ label: '← Torna ai temi', go: temi }, { label: 'Parla con CEDIM', go: function () { io('Parla con CEDIM'); bot('Puoi chiamarci o raccontarci il tuo caso:' + linksHtml(CONTATTI)); altro(); } }]);
    }
    function tema(c, nome) {
      io(nome);
      bot('Ecco le domande su <b>' + esc(nome) + '</b>:');
      chips(FAQ.filter(function (f) { return f.c === c; }).map(chipDomanda), 'cedim-va__chip--q');
    }
    function temi() {
      bot('Scegli un argomento oppure scrivi la tua domanda qui sotto, anche con parole tue.');
      chips(TEMI.map(function (t) { return { label: t[1], go: function () { tema(t[0], t[1]); } }; }));
    }
    function start() {
      if (started) return;
      started = true;
      bot('Buongiorno! Sono l’assistente virtuale di <b>CEDIM – Corte Europea dei Diritti del Malato</b>. Ti aiuto a trovare risposte, pagine e articoli del sito.');
      var t = temaPagina(), nome = '';
      TEMI.forEach(function (x) { if (x[0] === t) nome = x[1]; });
      if (nome) {
        bot('Stai leggendo una pagina su <b>' + esc(nome) + '</b>: ecco le domande più utili.');
        chips(FAQ.filter(function (f) { return f.c === t; }).slice(0, 5).map(chipDomanda), 'cedim-va__chip--q');
        bot('Oppure scegli un altro argomento:');
        chips(TEMI.map(function (x) { return { label: x[1], go: function () { tema(x[0], x[1]); } }; }));
      } else {
        temi();
      }
    }
    function nascondiFumetto() { root.classList.remove('has-bubble'); }
    function apri(silenzioso) {
      nascondiFumetto(); memoria('saluto', '1');
      root.classList.add('is-open'); launcher.setAttribute('aria-expanded', 'true');
      start();
      if (!silenzioso) setTimeout(function () { input.focus({ preventScroll: true }); }, 60);
    }
    function chiudi() { root.classList.remove('is-open'); launcher.setAttribute('aria-expanded', 'false'); launcher.focus(); }

    launcher.addEventListener('click', function () { apri(false); });
    root.querySelector('.cedim-va__close').addEventListener('click', chiudi);
    root.querySelector('.cedim-va__bubble-x').addEventListener('click', function () { nascondiFumetto(); memoria('saluto', '1'); });
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      if (root.classList.contains('is-open')) chiudi();
      else if (root.classList.contains('has-bubble')) { nascondiFumetto(); memoria('saluto', '1'); }
    });
    root.querySelector('form').addEventListener('submit', function (e) {
      e.preventDefault();
      var t = input.value.trim();
      if (!t) return;
      input.value = '';
      io(t);
      var r = cercaFaq(t);
      var artsPrima = cercaArticoli(t);
      /* se la domanda trovata c'entra poco e un articolo c'entra molto, prima gli articoli */
      if (artsPrima.length && artsPrima[0].p >= 5 && (!r.length || r[0].p < artsPrima[0].p * 0.6)) {
        bot('Nel sito ho trovato questi articoli e pagine:' + artsHtml(artsPrima));
        if (r.length) {
          bot('Potrebbe interessarti anche:');
          chips(r.slice(0, 2).map(function (x) { return { label: x.f.q, go: function () { io(x.f.q); rispondi(x.f); } }; }), 'cedim-va__chip--q');
        } else { altro(); }
        return;
      }
      if (r.length) {
        rispondi(r[0].f, t);
        if (r.length > 1) {
          bot('Potrebbe interessarti anche:');
          chips(r.slice(1).map(function (x) { return { label: x.f.q, go: function () { io(x.f.q); rispondi(x.f); } }; }), 'cedim-va__chip--q');
        }
        return;
      }
      var arts = cercaArticoli(t);
      if (arts.length) {
        bot('Non ho una risposta pronta, ma nel sito ho trovato questi articoli e pagine:' + artsHtml(arts));
        altro();
        return;
      }
      bot('Non ho trovato una risposta precisa. Prova con parole come “errore medico”, “trasfusione”, “diagnosi” o “orari”, oppure parla direttamente con l’associazione:' + linksHtml(CONTATTI));
      altro();
    });

    /* In home, su schermi stretti, il pulsante compare dopo aver iniziato a scorrere
       (in apertura coprirebbe la quarta scheda delle aree legali). */
    /* nel sito a volte scorre il <body> invece della finestra: si leggono entrambi */
    function scorrimento() {
      return Math.max(window.pageYOffset || 0, document.documentElement.scrollTop || 0, document.body.scrollTop || 0);
    }
    function attesa() {
      var home = document.body.classList.contains('cedim-page-home');
      var w = window.innerWidth || 0;
      root.classList.toggle('is-attesa', home && w > 912 && w < 1200 && scorrimento() < 120);
    }
    attesa();
    document.addEventListener('scroll', attesa, { passive: true, capture: true });
    window.addEventListener('resize', attesa);

    /* Fumetto "Posso aiutarti?": una volta per visita, dopo qualche secondo */
    chips(domandePagina().map(chipDomanda), 'cedim-va__chip--q', bubble.querySelector('.cedim-va__chips'));
    if (!memoria('saluto')) {
      setTimeout(function () {
        if (root.classList.contains('is-open') || memoria('saluto')) return;
        if (root.classList.contains('is-attesa')) {
          var aspetta = function () {
            if (root.classList.contains('is-attesa')) return;
            document.removeEventListener('scroll', aspetta, true);
            if (!root.classList.contains('is-open') && !memoria('saluto')) { root.classList.add('has-bubble'); memoria('saluto', '1'); }
          };
          document.addEventListener('scroll', aspetta, { passive: true, capture: true });
          return;
        }
        root.classList.add('has-bubble');
        memoria('saluto', '1');
        if ((window.innerWidth || 0) <= 912) setTimeout(nascondiFumetto, 15000);
      }, SALUTO_DOPO_MS);
    }

    window.cedimAssistenteApri = function () { apri(false); };
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
