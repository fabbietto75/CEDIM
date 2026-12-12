<?php
declare(strict_types=1);
/* Dati del sito CEDIM. Mappa iniziale delle parole chiave (dal foglio "Mappa parole chiave ASOR e CEDIM").
   Formato: area => [ [priorità, tipo, uso, pagina, [parole...]], ... ] */

function sito_parole_mappa(): array
{
    $guida37 = '/associazione/blog/37-risarcimento-danni-malasanita-come-ottenere.html';
    $guida38 = '/associazione/blog/38-errore-medico-cosa-fare-subito.html';
    return [
        'Associazione' => [
            ['A', 'Scelta avvocato', 'SEO', '/', ['associazione vittime malasanità', 'associazione diritti del malato', 'tutela diritti del malato', 'associazione malasanità roma', 'sportello malasanità']],
        ],
        'Malasanità' => [
            ['A', 'Informativa', 'Entrambi', $guida37, ['risarcimento danni malasanità come ottenere', 'malasanità cosa fare', 'malasanità a chi rivolgersi', 'risarcimento danni ospedale']],
            ['A', 'Urgente', 'Entrambi', $guida38, ['errore medico cosa fare', 'come richiedere la cartella clinica', 'denuncia per malasanità come fare', 'prescrizione malasanità']],
            ['A', 'Novità di legge', 'SEO', 'Nuova pagina: legge Gelli-Bianco 2026', ['legge gelli bianco 2026', 'atp malasanità 696 bis', 'mediazione malasanità', 'assicurazione ospedale risarcimento']],
            ['A', 'Informativa', 'SEO', '/associazione/blog/45-perizia-medico-legale-risarcimento-guida.html', ['perizia medico legale malasanità', 'consulenza medico legale costo', 'nesso causale malasanità']],
            ['B', 'Informativa', 'SEO', '/associazione/blog/48-risarcimento-danno-biologico-e-morale.html', ['risarcimento danno biologico malasanità', 'quanto vale un risarcimento per malasanità', 'tabella unica nazionale malasanità']],
        ],
        'Errata diagnosi' => [
            ['A', 'Urgente', 'Entrambi', '/servizi/errata-diagnosi.html', ['errata diagnosi risarcimento', 'diagnosi tardiva tumore risarcimento', 'diagnosi sbagliata cosa fare', 'ritardo diagnosi risarcimento']],
        ],
        'Errori chirurgici e parto' => [
            ['A', 'Urgente', 'Entrambi', 'Nuova pagina: errori in sala operatoria', ['errore chirurgico risarcimento', 'garza dimenticata intervento', 'danni da parto risarcimento', 'errore durante il parto avvocato']],
        ],
        'Infezioni ospedaliere' => [
            ['A', 'Urgente', 'Entrambi', 'Nuova pagina: errori in sala operatoria', ['infezione ospedaliera risarcimento']],
        ],
        'Trasfusioni' => [
            ['A', 'Urgente', 'Entrambi', '/servizi/risarcimento-da-trasfusione-sangue-infetto.html', ['risarcimento trasfusione sangue infetto', 'epatite c da trasfusione risarcimento', 'indennizzo legge 210/92', 'hiv da trasfusione risarcimento']],
        ],
        'Decessi' => [
            ['B', 'Urgente', 'SEO', 'Nuova pagina: morte in ospedale, diritti dei familiari', ['morte in ospedale risarcimento familiari', 'decesso per errore medico cosa fare']],
        ],
        'Malpratica' => [
            ['B', 'Scelta avvocato', 'Entrambi', '/servizi/malpratica-medica.html', ['malpractice medica', 'responsabilità medica', 'risarcimento errore dentista', 'errore chirurgia estetica risarcimento']],
        ],
    ];
}

/** Parole da escludere in Google Ads (corrispondenza a frase). */
function sito_parole_escluse(): array
{
    return [
        'Lavoro e studio' => ['offerte di lavoro', 'concorso', 'stipendio', 'tesi', 'università', 'corso', 'master', 'infermiere lavoro'],
        'Fai da te' => ['fac simile', 'modulo', 'modello', 'pdf', 'word', 'esempio', 'fai da te'],
        'Altri servizi' => ['cup prenotazione', 'orari ospedale', 'pronto soccorso attesa', 'asl numero', 'medico di base'],
        'Cronaca' => ['news', 'notizie', 'video'],
        'Lato opposto' => ['polizza responsabilità civile medico', 'difesa medico denunciato', 'assicurazione medici'],
    ];
}

function sito_aree(): array
{
    return ['Malasanità', 'Errata diagnosi', 'Errori chirurgici e parto', 'Infezioni ospedaliere', 'Trasfusioni', 'Decessi', 'Malpratica', 'Associazione', 'Altro'];
}

/** Come riconoscere l'area dall'indirizzo di una pagina o da una parola cercata. */
function sito_area_regex(): array
{
    return [
        'Errata diagnosi' => 'diagnos|tumore|ritardo',
        'Errori chirurgici e parto' => 'chirurg|operator|garza|intervento|parto|neonat|ostetric',
        'Infezioni ospedaliere' => 'infezion|batteri|sepsi',
        'Trasfusioni' => 'trasfusion|sangue|epatite|hiv|210',
        'Decessi' => 'decess|morte|mort|deceduto',
        'Malpratica' => 'malpratic|malpractice|dentist|estetic|odontoiatr',
        'Associazione' => 'associazion|diritti-del-malato|diritti del malato|sportello|chi-siamo|adesione|cedim',
        'Malasanità' => 'malasanit|medic|ospedal|sanitar|cartella|risarcimento|gelli|perizia',
    ];
}
