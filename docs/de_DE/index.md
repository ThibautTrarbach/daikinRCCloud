---
layout: default
title: Daikin Unified Dokumentation
---

# Daikin Unified Dokumentation

**Daikin Unified** steuert und überwacht Ihre Daikin-Geräte (Klimaanlagen, Altherma-Wärmepumpen …) von Jeedom aus, **unabhängig davon, wie sie angebunden sind**: über die Daikin-Cloud (Onecta), direkt in Ihrem lokalen Netzwerk (**Online-Controller**-Module) oder beides gleichzeitig. In Jeedom erscheinen alle Ihre Geräte auf dieselbe Weise, mit denselben Befehlen.

> Dieses Plugin hieß früher **Daikin ONECTA**. Nur der Name ändert sich: Ihre Geräte, Befehle und Einstellungen bleiben erhalten.

## Eine Integration, drei Verbindungsarten

| Modus | Funktionsweise | Für wen |
|-------|----------------|---------|
| **Cloud** | Das Plugin nutzt die Daikin-Cloud wie die Onecta-App (Konto **Developer Portal** oder **Mobile App**) | Alle in der Onecta-App sichtbaren Geräte |
| **Lokal** | Das Plugin spricht direkt mit dem WLAN-Modul des Geräts in Ihrem Netzwerk, ohne Internet und ohne Daikin-Konto | Geräte mit einem LAN-kompatiblen **Online-Controller**-Modul |
| **Beide (Hybrid)** | Cloud + LAN: Lokal wird verwendet, sobald es antwortet, sonst übernimmt die Cloud | Gemischte Installationen, oder für mehr Reaktionsfähigkeit und weniger Cloud-Kontingent |

Jedes Gerät zeigt ein Badge **Cloud**, **Lokal** oder **Beide**, damit Sie sehen, wie es gesteuert wird. Zur Wahl des Modus siehe [Verbindungsmodi]({{ site.baseurl }}/de_DE/authentification.html).

## Wofür ist dieses Plugin?

Mit diesem Plugin können Sie Ihre Daikin-Geräte in Jeedom wie jedes andere Smart-Home-Gerät integrieren:

- Deren Status auf Ihrem **Dashboard** anzeigen (optional mit eigenem HVAC-Widget)
- Sie über **Szenarien** oder **Sprachbefehle** steuern
- Heizung, Klimatisierung oder Belüftung nach Ihren Gewohnheiten automatisieren

Ihre Geräte werden **automatisch erkannt**, sobald das Plugin konfiguriert ist: über Ihr Daikin-Konto in der Cloud, über ihre IP oder die Netzwerkerkennung im lokalen Betrieb. Es gibt keine Schaltfläche „Gerät hinzufügen“.

## Was Sie tun können

| Funktion | Beschreibung |
|----------|-------------|
| **Ein / Aus** | Ihr Gerät ein- oder ausschalten |
| **Modi** | Kühlung, Heizung, Automatik, Entfeuchtung, reine Belüftung |
| **Sollwert** | Die gewünschte Temperatur einstellen |
| **Belüftung** | Geschwindigkeit und Luftstromrichtung wählen (je nach Modell) |
| **Spezialmodi** | Eco, Powerful, Streamer (je nach Modell) |
| **Temperaturen** | Raum- und Außentemperatur abfragen |
| **Luftfeuchtigkeit** | Raumluftfeuchtigkeit abfragen (je nach Modell) |
| **Verbrauch** | Energieverbrauch in kWh verfolgen (Tag, Woche, Monat) |
| **Zeitpläne** | In Onecta konfigurierte Zeitpläne aktivieren oder deaktivieren (Cloud) |
| **Urlaubsmodus** | Abwesenheitsmodus aktivieren (je nach Modell) |
| **Update** | Firmware-Update starten, wenn Daikin es anbietet (Cloud) |

> **Hinweis:** Die verfügbaren Befehle hängen von Ihrem Modell und dem Verbindungsmodus ab. Im lokalen Betrieb stellt ein Gerät nur das bereit, was sein Modul meldet (siehe [Nutzung]({{ site.baseurl }}/de_DE/utilisation.html)).

## Kompatible Geräte

| Linie / Typ | Beispiele |
|-------------|-----------|
| Mono-Zone-Klimatisierung | Daikin Perfera (FTXM), Stylish, Emura… |
| Erweiterte Klimatisierung | Modelle mit Eco-, Streamer-Modi, Luftstromausrichtung |
| Dual-Zone-Wärmepumpe | Daikin Altherma (Heizung + Warmwasser) |
| Multi-Zone-Klimatisierung | Anlagen mit mehreren Zonen |

- **In der Cloud:** jedes in der Daikin-Onecta-App sichtbare Gerät. Nicht aufgeführte Modelle werden dank der **automatischen Unterstützung aktueller Modelle** (standardmäßig aktiviert) berücksichtigt.
- **Lokal:** Geräte mit einem LAN-kompatiblen **Online-Controller**-Gateway (`BRP069A4x`, `BRP069B4x`, `BRP084A42` …). Die genaue Liste finden Sie unter [Konfiguration]({{ site.baseurl }}/de_DE/configuration.html#lan-kompatible-gateways).

## Was Sie benötigen

| Voraussetzung | Cloud | Lokal |
|---------------|-------|-------|
| **Jeedom** 4.4 oder höher | Ja | Ja |
| **Plugin mqtt2** installiert und aktiv | Ja | Ja |
| **Daikin-Konto** | **Developer Portal** oder **Mobile App** | Nein |
| **Internetzugang** | Ja | Nein (gleiches lokales Netzwerk wie die Geräte) |
| **LAN-kompatibles Online-Controller-Modul** | Nein | Ja |

Im Hybrid-Modus werden die Voraussetzungen beider Spalten benötigt.

## Inhaltsverzeichnis

| Seite | Beschreibung |
|-------|-------------|
| [Installation]({{ site.baseurl }}/de_DE/installation.html) | Plugin installieren und Ihre Geräte sichtbar machen |
| [Konfiguration]({{ site.baseurl }}/de_DE/configuration.html) | Plugin-Einstellungen (Cloud, lokal, erweitert) |
| [Verbindungsmodi]({{ site.baseurl }}/de_DE/authentification.html) | Cloud, lokal oder Hybrid wählen und einrichten |
| [Nutzung]({{ site.baseurl }}/de_DE/utilisation.html) | Ihre Geräte im Alltag steuern |
| [Limits und Best Practices]({{ site.baseurl }}/de_DE/quota-api.html) | Cloud-Kontingent, lokales Polling, Reaktionsfähigkeit |
| [Fehlerbehebung]({{ site.baseurl }}/de_DE/depannage.html) | Häufige Probleme lösen |

## Nützliche Links

- [Changelog]({{ site.baseurl }}/de_DE/changelog.html)
- [Jeedom-Forum](https://community.jeedom.com/t/pilotage-nouvelle-gamme-pac-daikin-perfera-ftxm-r/45187/55)
- [GitHub-Repository](https://github.com/ThibautTrarbach/daikinRCCloud)

---

**Weiter:** [Installation]({{ site.baseurl }}/de_DE/installation.html)
