---
layout: default
title: Configurazione - Daikin Unified
---

# Configurazione

La pagina di configurazione si trova in **Plugin → Daikin Unified → Configurazione**.

La maggior parte degli utenti deve modificare solo la sezione **Connessione Daikin** (e **Controllo locale (LAN)** se possiede un modulo Online Controller). Le altre impostazioni sono disponibili tramite la casella **Configurazione avanzata**.

---

## Connessione Daikin

È la sezione più importante: definisce come Jeedom raggiunge i tuoi dispositivi (cloud, locale o entrambi).

### Modalità di autenticazione

Sono disponibili tre modalità:

| Modalità | Descrizione | Quota giornaliera |
|----------|-------------|-------------------|
| **Developer Portal** | Applicazione sul [portale sviluppatori Daikin](https://developer.cloud.daikineurope.com/) | 200 richieste/giorno |
| **Mobile App** | Credenziali account Onecta (app mobile) **+ configurazione Developer Portal (OAuth)** | 3000 richieste/giorno |
| **Solo locale (LAN)** | Nessun account Onecta: moduli Online Controller via HTTP locale | Nessuna (niente cloud) |

La modalità **ibrida** si ottiene scegliendo una modalità cloud e attivando poi il **Controllo locale (LAN)** qui sotto. Consulta [Modalità di connessione]({{ site.baseurl }}/it_IT/authentification.html) per scegliere.

### Credenziali

A seconda della modalità scelta:

- **Developer Portal:** inserisci il **Client ID** e il **Client Secret** della tua applicazione Daikin Developer.
- **Mobile App:** inserisci l'**email Onecta** e la **password Onecta**, **poi** il **Client ID** e il **Client Secret** nel blocco **Developer Portal (OAuth)** mostrato sotto. Questa modalità si basa anche sull'OAuth del portale sviluppatori: la procedura di autorizzazione è la stessa della modalità Developer Portal (vedi [Modalità di connessione]({{ site.baseurl }}/it_IT/authentification.html)).
- **Solo locale (LAN):** nessuna credenziale; inserisci gli IP dei moduli o attiva il **Rilevamento automatico** nella sezione **Controllo locale (LAN)** qui sotto.

### Quota API giornaliera

Questo campo mostra il numero massimo di richieste cloud consentite al giorno in base alla modalità di connessione (non applicabile in Solo locale). Viene calcolato automaticamente e non è modificabile.

Per capire cosa significa nella pratica, consulta [Limiti e buone pratiche]({{ site.baseurl }}/it_IT/quota-api.html).

### Versioni

Le versioni del plugin e del servizio interno sono visualizzate in sola lettura. Includile quando chiedi aiuto sul forum.

---

## Controllo locale (LAN)

Questa sezione è sempre visibile, senza selezionare **Configurazione avanzata**:

- la casella **Attiva il controllo locale** è nascosta in modalità **Solo locale (LAN)**, dove la LAN viene comunque utilizzata;
- le altre impostazioni compaiono quando il controllo locale è attivo o in modalità **Solo locale (LAN)**.

| Impostazione | Descrizione |
|--------------|-------------|
| **Attiva il controllo locale** | Dà priorità all'HTTP locale per i moduli Online Controller **compatibili LAN** (vedi la tabella sotto) se raggiungibili; altrimenti cloud Onecta |
| **Moduli locali (IP)** | IPv4 dei moduli **non collegati a Onecta**, separati da spazio / virgola / a capo. In modalità Solo locale, **obbligatorio** salvo se il **Rilevamento automatico** è attivo: senza IP né rilevamento il daemon non si avvia (messaggio nella pagina Salute del daemon) |
| **Rilevamento automatico** | Cerca i moduli tramite broadcast UDP (disattivato per impostazione predefinita, daemon ≥ 2.3.0). Vedi **Rilevamento automatico** sotto |
| **Timeout LAN** | Timeout HTTP locale (predefinito 5000 ms) |
| **Intervallo polling LAN** | Aggiornamento HTTP locale periodico (predefinito 60 s, intervallo 5–300). Indipendente dal polling cloud e dalla quota Onecta |

Solo sui dispositivi **compatibili LAN** (vedi la tabella sotto, o badge Locale), il campo **IP locale (override)** forza l'indirizzo LAN. È nascosto per gli altri modelli. Riavvia il daemon dopo la modifica.

### Gateway compatibili LAN

Il controllo locale funziona solo con i gateway che espongono la classica API HTTP LAN. Il modello è quello mostrato in **Informazioni sul dispositivo** (`modelInfo` inviato da Onecta); un suffisso di revisione (`BRP084A42-1`) viene ignorato.

| Gateway | Compatibile LAN |
|---------|-----------------|
| `BRP069A41`, `BRP069A42`, `BRP069A43`, `BRP069A44` | Sì |
| `BRP069B41`, `BRP069B42`, `BRP069B45` | Sì |
| `BRP069A4x`, `BRP069B4x` (nomi di famiglia inviati da Onecta) | Sì (daemon ≥ 2.3.0) |
| `BRP084A42` (firmware < 2.8) | Sì |
| `BRP084A42` con firmware ≥ 2.8 | No: API JSON, non supportata |
| `BRP069C*` (es. `BRP069C4x`) | No: solo cloud |
| `BRP069A61`, `BRP069A62`, `BRP069A78` | No: solo cloud |
| `BRP072C*` | No: HTTPS con chiave, non implementato |

Prima del daemon 2.3.0, un gateway inviato da Onecta con un nome di famiglia (`BRP069A4x` / `BRP069B4x`) funzionava in modalità ibrida solo con un **IP locale (override)** inserito a mano.

### Rilevamento automatico

Opzione **Rilevamento automatico** (disattivata per impostazione predefinita, daemon ≥ 2.3.0): il daemon invia un broadcast UDP sulla porta 30050 (risposte ricevute sulla porta 30000), all'avvio e poi circa ogni 5 minuti.

- In modalità **Solo locale (LAN)**: i moduli trovati vengono aggiunti automaticamente e i loro cambi di IP vengono seguiti. L'elenco **Moduli locali (IP)** diventa facoltativo.
- In modalità ibrida (controllo locale attivo con un account Onecta): il rilevamento cerca solo l'IP dei dispositivi cloud, tramite il loro indirizzo MAC. L'IP usato è, in ordine di priorità: **IP locale (override)**, poi rilevamento, poi l'IP inviato da Onecta.

Limiti di rete:

- Jeedom e i moduli devono essere sulla **stessa rete (stessa VLAN)**: il broadcast non attraversa i router.
- Jeedom in **Docker**: usa `network_mode: host`. In rete bridge il broadcast non raggiunge la LAN.
- La **porta UDP 30000** deve essere libera sulla macchina Jeedom.

Se il rilevamento non trova un modulo, inseriscine l'IP a mano.

Badge del dispositivo: **Cloud** / **Locale** / **Entrambi** (secondo `_device.accessMode`).

---

## Configurazione avanzata

Seleziona **Configurazione avanzata** per mostrare impostazioni aggiuntive. **La maggior parte degli utenti può lasciare i valori predefiniti.**

### Frequenza di aggiornamento (cloud)

Queste impostazioni determinano la frequenza con cui Jeedom interroga il cloud Daikin per lo stato dei dispositivi. In locale si applica invece l'**Intervallo polling LAN** della sezione **Controllo locale (LAN)**.

| Impostazione | Predefinito | Descrizione |
|--------------|-------------|-------------|
| **Intervallo diurno** | 15 min | Frequenza di controllo durante il giorno |
| **Intervallo notturno** | 30 min | Frequenza di controllo durante la notte |

| **Inizio notte** | 22:00 | Ora di inizio del periodo notturno |
| **Fine notte** | 07:00 | Ora di fine del periodo notturno |

> **Suggerimento:** con la modalità Mobile App e gli aggiornamenti in tempo reale attivati, puoi aumentare questi intervalli senza perdere reattività.

Il campo **Richieste pianificate/giorno** stima quante richieste GET il daemon programmerà ogni giorno (polling + statistiche energetiche), in base alla modalità di autenticazione e al WebSocket. Si aggiorna automaticamente quando modifichi le impostazioni. I comandi e l'aggiornamento post-azione si aggiungono a questa stima.

### Comportamento dopo un comando

Quando invii un comando (cambio temperatura, accensione climatizzatore, ecc.), il plugin può reagire in tre modi:

| Modalità | Comportamento | Quando usarla |
|----------|---------------|---------------|
| **1 — Aggiornamento completo differito** | Attende, poi verifica lo stato reale con Daikin | Se desideri una conferma sistematica dal cloud |
| **2 — Aggiornamento immediato** | Aggiorna Jeedom subito senza verificare con Daikin | Per risparmiare quota se la reattività è sufficiente |
| **3 — Ibrido** (predefinito) | Aggiornamento immediato + verifica Daikin dopo un ritardo | **Consigliato** — buon equilibrio tra reattività e affidabilità |

**Ritardo di aggiornamento:** nelle modalità 1 e 3, tempo di attesa prima della verifica con Daikin (predefinito: 60 secondi). Mantieni questo ritardo se i tuoi dispositivi impiegano un momento a reagire.

**Strategia di verifica:**

| Strategia | Descrizione |
|-----------|-------------|
| **Unione con sincronizzazione** (predefinito) | Se una sincronizzazione pianificata è imminente, il plugin attende invece di effettuare una richiesta aggiuntiva |
| **Verifica dedicata** | Il plugin interroga Daikin specificamente dopo ogni comando |
| **Nessuna verifica** | Nessuna richiesta cloud dopo un comando |

**Aggiornamento statistiche energetiche:** ora giornaliera (predefinito 23:58) in cui il plugin aggiorna i contatori di consumo in kWh.

### Supporto automatico dei modelli

| Opzione | Predefinito | Descrizione |
|---------|-------------|-------------|
| **Modelli sconosciuti** | Attivato | Controlla automaticamente i modelli Daikin non elencati esplicitamente |
| **Sensori in sola lettura** | Attivato | Mostra temperature esterne, diagnostica, ecc. |
| **Pubblica al cambiamento** | Attivato | Aggiorna Jeedom solo quando un valore è effettivamente cambiato |

Disattiva **Modelli sconosciuti** solo se riscontri un comportamento anomalo con un dispositivo non riconosciuto.

### Opzioni aggiuntive

| Opzione | Predefinito | Descrizione |
|---------|-------------|-------------|
| **WebSocket in tempo reale** | Attivato | Riceve i cambiamenti di stato in diretta (solo modalità Mobile App) |
| **Porta di autenticazione** | 8765 | Porta locale del callback OAuth (modalità Developer Portal e Mobile App) |
| **Prefisso MQTT** | daikinToMQTT | Lascia il valore predefinito salvo conflitto con un altro plugin |

---

## Impostazioni esperte

> **Modifica queste impostazioni solo se il supporto te lo chiede o se sai perché.**

### Trasporto HTTP

Se il plugin non riesce a comunicare con Daikin (errori di rete ripetuti, firewall che blocca), passa da **Node.js** a **curl**. Utilizza un altro motore di rete che a volte aggira i blocchi.

### Configurazione delle dipendenze

Consente di scegliere quale versione del servizio interno del plugin installare (branch o versione esatta). **Lascia i valori predefiniti** (`release-beta`) salvo indicazioni contrarie del supporto.

Nel tipo **Commit**, un hash non trovato fa fallire la clonazione: l'installazione tenta allora il download di riserva invece di installare silenziosamente il branch predefinito.

Dopo ogni modifica, reinstalla le dipendenze.

---

[Precedente: Installazione]({{ site.baseurl }}/it_IT/installation.html) — [Successivo: Modalità di connessione]({{ site.baseurl }}/it_IT/authentification.html)
