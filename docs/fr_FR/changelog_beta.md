---
layout: default
title: Changelog Daikin Unified (Beta)
---

# Changelog Daikin Unified

Toutes les modifications notables de ce plugin seront documentées sur cette page.

## [2.0.0] - 2026-12-02

> Le plugin devient **Daikin Unified** : un seul plugin pour piloter vos appareils Daikin en cloud, en local (LAN) ou les deux. L'identifiant technique (`daikinRCCloud`) ne change pas : équipements, commandes, réglages et logs sont conservés, aucune action n'est requise.

### Modifié — Plugin
- Nom affiché **Daikin Unified** (au lieu de **Daikin ONECTA**) dans les menus Jeedom, le panel mobile et le post communauté pré-rempli
- Description du plugin : cloud Onecta et/ou contrôle local LAN

### Modifié — Documentation
- Documentation réorganisée autour des trois modes de connexion (cloud, local, hybride) au lieu du seul cloud Onecta
- La page **Authentification** devient **Modes de connexion** : comparatif des modes, mise en place du mode Local uniquement et du mode hybride
- **Limites et bonnes pratiques** : comparatif quota cloud / polling local

## [1.2.0] - 2026-12-02

> Daemon **2.3.0** requis pour la découverte automatique et les nouvelles fonctions LAN (un daemon 2.2.0 démarre toujours, sans ces fonctions)

### Ajouté — Plugin
- Option **Découverte automatique** (`daikin_local_discovery`, désactivée par défaut) dans la section **Contrôle local (LAN)** : le daemon cherche les modules par broadcast UDP. En mode **Local uniquement**, la liste d’IP devient facultative : le daemon démarre sans IP si la découverte est activée
- Nouvelles fonctions LAN du daemon 2.3.0, créées par l’auto-découverte des commandes (rien à configurer) : modes Powerful / Econo / Streamer, limitation de puissance (off / auto / fixe 40–100 %), consommation chauffage / refroidissement jour / semaine / mois

### Modifié — Plugin
- Passerelles compatibles LAN alignées sur le daemon 2.3.0 : `BRP069A41` à `A44`, `BRP069B41` / `B42` / `B45`, noms de famille Onecta `BRP069A4x` / `BRP069B4x` et `BRP084A42` (suffixe de révision `-1` ignoré). Le mode hybride fonctionne avec les noms de famille renvoyés par Onecta, sans override d’IP manuel, et le champ **IP locale (override)** s’affiche pour ces modèles
- Un équipement **Local uniquement** apparaît avec le modèle `BRP069B4x` (au lieu de `BRP069A42`). Ses infos `_isInWarningState` / `_isInCautionState` (toujours `off`) ne sont plus publiées : le plugin ne les supprime pas, vous pouvez les supprimer à la main

### Modifié — Documentation
- Tableau des passerelles compatibles LAN, découverte automatique et ses limites réseau, fonctions disponibles en LAN

## [1.1.0] - 2026-11-29

> Version minimale du daemon requise : **2.2.0** (le plugin refuse de démarrer un daemon plus ancien ; réinstallez les dépendances)

### Ajouté — Plugin
- Contrôle local LAN (Online Controller) : config plugin + override IP par équipement ; le daemon privilégie le LAN si joignable
- Mode d’auth **Local uniquement (LAN)** : démarrage sans Onecta
- Pastille équipement **Cloud** / **Local** / **Les deux** (`_device.accessMode`)
- Réglage **Intervalle polling LAN** (`daikin_local_pollIntervalSeconds`, défaut 60 s) — refresh local indépendant du quota cloud

### Modifié — Plugin
- Mode **Mobile App** : la page de configuration affiche aussi le bloc **Developer Portal (OAuth)** (Client ID / Client Secret, tutoriel, port d'authentification), car ce mode s'appuie également sur l'OAuth du portail développeur. Documentation mise à jour en conséquence
- Page de configuration : section **Contrôle local (LAN)** dédiée, visible sans cocher **Configuration avancée**. La case **Activer le contrôle local** est masquée en mode **Local uniquement** ; IP, timeout et polling LAN s'affichent quand le LAN est actif
- Logs : les versions du plugin et du daemon ne sont plus écrites en niveau info à chaque lecture (niveau debug)

### Modifié — Documentation
- Contrôle local (LAN), mode **Local uniquement**, pastille d'accès, champs Min/Max/Unité grisés et rafraîchissement du widget documentés (installation, configuration, authentification, utilisation, quotas, dépannage) dans toutes les langues

### Sécurité — Plugin
- Les valeurs reçues du daemon (MQTT) ne sont plus interprétées comme des expressions Jeedom : elles sont enregistrées telles quelles (corrige une exécution de code possible via une valeur forgée)
- Accès HTTP au dossier `data/` interdit (`.htaccess`) et `settings.yml` créé en `0600` : il contient le mot de passe Onecta, le client secret et les identifiants MQTT
- Les identifiants MQTT ne sont plus écrits dans les logs en mode debug
- Échappement des données affichées dans la pastille d'accès et le widget HVAC (dashboard, mobile, panel)
- Panel mobile : seuls les équipements autorisés en lecture pour l'utilisateur sont affichés
- Page équipement : les informations reçues du daemon (modèle, n° de série, SSID, rapport de debug…) sont affichées en texte brut et ne sont plus interprétées comme du HTML
- Notification d'authentification : seules les URL Daikin (`daikin.eu`, `daikineurope.com`) ou du serveur de callback local sont affichées

### Corrigé — Plugin
- Widget du plugin : icônes dédiées pour les directions (oscillation horizontale / verticale, arrêt, windNice, flux sol) ; les valeurs sans icône dédiée (fixed, valeurs inconnues) affichent leur texte sous l'icône dans la bulle au lieu de déborder en blanc sur blanc ; libellé complet en infobulle ; dans l'onglet Direction, seul le bouton actif de chaque axe est surligné
- Widget du plugin (dashboard, mobile, panel) : les boutons +/− de consigne s'affichent tout de suite et se cumulent (ex. 4 clics = +2 °C) ; une seule commande part 1 s après le dernier clic
- Widget du plugin : l'affichage se met à jour sans recharger la page après une commande (le commentaire en tête des templates bloquait le redessin par le core)
- Contrôle local : les IP des modules saisies dans la configuration étaient perdues à la sauvegarde (champ en double enregistré en tableau), ce qui empêchait le démarrage en mode **Local uniquement**. Un seul champ subsiste, les valeurs abîmées sont réparées à la mise à jour, et la page de santé du démon indique clairement qu'une IP est requise en mode local
- Widget HVAC du plugin : il se met désormais à jour à chaque changement de valeur, sans recharger la page, en gardant la zone et l'onglet sélectionnés
- Installation des dépendances en mode **Commit** : une référence invalide installait silencieusement la branche par défaut ; l'erreur est maintenant détectée et le téléchargement de secours est tenté
- Pas de consigne : 0,5 °C partout (dashboard, mobile, panel) ; le dashboard passait à tort au degré entier sur la plage 18–32 °C
- Commandes existantes : bornes min/max, unité et listes de valeurs suivent désormais le daemon à chaque démarrage. Sur la page équipement, les champs Min, Max et Unité sont grisés : une valeur personnalisée auparavant est remplacée par celle du daemon (le nom, la visibilité et l'historisation restent les vôtres)
- Traductions : estimation du polling, messages du panneau de support et du rapport de debug désormais traduits
- Niveau de log **Erreur** transmis au daemon sous une valeur invalide (`danger`) : il est désormais envoyé comme `error`
- Traductions de la page de configuration du plugin ignorées (section en double dans les fichiers de langue)
- Enregistrer un équipement altérait les informations du daemon (`&`, `<`, `>` convertis en entités HTML, y compris dans le rapport de debug)
- Page de configuration du plugin : boucle de rafraîchissement permanente (plusieurs dizaines par seconde) tant que la page restait ouverte
- Alerte de support partiel : plus d'avertissement PHP quand le daemon n'envoie pas `supportStatus` (support considéré complet)

## [1.0.0] - 2026-10-24

> **Release candidate** vers la branche stable — le plugin **1.0.0** est prêt.

### Info
- La version **1.0.0** du plugin est finalisée et constitue la release candidate vers la version stable

### Ajouté — Plugin
- Widget HVAC optionnel (dashboard / mobile / panel), inspiré de **DaikinOnlineCtrl** (AGPL, Masterfion & A.Barrau & Bison)
- Option équipement **Utiliser le widget HVAC** (désactivée par défaut)
- Adaptation multi-zones / ballon ECS (sélecteur de zone, onglets masqués si non disponibles)

### Modifié — Documentation
- Documentation en ligne revue et améliorée (installation, configuration, authentification, utilisation, quotas, dépannage)

## [0.10.4] - 2026-09-04

> Daemon livré par la branche `release-beta` : **2.1.7** (minimum requis : 2.0.0)

### Modifié — Plugin
- Panneau « Informations API / diagnostic » masqué lorsque le support est complet ; nettoyage automatique de la config diagnostic stockée
- Alignement avec le daemon : métadonnées support MQTT uniquement en cas de manque

### Modifié — Daemon
- IP/MAC/SSID gateway et version logicielle unité intérieure : publication dans `_device` (plus de commandes MQTT dédiées)
- Publication MQTT des diagnostics support uniquement en cas de manque

### Ajouté — Daemon
- Inventaire API / mismatches settable dans le rapport de debug
- BRP069C4x : `intelligentEyeMode`, `frontPanelSetting`, `installationPosition`

### Corrigé — Daemon
- BRP069A78 : `operationMode` et consigne ECS settable comme l’API
- `climateControl/name` : lecture seule intentionnelle (identité équipement)

---

## [0.10.3] - 2026-09-01

> Daemon livré par la branche `release-beta` : **2.1.5** (minimum requis : 2.0.0)

### Corrigé — Daemon
- BRP069B4x / BRP069A4x : couverture statique complète (`gatewayDiagnosticsPack`, `auxiliaryUnitPack`) — [#42](https://github.com/ThibautTrarbach/daikinRCCloud/issues/42)
- BRP069A78 : diagnostics gateway, offset eau de départ, ballon ECS, unités hydro/outdoor/UI — [#41](https://github.com/ThibautTrarbach/daikinRCCloud/issues/41)
- Rapport de debug : masquage du numéro de série (`serialNumber`)

---

## [0.10.2] - 2026-09-01

> Daemon livré par la branche `release-beta` : **2.1.3** (minimum requis : 2.0.0)

### Ajouté — Plugin
- Panneau de diagnostic support enrichi : message de support, points de gestion, unités détectées, datapoints non mappés, rapport de debug avec bouton copier
- Lien GitHub pour signaler un appareil non supporté (`githubIssueUrl`)
- Synchronisation des métadonnées support daemon → configuration équipement
- Nettoyage automatique des commandes support obsolètes (logical IDs `_supportStatus`, `_configCoverage`, etc.)

### Ajouté — Daemon
- `gatewayDiagnosticsPack` et `auxiliaryUnitPack` : capteurs réseau/diagnostic gateway et unités indoor/outdoor (BRP069C4x)
- Mapping read-only `isPowerfulModeActive` (API firmware 2.6.x)
- Module métadonnées support : rapport de debug, URL issue GitHub, commandes support synchronisées

### Corrigé — Daemon
- Audit de couverture API : normalisation des chemins datapoint, prise en compte metadata `_device`
- Preset mode Home Assistant : fallback sur `_isPowerfulModeActive` si `_powerfulMode` est absent

### Modifié — Daemon
- Enrichissement `_device` : `ipAddress`, `macAddress`, alias `ssid`
- Rapport de debug : message de support, indication de troncature des datapoints non mappés

---

## [0.10.1] - 2026-09-01

> Daemon livré par la branche `release-beta` : **2.1.2** (minimum requis : 2.0.0)

### Ajouté — Plugin
- Alertes de statut de support : notification en cas de support partiel ou de configuration incomplète d'un appareil Daikin (bandeau UI + informations de diagnostic)
- Nettoyage des équipements fantômes : suppression automatique des IDs logiques créés depuis des topics MQTT internes (pont système)
- Notifications d'authentification : demande de validation OAuth avec message utilisateur et gestion de l'expiration du délai

### Ajouté — Daemon
- Timeout d'autorisation OAuth configurable (`authorizationTimeoutSeconds`, 60–3600 s)
- Nettoyage au démarrage des topics MQTT retenus obsolètes
- WebSocket : prise en charge des caractéristiques imbriquées et des références dans les mises à jour push

### Modifié
- Clarification de la documentation : distinction entre le pont Daikin2MQTT et les appareils Daikin réels
- Arrêt propre du daemon renforcé (skip des opérations pendant l'arrêt)
- Gestion des rate-limit améliorée : fusion des mises à jour partielles, conservation des valeurs précédentes

---

## [0.10.0] - 2026-08-30

> Daemon livré par la branche `release-beta` : **2.1.0** (minimum requis : 2.0.0)

### Changement important
- Le daemon V1 (< 2.0.0) n'est plus supporté — migration obligatoire vers le daemon V2
- **Réinstallation des dépendances requise** après mise à jour du plugin
- Branche par défaut des dépendances : `release-beta`
- Migration automatique des branches V1 (`release-stable`, `dev`, `release-dev`, etc.) vers `release-beta`
- Prérequis : Jeedom 4.4+, plugin **mqtt2** installé et démarré

### Ajouté — Plugin
- Refonte complète de la page de configuration (sections repliables, mode « Configuration avancée » mémorisé)
- Affichage des versions plugin et daemon (utile pour le support communauté)
- Mode **Mobile App** : connexion avec email/mot de passe Onecta, quota ~3000 req/j
- Mode **Developer Portal** : OAuth Client ID/Secret, quota ~200 req/j
- Estimation automatique du quota API et des requêtes/jour selon le mode d'authentification
- Nouveaux réglages avancés : stratégie refresh post-action, fusion avec polling, coalescence commandes, refresh stats énergie, WebSocket, DynamicGateway, capteurs lecture seule, publication si delta, transport HTTP curl, préfixe MQTT
- Mot de passe Onecta stocké chiffré
- Vérifications mqtt2 avec messages d'erreur explicites si absent ou non démarré
- Première version de la documentation en ligne : installation, configuration, authentification, utilisation, quotas API, dépannage. Contenu généré rapidement par une IA avant publication — **pas encore relu ni validé**

### Ajouté — Daemon (via le plugin)
- Connexion simplifiée avec le même compte que l'application Onecta (mode Mobile App)
- Mises à jour temps réel via WebSocket (réactivité sans consommer le quota API)
- Support automatique des modèles Daikin non listés (DynamicGateway)
- Compteurs d'énergie kWh rafraîchis quotidiennement à heure configurable
- Réponse immédiate dans Jeedom après une commande (publication optimiste MQTT)
- Économie de quota : fusion refresh/polling, polling adaptatif selon budget API, skip si WebSocket confirme le changement
- Contournement des blocages réseau/WAF Daikin (transport HTTP curl)
- Statut du budget API visible sur le pont système MQTT

### Modifié
- Interface d'authentification : bascule dynamique Mobile App / Developer Portal avec quotas affichés
- Défauts polling : 15 min (jour) / 30 min (nuit) ; délai refresh post-action : 60 s (au lieu de 120 s)
- Installation daemon plus fiable : exécution via `main.js` compilé, vérifications à l'installation
- Messages d'erreur explicites (mqtt2 absent, daemon trop ancien, `main.js` introuvable)
- ~90 nouvelles traductions UI (FR, EN, ES, DE, IT)
- Branchement versionné conservé avec stubs V3 commentés pour les futures évolutions

### Supprimé
- Support du daemon V1 (< 2.0.0) et authentification OAuth via MQTT
- Code V1 du plugin (configuration, messages MQTT legacy)
- Branches de dépendances obsolètes : `release-stable`, `dev`, `release-dev`

---

## [0.9.3] - 2025-12-10

### Amélioration
- Amélioration de la mise à jour du plugin
- Améliorations des logs du plugin avec de la traduction 
- Correction de valeur pouvant être vide dans la page de configuration
- Meilleure gestion des erreurs dans la page de configuration et dans les tâches exécutées lors de l'installation du plugin ou de sa mise à jour


---
## [0.9.2] - 2025-12-09

### Correction 
- Corrections d'un bug de mise à jour de la configuration

### Breaking change
- Le plugin nécessite maintenant un Jeedom 4.4 au minimum 

---

## [0.9.1] - 2025-12-05

### Infos 
- Le Deamon 2.0.x n'est pas encore disponible correctement. Dans les prochains jours, on vous proposera de le tester en mode alpha pour éviter d'impacter vos productions pendant la période de chauffe

### Ajouté
- Configuration des dépendances : possibilité de choisir la branche ou le commit à installer
- Support des paramètres de polling (jour/nuit) pour le daemon 2.0.0+
- Support des modes de rafraîchissement après action pour le daemon 2.0.0+
- Compatibilité avec les versions V1 et V2 du daemon
- Internationalisation complète (FR, EN, ES, DE, IT)
- Lien vers la future documentation et changelog

### Modifié
- Amélioration de la gestion des messages MQTT
- Optimisation de la création des équipements

### Corrigé
- Corrections diverses de bugs

---

## [0.9.0] - En l'an 2022 (Plus de souvenir de la date)

### Ajouté
- Version initiale du plugin

