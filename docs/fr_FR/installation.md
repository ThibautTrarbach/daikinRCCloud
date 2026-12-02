---
layout: default
title: Installation - Daikin Unified
---

# Installation

Ce guide vous accompagne pas à pas pour installer le plugin et faire apparaître vos appareils Daikin dans Jeedom.

## Avant de commencer

Assurez-vous d'avoir Jeedom **4.4** ou plus récent, et de savoir comment vous allez joindre vos appareils (voir [Modes de connexion]({{ site.baseurl }}/fr_FR/authentification.html)) :

- **Local :** des modules **Online Controller** compatibles LAN (`BRP069A4x` / `B4x`, `BRP084A42`) joignables sur le même réseau que Jeedom
- **Cloud :** un accès **Developer Portal** (Client ID / Client Secret) ou **Mobile App** (email / mot de passe Onecta + Client ID / Client Secret), et vos appareils visibles dans l'application Onecta
- **Hybride :** les deux

## Étape 1 : Installer le plugin

1. Ouvrez **Plugins → Gestion des plugins** dans Jeedom.
2. Recherchez **Daikin Unified**.
3. Cliquez sur **Installer**, puis **Activer**.

## Étape 2 : Installer le plugin mqtt2

Le plugin **mqtt2** est **obligatoire**. Il sert de relais interne entre le plugin Daikin et vos équipements. En général, vous n'avez rien de particulier à configurer dedans.

1. Installez le plugin **mqtt2** depuis le market Jeedom (s'il ne l'est pas déjà).
2. Activez-le.
3. Vérifiez dans **Outils → Santé** que mqtt2 est bien démarré.

## Étape 3 : Installer les dépendances

Le plugin a besoin de composants supplémentaires pour fonctionner. Jeedom les installe automatiquement :

1. Allez sur la page du plugin **Daikin Unified**.
2. Cliquez sur **Réinstaller les dépendances** (ou via le bouton dédié dans la gestion des plugins).
3. Attendez la fin de l'installation (cela peut prendre quelques minutes).

> **Attention :** après chaque mise à jour du plugin, relancez l'installation des dépendances si Jeedom vous le demande.

## Étape 4 : Choisir le mode de connexion

1. Ouvrez **Plugins → Daikin Unified → Configuration**.
2. Choisissez le **Mode d'authentification** :
   - **Local uniquement (LAN)** : renseignez les IP des modules dans la section **Contrôle local (LAN)**, ou activez la **Découverte automatique**. Aucun compte, aucune procédure OAuth.
   - **Developer Portal (OAuth)** : saisissez le Client ID / Client Secret.
   - **Mobile App** : saisissez l'email / mot de passe Onecta **et** le Client ID / Client Secret.
3. Pour le mode **hybride**, choisissez un mode cloud et cochez **Activer le contrôle local** dans la section **Contrôle local (LAN)**.
4. Cliquez sur **Sauvegarder**.
5. En mode cloud (Developer Portal ou Mobile App), démarrez le service du plugin puis suivez la procédure OAuth décrite dans [Modes de connexion]({{ site.baseurl }}/fr_FR/authentification.html).

## Étape 5 : Démarrer le service du plugin

1. Allez dans **Outils → Santé** (ou sur la page du plugin).
2. Démarrez le **daemon** du plugin Daikin Unified.
3. Vérifiez que le statut indique **Démarré**.

## Étape 6 : Vérifier vos appareils

1. Retournez sur la page **Plugins → Daikin Unified**.
2. Vos appareils Daikin devraient apparaître sous **Mes équipements**.

Si aucun appareil n'apparaît, consultez la page [Dépannage]({{ site.baseurl }}/fr_FR/depannage.html).

## Et ensuite ?

- [Configurer les réglages du plugin]({{ site.baseurl }}/fr_FR/configuration.html)
- [Apprendre à utiliser vos équipements]({{ site.baseurl }}/fr_FR/utilisation.html)

---

[Précédent : Accueil]({{ site.baseurl }}/fr_FR/) — [Suivant : Configuration]({{ site.baseurl }}/fr_FR/configuration.html)
