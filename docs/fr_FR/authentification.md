---
layout: default
title: Modes de connexion - Daikin Unified
---

# Modes de connexion

Daikin Unified peut joindre vos appareils de deux façons, **cloud** et **local**, et les combiner. Choisissez le mode dans **Plugins → Daikin Unified → Configuration**, champ **Mode d'authentification**, puis activez si besoin le **Contrôle local (LAN)**.

## Quel mode choisir ?

| | Local uniquement | Cloud — Developer Portal | Cloud — Mobile App | Hybride (cloud + local) |
|---|------------------|--------------------------|--------------------|-------------------------|
| **Principe** | HTTP sur votre réseau, module Online Controller | API officielle Daikin | API de l'application Onecta | Cloud + LAN, le local est prioritaire |
| **Compte Daikin** | Aucun | Client ID + Client Secret | Email + mot de passe Onecta **et** Client ID + Client Secret | Celui du mode cloud choisi |
| **Internet requis** | Non | Oui | Oui | Oui (le LAN continue sans) |
| **Quota journalier** | Aucun | 200 interrogations | 3000 interrogations | Celui du mode cloud, moins sollicité |
| **Mises à jour** | Polling LAN (60 s par défaut) | Polling cloud | Temps réel (WebSocket) | Polling LAN + cloud |
| **Appareils** | Passerelles compatibles LAN | Tous ceux de l'application Onecta | Tous ceux de l'application Onecta | Tous ; LAN pour les compatibles |
| **Statut** | Supporté | Officiel Daikin (recommandé en cloud) | Non officiel — peut casser à tout moment | Supporté |

En résumé :

- **Tous vos appareils ont une passerelle compatible LAN ?** Le mode **Local uniquement** suffit : pas de compte, pas de quota, pas de dépendance à Internet.
- **Certains appareils ne sont joignables que par le cloud** (passerelles `BRP069C*`, `BRP069A6x`…) ? Choisissez un mode cloud. **Developer Portal** est le mode officiel de Daikin ; **Mobile App** repose sur une API non publique qui peut cesser de fonctionner sans préavis.
- **Vous voulez le meilleur des deux ?** Choisissez un mode cloud et activez le **contrôle local** : c'est le mode **hybride**.

> **Important :** le mode **Mobile App** s'appuie aussi sur l'OAuth du portail développeur. Il faut donc **réaliser la procédure Developer Portal** (création de l'application, Client ID / Secret, Redirect URI et autorisation) **en plus** de saisir l'email et le mot de passe Onecta.

---

## Mode Local uniquement (LAN)

Le plugin pilote les modules **Online Controller** compatibles LAN directement sur votre réseau. Aucun compte Daikin n'est requis : le client cloud n'est pas démarré.

1. Ouvrez **Plugins → Daikin Unified → Configuration**.
2. Sélectionnez **Local uniquement (LAN)**.
3. Dans la section **Contrôle local (LAN)**, renseignez les **IPv4** de vos modules (`BRP069A4x` / `B4x`, `BRP084A42`), ou activez la **Découverte automatique**.
4. Sauvegardez et démarrez (ou redémarrez) le daemon.

Les appareils apparaissent avec la pastille **Local**. Voir [Configuration]({{ site.baseurl }}/fr_FR/configuration.html) pour la liste des passerelles compatibles et les limites réseau de la découverte.

---

## Mode Developer Portal

Mode **cloud officiel** de Daikin. Ce mode utilise une application créée sur le [portail développeur Daikin](https://developer.cloud.daikineurope.com/). C’est le fonctionnement **officiel** de Daikin. Quota : 200 interrogations/jour. La procédure OAuth est nécessaire pour la première connexion.

### Configuration initiale

1. Ouvrez **Plugins → Daikin Unified → Configuration**.
2. Sélectionnez **Developer Portal (OAuth)**.
3. Saisissez le **Client ID** et le **Client Secret** de votre application.
4. Cliquez sur **Sauvegarder**.

### Tutoriel de première connexion

#### Étape 1 : Créer un compte développeur

Rendez-vous sur [developer.cloud.daikineurope.com](https://developer.cloud.daikineurope.com/) et connectez-vous.

#### Étape 2 : Accéder à vos applications

Cliquez sur votre adresse email en haut à droite, puis choisissez **My Apps**.

#### Étape 3 : Créer une application

Cliquez sur **New App**, donnez-lui un nom (ex. « Jeedom »), choisissez **Onecta OIDC** comme *Auth Strategy*, puis validez.

![Création d'une application sur le portail développeur Daikin](../assets/images/authentification/01-daikin-new-app.png)

#### Étape 4 : Copier les identifiants

Copiez le **Client ID** et le **Client Secret** dans la configuration du plugin, puis sauvegardez.

#### Étape 5 : Démarrer le plugin et récupérer l'URL

1. Démarrez le service du plugin.
2. Ouvrez les **logs** du plugin (**Analyse → Logs**, filtre `daikinRCCloud`).
3. Copiez l'**URL d'authentification** affichée dans les logs (ex. `https://IP_JEEDOM:8765`).

![URL d'authentification dans les logs](../assets/images/authentification/02-auth-url-logs.png)

#### Étape 6 : Configurer l'URL de redirection

1. Retournez sur le portail développeur Daikin.
2. Éditez votre application.
3. Collez l'URL copiée dans le champ **Redirect URI**.
4. Cliquez sur **Update**.

![Configuration du Redirect URI sur le portail Daikin](../assets/images/authentification/03-redirect-uri.png)

#### Étape 7 : Autoriser l'accès

1. Ouvrez l'URL d'authentification dans un navigateur.
2. Acceptez le certificat si votre navigateur l'affiche.
3. Suivez la procédure d'autorisation Daikin.

#### Étape 8 : Vérifier

Un message de succès confirme que la connexion est établie. Vos appareils devraient apparaître dans Jeedom.

![Autorisation réussie](../assets/images/authentification/04-auth-success.png)

### En cas de problème

- Si Daikin invalide votre clé API, recommencez la procédure de connexion depuis l'étape 5.
- Vérifiez que le port d'authentification (défaut : 8765) n'est pas bloqué par un pare-feu.
- Consultez le [tutoriel sur la communauté Jeedom](https://community.jeedom.com/t/onecta-cloud-api-key-invalidation-action-required/127311/33?u=thibaut_t) en cas d'invalidation de clé.

---

## Mode Mobile App

> **Attention :** ce mode n’est **pas pris en charge officiellement** par Daikin. Il repose sur une API non publique dédiée à l’application Onecta et peut **cesser de fonctionner à tout moment**. Préférez le [mode Developer Portal](#mode-developer-portal) pour un usage pérenne.

Ce mode utilise le même compte que l'application **Daikin Onecta** ou **Daikin Residential Controller** sur votre téléphone.

> **La configuration Developer Portal est aussi requise.** Le mode Mobile App s’appuie en partie sur l’OAuth du portail développeur : sans Client ID / Client Secret et sans autorisation OAuth, la connexion ne fonctionne pas complètement.

### Configuration

1. Ouvrez **Plugins → Daikin Unified → Configuration**.
2. Sélectionnez **Mobile App**.
3. Saisissez votre **email Onecta**.
4. Saisissez votre **mot de passe Onecta**.
5. Dans le bloc **Developer Portal (OAuth)** affiché juste en dessous, saisissez le **Client ID** et le **Client Secret** de votre application (étapes 1 à 4 du [tutoriel Developer Portal](#mode-developer-portal)).
6. Cliquez sur **Sauvegarder**.
7. Démarrez ou redémarrez le service du plugin.
8. Terminez la procédure OAuth en suivant les étapes 5 à 8 du [tutoriel Developer Portal](#mode-developer-portal) : URL d’authentification dans les logs, Redirect URI, autorisation.

### Fonctionnement

- Une fois la procédure OAuth effectuée, la connexion se fait automatiquement au démarrage du plugin.
- Votre mot de passe est stocké de manière sécurisée dans Jeedom.
- Les mises à jour en temps réel sont activées par défaut, ce qui rend le plugin très réactif sans consommer beaucoup de quota.

### En cas de problème

- Vérifiez que vous pouvez vous connecter à l'application Daikin Onecta sur votre téléphone avec les mêmes identifiants.
- Si vous avez changé votre mot de passe Onecta, mettez-le à jour dans la configuration du plugin.
- Vérifiez que le **Client ID** / **Client Secret** sont renseignés et que l’autorisation OAuth a bien été faite (voir la rubrique « En cas de problème » du [mode Developer Portal](#mode-developer-portal)).
- Redémarrez le service du plugin après toute modification.

## Mode hybride (cloud + local)

Le mode hybride combine un mode cloud (Developer Portal ou Mobile App) et le contrôle local :

1. Configurez d'abord votre mode cloud (voir ci-dessus) et vérifiez que vos appareils apparaissent.
2. Dans la section **Contrôle local (LAN)**, cochez **Activer le contrôle local**.
3. Sauvegardez et redémarrez le daemon.

Les appareils dont la passerelle est compatible LAN passent en pastille **Les deux** : le daemon les pilote en local dès qu'ils répondent, et repasse par le cloud sinon. Les autres restent en **Cloud**. L'IP locale est trouvée automatiquement (IP remontée par Onecta, ou **Découverte automatique**) ; si besoin, forcez-la avec le champ **IP locale (override)** de l'équipement.

Le cloud reste utile pour les fonctions que seul Daikin expose (plannings Onecta, mises à jour firmware…) et pour les appareils non compatibles LAN.

---

---

[Précédent : Configuration]({{ site.baseurl }}/fr_FR/configuration.html) — [Suivant : Utilisation]({{ site.baseurl }}/fr_FR/utilisation.html)
