---
layout: default
title: Authentifizierung - Daikin ONECTA
---

# Authentifizierung

Um Ihre Daikin-Geräte von Jeedom aus zu steuern, wählen Sie einen Verbindungsmodus: Onecta-Cloud oder **nur lokal** (LAN, ohne Daikin-Konto).

## Welchen Modus wählen?

**Developer Portal** ist der von Daikin angebotene **offizielle** Betriebsmodus (öffentliche API des Developer-Portals).

**Mobile App** wird von Daikin **nicht offiziell unterstützt**. Der Modus basiert auf einer nicht öffentlichen API der offiziellen Mobil-App und kann **jederzeit ohne Vorankündigung** ausfallen.

| | Developer Portal (empfohlen) | Mobile App | Nur lokal |
|---|-------------------------------|------------|------------------|
| **Status** | Offiziell Daikin | Inoffiziell — kann jederzeit ausfallen | LAN-HTTP (Online Controller) |
| **Zugangsdaten** | Client ID + Client Secret | Onecta-E-Mail + Passwort **und** Client ID + Client Secret | Keine (LAN-IPs) |
| **Gleiches Konto wie Mobile App?** | Nein (separates Developer-Konto) | Ja (+ Anwendung im Developer Portal) | Nein |
| **Tageskontingent** | 200 Anfragen | 3000 Anfragen | Keines |
| **Echtzeit-Updates** | Nein | Ja | LAN-Polling |
| **Einrichtung** | OAuth-Verfahren | OAuth-Verfahren + 2 Felder | IP-Liste |

> **Wichtig:** Der **Mobile-App**-Modus stützt sich ebenfalls auf das OAuth des Developer Portals. Sie müssen **das Developer-Portal-Verfahren durchführen** (Anwendung erstellen, Client ID / Secret, Redirect URI und Autorisierung) – **zusätzlich** zur Eingabe von Onecta-E-Mail und Passwort.

### Modus „Nur lokal“ (LAN)

1. Wählen Sie **Nur lokal (LAN)**.
2. Tragen Sie die **IPv4-Adressen** der Online-Controller-Module ein (`BRP069A4x` / `B4x`, `BRP084A42`) oder aktivieren Sie die **Automatische Erkennung**.
3. Speichern Sie und starten Sie den Daemon neu.

Es ist kein Onecta-Konto erforderlich: Der Cloud-Client wird nicht gestartet.

---

## Developer-Portal-Modus

Dieser Modus verwendet eine auf dem [Daikin Developer Portal](https://developer.cloud.daikineurope.com/) erstellte Anwendung. Das ist die **offizielle** Arbeitsweise von Daikin. Kontingent: 200 Anfragen/Tag. Für die erste Verbindung ist ein OAuth-Verfahren erforderlich.

### Erstkonfiguration

1. Öffnen Sie **Plugins → Daikin ONECTA → Konfiguration**.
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

1. Öffnen Sie **Plugins → Daikin ONECTA → Konfiguration**.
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

---

[Vorherige: Konfiguration]({{ site.baseurl }}/de_DE/configuration.html) — [Weiter: Nutzung]({{ site.baseurl }}/de_DE/utilisation.html)
