---
layout: default
title: Installation - Daikin Unified
---

# Installation

Diese Anleitung führt Sie durch die Installation des Plugins und das Sichtbarmachen Ihrer Daikin-Geräte in Jeedom.

## Bevor Sie beginnen

Stellen Sie sicher, dass Sie Jeedom **4.4** oder neuer haben und wissen, wie Sie Ihre Geräte erreichen (siehe [Verbindungsmodi]({{ site.baseurl }}/de_DE/authentification.html)):

- **Lokal:** LAN-kompatible **Online-Controller**-Module (`BRP069A4x` / `B4x`, `BRP084A42`), die im selben Netzwerk wie Jeedom erreichbar sind
- **Cloud:** ein Zugang über **Developer Portal** (Client ID / Client Secret) oder **Mobile App** (Onecta-E-Mail / Passwort + Client ID / Client Secret) und Ihre in der Onecta-App sichtbaren Geräte
- **Hybrid:** beides

## Schritt 1: Plugin installieren

1. Öffnen Sie **Plugins → Plugin-Verwaltung** in Jeedom.
2. Suchen Sie nach **Daikin Unified**.
3. Klicken Sie auf **Installieren**, dann auf **Aktivieren**.

## Schritt 2: mqtt2-Plugin installieren

Das **mqtt2**-Plugin ist **obligatorisch**. Es fungiert als internes Relais zwischen dem Daikin-Plugin und Ihren Geräten. In den meisten Fällen benötigen Sie keine spezielle Konfiguration darin.

1. Installieren Sie das **mqtt2**-Plugin aus dem Jeedom-Markt (falls noch nicht installiert).
2. Aktivieren Sie es.
3. Prüfen Sie unter **Werkzeuge → Gesundheit**, ob mqtt2 läuft.

## Schritt 3: Abhängigkeiten installieren

Das Plugin benötigt zusätzliche Komponenten, um zu funktionieren. Jeedom installiert diese automatisch:

1. Gehen Sie zur **Daikin Unified**-Plugin-Seite.
2. Klicken Sie auf **Abhängigkeiten neu installieren** (oder verwenden Sie die entsprechende Schaltfläche in der Plugin-Verwaltung).
3. Warten Sie, bis die Installation abgeschlossen ist (dies kann einige Minuten dauern).

> **Hinweis:** Führen Sie nach jedem Plugin-Update die Abhängigkeitsinstallation erneut aus, wenn Jeedom Sie dazu auffordert.

## Schritt 4: Verbindungsmodus wählen

1. Öffnen Sie **Plugins → Daikin Unified → Konfiguration**.
2. Wählen Sie den **Authentifizierungsmodus**:
   - **Nur lokal (LAN)**: Tragen Sie die IPs der Module im Abschnitt **Lokale Steuerung (LAN)** ein oder aktivieren Sie die **Automatische Erkennung**. Kein Konto, kein OAuth-Verfahren.
   - **Developer Portal (OAuth)**: Geben Sie Client ID / Client Secret ein.
   - **Mobile App**: Geben Sie Onecta-E-Mail / Passwort **und** Client ID / Client Secret ein.
3. Für den **Hybrid-Modus** wählen Sie einen Cloud-Modus und aktivieren **Lokale Steuerung aktivieren** im Abschnitt **Lokale Steuerung (LAN)**.
4. Klicken Sie auf **Speichern**.
5. Starten Sie im Cloud-Modus (Developer Portal oder Mobile App) den Plugin-Dienst und folgen Sie dem OAuth-Verfahren in [Verbindungsmodi]({{ site.baseurl }}/de_DE/authentification.html).

## Schritt 5: Plugin-Dienst starten

1. Gehen Sie zu **Werkzeuge → Gesundheit** (oder zur Plugin-Seite).
2. Starten Sie den **Daemon** des Daikin-Unified-Plugins.
3. Prüfen Sie, ob der Status **Läuft** anzeigt.

## Schritt 6: Geräte prüfen

1. Kehren Sie zu **Plugins → Daikin Unified** zurück.
2. Ihre Daikin-Geräte sollten unter **Meine Geräte** erscheinen.

Wenn kein Gerät erscheint, siehe die Seite [Fehlerbehebung]({{ site.baseurl }}/de_DE/depannage.html).

## Wie geht es weiter?

- [Plugin-Einstellungen konfigurieren]({{ site.baseurl }}/de_DE/configuration.html)
- [Erfahren Sie, wie Sie Ihre Geräte nutzen]({{ site.baseurl }}/de_DE/utilisation.html)

---

[Vorherige: Startseite]({{ site.baseurl }}/de_DE/) — [Weiter: Konfiguration]({{ site.baseurl }}/de_DE/configuration.html)
