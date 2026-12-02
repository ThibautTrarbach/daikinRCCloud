---
layout: default
title: Documentazione Daikin Unified
---

# Documentazione Daikin Unified

**Daikin Unified** controlla e monitora i tuoi dispositivi Daikin da Jeedom (condizionatori, pompe di calore Altherma…), **a prescindere da come sono connessi**: tramite il cloud Daikin (Onecta), direttamente nella tua rete locale (moduli **Online Controller**), oppure in entrambi i modi. In Jeedom tutti i dispositivi si presentano allo stesso modo, con gli stessi comandi.

> Questo plugin si chiamava in precedenza **Daikin ONECTA**. Cambia solo il nome: dispositivi, comandi e impostazioni vengono mantenuti.

## Un'unica integrazione, tre modi di connettersi

| Modalità | Come funziona | Per chi |
|----------|---------------|---------|
| **Cloud** | Il plugin passa dal cloud Daikin, come l'app Onecta (account **Developer Portal** o **Mobile App**) | Tutti i dispositivi visibili nell'app Onecta |
| **Locale** | Il plugin parla direttamente al modulo Wi-Fi del dispositivo, nella tua rete, senza Internet né account Daikin | Dispositivi con modulo **Online Controller** compatibile LAN |
| **Entrambi (ibrida)** | Cloud + LAN: il locale viene usato non appena risponde, il cloud subentra altrimenti | Installazioni miste, o per maggiore reattività e risparmio di quota cloud |

Ogni dispositivo mostra un badge **Cloud**, **Locale** o **Entrambi** per indicare come viene controllato. Per scegliere la modalità, vedi [Modalità di connessione]({{ site.baseurl }}/it_IT/authentification.html).

## A cosa serve questo plugin?

Con questo plugin, puoi integrare i tuoi dispositivi Daikin in Jeedom come qualsiasi altro dispositivo domotico:

- Visualizzare il loro stato sulla tua **dashboard** (widget HVAC dedicato opzionale)
- Controllarli tramite **scenari** o **comandi vocali**
- Automatizzare riscaldamento, climatizzazione o ventilazione in base alle tue abitudini

I tuoi dispositivi vengono **scoperti automaticamente** non appena il plugin è configurato: tramite il tuo account Daikin in cloud, tramite il loro IP o il rilevamento di rete in locale. Non c'è un pulsante « Aggiungi dispositivo ».

## Cosa puoi fare

| Funzione | Descrizione |
|----------|-------------|
| **Accensione / spegnimento** | Accendere o spegnere il dispositivo |
| **Modalità** | Freddo, caldo, automatico, deumidificazione, sola ventilazione |
| **Setpoint** | Impostare la temperatura desiderata |
| **Ventilazione** | Scegliere velocità e orientamento del flusso d'aria (a seconda del modello) |
| **Modalità speciali** | Eco, Powerful, Streamer (a seconda del modello) |
| **Temperature** | Consultare la temperatura ambiente ed esterna |
| **Umidità** | Consultare l'umidità ambiente (a seconda del modello) |
| **Consumo** | Monitorare il consumo energetico in kWh (giorno, settimana, mese) |
| **Programmazioni** | Attivare o disattivare le programmazioni configurate in Onecta (cloud) |
| **Modalità vacanza** | Attivare la modalità assenza (a seconda del modello) |
| **Aggiornamento** | Avviare un aggiornamento firmware se proposto da Daikin (cloud) |

> **Nota:** i comandi esatti dipendono dal modello e dalla modalità di connessione. In locale, un dispositivo espone solo ciò che il suo modulo annuncia (vedi [Utilizzo]({{ site.baseurl }}/it_IT/utilisation.html)).

## Dispositivi compatibili

| Gamma / tipo | Esempi |
|--------------|--------|
| Climatizzazione monozona | Daikin Perfera (FTXM), Stylish, Emura… |
| Climatizzazione estesa | Modelli con modalità eco, streamer, orientamento del flusso |
| Pompa di calore dual-zone | Daikin Altherma (riscaldamento + acqua calda) |
| Climatizzazione multizona | Installazioni con più zone |

- **In cloud:** qualsiasi dispositivo visibile nell'app Daikin Onecta. I modelli non elencati sono supportati grazie al **supporto automatico dei modelli recenti** (attivo per impostazione predefinita).
- **In locale:** dispositivi con gateway **Online Controller** compatibile LAN (`BRP069A4x`, `BRP069B4x`, `BRP084A42`…). L'elenco esatto è in [Configurazione]({{ site.baseurl }}/it_IT/configuration.html#gateway-compatibili-lan).

## Cosa ti serve

| Prerequisito | Cloud | Locale |
|--------------|-------|--------|
| **Jeedom** 4.4 o superiore | Sì | Sì |
| **Plugin mqtt2** installato e attivo | Sì | Sì |
| **Account Daikin** | **Developer Portal** o **Mobile App** | No |
| **Accesso Internet** | Sì | No (stessa rete locale dei dispositivi) |
| **Modulo Online Controller compatibile LAN** | No | Sì |

In modalità ibrida servono i prerequisiti di entrambe le colonne.

## Sommario

| Pagina | Descrizione |
|--------|-------------|
| [Installazione]({{ site.baseurl }}/it_IT/installation.html) | Installare il plugin e far apparire i dispositivi |
| [Configurazione]({{ site.baseurl }}/it_IT/configuration.html) | Impostazioni del plugin (cloud, locale, avanzate) |
| [Modalità di connessione]({{ site.baseurl }}/it_IT/authentification.html) | Scegliere e configurare cloud, locale o ibrido |
| [Utilizzo]({{ site.baseurl }}/it_IT/utilisation.html) | Controllare i dispositivi quotidianamente |
| [Limiti e buone pratiche]({{ site.baseurl }}/it_IT/quota-api.html) | Quota cloud, polling locale, reattività |
| [Risoluzione problemi]({{ site.baseurl }}/it_IT/depannage.html) | Risolvere i problemi più comuni |

## Link utili

- [Changelog]({{ site.baseurl }}/it_IT/changelog.html)
- [Forum Jeedom](https://community.jeedom.com/t/pilotage-nouvelle-gamme-pac-daikin-perfera-ftxm-r/45187/55)
- [Repository GitHub](https://github.com/ThibautTrarbach/daikinRCCloud)

---

**Segue:** [Installazione]({{ site.baseurl }}/it_IT/installation.html)
