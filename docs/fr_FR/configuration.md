---
layout: default
title: Configuration - Daikin Unified
---

# Configuration

La page de configuration se trouve dans **Plugins → Daikin Unified → Configuration**.

La plupart des utilisateurs n'ont besoin de modifier que la section **Connexion Daikin** (et **Contrôle local (LAN)** s'ils possèdent un module Online Controller). Les autres réglages sont accessibles via la case **Configuration avancée**.

---

## Connexion Daikin

C'est la section la plus importante : elle définit comment Jeedom joint vos appareils (cloud, local ou les deux).

### Mode d'authentification

Trois modes sont disponibles :

| Mode | Description | Quota journalier |
|------|-------------|------------------|
| **Developer Portal** | Application sur le [portail développeur Daikin](https://developer.cloud.daikineurope.com/) | 200 interrogations/jour |
| **Mobile App** | Identifiants du compte Onecta (application mobile) **+ configuration Developer Portal (OAuth)** | 3000 interrogations/jour |
| **Local uniquement (LAN)** | Aucun compte Onecta : modules Online Controller via HTTP local | Aucun (pas de cloud) |

Le mode **hybride** s'obtient en choisissant un mode cloud puis en activant le **Contrôle local (LAN)** ci-dessous. Consultez [Modes de connexion]({{ site.baseurl }}/fr_FR/authentification.html) pour choisir.

### Identifiants

Selon le mode choisi :

- **Developer Portal :** saisissez le **Client ID** et le **Client Secret** de votre application Daikin Developer.
- **Mobile App :** saisissez votre **email Onecta** et votre **mot de passe Onecta**, **puis** le **Client ID** et le **Client Secret** dans le bloc **Developer Portal (OAuth)** affiché en dessous. Ce mode s’appuie aussi sur l’OAuth du portail développeur : la procédure d’autorisation est la même qu’en Developer Portal (voir [Modes de connexion]({{ site.baseurl }}/fr_FR/authentification.html)).
- **Local uniquement (LAN) :** aucun identifiant ; renseignez les IP de vos modules ou activez la **Découverte automatique** dans la section **Contrôle local (LAN)** ci-dessous.

### Quota API journalier

Ce champ affiche le nombre maximum d'interrogations cloud autorisées par jour selon votre mode de connexion (sans objet en Local uniquement). Il est calculé automatiquement et n'est pas modifiable.

Pour comprendre ce que cela implique concrètement, consultez [Limites et bonnes pratiques]({{ site.baseurl }}/fr_FR/quota-api.html).

### Versions

Les versions du plugin et du service interne sont affichées en lecture seule. Indiquez-les si vous demandez de l'aide sur le forum.

---

## Contrôle local (LAN)

Cette section est toujours visible, sans cocher **Configuration avancée** :

- la case **Activer le contrôle local** est masquée en mode **Local uniquement (LAN)**, où le LAN est de toute façon utilisé ;
- les autres réglages s’affichent quand le contrôle local est activé ou en mode **Local uniquement (LAN)**.

| Réglage | Description |
|---------|-------------|
| **Activer le contrôle local** | Priorise le HTTP local pour les modules Online Controller **compatibles LAN** (voir le tableau ci-dessous) s’ils sont joignables ; sinon cloud Onecta |
| **Modules locaux (IP)** | IPv4 des modules **non liés à Onecta**, séparées par espace / virgule / ligne. En mode Local uniquement, **obligatoire** sauf si la **Découverte automatique** est activée : sans IP ni découverte, le daemon ne démarre pas (message sur la page Santé du démon) |
| **Découverte automatique** | Recherche des modules par broadcast UDP (désactivée par défaut, daemon ≥ 2.3.0). Voir **Découverte automatique** ci-dessous |
| **Timeout LAN** | Timeout HTTP local (défaut 5000 ms) |
| **Intervalle polling LAN** | Rafraîchissement HTTP local périodique (défaut 60 s, plage 5–300). Indépendant du polling cloud et du quota Onecta |

Sur les équipements **compatibles LAN** uniquement (voir le tableau ci-dessous, ou pastille Local), le champ **IP locale (override)** force l’adresse LAN. Il est masqué pour les autres modèles. Redémarrez le daemon après modification.

### Passerelles compatibles LAN

Le contrôle local ne fonctionne qu’avec les passerelles qui exposent l’API HTTP LAN classique. Le modèle est celui affiché dans **Informations sur l’appareil** (`modelInfo` remonté par Onecta) ; un suffixe de révision (`BRP084A42-1`) est ignoré.

| Passerelle | Compatible LAN |
|------------|----------------|
| `BRP069A41`, `BRP069A42`, `BRP069A43`, `BRP069A44` | Oui |
| `BRP069B41`, `BRP069B42`, `BRP069B45` | Oui |
| `BRP069A4x`, `BRP069B4x` (noms de famille renvoyés par Onecta) | Oui (daemon ≥ 2.3.0) |
| `BRP084A42` (firmware < 2.8) | Oui |
| `BRP084A42` en firmware ≥ 2.8 | Non : API JSON, non supportée |
| `BRP069C*` (ex. `BRP069C4x`) | Non : cloud uniquement |
| `BRP069A61`, `BRP069A62`, `BRP069A78` | Non : cloud uniquement |
| `BRP072C*` | Non : HTTPS avec clé, non implémenté |

Avant le daemon 2.3.0, une passerelle remontée par Onecta sous un nom de famille (`BRP069A4x` / `BRP069B4x`) ne passait en hybride qu’avec une **IP locale (override)** saisie à la main.

### Découverte automatique

Option **Découverte automatique** (désactivée par défaut, daemon ≥ 2.3.0) : le daemon envoie un broadcast UDP sur le port 30050 (réponses reçues sur le port 30000), au démarrage puis toutes les 5 minutes environ.

- En mode **Local uniquement (LAN)** : les modules trouvés sont ajoutés automatiquement et leurs changements d’IP sont suivis. La liste **Modules locaux (IP)** devient facultative.
- En mode hybride (contrôle local activé avec un compte Onecta) : la découverte retrouve seulement l’IP des appareils cloud, par leur adresse MAC. L’IP utilisée est, par priorité : **IP locale (override)**, puis découverte, puis IP remontée par Onecta.

Limites réseau :

- Jeedom et les modules doivent être sur le **même réseau (même VLAN)** : le broadcast ne traverse pas les routeurs.
- Jeedom sous **Docker** : utilisez `network_mode: host`. En réseau bridge, le broadcast n’atteint pas le LAN.
- Le **port UDP 30000** doit être libre sur la machine Jeedom.

Si la découverte ne trouve pas un module, renseignez son IP à la main.

Pastille équipement : **Cloud** / **Local** / **Les deux** (selon `_device.accessMode`).

---

## Configuration avancée

Cochez **Configuration avancée** pour afficher les réglages supplémentaires. **La plupart des utilisateurs peuvent laisser les valeurs par défaut.**

### Fréquence de mise à jour (cloud)

Ces réglages déterminent à quelle fréquence Jeedom interroge le cloud Daikin pour connaître l'état de vos appareils. En local, c'est l'**Intervalle polling LAN** de la section **Contrôle local (LAN)** qui s'applique.

| Réglage | Défaut | Description |
|---------|--------|-------------|
| **Intervalle en journée** | 15 min | Fréquence de vérification  pendant le jour |
| **Intervalle la nuit** | 30 min | Fréquence de vérification pendant la nuit  |
| **Début de la nuit** | 22h | Heure à laquelle commence la période nuit |
| **Fin de la nuit** | 7h | Heure à laquelle se termine la période nuit |

> **Conseil :** avec le mode Mobile App et les mises à jour en temps réel activées, vous pouvez augmenter ces intervalles sans perdre en réactivité.

Le champ **Nombre de requêtes planifiées/jour** estime combien d'interrogations GET le daemon planifiera chaque jour (polling + stats énergie), en tenant compte du mode d'authentification et du WebSocket. La mise à jour est automatique lorsque vous modifiez les réglages. Les commandes et refresh post-action s'ajoutent à cette estimation.

### Comportement après une commande

Quand vous actionnez une commande (changer la température, allumer la clim…), le plugin peut réagir de trois façons :

| Mode | Comportement | Quand l'utiliser |
|------|--------------|------------------|
| **1 — Rafraîchissement complet différé** | Attend puis vérifie l'état réel auprès de Daikin | Si vous voulez une confirmation systématique du cloud |
| **2 — Mise à jour immédiate** | Met à jour Jeedom tout de suite, sans vérifier Daikin | Pour économiser le quota, si la réactivité suffit |
| **3 — Hybride** (défaut) | Mise à jour immédiate + vérification Daikin après un délai | **Recommandé** — bon équilibre réactivité / fiabilité |

**Délai de rafraîchissement :** en mode 1 et 3, temps d'attente avant la vérification auprès de Daikin (défaut : 60 secondes). Laissez ce délai si vos appareils mettent un peu de temps à réagir.

**Stratégie de vérification :**

| Stratégie | Description |
|-----------|-------------|
| **Fusion avec la synchronisation** (défaut) | Si une synchronisation planifiée arrive bientôt, le plugin attend plutôt que de faire une requête supplémentaire |
| **Vérification dédiée** | Le plugin interroge Daikin spécifiquement après chaque commande |
| **Pas de vérification** | Aucune interrogation cloud après une commande |

**Refresh des statistiques énergie :** heure quotidienne (défaut 23h58) à laquelle le plugin met à jour les compteurs de consommation kWh.

### Prise en charge automatique des modèles

| Option | Défaut | Description |
|--------|--------|-------------|
| **Modèles inconnus** | Activé | Permet de piloter automatiquement les modèles Daikin non listés explicitement |
| **Capteurs en lecture seule** | Activé | Affiche les températures extérieures, diagnostics, etc. |
| **Publication si changement** | Activé | Ne met à jour Jeedom que lorsque une valeur a réellement changé |

Désactivez **Modèles inconnus** uniquement si vous rencontrez un comportement anormal avec un appareil non reconnu.

### Options supplémentaires

| Option | Défaut | Description |
|--------|--------|-------------|
| **WebSocket temps réel** | Activé | Reçoit les changements d'état en direct (mode Mobile App uniquement) |
| **Port d'authentification** | 8765 | Port local du callback OAuth (modes Developer Portal et Mobile App) |
| **Préfixe MQTT** | daikinToMQTT | Laisser par défaut sauf conflit avec un autre plugin |

---

## Réglages experts

> **Ne modifiez ces réglages que si le support vous le demande ou si vous savez pourquoi.**

### Transport HTTP

Si le plugin n'arrive pas à communiquer avec Daikin (erreurs réseau répétées, blocage par un pare-feu), passez de **Node.js** à **curl**. Cela utilise un autre moteur réseau qui contourne parfois les blocages.

### Configuration des dépendances

Permet de choisir quelle version du service interne du plugin est installée (branche ou version précise). **Laissez les valeurs par défaut** (`release-beta`) sauf instruction contraire du support.

En type **Commit**, un hash introuvable fait échouer le clonage : l'installation tente alors le téléchargement de secours au lieu d'installer silencieusement la branche par défaut.

Après toute modification, relancez l'installation des dépendances.

---

[Précédent : Installation]({{ site.baseurl }}/fr_FR/installation.html) — [Suivant : Modes de connexion]({{ site.baseurl }}/fr_FR/authentification.html)
