---
layout: default
title: Dépannage - Daikin Unified
---

# Dépannage

Cette page répond aux problèmes les plus fréquents rencontrés avec le plugin Daikin Unified.

## Contrôle local (LAN)

| Symptôme | Piste |
|----------|--------|
| Pastille **Les deux** mais commandes via le cloud | LAN injoignable (`controlPath` = `degraded_cloud`) : vérifier IP / VLAN / firewall, ou renseigner **IP locale (override)** |
| Module local n’apparaît pas | Vérifier les IP dans **Contrôle local (LAN)**, redémarrer le daemon, logs `localTransport` |
| Pastille reste **Cloud** sur un module compatible LAN | Activer le contrôle local ; confirmer le modèle ; sinon override IP |
| Le daemon ne démarre pas en mode **Local uniquement** | La page Santé du démon indique « renseignez au moins une adresse IP de module » : saisissez au moins une IP dans **Modules locaux (IP)** ou activez la **Découverte automatique**, sauvegardez, redémarrez |

## Mes équipements n'apparaissent pas

**Vérifications à faire dans l'ordre :**

1. Le **deamon du plugin** est-il démarré ? (Outils → Santé)
2. Le plugin **mqtt2** est-il installé, activé et démarré ?
3. Les **dépendances** sont-elles installées ? (bouton « Réinstaller les dépendances »)
4. **En cloud :** vos identifiants Daikin sont-ils corrects, et vos appareils visibles dans l'application **Daikin Onecta** ?
5. **En local :** les IP sont-elles renseignées (ou la découverte activée), et les modules sur le même réseau que Jeedom ? Voir **Contrôle local (LAN)** ci-dessus.

**Actions :**

- Redémarrez le service du plugin.
- Sauvegardez à nouveau la configuration, puis redémarrez.
- Consultez les logs (voir ci-dessous).

## Le service du plugin ne démarre pas

**Causes fréquentes :**

| Cause | Solution |
|-------|----------|
| Dépendances non installées | Cliquez sur « Réinstaller les dépendances » |
| Identifiants Daikin incorrects | Vérifiez email/mot de passe ou Client ID/Secret |
| mqtt2 non démarré | Démarrez le plugin mqtt2 |

Après correction, redémarrez le service du plugin.

## Erreur de connexion à Daikin

### Mode Mobile App

- Vérifiez que vous pouvez vous connecter à l'application Daikin Onecta sur votre téléphone.
- Si vous avez changé votre mot de passe, mettez-le à jour dans la configuration du plugin.
- Vérifiez que le Client ID et le Client Secret sont renseignés et que la procédure OAuth a été faite : le mode Mobile App en a aussi besoin (voir ci-dessous).
- Redémarrez le service après modification.

### Mode Developer Portal (et partie OAuth du mode Mobile App)

- Vérifiez que le Client ID et le Client Secret sont corrects.
- Si Daikin a invalidé votre clé, recommencez la procédure de connexion (voir [Modes de connexion]({{ site.baseurl }}/fr_FR/authentification.html)).
- Vérifiez que le port d'authentification (défaut : 8765) n'est pas bloqué.

## Mes commandes ne réagissent pas

1. L'équipement est-il **activé** dans Jeedom ?
2. Y a-t-il un **code erreur** affiché sur l'équipement ? (onglet Équipement)
3. Le service du plugin est-il toujours **démarré** ?
4. En cloud, le quota journalier est-il **épuisé** ? (voir [Limites et bonnes pratiques]({{ site.baseurl }}/fr_FR/quota-api.html))

En cloud, essayez d'envoyer la même commande depuis l'application Daikin Onecta sur votre téléphone. Si elle ne fonctionne pas non plus, le problème vient de l'appareil ou du cloud Daikin, pas de Jeedom.

## Peu de commandes sur mon appareil

Les commandes dépendent de votre modèle d'appareil. Si vous voyez peu de commandes :

1. Vérifiez que l'option **Modèles inconnus** est activée (Configuration avancée).
2. Attendez quelques minutes après le démarrage du plugin — la synchronisation peut prendre un moment.
3. Redémarrez le service du plugin.

Si votre modèle est très récent, signalez-le sur le [forum Jeedom](https://community.jeedom.com/t/pilotage-nouvelle-gamme-pac-daikin-perfera-ftxm-r/45187/55) pour améliorer la prise en charge.

## Erreurs réseau répétées

Si le plugin affiche des erreurs de connexion au cloud Daikin (timeouts, blocages) :

1. Ouvrez **Plugins → Daikin Unified → Configuration → Configuration avancée**.
2. Passez le **Transport HTTP** de « Node.js » à « curl ».
3. Sauvegardez et redémarrez le service.

## Consulter les logs

Pour diagnostiquer un problème :

1. Allez dans **Analyse → Logs** dans Jeedom.
2. Filtrez par plugin : `daikinRCCloud`.
3. Recherchez les messages d'erreur (en rouge).

## Demander de l'aide

Si vous ne trouvez pas la solution, demandez de l'aide en indiquant :

| Information | Où la trouver |
|-------------|---------------|
| Version du plugin | Configuration → Informations |
| Version du service interne | Configuration → Informations |
| Version de Jeedom | Page d'accueil Jeedom |
| Mode de connexion utilisé | Configuration → Mode d'authentification |
| Description du problème | Ce que vous attendiez vs ce qui se passe |
| Extrait des logs | Analyse → Logs, filtre daikinRCCloud |

### Forum Jeedom

- [Fil de discussion du plugin](https://community.jeedom.com/t/pilotage-nouvelle-gamme-pac-daikin-perfera-ftxm-r/45187/55)
- Sur Jeedom 4.4+, utilisez le bouton **Créer un post Community** sur la page du plugin pour pré-remplir un formulaire d'aide.

### GitHub

Pour signaler un bug : [Issues GitHub](https://github.com/ThibautTrarbach/daikinRCCloud/issues)

---

[Précédent : Limites et bonnes pratiques]({{ site.baseurl }}/fr_FR/quota-api.html) — [Retour à l'accueil]({{ site.baseurl }}/fr_FR/)
