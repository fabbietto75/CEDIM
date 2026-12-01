# CEDIM – associazionecedim.it

Sito dell'associazione CEDIM (tutela medica e legale delle vittime di malasanità), Roma.
Rinnovo grafico e tecnico a cura di Fabio Cavalieri – Cavalieri Design (30 novembre 2026),
con la stessa grafica del sito partner [asor.info](https://asor.info/).

Lo storico dei commit contiene la versione **prima** e quella **dopo** il rinnovo.

## Cosa è cambiato
- Palette blu notte + oro (`assets/css/variables.css`) e nuovo foglio `assets/css/cedim-pro-2026.css`.
- Home: "associazione privata" in prima riga, pulsanti Chiama / Raccontaci il tuo caso.
- Menu desktop su una riga con sottomenu a riquadro e barra menu fissa; barra Chiama / Scrivici su telefono e tablet (`includes/cedim-pro-cta.php`).
- Riquadro contatti in alto in servizi, articoli e FAQ (`includes/layout-inner.php`).
- Tolte statistiche senza fonte, "Risultato Ottimale", "numero verde", "servizio gratuito"; copyright aggiornato; rimossa la newsletter senza consenso.
- `data/.htaccess`: blocca l'accesso web ai messaggi salvati dal modulo contatti.
- Misurazione dei clic su telefono / WhatsApp / modulo in Google Analytics (evento `cta_click`).

## Anteprima in locale (Mac con MAMP)
```
/Applications/MAMP/bin/php/php8.3.9/bin/php -S localhost:8080 router.php
```
Poi aprire http://localhost:8080

## Da sapere
- I file in `data/` (messaggi dei pazienti, newsletter) **non sono e non devono essere su GitHub**.
- WhatsApp: impostare `CEDIM_WHATSAPP_WA_ME` in `includes/site-config.php`.
