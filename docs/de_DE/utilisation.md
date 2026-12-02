---
layout: default
title: Nutzung - Daikin ONECTA
---

# Nutzung

Diese Seite erklärt, wie Sie Ihre Daikin-Geräte im Alltag in Jeedom nutzen: Geräte finden, verfügbare Befehle verstehen, auf dem Dashboard anzeigen und in Szenarien integrieren.

## Geräte finden

1. Öffnen Sie **Plugins → Daikin ONECTA**.
2. Ihre Geräte erscheinen unter **Meine Geräte** als Karten.

Sie werden **automatisch** bei der ersten Synchronisation (Onecta-Cloud) hinzugefügt. **Nur lokale** Module (Online Controller) werden über die in der Plugin-Konfiguration eingetragenen IPs hinzugefügt.

Jede Karte zeigt ein Badge:

| Badge | Bedeutung |
|-------|-----------|
| **Cloud** | Steuerung nur über Onecta |
| **Lokal** | Steuerung nur über LAN (Modul nicht mit der Cloud verbunden) |
| **Beide** | Cloud + LAN; der Daemon bevorzugt lokal, wenn erreichbar |

### Systembrücke Daikin2MQTT Bridge

Sie sehen immer ein Gerät namens **Daikin - Daikin2MQTT Bridge**. Das ist normal: Es handelt sich um die **Systembrücke** des Plugins, nicht um ein physisches Daikin-Gerät.

| Rolle | Beispielbefehle |
|------|------------------|
| Cloud-Authentifizierung | Authorization URL, Authorization Request |
| Überwachung | Rate Limit, Modules List, WebSocket Connected |
| Globale Aktionen | Refresh All Devices |

Ihre **echten Daikin-Geräte** (Klimaanlage, Wärmepumpe usw.) erscheinen separat als **Daikin - {Name}**, wie in der Onecta-App definiert.

### Gerät anpassen

Klicken Sie auf die Gerätekarte, um auf die Konfiguration zuzugreifen:

| Einstellung | Beschreibung |
|---------|-------------|
| **Name** | Gerät umbenennen (z. B. „Klimaanlage Wohnzimmer") |
| **Übergeordnetes Objekt** | An einen Raum oder eine Etage in Ihrer Hausautomation anbinden |
| **Kategorie** | Heizung, Komfort usw. |
| **Aktivieren** | Gerät aktivieren oder deaktivieren |
| **Sichtbar** | Gerät auf dem Dashboard anzeigen oder ausblenden |
| **Plugin-Widget** | Dediziertes HVAC-Widget aktivieren (siehe unten) |
| **Mobiler Panel-Link** | Panel-Schaltfläche auf dem mobilen Widget anzeigen |

### Geräteinformationen

Im Tab **Gerät** zeigt ein Feld Informationen an, die von Daikin gemeldet werden:

| Information | Verwendung |
|-------------|-----|
| **Modell** | Ihre Gerätereferenz |
| **Seriennummer** | Eindeutige Kennung |
| **Firmware-Version** | Version der eingebetteten Software |
| **Fehlercode** | Möglicher Warnungscode — prüfen Sie Ihr Gerätehandbuch oder den Daikin-Support, wenn ein Code angezeigt wird |

---

## Verfügbare Befehle

Befehle werden automatisch basierend auf Ihrem Gerätemodell erstellt. Sie befinden sich im Tab **Befehle** jedes Geräts.

> **Hinweis:** Nicht alle unten aufgeführten Befehle sind unbedingt auf Ihrem Gerät verfügbar. Dies hängt vom Modell ab.

Eine vollständige Übersicht (Info / Aktion, Verknüpfungen, Typen) je Modellfamilie finden Sie im vom Daemon gepflegten Katalog: [jeedom-commands-catalog.md](https://github.com/ThibautTrarbach/daikintomqtt/blob/master/docs/jeedom-commands-catalog.md) (Repository daikintomqtt).

### Hauptsteuerung

| Was Sie tun möchten | Befehl in Jeedom |
|---------------------|-------------------|
| Ein / Aus | **State** (oder Power) |
| Modus ändern (Kühlung, Heizung, Auto, Entfeuchtung, Lüfter) | **Operation Mode** |
| Solltemperatur einstellen | **Temperature Control** |

### Belüftung

| Was Sie tun möchten | Befehl in Jeedom |
|---------------------|-------------------|
| Belüftungsmodus wählen | **Fan Current Mode** |
| Lüftergeschwindigkeit einstellen | **Fan Fixed** |
| Luftstrom horizontal ausrichten | **Fan Horizontal** (modellabhängig) |
| Luftstrom vertikal ausrichten | **Fan Vertical** (modellabhängig) |

### Spezialmodi

| Was Sie tun möchten | Befehl in Jeedom |
|---------------------|-------------------|
| Eco-Modus aktivieren | **Eco Mode** |
| Powerful-Modus aktivieren | **Powerful Mode** |
| Streamer-Modus aktivieren (Reinigung) | **Streamer Mode** |

### Informationen (Nur-Lese)

| Was Sie prüfen möchten | Befehl in Jeedom |
|------------------------|-------------------|
| Raumtemperatur | **Room Temperature** |
| Außentemperatur | **Outdoor Temperature** |
| Raumluftfeuchtigkeit | **Room Humidity** |

### Energieverbrauch

| Was Sie prüfen möchten | Befehl in Jeedom |
|------------------------|-------------------|
| Heizverbrauch (Tag / Woche / Monat) | **Heating Consumption D/W/M** |
| Kühlverbrauch (Tag / Woche / Monat) | **Cooling Consumption D/W/M** |

Zähler werden automatisch täglich aktualisiert (standardmäßig gegen 23:58 Uhr).

### Zeitpläne und erweiterte Modi

| Was Sie tun möchten | Befehl in Jeedom |
|---------------------|-------------------|
| Onecta-Zeitplan aktivieren / deaktivieren | **Schedule** (modellabhängig) |
| Abwesenheitsmodus aktivieren | **Preset Away** (modellabhängig) |
| Firmware-Update starten | **Firmware Update** (falls von Daikin angeboten) |

---

## Im LAN verfügbare Funktionen

Mit lokaler Steuerung (kompatibles Gateway, Daemon ≥ 2.3.0) sind die folgenden Befehle auch im LAN steuerbar, unter denselben Namen wie in der Cloud. Ein **Nur-lokal**-Modul stellt nur bereit, was das Gerät meldet.

| Funktion | Befehle | Grenzen im LAN |
|----------|---------|----------------|
| Modi **Powerful** / **Econo** / **Streamer** | `_powerfulMode`, `_econoMode`, `_streamerMode`, `_isPowerfulModeActive` | Je nach Gerät. Einige Emura lehnen den Spezialmodus lokal ab: Ein Gerät mit **Beide** (Cloud + LAN) weicht dann auf die Cloud aus |
| **Leistungsbegrenzung** | `_demandControlCurrentMode` (off / auto / fest), `_demandControlFixed` (40 bis 100 %, in 5er-Schritten) | Der programmierte Modus ist im LAN nicht steuerbar |
| **Verbrauch** Heizen / Kühlen (Tag / Woche / Monat) | `_heatingConsumptionD/W/M`, `_coolingConsumptionD/W/M` | Etwa alle 10 Minuten aktualisiert. Die Uhr von Modulen, die nie mit der Cloud verbunden waren, wird automatisch gestellt |

Ein **Nur-lokal**-Modul erscheint mit dem Modell `BRP069B4x` (bisher `BRP069A42`).

### Befehle Warning State / Caution State eines lokalen Moduls

Bei einem **Nur-lokal**-Modul waren die Infos `_isInWarningState` und `_isInCautionState` immer `off`: Daemon 2.3.0 veröffentlicht sie nicht mehr. Das Plugin löscht keine Befehle, die der Daemon nicht mehr veröffentlicht: Sie bleiben mit ihrem letzten Wert am Gerät. Sie können sie im Reiter **Befehle** manuell löschen; sie werden nicht neu erstellt.

---

## Multi-Zonen-Geräte

Einige Modelle, insbesondere **Altherma**-Wärmepumpen, haben mehrere unabhängige Zonen. In diesem Fall sehen Sie separate Befehle für jede Zone:

- **Zone 1:** Hauptheizung
- **Zone 2:** Warmwasser oder zweite Heizzone

Jede Zone hat eigene Ein/Aus-, Modus- und Sollwertbefehle.

---

## Anzeige auf dem Dashboard

### Optionales HVAC-Plugin-Widget

Das Plugin bietet ein **dediziertes Widget** (inspiriert von DaikinOnlineCtrl), das Ein/Aus, Modus, Sollwert, Lüftung und Sensoren auf einer Kachel bündelt (Dashboard, Mobile und Panel).

Diese Optionen finden Sie im Tab **Gerät** jedes Daikin-Geräts (nicht auf der Systembrücke):

| Option | Standard | Beschreibung |
|--------|----------|--------------|
| **Plugin-Widget** — *HVAC-Widget verwenden (DaikinOnlineCtrl-Stil)* | Deaktiviert | Ersetzt die Standard-Jeedom-Kachel durch das HVAC-Widget des Plugins |
| **Mobiler Panel-Link** — *Panel-Schaltfläche auf dem mobilen Widget anzeigen* | Aktiviert | In der mobilen Ansicht eine Schaltfläche zum Öffnen des **Panels** (app-ähnliche Ansicht) anzeigen |

1. Öffnen Sie das Gerät (nicht die Systembrücke).
2. Aktivieren Sie **HVAC-Widget verwenden (DaikinOnlineCtrl-Stil)**.
3. (Optional) Aktivieren oder deaktivieren Sie **Panel-Schaltfläche auf dem mobilen Widget anzeigen**.
4. Speichern und das Gerät auf dem Dashboard / Design platzieren.

Bei Mehrzonengeräten (z. B. Altherma) erscheint oben auf der Kachel ein **Zonenauswahl**. Fehlende Funktionen blenden ihre Tabs automatisch aus.

Das Widget aktualisiert sich bei jeder Wertänderung ohne Neuladen der Seite und behält die gewählte Zone und den gewählten Tab bei. Der Sollwert wird in Schritten von **0,5 °C** eingestellt (Dashboard, Mobile und Panel).

> Das HVAC-Widget ist **standardmäßig deaktiviert**, damit bestehende Installationen ihre Standardkacheln behalten.

### Standard-Jeedom-Kacheln

Ohne Plugin-Widget:

1. Öffnen Sie das Gerät und gehen Sie zum Tab **Befehle**.
2. Machen Sie die Befehle, die Sie anzeigen möchten, **sichtbar** (Kontrollkästchen in der Spalte Optionen).
3. Fügen Sie sie über den Jeedom-Design-Konfigurator zu Ihrem Dashboard hinzu.

Binäre Befehle (Ein/Aus) erscheinen als Schaltflächen. Sollwerte erscheinen als Schieberegler.

**Tipp:** Für den täglichen Gebrauch machen Sie mindestens **State**, **Operation Mode** und **Temperature Control** sichtbar.

---

## Verwendung in Szenarien

Ihre Daikin-Geräte können wie jedes andere Gerät in jedes Jeedom-Szenario integriert werden.

### Beispiele

**Sommerkomfort:**
> Wenn Wohnzimmertemperatur > 26°C → Klimaanlage im Kühlmodus einschalten, Sollwert 24°C

**Nachtmodus:**
> Um 22:00 Uhr → Eco-Modus an allen Klimaanlagen aktivieren

**Urlaub:**
> Wenn „Abwesenheit"-Modus aktiv → Preset Away an der Wärmepumpe aktivieren

**Energieeinsparung:**
> Wenn niemand zu Hause ist → Klimaanlage ausschalten

**Heimkehr:**
> Wenn Geolokalisierung Rückkehr erkennt → Klimaanlage einschalten, Auto-Modus, Sollwert 22°C

Um ein Szenario zu erstellen, gehen Sie zu **Werkzeuge → Szenarien** und verwenden Sie die Befehle Ihrer Daikin-Geräte als Aktionen oder Bedingungen.

---

## Befehle ändern

Befehle werden automatisch vom Plugin generiert. Sie können:

- Einen Befehl umbenennen
- Seine Sichtbarkeit und Historisierung ändern
- Sein Symbol ändern

Die Felder **Min**, **Max** und **Einheit** sind ausgegraut: Sie werden vom Daemon geliefert und bei jedem Start neu angewendet (ein zuvor angepasster Wert wird ersetzt). Auch die Wertelisten folgen dem Daemon.

> **Warnung:** Vermeiden Sie das Löschen automatisch generierter Befehle. Sie können bei der nächsten Synchronisation neu erstellt werden.

---

[Vorherige: Authentifizierung]({{ site.baseurl }}/de_DE/authentification.html) — [Weiter: Limits und Best Practices]({{ site.baseurl }}/de_DE/quota-api.html)
