---
layout: default
title: Verbindungsmodi - Daikin Unified
---

# Verbindungsmodi

Daikin Unified kann Ihre Geräte auf zwei Arten erreichen, über die **Cloud** und **lokal**, und beide kombinieren. Wählen Sie den Modus unter **Plugins → Daikin Unified → Konfiguration** im Feld **Authentifizierungsmodus** und aktivieren Sie bei Bedarf die **Lokale Steuerung (LAN)**.

## Welchen Modus wählen?

| | Nur lokal | Cloud — Developer Portal | Cloud — Mobile App | Hybrid (Cloud + lokal) |
|---|-----------|--------------------------|--------------------|------------------------|
| **Prinzip** | HTTP im eigenen Netzwerk, Online-Controller-Modul | Offizielle Daikin-API | API der Onecta-App | Cloud + LAN, lokal hat Vorrang |
| **Daikin-Konto** | Keines | Client ID + Client Secret | Onecta-E-Mail + Passwort **und** Client ID + Client Secret | Das des gewählten Cloud-Modus |
| **Internet erforderlich** | Nein | Ja | Ja | Ja (das LAN funktioniert auch ohne) |
| **Tageskontingent** | Keines | 200 Anfragen | 3000 Anfragen | Das des Cloud-Modus, weniger beansprucht |
| **Updates** | LAN-Polling (Standard 60 s) | Cloud-Polling | Echtzeit (WebSocket) | LAN- + Cloud-Polling |
| **Geräte** | LAN-kompatible Gateways | Alle der Onecta-App | Alle der Onecta-App | Alle; LAN für kompatible |
| **Status** | Unterstützt | Offiziell Daikin (in der Cloud empfohlen) | Inoffiziell — kann jederzeit ausfallen | Unterstützt |

Kurz gesagt:

- **Haben alle Ihre Geräte ein LAN-kompatibles Gateway?** Dann genügt der Modus **Nur lokal**: kein Konto, kein Kontingent, keine Abhängigkeit vom Internet.
- **Sind manche Geräte nur über die Cloud erreichbar** (Gateways `BRP069C*`, `BRP069A6x` …)? Wählen Sie einen Cloud-Modus. **Developer Portal** ist der offizielle Modus von Daikin; **Mobile App** basiert auf einer nicht öffentlichen API, die ohne Vorankündigung ausfallen kann.
- **Sie möchten das Beste aus beiden Welten?** Wählen Sie einen Cloud-Modus und aktivieren Sie die **lokale Steuerung**: Das ist der **Hybrid-Modus**.

> **Wichtig:** Der **Mobile-App**-Modus stützt sich ebenfalls auf das OAuth des Developer Portals. Sie müssen **das Developer-Portal-Verfahren durchführen** (Anwendung erstellen, Client ID / Secret, Redirect URI und Autorisierung) – **zusätzlich** zur Eingabe von Onecta-E-Mail und Passwort.

---

## Modus „Nur lokal“ (LAN)

Das Plugin steuert die LAN-kompatiblen **Online-Controller**-Module direkt in Ihrem Netzwerk. Es ist kein Daikin-Konto erforderlich: Der Cloud-Client wird nicht gestartet.

1. Öffnen Sie **Plugins → Daikin Unified → Konfiguration**.
2. Wählen Sie **Nur lokal (LAN)**.
3. Tragen Sie im Abschnitt **Lokale Steuerung (LAN)** die **IPv4-Adressen** Ihrer Module ein (`BRP069A4x` / `B4x`, `BRP084A42`) oder aktivieren Sie die **Automatische Erkennung**.
4. Speichern Sie und starten Sie den Daemon (neu).

Die Geräte erscheinen mit dem Badge **Lokal**. Die Liste der kompatiblen Gateways und die Netzwerkgrenzen der Erkennung finden Sie unter [Konfiguration]({{ site.baseurl }}/de_DE/configuration.html#lan-kompatible-gateways).

---

## Developer-Portal-Modus

**Offizieller Cloud-Modus** von Daikin. Dieser Modus verwendet eine auf dem [Daikin Developer Portal](https://developer.cloud.daikineurope.com/) erstellte Anwendung. Das ist die **offizielle** Arbeitsweise von Daikin. Kontingent: 200 Anfragen/Tag. Für die erste Verbindung ist ein OAuth-Verfahren erforderlich.

### Erstkonfiguration

1. Öffnen Sie **Plugins → Daikin Unified → Konfiguration**.
2. Wählen Sie **Developer Portal (OAuth)**.
3. Geben Sie die **Client ID** und das **Client Secret** Ihrer Anwendung ein.
4. Klicken Sie auf **Speichern**.

### Anleitung für die erste Verbindung

#### Schritt 1: Developer-Konto erstellen

Gehen Sie zu [developer.cloud.daikineurope.com](https://developer.cloud.daikineurope.com/) und melden Sie sich an.

#### Schritt 2: Auf Ihre Anwendungen zugreifen

Klicken Sie oben rechts auf Ihre E-Mail-Adresse und wählen Sie **My Apps**.

#### Schritt 3: Anwendung erstellen

Klicken Sie auf **New App**, geben Sie einen Namen ein (z. B. „Jeedom"), wählen Sie **Onecta OIDC** als *Auth Strategy* und bestätigen Sie.

![Anwendung im Daikin Developer Portal erstellen](../assets/images/authentification/01-daikin-new-app.png)

#### Schritt 4: Zugangsdaten kopieren

Kopieren Sie die **Client ID** und das **Client Secret** in die Plugin-Konfiguration und speichern Sie.

#### Schritt 5: Plugin starten und URL abrufen

1. Starten Sie den Plugin-Dienst.
2. Öffnen Sie die Plugin-**Logs** (**Analyse → Logs**, Filter `daikinRCCloud`).
3. Kopieren Sie die in den Logs angezeigte **Authentifizierungs-URL** (z. B. `https://JEEDOM_IP:8765`).

![Authentifizierungs-URL in den Logs](../assets/images/authentification/02-auth-url-logs.png)

#### Schritt 6: Redirect-URL konfigurieren

1. Kehren Sie zum Daikin Developer Portal zurück.
2. Bearbeiten Sie Ihre Anwendung.
3. Fügen Sie die kopierte URL in das Feld **Redirect URI** ein.
4. Klicken Sie auf **Update**.

![Redirect-URI-Konfiguration im Daikin-Portal](../assets/images/authentification/03-redirect-uri.png)

#### Schritt 7: Zugriff autorisieren

1. Öffnen Sie die Authentifizierungs-URL in einem Browser.
2. Akzeptieren Sie das Zertifikat, falls Ihr Browser es anzeigt.
3. Folgen Sie dem Daikin-Autorisierungsverfahren.

#### Schritt 8: Verifizieren

Eine Erfolgsmeldung bestätigt, dass die Verbindung hergestellt ist. Ihre Geräte sollten in Jeedom erscheinen.

![Erfolgreiche Autorisierung](../assets/images/authentification/04-auth-success.png)

### Fehlerbehebung

- Wenn Daikin Ihren API-Schlüssel ungültig macht, starten Sie das Verbindungsverfahren ab Schritt 5 erneut.
- Prüfen Sie, ob der Authentifizierungsport (Standard: 8765) nicht von einer Firewall blockiert wird.
- Siehe das [Jeedom-Community-Tutorial](https://community.jeedom.com/t/onecta-cloud-api-key-invalidation-action-required/127311/33?u=thibaut_t), wenn Ihr Schlüssel ungültig gemacht wurde.

---

## Mobile-App-Modus

> **Achtung:** dieser Modus wird von Daikin **nicht offiziell unterstützt**. Er basiert auf einer nicht öffentlichen API der Onecta-App und kann **jederzeit ausfallen**. Bevorzugen Sie den [Developer-Portal-Modus](#developer-portal-modus) für den langfristigen Einsatz.

Dieser Modus verwendet dasselbe Konto wie die **Daikin Onecta**- oder **Daikin Residential Controller**-App auf Ihrem Smartphone.

> **Die Developer-Portal-Konfiguration ist ebenfalls erforderlich.** Der Mobile-App-Modus stützt sich teilweise auf das OAuth des Developer Portals: Ohne Client ID / Client Secret und ohne OAuth-Autorisierung funktioniert die Verbindung nicht vollständig.

### Konfiguration

1. Öffnen Sie **Plugins → Daikin Unified → Konfiguration**.
2. Wählen Sie **Mobile App**.
3. Geben Sie Ihre **Onecta-E-Mail** ein.
4. Geben Sie Ihr **Onecta-Passwort** ein.
5. Geben Sie im direkt darunter angezeigten Block **Developer Portal (OAuth)** die **Client ID** und das **Client Secret** Ihrer Anwendung ein (Schritte 1 bis 4 der [Developer-Portal-Anleitung](#developer-portal-modus)).
6. Klicken Sie auf **Speichern**.
7. Starten oder starten Sie den Plugin-Dienst neu.
8. Schließen Sie das OAuth-Verfahren mit den Schritten 5 bis 8 der [Developer-Portal-Anleitung](#developer-portal-modus) ab: Authentifizierungs-URL in den Logs, Redirect URI, Autorisierung.

### Funktionsweise

- Nach dem OAuth-Verfahren erfolgt die Verbindung automatisch beim Start des Plugins.
- Ihr Passwort wird sicher in Jeedom gespeichert.
- Echtzeit-Updates sind standardmäßig aktiviert, wodurch das Plugin sehr reaktionsschnell ist, ohne viel Kontingent zu verbrauchen.

### Fehlerbehebung

- Prüfen Sie, ob Sie sich mit denselben Zugangsdaten in der Daikin-Onecta-App auf Ihrem Smartphone anmelden können.
- Wenn Sie Ihr Onecta-Passwort geändert haben, aktualisieren Sie es in der Plugin-Konfiguration.
- Prüfen Sie, ob **Client ID** / **Client Secret** eingetragen sind und die OAuth-Autorisierung durchgeführt wurde (siehe „Fehlerbehebung“ im [Developer-Portal-Modus](#developer-portal-modus)).
- Starten Sie den Plugin-Dienst nach jeder Änderung neu.

## Hybrid-Modus (Cloud + lokal)

Der Hybrid-Modus kombiniert einen Cloud-Modus (Developer Portal oder Mobile App) mit der lokalen Steuerung:

1. Konfigurieren Sie zuerst Ihren Cloud-Modus (siehe oben) und prüfen Sie, ob Ihre Geräte erscheinen.
2. Aktivieren Sie im Abschnitt **Lokale Steuerung (LAN)** das Kontrollkästchen **Lokale Steuerung aktivieren**.
3. Speichern Sie und starten Sie den Daemon neu.

Geräte mit LAN-kompatiblem Gateway erhalten das Badge **Beide**: Der Daemon steuert sie lokal, sobald sie antworten, und weicht sonst auf die Cloud aus. Die übrigen bleiben auf **Cloud**. Die lokale IP wird automatisch gefunden (von Onecta gemeldete IP oder **Automatische Erkennung**); falls nötig, erzwingen Sie sie mit dem Feld **Lokale IP (Override)** des Geräts.

Die Cloud bleibt nützlich für Funktionen, die nur Daikin bereitstellt (Onecta-Zeitpläne, Firmware-Updates …), und für nicht LAN-kompatible Geräte.

---

[Vorherige: Konfiguration]({{ site.baseurl }}/de_DE/configuration.html) — [Weiter: Nutzung]({{ site.baseurl }}/de_DE/utilisation.html)
