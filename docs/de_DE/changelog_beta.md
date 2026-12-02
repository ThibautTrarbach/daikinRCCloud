---
layout: default
title: Changelog Daikin Unified (Beta)
---

# Changelog Daikin Unified

Alle bemerkenswerten Änderungen an diesem Plugin werden auf dieser Seite dokumentiert.

## [2.0.0] - 2026-12-02

> Das Plugin wird zu **Daikin Unified**: ein einziges Plugin, um Ihre Daikin-Geräte über die Cloud, lokal (LAN) oder beides zu steuern. Die technische Kennung (`daikinRCCloud`) ändert sich nicht: Geräte, Befehle, Einstellungen und Logs bleiben erhalten, es ist keine Aktion erforderlich.

### Geändert — Plugin
- Anzeigename **Daikin Unified** (statt **Daikin ONECTA**) in den Jeedom-Menüs, im mobilen Panel und im vorausgefüllten Community-Beitrag
- Plugin-Beschreibung: Onecta-Cloud und/oder lokale LAN-Steuerung

### Geändert — Dokumentation
- Dokumentation um die drei Verbindungsmodi (Cloud, lokal, Hybrid) statt nur der Onecta-Cloud neu organisiert
- Die Seite **Authentifizierung** wird zu **Verbindungsmodi**: Vergleich der Modi, Einrichtung des Modus „Nur lokal“ und des Hybrid-Modus
- **Limits und Best Practices**: Vergleich Cloud-Kontingent / lokales Polling

## [1.2.0] - 2026-12-02

> Daemon **2.3.0** erforderlich für die automatische Erkennung und die neuen LAN-Funktionen (ein Daemon 2.2.0 startet weiterhin, ohne diese Funktionen)

### Hinzugefügt — Plugin
- Option **Automatische Erkennung** (`daikin_local_discovery`, standardmäßig deaktiviert) im Abschnitt **Lokale Steuerung (LAN)**: Der Daemon sucht Module per UDP-Broadcast. Im Modus **Nur lokal** wird die IP-Liste optional: Der Daemon startet ohne IP, wenn die Erkennung aktiviert ist
- Neue LAN-Funktionen von Daemon 2.3.0, angelegt durch die automatische Befehlserkennung (nichts zu konfigurieren): Modi Powerful / Econo / Streamer, Leistungsbegrenzung (off / auto / fest 40–100 %), Verbrauch Heizen / Kühlen pro Tag / Woche / Monat

### Geändert — Plugin
- LAN-kompatible Gateways an Daemon 2.3.0 angeglichen: `BRP069A41` bis `A44`, `BRP069B41` / `B42` / `B45`, Onecta-Familiennamen `BRP069A4x` / `BRP069B4x` und `BRP084A42` (Revisionssuffix `-1` ignoriert). Der Hybridmodus funktioniert mit den von Onecta gemeldeten Familiennamen ohne manuellen IP-Override, und das Feld **Lokale IP (Override)** wird für diese Modelle angezeigt
- Ein **Nur-lokal**-Gerät erscheint mit dem Modell `BRP069B4x` (statt `BRP069A42`). Seine Infos `_isInWarningState` / `_isInCautionState` (immer `off`) werden nicht mehr veröffentlicht: Das Plugin löscht sie nicht, Sie können sie manuell löschen

### Geändert — Dokumentation
- Tabelle der LAN-kompatiblen Gateways, automatische Erkennung und ihre Netzwerkgrenzen, im LAN verfügbare Funktionen

## [1.1.0] - 2026-11-29

> Erforderliche Mindestversion des Daemons: **2.2.0** (das Plugin startet keinen älteren Daemon; Abhängigkeiten neu installieren)

### Hinzugefügt — Plugin
- Lokale LAN-Steuerung (Online Controller): Plugin-Konfiguration + IP-Override pro Gerät; der Daemon bevorzugt das LAN, wenn erreichbar
- Authentifizierungsmodus **Nur lokal (LAN)**: Start ohne Onecta
- Geräte-Badge **Cloud** / **Lokal** / **Beide** (`_device.accessMode`)
- Einstellung **LAN-Polling-Intervall** (`daikin_local_pollIntervalSeconds`, Standard 60 s) — lokale Aktualisierung unabhängig vom Cloud-Kontingent

### Geändert — Plugin
- Modus **Mobile App**: Die Konfigurationsseite zeigt auch den Block **Developer Portal (OAuth)** (Client ID / Client Secret, Anleitung, Authentifizierungsport), da dieser Modus ebenfalls auf dem OAuth des Developer Portals basiert. Dokumentation entsprechend aktualisiert
- Konfigurationsseite: eigener Abschnitt **Lokale Steuerung (LAN)**, sichtbar ohne Ankreuzen von **Erweiterte Konfiguration**. Das Kontrollkästchen **Lokale Steuerung aktivieren** ist im Modus **Nur lokal** ausgeblendet; IP, Timeout und LAN-Polling erscheinen, wenn das LAN aktiv ist
- Logs: Plugin- und Daemon-Versionen werden nicht mehr bei jedem Lesen auf Info-Ebene geschrieben (Debug-Ebene)

### Geändert — Dokumentation
- Lokale Steuerung (LAN), Modus **Nur lokal**, Zugriffs-Badge, ausgegraute Felder Min/Max/Einheit und Widget-Aktualisierung dokumentiert (Installation, Konfiguration, Authentifizierung, Nutzung, Kontingente, Fehlerbehebung) in allen Sprachen

### Sicherheit — Plugin
- Vom Daemon (MQTT) empfangene Werte werden nicht mehr als Jeedom-Ausdrücke interpretiert: Sie werden unverändert gespeichert (behebt eine mögliche Codeausführung über einen präparierten Wert)
- HTTP-Zugriff auf den Ordner `data/` gesperrt (`.htaccess`) und `settings.yml` mit `0600` erstellt: Sie enthält das Onecta-Passwort, das Client Secret und die MQTT-Zugangsdaten
- MQTT-Zugangsdaten werden im Debug-Modus nicht mehr in die Logs geschrieben
- Escaping der Daten, die im Zugriffs-Badge und im HVAC-Widget (Dashboard, Mobile, Panel) angezeigt werden
- Mobiles Panel: Es werden nur Geräte angezeigt, für die der Benutzer Leserechte hat
- Geräteseite: Vom Daemon empfangene Informationen (Modell, Seriennummer, SSID, Debug-Bericht …) werden als reiner Text angezeigt und nicht mehr als HTML interpretiert
- Authentifizierungsbenachrichtigung: Es werden nur Daikin-URLs (`daikin.eu`, `daikineurope.com`) oder die des lokalen Callback-Servers angezeigt

### Behoben — Plugin
- Plugin-Widget: eigene Symbole für die Luftrichtungen (horizontales / vertikales Schwenken, Stopp, windNice, Bodenluftstrom); Werte ohne eigenes Symbol (fixed, unbekannte Werte) zeigen ihren Text unter dem Symbol in der Blase, statt weiß auf weiß überzulaufen; vollständige Bezeichnung als Tooltip; im Reiter Richtung wird nur die aktive Schaltfläche jeder Achse hervorgehoben
- Plugin-Widget (Dashboard, Mobil, Panel): die Sollwert-Tasten +/− ändern die Anzeige sofort und summieren sich (z. B. 4 Klicks = +2 °C); ein einziger Befehl wird 1 s nach dem letzten Klick gesendet
- Plugin-Widget: die Anzeige aktualisiert sich nach einem Befehl ohne Neuladen der Seite (der Kommentar am Anfang der Templates blockierte das Neuzeichnen durch den Core)
- Lokale Steuerung: Die in der Konfiguration eingetragenen Modul-IPs gingen beim Speichern verloren (doppeltes Feld als Array gespeichert), was den Start im Modus **Nur lokal** verhinderte. Es bleibt nur ein Feld, beschädigte Werte werden beim Update repariert, und die Daemon-Gesundheitsseite zeigt klar an, dass eine IP erforderlich ist
- HVAC-Plugin-Widget: Es aktualisiert sich nun bei jeder Wertänderung ohne Neuladen der Seite und behält Zone und Tab bei
- Abhängigkeitsinstallation im Modus **Commit**: Eine ungültige Referenz installierte stillschweigend den Standard-Branch; der Fehler wird nun erkannt und der Ersatz-Download versucht
- Sollwert-Schritt: überall 0,5 °C (Dashboard, Mobile, Panel); das Dashboard wechselte fälschlich im Bereich 18–32 °C auf ganze Grad
- Bestehende Befehle: Min-/Max-Grenzen, Einheit und Wertelisten folgen bei jedem Start dem Daemon. Auf der Geräteseite sind die Felder Min, Max und Einheit ausgegraut: Ein zuvor angepasster Wert wird durch den des Daemons ersetzt (Name, Sichtbarkeit und Historisierung bleiben Ihre)
- Übersetzungen: Polling-Schätzung, Meldungen des Support-Panels und des Debug-Berichts sind nun übersetzt
- Log-Level **Fehler** wurde mit einem ungültigen Wert (`danger`) an den Daemon übermittelt: Er wird nun als `error` gesendet
- Übersetzungen der Plugin-Konfigurationsseite wurden ignoriert (doppelter Abschnitt in den Sprachdateien)
- Das Speichern eines Geräts veränderte die Daemon-Informationen (`&`, `<`, `>` in HTML-Entitäten umgewandelt, auch im Debug-Bericht)
- Plugin-Konfigurationsseite: Dauerhafte Aktualisierungsschleife (mehrere Dutzend pro Sekunde), solange die Seite geöffnet blieb
- Warnung bei Teilunterstützung: keine PHP-Warnung mehr, wenn der Daemon `supportStatus` nicht sendet (Unterstützung gilt als vollständig)

## [1.0.0] - 2026-10-24

> **Release Candidate** für den Stable-Kanal — Plugin **1.0.0** ist bereit.

### Info
- Plugin-Version **1.0.0** ist fertig und gilt als Release Candidate für die stabile Veröffentlichung

### Hinzugefügt — Plugin
- Optionales HVAC-Widget (Dashboard / Mobile / Panel), inspiriert von **DaikinOnlineCtrl** (AGPL, Masterfion & A.Barrau & Bison)
- Geräteoption **HVAC-Widget verwenden** (standardmäßig deaktiviert)
- Anpassung Mehrzonen / Warmwasserspeicher (Zonenauswahl, ausgeblendete Tabs wenn nicht verfügbar)

### Geändert — Dokumentation
- Online-Dokumentation überarbeitet und verbessert (Installation, Konfiguration, Authentifizierung, Nutzung, Kontingente, Fehlerbehebung)

## [0.10.4] - 2026-09-04

> Mit der Branche `release-beta` gelieferter Daemon: **2.1.7** (Mindestanforderung: 2.0.0)

### Geändert — Plugin
- Panel „API-/Diagnoseinformationen“ ausgeblendet bei vollständigem Support; automatische Bereinigung der gespeicherten Diagnosekonfiguration
- Angleichung an den Daemon: Support-MQTT-Metadaten nur bei Lücken

### Geändert — Daemon
- Gateway-IP/MAC/SSID und Indoor-Unit-Softwareversion: Veröffentlichung in `_device` (keine eigenen MQTT-Befehle)
- Support-Diagnose-MQTT nur bei Lücken veröffentlicht

### Hinzugefügt — Daemon
- API-Inventar / settable-Mismatches im Debug-Bericht
- BRP069C4x: `intelligentEyeMode`, `frontPanelSetting`, `installationPosition`

### Behoben — Daemon
- BRP069A78: `operationMode` und WW-Sollwert als settable wie die API
- `climateControl/name`: absichtlich schreibgeschützt (Geräteidentität)

---

## [0.10.3] - 2026-09-01

> Mit der Branche `release-beta` gelieferter Daemon: **2.1.5** (Mindestanforderung: 2.0.0)

### Behoben — Daemon
- BRP069B4x / BRP069A4x: vollständige statische Abdeckung (`gatewayDiagnosticsPack`, `auxiliaryUnitPack`) — [#42](https://github.com/ThibautTrarbach/daikinRCCloud/issues/42)
- BRP069A78: Gateway-Diagnose, Vorlauf-Offset, Warmwasserspeicher, Hydro/Outdoor/UI-Einheiten — [#41](https://github.com/ThibautTrarbach/daikinRCCloud/issues/41)
- Debug-Bericht: Seriennummer (`serialNumber`) maskiert

---

## [0.10.2] - 2026-09-01

> Mit der Branche `release-beta` gelieferter Daemon: **2.1.3** (Mindestanforderung: 2.0.0)

### Hinzugefügt — Plugin
- Erweitertes Support-Diagnosepanel: Support-Nachricht, Management Points, erkannte Einheiten, nicht zugeordnete Datapoints, Debug-Bericht mit Kopier-Button
- GitHub-Link zum Melden nicht unterstützter Geräte (`githubIssueUrl`)
- Synchronisation der Support-Metadaten vom Daemon zur Gerätekonfiguration
- Automatische Bereinigung veralteter Support-Befehle (Logical IDs `_supportStatus`, `_configCoverage`, etc.)

### Hinzugefügt — Daemon
- `gatewayDiagnosticsPack` und `auxiliaryUnitPack`: Gateway-Netzwerk-/Diagnosesensoren und Indoor-/Outdoor-Einheitensensoren (BRP069C4x)
- Read-only-Mapping `isPowerfulModeActive` (Firmware 2.6.x API)
- Support-Metadaten-Modul: Debug-Bericht, GitHub-Issue-URL, synchronisierte Support-Befehle

### Behoben — Daemon
- API-Abdeckungsaudit: Normalisierung der Datapoint-Pfade, Berücksichtigung von `_device`-Metadaten
- Home Assistant Preset Mode: Fallback auf `_isPowerfulModeActive` wenn `_powerfulMode` fehlt

### Geändert — Daemon
- `_device`-Anreicherung: `ipAddress`, `macAddress`, `ssid`-Alias
- Debug-Bericht: Support-Nachricht, Trunkierungsanzeige für nicht zugeordnete Datapoints

---

## [0.10.1] - 2026-09-01

> Mit der Branche `release-beta` gelieferter Daemon: **2.1.2** (Mindestanforderung: 2.0.0)

### Hinzugefügt — Plugin
- Support-Status-Warnungen: Benachrichtigung bei teilweiser Unterstützung oder unvollständiger Konfiguration eines Daikin-Geräts (UI-Banner + Diagnoseinformationen)
- Bereinigung von Phantom-Geräten: automatische Entfernung logischer IDs aus internen MQTT-Topics (Systembrücke)
- Authentifizierungsbenachrichtigungen: OAuth-Validierungsanfrage mit Benutzermeldung und Ablauf des Zeitlimits

### Hinzugefügt — Daemon
- Konfigurierbares OAuth-Autorisierungs-Timeout (`authorizationTimeoutSeconds`, 60–3600 s)
- Bereinigung veralteter retained MQTT-Topics beim Start
- WebSocket: Unterstützung verschachtelter Merkmale und Referenzen in Push-Updates

### Geändert
- Dokumentationsklärung: Unterscheidung zwischen Daikin2MQTT-Brücke und echten Daikin-Geräten
- Verbesserter kontrollierter Daemon-Shutdown (Überspringen von Operationen während des Shutdowns)
- Verbesserte Rate-Limit-Verwaltung: Zusammenführung partieller Updates, Beibehaltung vorheriger Werte

---

## [0.10.0] - 2026-08-30

> Mit der Branche `release-beta` gelieferter Daemon: **2.1.0** (Mindestanforderung: 2.0.0)

### Wichtige Änderung
- Daemon V1 (< 2.0.0) wird nicht mehr unterstützt — obligatorische Migration auf Daemon V2
- **Neuinstallation der Abhängigkeiten erforderlich** nach dem Plugin-Update
- Standard-Abhängigkeitsbranch: `release-beta`
- Automatische Migration von V1-Branches (`release-stable`, `dev`, `release-dev` usw.) zu `release-beta`
- Voraussetzungen: Jeedom 4.4+, Plugin **mqtt2** installiert und gestartet

### Hinzugefügt — Plugin
- Vollständige Überarbeitung der Konfigurationsseite (einklappbare Abschnitte, gespeicherter Modus „Erweiterte Konfiguration“)
- Anzeige der Plugin- und Daemon-Versionen (nützlich für Community-Support)
- Modus **Mobile App**: Anmeldung mit Onecta-E-Mail/Passwort, Quota ~3000 Anfragen/Tag
- Modus **Developer Portal**: OAuth Client ID/Secret, Quota ~200 Anfragen/Tag
- Automatische Schätzung des API-Quotas und der Anfragen/Tag je nach Authentifizierungsmodus
- Neue erweiterte Einstellungen: Strategie Refresh nach Aktion, Zusammenführung mit Polling, Befehls-Koaleszenz, Refresh Energiestatistiken, WebSocket, DynamicGateway, Nur-Lese-Sensoren, Veröffentlichung bei Delta, HTTP-Transport curl, MQTT-Präfix
- Onecta-Passwort verschlüsselt gespeichert
- mqtt2-Prüfungen mit aussagekräftigen Fehlermeldungen, wenn nicht vorhanden oder nicht gestartet
- Erste Version der Online-Dokumentation: Installation, Konfiguration, Authentifizierung, Nutzung, API-Quotas, Fehlerbehebung. Inhalt vor der Veröffentlichung schnell von einer KI erstellt — **noch nicht geprüft oder validiert**

### Hinzugefügt — Daemon (über das Plugin)
- Vereinfachte Verbindung mit demselben Konto wie die Onecta-App (Modus Mobile App)
- Echtzeit-Updates über WebSocket (Reaktionsfähigkeit ohne API-Quota zu verbrauchen)
- Automatische Unterstützung nicht gelisteter Daikin-Modelle (DynamicGateway)
- kWh-Energiezähler täglich zu konfigurierbarer Uhrzeit aktualisiert
- Sofortige Rückmeldung in Jeedom nach einem Befehl (optimistische MQTT-Veröffentlichung)
- Quota-Einsparung: Zusammenführung Refresh/Polling, adaptives Polling je nach API-Budget, Überspringen wenn WebSocket die Änderung bestätigt
- Umgehung von Daikin-Netzwerk-/WAF-Blockaden (HTTP-Transport curl)
- API-Budget-Status auf der MQTT-Systembrücke sichtbar

### Geändert
- Authentifizierungsoberfläche: dynamisches Umschalten Mobile App / Developer Portal mit angezeigten Quotas
- Polling-Standardwerte: 15 Min. (Tag) / 30 Min. (Nacht); Refresh-Verzögerung nach Aktion: 60 s (statt 120 s)
- Zuverlässigere Daemon-Installation: Ausführung über kompiliertes `main.js`, Prüfungen bei der Installation
- Aussagekräftige Fehlermeldungen (mqtt2 fehlt, Daemon zu alt, `main.js` nicht gefunden)
- ~90 neue UI-Übersetzungen (FR, EN, ES, DE, IT)
- Versionsverzweigung beibehalten mit kommentierten V3-Stubs für zukünftige Entwicklungen

### Entfernt
- Unterstützung für Daemon V1 (< 2.0.0) und OAuth-Authentifizierung über MQTT
- V1-Plugin-Code (Konfiguration, Legacy-MQTT-Nachrichten)
- Veraltete Abhängigkeitsbranches: `release-stable`, `dev`, `release-dev`

---

## [0.9.3] - 2025-12-10

### Verbessert
- Verbesserung des Plugin-Aktualisierungsprozesses
- Verbesserung der Plugin-Logs mit Übersetzung
- Behebung der Behandlung leerer Werte auf der Konfigurationsseite
- Bessere Fehlerbehandlung auf der Konfigurationsseite und in Aufgaben, die während der Plugin-Installation oder -Aktualisierung ausgeführt werden

---

## [0.9.2] - 2025-12-09

### Behoben
- Behebung eines Fehlers bei der Konfigurationsaktualisierung

### Breaking Change
- Das Plugin erfordert jetzt mindestens Jeedom 4.4

---

## [0.9.1] - 2025-12-05

### Informationen
- Daemon 2.0.x ist noch nicht ordnungsgemäß verfügbar. In den kommenden Tagen werden wir Ihnen anbieten, ihn im Alpha-Modus zu testen, um Ihre Produktion während der Heizperiode nicht zu beeinträchtigen

### Hinzugefügt
- Abhängigkeitskonfiguration: Möglichkeit, Branch oder Commit zur Installation auszuwählen
- Unterstützung für Polling-Parameter (Tag/Nacht) für Daemon 2.0.0+
- Unterstützung für Aktualisierungsmodi nach Aktion für Daemon 2.0.0+
- Kompatibilität mit Daemon-Versionen V1 und V2
- Vollständige Internationalisierung (FR, EN, ES, DE, IT)
- Link zur zukünftigen Dokumentation und Changelog

### Geändert
- Verbesserte MQTT-Nachrichtenbehandlung
- Optimierte Geräteerstellung

### Behoben
- Verschiedene Fehlerbehebungen

---

## [0.9.0] - Im Jahr 2022 (Keine Erinnerung an das Datum)

### Hinzugefügt
- Erste Plugin-Version
