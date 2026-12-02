---
layout: default
title: Modalità di connessione - Daikin Unified
---

# Modalità di connessione

Daikin Unified può raggiungere i tuoi dispositivi in due modi, **cloud** e **locale**, e combinarli. Scegli la modalità in **Plugin → Daikin Unified → Configurazione**, campo **Modalità di autenticazione**, poi attiva se necessario il **Controllo locale (LAN)**.

## Quale modalità scegliere?

| | Solo locale | Cloud — Developer Portal | Cloud — Mobile App | Ibrida (cloud + locale) |
|---|-------------|--------------------------|--------------------|-------------------------|
| **Principio** | HTTP nella tua rete, modulo Online Controller | API ufficiale Daikin | API dell'app Onecta | Cloud + LAN, il locale ha la priorità |
| **Account Daikin** | Nessuno | Client ID + Client Secret | Email + password Onecta **e** Client ID + Client Secret | Quello della modalità cloud scelta |
| **Internet necessario** | No | Sì | Sì | Sì (il LAN continua senza) |
| **Quota giornaliera** | Nessuna | 200 richieste | 3000 richieste | Quella della modalità cloud, meno sollecitata |
| **Aggiornamenti** | Polling LAN (60 s predefinito) | Polling cloud | Tempo reale (WebSocket) | Polling LAN + cloud |
| **Dispositivi** | Gateway compatibili LAN | Tutti quelli dell'app Onecta | Tutti quelli dell'app Onecta | Tutti; LAN per i compatibili |
| **Stato** | Supportata | Ufficiale Daikin (consigliata in cloud) | Non ufficiale — può smettere di funzionare in qualsiasi momento | Supportata |

In sintesi:

- **Tutti i tuoi dispositivi hanno un gateway compatibile LAN?** La modalità **Solo locale** basta: nessun account, nessuna quota, nessuna dipendenza da Internet.
- **Alcuni dispositivi sono raggiungibili solo via cloud** (gateway `BRP069C*`, `BRP069A6x`…)? Scegli una modalità cloud. **Developer Portal** è la modalità ufficiale di Daikin; **Mobile App** si basa su un'API non pubblica che può smettere di funzionare senza preavviso.
- **Vuoi il meglio dei due mondi?** Scegli una modalità cloud e attiva il **controllo locale**: è la modalità **ibrida**.

> **Importante:** la modalità **Mobile App** si basa anche sull'OAuth del portale sviluppatori. Devi **completare la procedura Developer Portal** (creazione dell'applicazione, Client ID / Secret, Redirect URI e autorizzazione) **oltre** a inserire email e password Onecta.

---

## Modalità Solo locale (LAN)

Il plugin controlla direttamente nella tua rete i moduli **Online Controller** compatibili LAN. Non è richiesto alcun account Daikin: il client cloud non viene avviato.

1. Apri **Plugin → Daikin Unified → Configurazione**.
2. Seleziona **Solo locale (LAN)**.
3. Nella sezione **Controllo locale (LAN)**, inserisci gli **IPv4** dei moduli (`BRP069A4x` / `B4x`, `BRP084A42`), oppure attiva il **Rilevamento automatico**.
4. Salva e avvia (o riavvia) il daemon.

I dispositivi appaiono con il badge **Locale**. Vedi [Configurazione]({{ site.baseurl }}/it_IT/configuration.html#gateway-compatibili-lan) per l'elenco dei gateway compatibili e i limiti di rete del rilevamento.

---

## Modalità Developer Portal

Modalità **cloud ufficiale** di Daikin. Questa modalità utilizza un'applicazione creata sul [portale sviluppatori Daikin](https://developer.cloud.daikineurope.com/). È il funzionamento **ufficiale** di Daikin. Quota: 200 richieste/giorno. La procedura OAuth è necessaria per la prima connessione.

### Configurazione iniziale

1. Apri **Plugin → Daikin Unified → Configurazione**.
2. Seleziona **Developer Portal (OAuth)**.
3. Inserisci il **Client ID** e il **Client Secret** della tua applicazione.
4. Fai clic su **Salva**.

### Tutorial per la prima connessione

#### Passo 1: Creare un account sviluppatore

Vai su [developer.cloud.daikineurope.com](https://developer.cloud.daikineurope.com/) e accedi.

#### Passo 2: Accedere alle applicazioni

Fai clic sul tuo indirizzo email in alto a destra, quindi scegli **My Apps**.

#### Passo 3: Creare un'applicazione

Fai clic su **New App**, assegna un nome (ad es. « Jeedom »), seleziona **Onecta OIDC** come *Auth Strategy*, quindi conferma.

![Creazione di un'applicazione sul portale sviluppatori Daikin](../assets/images/authentification/01-daikin-new-app.png)

#### Passo 4: Copiare le credenziali

Copia il **Client ID** e il **Client Secret** nella configurazione del plugin, quindi salva.

#### Passo 5: Avviare il plugin e ottenere l'URL

1. Avvia il servizio del plugin.
2. Apri i **log** del plugin (**Analisi → Log**, filtro `daikinRCCloud`).
3. Copia l'**URL di autenticazione** mostrato nei log (ad es. `https://IP_JEEDOM:8765`).

![URL di autenticazione nei log](../assets/images/authentification/02-auth-url-logs.png)

#### Passo 6: Configurare l'URL di reindirizzamento

1. Torna al portale sviluppatori Daikin.
2. Modifica la tua applicazione.
3. Incolla l'URL copiato nel campo **Redirect URI**.
4. Fai clic su **Update**.

![Configurazione del Redirect URI sul portale Daikin](../assets/images/authentification/03-redirect-uri.png)

#### Passo 7: Autorizzare l'accesso

1. Apri l'URL di autenticazione in un browser.
2. Accetta il certificato se il browser lo mostra.
3. Segui la procedura di autorizzazione Daikin.

#### Passo 8: Verificare

Un messaggio di successo conferma che la connessione è stabilita. I tuoi dispositivi dovrebbero apparire in Jeedom.

![Autorizzazione riuscita](../assets/images/authentification/04-auth-success.png)

### Risoluzione problemi

- Se Daikin invalida la tua chiave API, riavvia la procedura di connessione dal passo 5.
- Verifica che la porta di autenticazione (predefinito: 8765) non sia bloccata da un firewall.
- Consulta il [tutorial della community Jeedom](https://community.jeedom.com/t/onecta-cloud-api-key-invalidation-action-required/127311/33?u=thibaut_t) se la tua chiave è stata invalidata.

---

## Modalità Mobile App

> **Attenzione:** questa modalità **non è supportata ufficialmente** da Daikin. Si basa su un'API non pubblica dedicata all'app Onecta e può **smettere di funzionare in qualsiasi momento**. Preferisci la [modalità Developer Portal](#modalità-developer-portal) per un uso a lungo termine.

Questa modalità utilizza lo stesso account dell'app **Daikin Onecta** o **Daikin Residential Controller** sul telefono.

> **È necessaria anche la configurazione Developer Portal.** La modalità Mobile App si basa in parte sull'OAuth del portale sviluppatori: senza Client ID / Client Secret e senza autorizzazione OAuth, la connessione non funziona completamente.

### Configurazione

1. Apri **Plugin → Daikin Unified → Configurazione**.
2. Seleziona **Mobile App**.
3. Inserisci la tua **email Onecta**.
4. Inserisci la tua **password Onecta**.
5. Nel blocco **Developer Portal (OAuth)** mostrato subito sotto, inserisci il **Client ID** e il **Client Secret** della tua applicazione (passaggi da 1 a 4 del [tutorial Developer Portal](#modalità-developer-portal)).
6. Fai clic su **Salva**.
7. Avvia o riavvia il servizio del plugin.
8. Completa la procedura OAuth con i passaggi da 5 a 8 del [tutorial Developer Portal](#modalità-developer-portal): URL di autenticazione nei log, Redirect URI, autorizzazione.

### Come funziona

- Una volta completata la procedura OAuth, la connessione avviene automaticamente all'avvio del plugin.
- La password è archiviata in modo sicuro in Jeedom.
- Gli aggiornamenti in tempo reale sono attivati per impostazione predefinita, rendendo il plugin molto reattivo senza consumare molta quota.

### Risoluzione problemi

- Verifica di poter accedere all'app Daikin Onecta sul telefono con le stesse credenziali.
- Se hai cambiato la password Onecta, aggiornala nella configurazione del plugin.
- Verifica che **Client ID** / **Client Secret** siano inseriti e che l'autorizzazione OAuth sia stata completata (vedi «Risoluzione problemi» della [modalità Developer Portal](#modalità-developer-portal)).
- Riavvia il servizio del plugin dopo ogni modifica.

## Modalità ibrida (cloud + locale)

La modalità ibrida combina una modalità cloud (Developer Portal o Mobile App) e il controllo locale:

1. Configura prima la modalità cloud (vedi sopra) e verifica che i dispositivi compaiano.
2. Nella sezione **Controllo locale (LAN)**, spunta **Attiva il controllo locale**.
3. Salva e riavvia il daemon.

I dispositivi il cui gateway è compatibile LAN passano al badge **Entrambi**: il daemon li controlla in locale non appena rispondono, e torna al cloud altrimenti. Gli altri restano su **Cloud**. L'IP locale viene trovato automaticamente (IP fornito da Onecta, oppure **Rilevamento automatico**); se necessario, forzalo con il campo **IP locale (override)** del dispositivo.

Il cloud resta utile per le funzioni esposte solo da Daikin (programmazioni Onecta, aggiornamenti firmware…) e per i dispositivi non compatibili LAN.

---

[Precedente: Configurazione]({{ site.baseurl }}/it_IT/configuration.html) — [Successivo: Utilizzo]({{ site.baseurl }}/it_IT/utilisation.html)
