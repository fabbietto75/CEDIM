<?php
declare(strict_types=1);

/**
 * Contatti centralizzati: modifica qui per aggiornare tutto il sito.
 * CEDIM_PHONE_TEL: E.164 (es. +390686872978).
 * CEDIM_WHATSAPP_WA_ME: solo cifre per wa.me (es. 393331234567). Vuoto = pulsante WhatsApp nascosto.
 */
if (!defined('CEDIM_PHONE_TEL')) {
    define('CEDIM_PHONE_TEL', '+390686872978');
}
if (!defined('CEDIM_PHONE_DISPLAY')) {
    define('CEDIM_PHONE_DISPLAY', '06 8687 2978');
}
if (!defined('CEDIM_WHATSAPP_WA_ME')) {
    define('CEDIM_WHATSAPP_WA_ME', '');
}
if (!defined('CEDIM_EMAIL')) {
    define('CEDIM_EMAIL', 'info@associazionecedim.it');
}

/**
 * Origine pubblica del sito (senza slash finale), es. https://www.associazionecedim.it
 * Usata per <link rel="canonical"> su ogni pagina PHP. Stringa vuota = nessun canonical emesso.
 */
if (!defined('CEDIM_PUBLIC_ORIGIN')) {
    define('CEDIM_PUBLIC_ORIGIN', 'https://www.associazionecedim.it');
}

/** Profili social (vuoto = icona non mostrata). */
if (!defined('CEDIM_SOCIAL_FACEBOOK')) {
    define('CEDIM_SOCIAL_FACEBOOK', 'https://www.facebook.com/associazioneCEDIM/');
}
if (!defined('CEDIM_SOCIAL_TWITTER')) {
    define('CEDIM_SOCIAL_TWITTER', 'https://twitter.com/associazioneCEDIM');
}
if (!defined('CEDIM_SOCIAL_INSTAGRAM')) {
    define('CEDIM_SOCIAL_INSTAGRAM', 'https://www.instagram.com/associazionecedim/');
}

/** Partner A.SO.R — Avvocati Solidali Riuniti (footer e sidebar contatti). */
if (!defined('CEDIM_ASOR_IMAGE')) {
    define('CEDIM_ASOR_IMAGE', 'images/asor-logo-200.png');
}
if (!defined('CEDIM_ASOR_URL')) {
    define('CEDIM_ASOR_URL', 'https://asor.info/');
}

/**
 * Estensione link nel menu e nelle pagine generate da PHP.
 * Su Aruba i file .html con codice PHP dentro NON funzionano: usare "php".
 * Quando .htaccess riscrive correttamente .html → .php si può tornare a "html".
 */
if (!defined('CEDIM_PUBLIC_LINK_EXT')) {
    define('CEDIM_PUBLIC_LINK_EXT', 'html');
}

/** Suffisso cache-bust (?v=filemtime-BUILD). Incrementa dopo ogni upload su Aruba. */
if (!defined('CEDIM_ASSET_BUILD')) {
    define('CEDIM_ASSET_BUILD', '20261212gest');
}
