---
layout: default
title: Documentation Daikin Unified
---

# Documentation Daikin Unified

**Daikin Unified** pilote et surveille vos appareils Daikin depuis Jeedom (climatiseurs, pompes à chaleur Altherma…), **quelle que soit la façon dont ils sont connectés** : par le cloud Daikin (Onecta), directement sur votre réseau local (modules **Online Controller**), ou les deux à la fois. Dans Jeedom, tous vos appareils se présentent de la même façon, avec les mêmes commandes.

> Ce plugin s'appelait auparavant **Daikin ONECTA**. Seul le nom change : vos équipements, commandes et réglages sont conservés.

## Une seule intégration, trois façons de se connecter

| Mode | Comment ça marche | Pour qui |
|------|-------------------|----------|
| **Cloud** | Le plugin passe par le cloud Daikin, comme l'application Onecta (compte **Developer Portal** ou **Mobile App**) | Tous les appareils visibles dans l'application Onecta |
| **Local** | Le plugin parle directement au module Wi-Fi de l'appareil, sur votre réseau, sans Internet ni compte Daikin | Appareils équipés d'un module **Online Controller** compatible LAN |
| **Les deux (hybride)** | Cloud + LAN : le local est utilisé dès qu'il répond, le cloud prend le relais sinon | Installations mixtes, ou pour gagner en réactivité et économiser le quota cloud |

Chaque équipement affiche une pastille **Cloud**, **Local** ou **Les deux** pour savoir comment il est piloté. Pour choisir votre mode, voir [Modes de connexion]({{ site.baseurl }}/fr_FR/authentification.html).

## À quoi sert ce plugin ?

Avec ce plugin, vous pouvez intégrer vos appareils Daikin dans Jeedom comme n'importe quel autre équipement domotique :

- Afficher leur état sur votre **dashboard** (widget HVAC dédié en option)
- Les piloter via des **scénarios** ou des **commandes vocales**
- Automatiser le chauffage, la climatisation ou la ventilation selon vos habitudes

Vos appareils sont **découverts automatiquement** dès que le plugin est configuré : par votre compte Daikin en cloud, par leur IP ou par la découverte réseau en local. Il n'y a pas de bouton « Ajouter un équipement ».

## Ce que vous pouvez faire

| Fonction | Description |
|----------|-------------|
| **Marche / arrêt** | Allumer ou éteindre votre appareil |
| **Modes** | Froid, chaud, automatique, séchage, ventilation seule |
| **Consigne** | Régler la température souhaitée |
| **Ventilation** | Choisir la vitesse et l'orientation du flux d'air (selon modèle) |
| **Modes spéciaux** | Eco, Powerful, Streamer (selon modèle) |
| **Températures** | Consulter la température ambiante et extérieure |
| **Humidité** | Consulter l'humidité ambiante (selon modèle) |
| **Consommation** | Suivre la consommation énergétique en kWh (jour, semaine, mois) |
| **Plannings** | Activer ou désactiver les plannings configurés dans Onecta (cloud) |
| **Mode vacances** | Activer le mode absence (selon modèle) |
| **Mise à jour** | Lancer une mise à jour firmware si Daikin la propose (cloud) |

> **Note :** les commandes exactes dépendent de votre modèle et du mode de connexion. En local, un appareil n'expose que ce que son module annonce (voir [Utilisation]({{ site.baseurl }}/fr_FR/utilisation.html)).

## Équipements compatibles

| Gamme / type | Exemples |
|--------------|----------|
| Climatisation mono-zone | Daikin Perfera (FTXM), Stylish, Emura… |
| Climatisation étendue | Modèles avec modes eco, streamer, orientation du flux |
| Pompe à chaleur dual-zone | Daikin Altherma (chauffage + eau chaude) |
| Climatisation multi-zone | Installations avec plusieurs zones |

- **En cloud :** tout appareil visible dans l'application Daikin Onecta. Les modèles non listés sont pris en charge grâce à la **prise en charge automatique des modèles récents** (activée par défaut).
- **En local :** appareils équipés d'une passerelle **Online Controller** compatible LAN (`BRP069A4x`, `BRP069B4x`, `BRP084A42`…). La liste exacte est dans [Configuration]({{ site.baseurl }}/fr_FR/configuration.html#passerelles-compatibles-lan).

## Ce qu'il vous faut

| Prérequis | Cloud | Local |
|-----------|-------|-------|
| **Jeedom** 4.4 ou supérieur | Oui | Oui |
| **Plugin mqtt2** installé et actif | Oui | Oui |
| **Compte Daikin** | **Developer Portal** ou **Mobile App** | Non |
| **Accès Internet** | Oui | Non (même réseau local que les appareils) |
| **Module Online Controller compatible LAN** | Non | Oui |

En mode hybride, il faut les prérequis des deux colonnes.

## Sommaire

| Page | Description |
|------|-------------|
| [Installation]({{ site.baseurl }}/fr_FR/installation.html) | Installer le plugin et faire apparaître vos appareils |
| [Configuration]({{ site.baseurl }}/fr_FR/configuration.html) | Réglages du plugin (cloud, local, avancé) |
| [Modes de connexion]({{ site.baseurl }}/fr_FR/authentification.html) | Choisir et mettre en place cloud, local ou hybride |
| [Utilisation]({{ site.baseurl }}/fr_FR/utilisation.html) | Piloter vos appareils au quotidien |
| [Limites et bonnes pratiques]({{ site.baseurl }}/fr_FR/quota-api.html) | Quota cloud, polling local, réactivité |
| [Dépannage]({{ site.baseurl }}/fr_FR/depannage.html) | Résoudre les problèmes courants |

## Liens utiles

- [Changelog]({{ site.baseurl }}/fr_FR/changelog.html)
- [Forum Jeedom](https://community.jeedom.com/t/pilotage-nouvelle-gamme-pac-daikin-perfera-ftxm-r/45187/55)
- [Dépôt GitHub](https://github.com/ThibautTrarbach/daikinRCCloud)

---

**Suite :** [Installation]({{ site.baseurl }}/fr_FR/installation.html)
