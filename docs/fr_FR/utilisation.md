---
layout: default
title: Utilisation - Daikin ONECTA
---

# Utilisation

Cette page explique comment utiliser vos appareils Daikin au quotidien dans Jeedom : retrouver vos équipements, comprendre les commandes disponibles, les afficher sur le dashboard et les intégrer dans des scénarios.

## Retrouver vos équipements

1. Ouvrez **Plugins → Daikin ONECTA**.
2. Vos appareils apparaissent sous **Mes équipements**, sous forme de cartes.

Ils sont ajoutés **automatiquement** lors de la première synchronisation (cloud Onecta). Les modules **locaux uniquement** (Online Controller) s’ajoutent via les IP renseignées dans la configuration plugin.

Chaque carte affiche une pastille :

| Pastille | Signification |
|----------|----------------|
| **Cloud** | Pilotage via Onecta uniquement |
| **Local** | Pilotage LAN uniquement (module non lié au cloud) |
| **Les deux** | Cloud + LAN ; le daemon privilégie le local si joignable |

### Pont système Daikin2MQTT Bridge

Vous verrez toujours un équipement nommé **Daikin - Daikin2MQTT Bridge**. C'est normal : il s'agit du **pont système** du plugin, pas d'un appareil Daikin physique.

| Rôle | Exemples de commandes |
|------|----------------------|
| Authentification cloud | Authorization URL, Authorization Request |
| Supervision | Rate Limit, Modules List, WebSocket Connected |
| Actions globales | Refresh All Devices |

Vos **vrais appareils Daikin** (climatiseur, pompe à chaleur, etc.) apparaissent séparément sous le nom **Daikin - {nom}**, tel que défini dans l'application Onecta.

### Personnaliser un équipement

Cliquez sur la carte de l'équipement pour accéder à sa configuration :

| Réglage | Description |
|---------|-------------|
| **Nom** | Renommez l'équipement (ex. « Clim salon ») |
| **Objet parent** | Rattachez-le à une pièce ou un étage de votre domotique |
| **Catégorie** | Chauffage, confort, etc. |
| **Activer** | Active ou désactive l'équipement |
| **Visible** | Affiche ou masque l'équipement dans le dashboard |
| **Widget du plugin** | Active le widget HVAC dédié (voir ci-dessous) |
| **Lien panel mobile** | Affiche le bouton vers le panel sur le widget mobile |

### Informations sur l'appareil

Dans l'onglet **Équipement**, un encadré affiche les informations remontées par Daikin :

| Information | Utilité |
|-------------|---------|
| **Modèle** | Référence de votre appareil |
| **Numéro de série** | Identifiant unique |
| **Version firmware** | Version du logiciel embarqué |
| **Code erreur** | Code d'alerte éventuel — consultez la notice de votre appareil ou le support Daikin en cas de code affiché |

---

## Les commandes disponibles

Les commandes sont créées automatiquement selon votre modèle d'appareil. Elles se trouvent dans l'onglet **Commandes** de chaque équipement.

> **Note :** toutes les commandes ci-dessous ne sont pas forcément disponibles sur votre appareil. Cela dépend du modèle.

Pour un inventaire exhaustif (info / action, liaisons, types) par famille de modèle, voir le catalogue maintenu côté daemon : [jeedom-commands-catalog.md](https://github.com/ThibautTrarbach/daikintomqtt/blob/master/docs/jeedom-commands-catalog.md) (dépôt daikintomqtt).

### Pilotage principal

| Ce que vous voulez faire | Commande dans Jeedom |
|--------------------------|---------------------|
| Allumer / éteindre | **State** (ou Marche) |
| Changer le mode (froid, chaud, auto, sec, ventilateur) | **Operation Mode** |
| Régler la température souhaitée | **Temperature Control** |

### Ventilation

| Ce que vous voulez faire | Commande dans Jeedom |
|--------------------------|---------------------|
| Choisir le mode de ventilation | **Fan Current Mode** |
| Régler la vitesse du ventilateur | **Fan Fixed** |
| Orienter le flux d'air horizontalement | **Fan Horizontal** (selon modèle) |
| Orienter le flux d'air verticalement | **Fan Vertical** (selon modèle) |

### Modes spéciaux

| Ce que vous voulez faire | Commande dans Jeedom |
|--------------------------|---------------------|
| Activer le mode économique | **Eco Mode** |
| Activer le mode puissant | **Powerful Mode** |
| Activer le mode streamer (purification) | **Streamer Mode** |

### Informations (lecture seule)

| Ce que vous voulez consulter | Commande dans Jeedom |
|------------------------------|---------------------|
| Température ambiante | **Room Temperature** |
| Température extérieure | **Outdoor Temperature** |
| Humidité ambiante | **Room Humidity** |

### Consommation énergétique

| Ce que vous voulez consulter | Commande dans Jeedom |
|------------------------------|---------------------|
| Consommation chauffage (jour / semaine / mois) | **Heating Consumption D/W/M** |
| Consommation refroidissement (jour / semaine / mois) | **Cooling Consumption D/W/M** |

Les compteurs sont mis à jour automatiquement chaque jour (vers 23h58 par défaut).

### Plannings et modes avancés

| Ce que vous voulez faire | Commande dans Jeedom |
|--------------------------|---------------------|
| Activer / désactiver un planning Onecta | **Schedule** (selon modèle) |
| Activer le mode vacances | **Preset Away** (selon modèle) |
| Lancer une mise à jour firmware | **Firmware Update** (si proposée par Daikin) |

---

## Fonctions disponibles en LAN

Avec le contrôle local (passerelle compatible, daemon ≥ 2.3.0), les commandes suivantes sont aussi pilotables en LAN, sous les mêmes noms qu’en cloud. Un module **Local uniquement** n’expose que ce que l’unité annonce.

| Fonction | Commandes | Limites en LAN |
|----------|-----------|----------------|
| Modes **Powerful** / **Econo** / **Streamer** | `_powerfulMode`, `_econoMode`, `_streamerMode`, `_isPowerfulModeActive` | Selon l’unité. Certaines Emura refusent le mode spécial en local : un appareil **Les deux** (cloud + LAN) repasse alors par le cloud |
| **Limitation de puissance** | `_demandControlCurrentMode` (off / auto / fixe), `_demandControlFixed` (40 à 100 %, par pas de 5) | Le mode programmé n’est pas pilotable en LAN |
| **Consommation** chauffage / refroidissement (jour / semaine / mois) | `_heatingConsumptionD/W/M`, `_coolingConsumptionD/W/M` | Actualisée toutes les 10 minutes environ. L’horloge des modules jamais reliés au cloud est réglée automatiquement |

Un module **Local uniquement** apparaît avec le modèle `BRP069B4x` (auparavant `BRP069A42`).

### Commandes Warning State / Caution State d’un module local

Sur un module **Local uniquement**, les infos `_isInWarningState` et `_isInCautionState` valaient toujours `off` : le daemon 2.3.0 ne les publie plus. Le plugin ne supprime pas les commandes que le daemon cesse de publier : elles restent sur l’équipement avec leur dernière valeur. Vous pouvez les supprimer à la main dans l’onglet **Commandes** ; elles ne seront pas recréées.

---

## Appareils multi-zones

Certains modèles, notamment les pompes à chaleur **Altherma**, disposent de plusieurs zones indépendantes. Dans ce cas, vous verrez des commandes séparées pour chaque zone :

- **Zone 1** : chauffage principal
- **Zone 2** : eau chaude sanitaire, ou seconde zone de chauffage

Chaque zone possède ses propres commandes de marche, mode et consigne.

---

## Afficher sur le dashboard

### Widget HVAC du plugin (optionnel)

Le plugin propose un **widget dédié** (inspiré de DaikinOnlineCtrl) qui regroupe marche/arrêt, mode, consigne, ventilation et sondes sur une seule tuile (dashboard, mobile et panel).

Ces options se trouvent dans l'onglet **Équipement** de chaque appareil Daikin (elles n'apparaissent pas sur le pont système) :

| Option | Défaut | Description |
|--------|--------|-------------|
| **Widget du plugin** — *Utiliser le widget HVAC (type DaikinOnlineCtrl)* | Désactivé | Remplace la tuile Jeedom standard par le widget HVAC du plugin |
| **Lien panel mobile** — *Afficher le bouton vers le panel sur le widget mobile* | Activé | Sur la vue mobile, affiche un bouton pour ouvrir le **panel** (vue type application) |

1. Ouvrez l'équipement (pas le pont système).
2. Cochez **Utiliser le widget HVAC (type DaikinOnlineCtrl)**.
3. (Optionnel) Cochez ou décochez **Afficher le bouton vers le panel sur le widget mobile**.
4. Sauvegardez, puis placez l'équipement sur le dashboard / design.

Sur les appareils multi-zones (ex. Altherma), un **sélecteur de zone** apparaît en haut de la tuile. Les onglets absents (pas de ventilateur, etc.) sont masqués automatiquement.

Le widget se met à jour dès qu'une valeur change, sans recharger la page, en conservant la zone et l'onglet sélectionnés. La consigne se règle par pas de **0,5 °C** (dashboard, mobile et panel).

> Le widget HVAC est **désactivé par défaut** pour ne pas changer le comportement des installations existantes.

### Tuiles Jeedom standard

Sans le widget du plugin :

1. Ouvrez l'équipement et allez dans l'onglet **Commandes**.
2. Rendez **visibles** les commandes que vous souhaitez afficher.
3. Ajoutez-les à votre dashboard via le configurateur de design Jeedom.

Les commandes binaires s'affichent sous forme de boutons. Les consignes de température s'affichent sous forme de curseur (slider).

**Conseil :** pour un usage quotidien, rendez visibles au minimum **State**, **Operation Mode** et **Temperature Control**.

---

## Utiliser dans les scénarios

Vos appareils Daikin peuvent être intégrés dans n'importe quel scénario Jeedom, comme les autres équipements.

### Exemples

**Confort été :**
> Si température salon > 26°C → Allumer la clim en mode refroidissement, consigne 24°C

**Mode nuit :**
> À 22h00 → Activer le mode Eco sur toutes les climatisations

**Départ en vacances :**
> Quand le mode « Absence » est activé → Activer Preset Away sur la PAC

**Économie d'énergie :**
> Si personne n'est à la maison → Éteindre la climatisation

**Retour à la maison :**
> Quand la géolocalisation détecte un retour → Allumer la clim, mode auto, consigne 22°C

Pour créer un scénario, allez dans **Outils → Scénarios** et utilisez les commandes de vos équipements Daikin comme actions ou conditions.

---

## Modifier les commandes

Les commandes sont générées automatiquement par le plugin. Vous pouvez :

- Renommer une commande
- Changer sa visibilité et son historisation
- Modifier son icône

Les champs **Min**, **Max** et **Unité** sont grisés : ils sont fournis par le daemon et réappliqués à chaque démarrage (une valeur personnalisée auparavant est remplacée). Les listes de valeurs suivent aussi le daemon.

> **Attention :** évitez de supprimer des commandes générées automatiquement. Elles peuvent être recréées lors de la prochaine synchronisation.

---

[Précédent : Authentification]({{ site.baseurl }}/fr_FR/authentification.html) — [Suivant : Limites et bonnes pratiques]({{ site.baseurl }}/fr_FR/quota-api.html)
