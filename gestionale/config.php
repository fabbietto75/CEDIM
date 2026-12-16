<?php
/**
 * Configurazione del gestionale CEDIM.
 * Lo stesso codice serve ASOR e CEDIM: cambia solo questo file (e la mappa delle parole in lib/sito-*.php).
 * Per usare MySQL di Aruba creare lib/config.local.php con i dati del database (vedi LEGGIMI.md).
 * Se MySQL non c'è, il gestionale usa da solo un database SQLite nella cartella dati/ (protetta).
 */
return [
    'sito'        => 'cedim',
    'nome_sito'   => 'CEDIM',
    'nome_esteso' => 'CEDIM – Associazione per i diritti del malato',
    'marchio'     => 'C.E.D.I.M',
    'sottotitolo' => 'Associazione tutela vittime di malasanità',
    'dominio'     => 'www.associazionecedim.it',
    'logo'        => 'assets/logo.png',
    'tel_fisso'   => '06 8687 2978',
    'indirizzo'   => 'Via Luigi Settembrini 30, 00195 Roma',
    'wa_pulsante' => '1',
    'wa_messaggio' => 'Buongiorno, vorrei parlare con CEDIM di un possibile caso di malasanità.',
    'budget_ads'  => '300',
    'privacy_url' => '/contattaci/privacy-cookies.html',  // informativa privacy del sito

    // Chi è, per Claude (annunci e articoli)
    'profilo' => 'CEDIM, associazione che tutela le vittime di malasanità (errori medici, errata diagnosi, errori chirurgici e da parto, infezioni ospedaliere, trasfusioni, decessi in ospedale), '
        . 'con medici legali e avvocati convenzionati; sede a Roma, tel. 06 8687 2978, sito associazionecedim.it. '
        . 'Parla a pazienti e familiari: tono umano e delicato. Le ricerche di chi cerca genericamente un avvocato a Roma per altre materie sono seguite dal sito ASOR.',

    // Pubblicazione degli articoli sul sito: 'asor' o 'cedim'
    'pubblicazione' => 'cedim',

    // Database: 'sqlite' (predefinito) oppure 'mysql'
    'db' => [
        'tipo'     => 'sqlite',
        'sqlite'   => __DIR__ . '/dati/gestionale.sqlite',
        'host'     => 'localhost',
        'nome'     => '',
        'utente'   => '',
        'password' => '',
    ],

    // Colori del sito
    'colore_blu' => '#1c2b3a',
    'colore_oro' => '#b8862b',
];
