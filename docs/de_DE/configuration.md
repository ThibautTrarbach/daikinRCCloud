---
layout: default
title: Konfiguration - Daikin ONECTA
---

# Konfiguration

Die Konfigurationsseite befindet sich unter **Plugins → Daikin ONECTA → Konfiguration**.

Die meisten Benutzer müssen nur den Abschnitt **Daikin-Verbindung** ändern (und **Lokale Steuerung (LAN)**, wenn sie ein Online-Controller-Modul besitzen). Weitere Einstellungen sind über das Kontrollkästchen **Erweiterte Konfiguration** verfügbar.

---

## Daikin-Verbindung

Dies ist der wichtigste Abschnitt. Er verknüpft Jeedom mit Ihrem Daikin-Konto.

### Authentifizierungsmodus

Drei Modi sind verfügbar:

| Modus | Beschreibung | Tageskontingent |
|------|-------------|-----------------|
| **Developer Portal** | Anwendung auf dem [Daikin-Entwicklerportal](https://developer.cloud.daikineurope.com/) | 200 Anfragen/Tag |
| **Mobile App** | Onecta-Kontozugangsdaten (Mobile App) **+ Developer-Portal-Konfiguration (OAuth)** | 3000 Anfragen/Tag |
| **Nur lokal (LAN)** | Kein Onecta-Konto: Online-Controller-Module über lokales HTTP | Keines (keine Cloud) |

Details zu jedem Modus finden Sie auf der Seite [Authentifizierung]({{ site.baseurl }}/de_DE/authentification.html).

Details zu jedem Modus finden Sie auf der Seite [Authentifizierung]({{ site.baseurl }}/de_DE/authentification.html).

### Zugangsdaten

Je nach gewähltem Modus:

- **Developer Portal:** Geben Sie die **Client ID** und das **Client Secret** Ihrer Daikin-Developer-Anwendung ein.
- **Mobile App:** Geben Sie Ihre **Onecta-E-Mail** und Ihr **Onecta-Passwort** ein, **danach** die **Client ID** und das **Client Secret** im darunter angezeigten Block **Developer Portal (OAuth)**. Dieser Modus stützt sich ebenfalls auf das OAuth des Developer Portals: Das Autorisierungsverfahren ist dasselbe wie im Developer-Portal-Modus (siehe [Authentifizierung]({{ site.baseurl }}/de_DE/authentification.html)).
- **Nur lokal (LAN):** keine Zugangsdaten; tragen Sie die IPs Ihrer Module im Abschnitt **Lokale Steuerung (LAN)** weiter unten ein.

### Tägliches API-Kontingent

Dieses Feld zeigt die maximale Anzahl der pro Tag erlaubten Cloud-Anfragen gemäß Ihrem Verbindungsmodus an. Es wird automatisch berechnet und kann nicht bearbeitet werden.

Um zu verstehen, was dies in der Praxis bedeutet, siehe [Limits und Best Practices]({{ site.baseurl }}/de_DE/quota-api.html).

### Versionen

Plugin- und interne Dienstversionen werden schreibgeschützt angezeigt. Geben Sie diese an, wenn Sie im Forum um Hilfe bitten.

---

## Lokale Steuerung (LAN)

Dieser Abschnitt ist immer sichtbar, ohne **Erweiterte Konfiguration** anzukreuzen:

- Das Kontrollkästchen **Lokale Steuerung aktivieren** ist im Modus **Nur lokal (LAN)** ausgeblendet, da das LAN dort ohnehin verwendet wird;
- die übrigen Einstellungen erscheinen, wenn die lokale Steuerung aktiviert ist oder im Modus **Nur lokal (LAN)**.

| Einstellung | Beschreibung |
|-------------|--------------|
| **Lokale Steuerung aktivieren** | Bevorzugt lokales HTTP für Online-Controller-Module (`BRP069A42` / `A43` / `B41`), wenn sie erreichbar sind; andernfalls Onecta-Cloud |
| **Lokale Module (IP)** | IPv4-Adressen der **nicht mit Onecta verbundenen** Module, getrennt durch Leerzeichen / Komma / Zeilenumbruch. Im Modus „Nur lokal“ **erforderlich**: ohne IP startet der Daemon nicht (Meldung auf der Daemon-Gesundheitsseite) |
| **LAN-Timeout** | Lokaler HTTP-Timeout (Standard 5000 ms) |
| **LAN-Polling-Intervall** | Periodische lokale HTTP-Aktualisierung (Standard 60 s, Bereich 5–300). Unabhängig vom Cloud-Polling und vom Onecta-Kontingent |

Nur bei **LAN-kompatiblen** Geräten (`BRP069A42` / `A43` / `B41` oder Badge Lokal) erzwingt das Feld **Lokale IP (Override)** die LAN-Adresse. Bei anderen Modellen ist es ausgeblendet. Starten Sie den Daemon nach einer Änderung neu.

Geräte-Badge: **Cloud** / **Lokal** / **Beide** (gemäß `_device.accessMode`).

---

## Erweiterte Konfiguration

Aktivieren Sie **Erweiterte Konfiguration**, um zusätzliche Einstellungen anzuzeigen. **Die meisten Benutzer können die Standardwerte beibehalten.**

### Aktualisierungsfrequenz

Diese Einstellungen legen fest, wie oft Jeedom die Daikin-Cloud nach dem Status Ihrer Geräte abfragt.

| Einstellung | Standard | Beschreibung |
|---------|--------|-------------|
| **Tagesintervall** | 15 Min. | Abfragefrequenz tagsüber |
| **Nachtintervall** | 30 Min. | Abfragefrequenz während der Nacht |

| **Nachtbeginn** | 22 Uhr | Uhrzeit, zu der die Nachtperiode beginnt |
| **Nachtende** | 7 Uhr | Uhrzeit, zu der die Nachtperiode endet |

> **Tipp:** Mit dem Mobile-App-Modus und aktivierten Echtzeit-Updates können Sie diese Intervalle erhöhen, ohne an Reaktionsfähigkeit zu verlieren.

Das Feld **Geplante Anfragen/Tag** schätzt, wie viele GET-Anfragen der Daemon pro Tag plant (Polling + Energiestatistiken), basierend auf Authentifizierungsmodus und WebSocket. Es aktualisiert sich automatisch, wenn Sie Einstellungen ändern. Befehle und Aktualisierung nach Aktionen erhöhen diese Schätzung.

### Verhalten nach einem Befehl

Wenn Sie einen Befehl auslösen (Temperatur ändern, Klimaanlage einschalten usw.), kann das Plugin auf drei Arten reagieren:

| Modus | Verhalten | Wann verwenden |
|------|----------|-------------|
| **1 — Verzögerte vollständige Aktualisierung** | Wartet und prüft dann den tatsächlichen Zustand bei Daikin | Wenn Sie eine systematische Cloud-Bestätigung wünschen |
| **2 — Sofortige Aktualisierung** | Aktualisiert Jeedom sofort ohne Daikin-Abfrage | Um Kontingent zu sparen, wenn die Reaktionsfähigkeit ausreicht |
| **3 — Hybrid** (Standard) | Sofortige Aktualisierung + Daikin-Prüfung nach Verzögerung | **Empfohlen** — gutes Gleichgewicht zwischen Reaktionsfähigkeit und Zuverlässigkeit |

**Aktualisierungsverzögerung:** In den Modi 1 und 3 die Wartezeit vor der Daikin-Abfrage (Standard: 60 Sekunden). Behalten Sie diese Verzögerung bei, wenn Ihre Geräte einen Moment brauchen, um zu reagieren.

**Verifizierungsstrategie:**

| Strategie | Beschreibung |
|----------|-------------|
| **Mit Synchronisation zusammenführen** (Standard) | Wenn eine geplante Synchronisation bald ansteht, wartet das Plugin statt eine zusätzliche Anfrage zu senden |
| **Dedizierte Verifizierung** | Das Plugin fragt Daikin gezielt nach jedem Befehl ab |
| **Keine Verifizierung** | Keine Cloud-Anfrage nach einem Befehl |

**Aktualisierung der Energiestatistiken:** Tägliche Uhrzeit (Standard 23:58 Uhr), zu der das Plugin die kWh-Verbrauchszähler aktualisiert.

### Automatische Modellunterstützung

| Option | Standard | Beschreibung |
|--------|--------|-------------|
| **Unbekannte Modelle** | Aktiviert | Steuert automatisch Daikin-Modelle, die nicht explizit aufgeführt sind |
| **Nur-Lese-Sensoren** | Aktiviert | Zeigt Außentemperaturen, Diagnosen usw. an |
| **Bei Änderung veröffentlichen** | Aktiviert | Aktualisiert Jeedom nur, wenn sich ein Wert tatsächlich geändert hat |

Deaktivieren Sie **Unbekannte Modelle** nur, wenn Sie abnormalen Verhalten bei einem nicht erkannten Gerät feststellen.

### Zusätzliche Optionen

| Option | Standard | Beschreibung |
|--------|--------|-------------|
| **Echtzeit-WebSocket** | Aktiviert | Empfängt Zustandsänderungen live (nur Mobile-App-Modus) |
| **Authentifizierungsport** | 8765 | Lokaler Port für den OAuth-Callback (Modi Developer Portal und Mobile App) |
| **MQTT-Präfix** | daikinToMQTT | Standard beibehalten, sofern kein Konflikt mit einem anderen Plugin besteht |

---

## Experteneinstellungen

> **Ändern Sie diese Einstellungen nur, wenn der Support Sie dazu auffordert oder wenn Sie wissen, warum.**

### HTTP-Transport

Wenn das Plugin nicht mit Daikin kommunizieren kann (wiederholte Netzwerkfehler, Firewall blockiert), wechseln Sie von **Node.js** zu **curl**. Dies verwendet eine andere Netzwerk-Engine, die manchmal Blockaden umgeht.

### Abhängigkeitskonfiguration

Ermöglicht die Auswahl, welche Version des internen Dienstes des Plugins installiert wird (Branch oder exakte Version). **Standardwerte beibehalten** (`release-beta`), sofern der Support nichts anderes anweist.

Beim Typ **Commit** lässt ein nicht gefundener Hash das Klonen fehlschlagen: Die Installation versucht dann den Ersatz-Download, statt stillschweigend den Standard-Branch zu installieren.

Führen Sie nach jeder Änderung die Abhängigkeitsinstallation erneut aus.

---

[Vorherige: Installation]({{ site.baseurl }}/de_DE/installation.html) — [Weiter: Authentifizierung]({{ site.baseurl }}/de_DE/authentification.html)
