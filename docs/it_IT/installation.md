---
layout: default
title: Installazione - Daikin Unified
---

# Installazione

Questa guida illustra passo dopo passo l'installazione del plugin e la visualizzazione dei dispositivi Daikin in Jeedom.

## Prima di iniziare

Assicurati di avere Jeedom **4.4** o successivo e di sapere come raggiungerai i tuoi dispositivi (vedi [Modalità di connessione]({{ site.baseurl }}/it_IT/authentification.html)):

- **Locale:** moduli **Online Controller** compatibili LAN (`BRP069A4x` / `B4x`, `BRP084A42`) raggiungibili nella stessa rete di Jeedom
- **Cloud:** accesso **Developer Portal** (Client ID / Client Secret) o **Mobile App** (email / password Onecta + Client ID / Client Secret), con i dispositivi visibili nell'app Onecta
- **Ibrido:** entrambi

## Passo 1: Installare il plugin

1. Apri **Plugin → Gestione plugin** in Jeedom.
2. Cerca **Daikin Unified**.
3. Fai clic su **Installa**, quindi su **Attiva**.

## Passo 2: Installare il plugin mqtt2

Il plugin **mqtt2** è **obbligatorio**. Funge da relè interno tra il plugin Daikin e i tuoi dispositivi. Nella maggior parte dei casi, non è necessaria alcuna configurazione particolare al suo interno.

1. Installa il plugin **mqtt2** dal market Jeedom (se non è già installato).
2. Attivalo.
3. Verifica in **Strumenti → Salute** che mqtt2 sia in esecuzione.

## Passo 3: Installare le dipendenze

Il plugin richiede componenti aggiuntivi per funzionare. Jeedom li installa automaticamente:

1. Vai alla pagina del plugin **Daikin Unified**.
2. Fai clic su **Reinstalla dipendenze** (o usa il pulsante dedicato nella gestione plugin).
3. Attendi il completamento dell'installazione (può richiedere alcuni minuti).

> **Nota:** dopo ogni aggiornamento del plugin, reinstalla le dipendenze se Jeedom te lo chiede.

## Passo 4: Scegliere la modalità di connessione

1. Apri **Plugin → Daikin Unified → Configurazione**.
2. Scegli la **Modalità di autenticazione**:
   - **Solo locale (LAN)**: inserisci gli IP dei moduli nella sezione **Controllo locale (LAN)**, oppure attiva il **Rilevamento automatico**. Nessun account, nessuna procedura OAuth.
   - **Developer Portal (OAuth)**: inserisci Client ID / Client Secret.
   - **Mobile App**: inserisci email / password Onecta **e** Client ID / Client Secret.
3. Per la modalità **ibrida**, scegli una modalità cloud e spunta **Attiva il controllo locale** nella sezione **Controllo locale (LAN)**.
4. Fai clic su **Salva**.
5. In modalità cloud (Developer Portal o Mobile App), avvia il servizio del plugin, poi segui la procedura OAuth descritta in [Modalità di connessione]({{ site.baseurl }}/it_IT/authentification.html).

## Passo 5: Avviare il servizio del plugin

1. Vai su **Strumenti → Salute** (o sulla pagina del plugin).
2. Avvia il **daemon** del plugin Daikin Unified.
3. Verifica che lo stato indichi **In esecuzione**.

## Passo 6: Verificare i dispositivi

1. Torna su **Plugin → Daikin Unified**.
2. I tuoi dispositivi Daikin dovrebbero apparire in **I miei dispositivi**.

Se non compare alcun dispositivo, consulta la pagina [Risoluzione problemi]({{ site.baseurl }}/it_IT/depannage.html).

## Prossimi passi

- [Configurare le impostazioni del plugin]({{ site.baseurl }}/it_IT/configuration.html)
- [Scoprire come utilizzare i dispositivi]({{ site.baseurl }}/it_IT/utilisation.html)

---

[Precedente: Home]({{ site.baseurl }}/it_IT/) — [Successivo: Configurazione]({{ site.baseurl }}/it_IT/configuration.html)
