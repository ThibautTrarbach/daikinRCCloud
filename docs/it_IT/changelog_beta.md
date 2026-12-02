---
layout: default
title: Changelog Daikin Unified (Beta)
---

# Changelog Daikin Unified

Tutte le modifiche notevoli di questo plugin saranno documentate su questa pagina.

## [2.0.0] - 2026-12-02

> Il plugin diventa **Daikin Unified**: un unico plugin per controllare i dispositivi Daikin in cloud, in locale (LAN) o in entrambi i modi. L'identificativo tecnico (`daikinRCCloud`) non cambia: dispositivi, comandi, impostazioni e log vengono mantenuti, nessuna azione richiesta.

### Modificato — Plugin
- Nome visualizzato **Daikin Unified** (invece di **Daikin ONECTA**) nei menu Jeedom, nel pannello mobile e nel post community precompilato
- Descrizione del plugin: cloud Onecta e/o controllo locale LAN

### Modificato — Documentazione
- Documentazione riorganizzata attorno alle tre modalità di connessione (cloud, locale, ibrida) invece del solo cloud Onecta
- La pagina **Autenticazione** diventa **Modalità di connessione**: confronto delle modalità, configurazione della modalità Solo locale e della modalità ibrida
- **Limiti e buone pratiche**: confronto quota cloud / polling locale

## [1.2.0] - 2026-12-02

> Daemon **2.3.0** richiesto per il rilevamento automatico e le nuove funzioni LAN (un daemon 2.2.0 si avvia comunque, senza queste funzioni)

### Aggiunto — Plugin
- Opzione **Rilevamento automatico** (`daikin_local_discovery`, disattivata per impostazione predefinita) nella sezione **Controllo locale (LAN)**: il daemon cerca i moduli tramite broadcast UDP. In modalità **Solo locale** l'elenco IP diventa facoltativo: il daemon si avvia senza IP se il rilevamento è attivo
- Nuove funzioni LAN del daemon 2.3.0, create dal rilevamento automatico dei comandi (nulla da configurare): modalità Powerful / Econo / Streamer, limitazione di potenza (off / auto / fissa 40–100 %), consumo riscaldamento / raffreddamento per giorno / settimana / mese

### Modificato — Plugin
- Gateway compatibili LAN allineati al daemon 2.3.0: da `BRP069A41` a `A44`, `BRP069B41` / `B42` / `B45`, nomi di famiglia Onecta `BRP069A4x` / `BRP069B4x` e `BRP084A42` (suffisso di revisione `-1` ignorato). La modalità ibrida funziona con i nomi di famiglia inviati da Onecta, senza override IP manuale, e il campo **IP locale (override)** viene mostrato per questi modelli
- Un dispositivo **Solo locale** appare con il modello `BRP069B4x` (invece di `BRP069A42`). Le sue info `_isInWarningState` / `_isInCautionState` (sempre `off`) non vengono più pubblicate: il plugin non le elimina, puoi eliminarle a mano

### Modificato — Documentazione
- Tabella dei gateway compatibili LAN, rilevamento automatico e relativi limiti di rete, funzioni disponibili in LAN

## [1.1.0] - 2026-11-29

> Versione minima del daemon richiesta: **2.2.0** (il plugin rifiuta di avviare un daemon più vecchio; reinstallare le dipendenze)

### Aggiunto — Plugin
- Controllo locale LAN (Online Controller): configurazione plugin + override IP per dispositivo; il daemon privilegia la LAN se raggiungibile
- Modalità di autenticazione **Solo locale (LAN)**: avvio senza Onecta
- Badge del dispositivo **Cloud** / **Locale** / **Entrambi** (`_device.accessMode`)
- Impostazione **Intervallo polling LAN** (`daikin_local_pollIntervalSeconds`, predefinito 60 s) — aggiornamento locale indipendente dalla quota cloud

### Modificato — Plugin
- Modalità **Mobile App**: la pagina di configurazione mostra anche il blocco **Developer Portal (OAuth)** (Client ID / Client Secret, tutorial, porta di autenticazione), perché questa modalità si basa anche sull'OAuth del portale sviluppatori. Documentazione aggiornata di conseguenza
- Pagina di configurazione: sezione **Controllo locale (LAN)** dedicata, visibile senza selezionare **Configurazione avanzata**. La casella **Attiva il controllo locale** è nascosta in modalità **Solo locale**; IP, timeout e polling LAN compaiono quando la LAN è attiva
- Log: le versioni del plugin e del daemon non vengono più scritte a livello info a ogni lettura (livello debug)

### Modificato — Documentazione
- Controllo locale (LAN), modalità **Solo locale**, badge di accesso, campi Min/Max/Unità disattivati e aggiornamento del widget documentati (installazione, configurazione, autenticazione, utilizzo, quote, risoluzione problemi) in tutte le lingue

### Sicurezza — Plugin
- I valori ricevuti dal daemon (MQTT) non vengono più interpretati come espressioni Jeedom: vengono salvati così come sono (corregge una possibile esecuzione di codice tramite un valore forgiato)
- Accesso HTTP alla cartella `data/` vietato (`.htaccess`) e `settings.yml` creato con `0600`: contiene la password Onecta, il client secret e le credenziali MQTT
- Le credenziali MQTT non vengono più scritte nei log in modalità debug
- Escape dei dati mostrati nel badge di accesso e nel widget HVAC (dashboard, mobile, panel)
- Panel mobile: vengono mostrati solo i dispositivi autorizzati in lettura per l'utente
- Pagina del dispositivo: le informazioni ricevute dal daemon (modello, n° di serie, SSID, rapporto di debug…) sono mostrate come testo semplice e non più interpretate come HTML
- Notifica di autenticazione: vengono mostrati solo gli URL Daikin (`daikin.eu`, `daikineurope.com`) o del server di callback locale

### Corretto — Plugin
- Widget del plugin: icone dedicate per le direzioni (oscillazione orizzontale / verticale, stop, windNice, flusso a pavimento); i valori senza icona dedicata (fixed, valori sconosciuti) mostrano il testo sotto l'icona nella bolla invece di uscire bianco su bianco; etichetta completa come tooltip; nella scheda Direzione è evidenziato solo il pulsante attivo di ogni asse
- Widget del plugin (dashboard, mobile, pannello): i pulsanti +/− del setpoint aggiornano subito la visualizzazione e si sommano (es. 4 clic = +2 °C); un solo comando viene inviato 1 s dopo l'ultimo clic
- Widget del plugin: la visualizzazione si aggiorna dopo un comando senza ricaricare la pagina (il commento all'inizio dei template bloccava il ridisegno da parte del core)
- Controllo locale: gli IP dei moduli inseriti nella configurazione andavano persi al salvataggio (campo duplicato salvato come array), impedendo l'avvio in modalità **Solo locale**. Resta un solo campo, i valori danneggiati vengono riparati all'aggiornamento e la pagina Salute del daemon indica chiaramente che serve un IP in modalità locale
- Widget HVAC del plugin: ora si aggiorna a ogni cambio di valore, senza ricaricare la pagina, mantenendo la zona e la scheda selezionate
- Installazione delle dipendenze in modalità **Commit**: un riferimento non valido installava silenziosamente il branch predefinito; l'errore ora viene rilevato e si tenta il download di riserva
- Passo del setpoint: 0,5 °C ovunque (dashboard, mobile, panel); il dashboard passava per errore al grado intero nell'intervallo 18–32 °C
- Comandi esistenti: limiti min/max, unità ed elenchi di valori seguono ora il daemon a ogni avvio. Nella pagina del dispositivo i campi Min, Max e Unità sono disattivati: un valore personalizzato in precedenza viene sostituito da quello del daemon (nome, visibilità e storicizzazione restano i tuoi)
- Traduzioni: stima del polling, messaggi del pannello di supporto e del rapporto di debug ora tradotti
- Livello di log **Errore** trasmesso al daemon con un valore non valido (`danger`): ora viene inviato come `error`
- Traduzioni della pagina di configurazione del plugin ignorate (sezione duplicata nei file di lingua)
- Salvare un dispositivo alterava le informazioni del daemon (`&`, `<`, `>` convertiti in entità HTML, anche nel rapporto di debug)
- Pagina di configurazione del plugin: ciclo di aggiornamento permanente (diverse decine al secondo) finché la pagina restava aperta
- Avviso di supporto parziale: niente più avviso PHP quando il daemon non invia `supportStatus` (supporto considerato completo)

## [1.0.0] - 2026-10-24

> **Release candidate** verso il canale stable — il plugin **1.0.0** è pronto.

### Info
- La versione **1.0.0** del plugin è finalizzata e costituisce la release candidate verso la versione stabile

### Aggiunto — Plugin
- Widget HVAC opzionale (dashboard / mobile / panel), ispirato a **DaikinOnlineCtrl** (AGPL, Masterfion & A.Barrau & Bison)
- Opzione attrezzatura **Usa widget HVAC** (disattivata per impostazione predefinita)
- Adattamento multi-zona / serbatoio ACS (selettore zona, schede nascoste se non disponibili)

### Modificato — Documentazione
- Documentazione online rivista e migliorata (installazione, configurazione, autenticazione, utilizzo, quote, risoluzione problemi)

## [0.10.4] - 2026-09-04

> Daemon fornito dal branch `release-beta`: **2.1.7** (minimo richiesto: 2.0.0)

### Modificato — Plugin
- Pannello «Informazioni API / diagnostica» nascosto quando il supporto è completo; pulizia automatica della configurazione diagnostica memorizzata
- Allineamento con il daemon: metadati di supporto MQTT solo in caso di lacune

### Modificato — Daemon
- IP/MAC/SSID gateway e versione software unità interna: pubblicazione in `_device` (niente comandi MQTT dedicati)
- Diagnostica di supporto MQTT pubblicata solo in caso di lacune

### Aggiunto — Daemon
- Inventario API / mismatch settable nel rapporto di debug
- BRP069C4x: `intelligentEyeMode`, `frontPanelSetting`, `installationPosition`

### Corretto — Daemon
- BRP069A78: `operationMode` e setpoint ACS impostati come settable come l’API
- `climateControl/name`: sola lettura intenzionale (identità attrezzatura)

---

## [0.10.3] - 2026-09-01

> Daemon fornito dal branch `release-beta`: **2.1.5** (minimo richiesto: 2.0.0)

### Corretto — Daemon
- BRP069B4x / BRP069A4x: copertura statica completa (`gatewayDiagnosticsPack`, `auxiliaryUnitPack`) — [#42](https://github.com/ThibautTrarbach/daikinRCCloud/issues/42)
- BRP069A78: diagnostica gateway, offset acqua di mandata, accumulo ACS, unità hydro/outdoor/UI — [#41](https://github.com/ThibautTrarbach/daikinRCCloud/issues/41)
- Rapporto di debug: mascheramento del numero di serie (`serialNumber`)

---

## [0.10.2] - 2026-09-01

> Daemon fornito dal branch `release-beta`: **2.1.3** (minimo richiesto: 2.0.0)

### Aggiunto — Plugin
- Pannello diagnostico supporto arricchito: messaggio di supporto, management points, unità rilevate, datapoint non mappati, rapporto di debug con pulsante copia
- Link GitHub per segnalare dispositivi non supportati (`githubIssueUrl`)
- Sincronizzazione metadati supporto daemon → configurazione equipaggiamento
- Pulizia automatica dei comandi supporto obsoleti (logical IDs `_supportStatus`, `_configCoverage`, ecc.)

### Aggiunto — Daemon
- `gatewayDiagnosticsPack` e `auxiliaryUnitPack`: sensori rete/diagnostica gateway e unità indoor/outdoor (BRP069C4x)
- Mapping read-only `isPowerfulModeActive` (API firmware 2.6.x)
- Modulo metadati supporto: rapporto di debug, URL issue GitHub, comandi supporto sincronizzati

### Corretto — Daemon
- Audit copertura API: normalizzazione percorsi datapoint, conteggio metadati `_device`
- Preset mode Home Assistant: fallback su `_isPowerfulModeActive` se `_powerfulMode` è assente

### Modificato — Daemon
- Arricchimento `_device`: `ipAddress`, `macAddress`, alias `ssid`
- Rapporto di debug: messaggio di supporto, indicatore di troncamento datapoint non mappati

---

## [0.10.1] - 2026-09-01

> Daemon fornito dal branch `release-beta`: **2.1.2** (minimo richiesto: 2.0.0)

### Aggiunto — Plugin
- Avvisi di stato del supporto: notifica in caso di supporto parziale o configurazione incompleta di un dispositivo Daikin (banner UI + informazioni diagnostiche)
- Pulizia degli equipaggiamenti fantasma: rimozione automatica degli ID logici creati da topic MQTT interni (ponte di sistema)
- Notifiche di autenticazione: richiesta di validazione OAuth con messaggio utente e gestione della scadenza del timeout

### Aggiunto — Daemon
- Timeout di autorizzazione OAuth configurabile (`authorizationTimeoutSeconds`, 60–3600 s)
- Pulizia all'avvio dei topic MQTT retained obsoleti
- WebSocket: supporto delle caratteristiche annidate e dei riferimenti negli aggiornamenti push

### Modificato
- Chiarimento della documentazione: distinzione tra il ponte Daikin2MQTT e i dispositivi Daikin reali
- Arresto controllato del daemon rafforzato (skip delle operazioni durante l'arresto)
- Gestione rate-limit migliorata: fusione degli aggiornamenti parziali, conservazione dei valori precedenti

---

## [0.10.0] - 2026-08-30

> Daemon fornito dal branch `release-beta`: **2.1.0** (minimo richiesto: 2.0.0)

### Cambiamento importante
- Il daemon V1 (< 2.0.0) non è più supportato — migrazione obbligatoria al daemon V2
- **Reinstallazione delle dipendenze richiesta** dopo l'aggiornamento del plugin
- Branch predefinito delle dipendenze: `release-beta`
- Migrazione automatica dei branch V1 (`release-stable`, `dev`, `release-dev`, ecc.) verso `release-beta`
- Prerequisiti: Jeedom 4.4+, plugin **mqtt2** installato e avviato

### Aggiunto — Plugin
- Riprogettazione completa della pagina di configurazione (sezioni richiudibili, modalità « Configurazione avanzata » memorizzata)
- Visualizzazione delle versioni plugin e daemon (utile per il supporto della community)
- Modalità **Mobile App**: connessione con email/password Onecta, quota ~3000 req/g
- Modalità **Developer Portal**: OAuth Client ID/Secret, quota ~200 req/g
- Stima automatica della quota API e delle richieste/giorno in base alla modalità di autenticazione
- Nuove impostazioni avanzate: strategia refresh post-azione, fusione con polling, coalescenza comandi, refresh statistiche energia, WebSocket, DynamicGateway, sensori in sola lettura, pubblicazione se delta, trasporto HTTP curl, prefisso MQTT
- Password Onecta memorizzata cifrata
- Verifiche mqtt2 con messaggi di errore espliciti se assente o non avviato
- Prima versione della documentazione online: installazione, configurazione, autenticazione, utilizzo, quote API, risoluzione problemi. Contenuto generato rapidamente da un'IA prima della pubblicazione — **non ancora revisionato né validato**

### Aggiunto — Daemon (tramite il plugin)
- Connessione semplificata con lo stesso account dell'applicazione Onecta (modalità Mobile App)
- Aggiornamenti in tempo reale tramite WebSocket (reattività senza consumare la quota API)
- Supporto automatico dei modelli Daikin non elencati (DynamicGateway)
- Contatori energia kWh aggiornati quotidianamente a ora configurabile
- Risposta immediata in Jeedom dopo un comando (pubblicazione ottimistica MQTT)
- Risparmio quota: fusione refresh/polling, polling adattivo in base al budget API, skip se WebSocket conferma la modifica
- Aggiramento dei blocchi rete/WAF Daikin (trasporto HTTP curl)
- Stato del budget API visibile sul bridge di sistema MQTT

### Modificato
- Interfaccia di autenticazione: commutazione dinamica Mobile App / Developer Portal con quote visualizzate
- Predefiniti polling: 15 min (giorno) / 30 min (notte); ritardo refresh post-azione: 60 s (invece di 120 s)
- Installazione daemon più affidabile: esecuzione tramite `main.js` compilato, verifiche all'installazione
- Messaggi di errore espliciti (mqtt2 assente, daemon troppo vecchio, `main.js` non trovato)
- ~90 nuove traduzioni UI (FR, EN, ES, DE, IT)
- Ramificazione versionata conservata con stub V3 commentati per le future evoluzioni

### Rimosso
- Supporto del daemon V1 (< 2.0.0) e autenticazione OAuth tramite MQTT
- Codice V1 del plugin (configurazione, messaggi MQTT legacy)
- Branch dipendenze obsoleti: `release-stable`, `dev`, `release-dev`

---

## [0.9.3] - 2025-12-10

### Migliorato
- Miglioramento del processo di aggiornamento del plugin
- Miglioramento dei log del plugin con traduzione
- Correzione della gestione di valori vuoti nella pagina di configurazione
- Migliore gestione degli errori nella pagina di configurazione e nelle attività eseguite durante l'installazione o l'aggiornamento del plugin

---

## [0.9.2] - 2025-12-09

### Corretto
- Correzione di un bug di aggiornamento della configurazione

### Cambiamento importante
- Il plugin ora richiede Jeedom 4.4 come minimo

---

## [0.9.1] - 2025-12-05

### Informazioni
- Il Daemon 2.0.x non è ancora disponibile correttamente. Nei prossimi giorni, vi proporremo di testarlo in modalità alpha per evitare di impattare la vostra produzione durante il periodo di riscaldamento

### Aggiunto
- Configurazione delle dipendenze: possibilità di scegliere il branch o il commit da installare
- Supporto per parametri di polling (giorno/notte) per daemon 2.0.0+
- Supporto per modalità di aggiornamento dopo azione per daemon 2.0.0+
- Compatibilità con versioni V1 e V2 del daemon
- Internazionalizzazione completa (FR, EN, ES, DE, IT)
- Link alla futura documentazione e changelog

### Modificato
- Miglioramento della gestione dei messaggi MQTT
- Ottimizzazione della creazione delle apparecchiature

### Corretto
- Varie correzioni di bug

---

## [0.9.0] - Nell'anno 2022 (Nessun ricordo della data)

### Aggiunto
- Versione iniziale del plugin
