---
layout: default
title: Limits und Best Practices - Daikin Unified
---

# Limits und Best Practices

Das Plugin aktualisiert Ihre Geräte in der Cloud und lokal nicht auf dieselbe Weise. Diese Seite erklärt die Grenzen jedes Modus und wie Sie den besten Kompromiss zwischen Reaktionsfähigkeit und Kontingent erzielen.

## Auf einen Blick

| Modus | Grenze | Reaktionsfähigkeit |
|-------|--------|--------------------|
| **Nur lokal** | Kein Kontingent: Alles bleibt in Ihrem Netzwerk | Einstellbares LAN-Polling (Standard 60 s, 5–300 s) |
| **Cloud** | Von Daikin auferlegtes Tageskontingent (200 oder 3000) | Cloud-Polling (standardmäßig 15 / 30 Min.), Echtzeit im Mobile-App-Modus |
| **Hybrid** | Cloud-Kontingent, aber per LAN erreichbare Geräte werden lokal aktualisiert und gesteuert | LAN-Polling für lokale Geräte |

Sind Ihre Gateways LAN-kompatibel, ist die **lokale Steuerung** der beste Weg zu mehr Reaktionsfähigkeit, ohne das Cloud-Kontingent zu verbrauchen.

## Das Cloud-Kontingent

### Warum eine Grenze?

Damit das Plugin funktioniert, muss es regelmäßig Daikin nach dem Status Ihrer Geräte fragen (Temperatur, Modus, Ein/Aus usw.). Jede Anfrage zählt zu einem **Tageskontingent**, das von Daikin festgelegt wird. Dieses Kontingent wird täglich um Mitternacht zurückgesetzt.

Dies ist keine Plugin-Beschränkung, sondern eine Regel, die von der Daikin-Cloud (Onecta) auferlegt wird. Sie betrifft die lokale Steuerung nicht.

### Kontingent nach Verbindungsmodus

| Verbindungsmodus | Erlaubte Anfragen pro Tag |
|-----------------|-------------------------|
| **Developer Portal** | 200 |
| **Mobile App** | 3000 |
| **Nur lokal (LAN)** | Kein Kontingent (keine Cloud); LAN-Polling einstellbar (Standard 60 s) |

### Was verbraucht Kontingent?

| Aktion | Verbrauch |
|--------|-------------|
| Geplante Synchronisation (standardmäßig alle 15 Min.) | 1 Anfrage (für alle Ihre Geräte gleichzeitig) |
| Befehl (Temperatur ändern, einschalten usw.) | 1 Anfrage pro Befehl |
| Verifizierung nach einem Befehl | 1 Anfrage (je nach Einstellungen) |
| kWh-Zähleraktualisierung (jeden Abend) | 1 Anfrage |
| Echtzeit-Update (WebSocket, Mobile-App-Modus) | **0** Anfragen |

**Wichtig:** Eine Synchronisation fragt **alle** Ihre Geräte gleichzeitig ab. Ob Sie 1 oder 5 Klimaanlagen haben, verbraucht dieselbe Anzahl von Anfragen.

## In der Konfiguration angezeigte Schätzung

Auf der Konfigurationsseite (erweiterter Abschnitt) schätzt das Feld **Geplante Anfragen/Tag**, wie viele GET-Anfragen der Daemon pro Tag plant, basierend auf Ihren Tag-/Nachtintervallen, Authentifizierungsmodus und WebSocket.

| Konfiguration | Detail | Geplante Summe |
|---------------|--------|-----------------|
| Developer Portal, Standardwerte (15 Min. Tag, 30 Min. Nacht, Nacht 22 Uhr→7 Uhr) | 60 Tag-Abfragen + 18 Nacht-Abfragen + 1 Energiestatistik | **~79 GET/Tag** |
| Mobile App + WebSocket aktiviert, gleiche Intervalle | Sicherheitsnetz 30/60 Min.: 30 + 9 + 1 | **~40 GET/Tag** |

Diese Zahlen umfassen nicht Ihre Befehle, die Aktualisierung nach Aktionen (je nach Einstellungen) oder den Daemon-Start-GET (+1 bei jedem Neustart).

## Optimierungstipps

### Developer-Portal-Modus (200/Tag)

1. **Standardeinstellungen beibehalten** — sie sind für ein gutes Gleichgewicht mit dem Kontingent von 200 Anfragen/Tag ausgelegt.
2. **Synchronisationsintervalle nicht unter 15 Minuten reduzieren**.
3. **Szenarien vermeiden**, die viele Befehle in schneller Folge senden.

### Wenn Sie den Mobile-App-Modus verwenden (3000/Tag)

- **WebSocket aktiviert lassen** — Zustandsänderungen kommen in Echtzeit an, ohne Kontingent zu verbrauchen.
- Sie können die Synchronisationsintervalle leicht erhöhen und dank WebSocket reaktiv bleiben.

### Wenn Sie viele Geräte und Automationen haben

- Erhöhen Sie die Synchronisationsintervalle leicht (z. B. 20 Min. Tag, 45 Min. Nacht).
- Der Hybrid-Modus (Standard) für das Verhalten nach Befehlen ist am sparsamsten.

## Was passiert, wenn das Kontingent erreicht ist?

Das Plugin verlangsamt automatisch die Synchronisation, wenn das Kontingent fast erschöpft ist. Ihre Befehle funktionieren weiterhin, aber Zustandsaktualisierungen können seltener sein, bis zum nächsten Tag.

Im Developer-Portal-Modus kann das Überschreiten des Kontingents alle Anfragen bis Mitternacht blockieren.

---

[Vorherige: Nutzung]({{ site.baseurl }}/de_DE/utilisation.html) — [Weiter: Fehlerbehebung]({{ site.baseurl }}/de_DE/depannage.html)
