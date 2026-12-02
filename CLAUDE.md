# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Nature du projet

Plugin **Jeedom** (PHP, id `daikinRCCloud`, nom affiché « Daikin Unified », anciennement « Daikin ONECTA ») qui pilote des climatiseurs / PAC Daikin. Le plugin ne parle **pas** directement à Daikin : il orchestre un daemon Node.js externe, **daikintomqtt** (dépôt séparé `ThibautTrarbach/daikintomqtt`), et échange avec lui via le plugin Jeedom **mqtt2**.

Il n'y a ni build ni linter dans ce dépôt. Des tests sans framework sont dans `tests/` : `tests/bootstrap.php` charge la classe du plugin avec des stubs du core Jeedom. Les lancer depuis la racine : `for f in tests/*_test.php; do wsl -d Ubuntu -- php "$f"; done`, `node tests/widget_state_test.js` et `bash tests/pre_install_clone_test.sh` (réseau). Le code s'exécute uniquement à l'intérieur d'une installation Jeedom (les `require_once __DIR__ . '/../../../../core/php/core.inc.php'` pointent vers le core Jeedom, absent ici). Vérification syntaxique possible localement : `php -l <fichier>`.

## Architecture

### Flux daemon ↔ plugin

1. **Installation des dépendances** (`plugin_info/packages.json`) : `resources/pre_install.sh` clone daikintomqtt dans `resources/daikintomqtt/` (branche/commit lu dans `resources/dependency_config.json`, défaut branche `release-beta`, fallback tarball), puis `post_install.sh` lance `yarn install` et exige un `main.js` **déjà compilé** dans la branche. `dependency_config.json` est régénéré par `daikinRCCloud::saveDependencyConfig()` via les hooks `postConfig_daikin_dependency_*`.
2. **Démarrage** (`deamon_start`) : enregistre le topic MQTT (`prefix`, défaut `daikinToMQTT`) auprès de mqtt2, écrit `data/deamon/settings.yml` (`configureSettings`, via `yaml_emit_file` — nécessite l'extension `php-yaml`) à partir des clés de config plugin `daikin_*`, puis lance `STORE_DIR=data/deamon node main.js`. Version daemon minimale **2.2.0** (lue dans `resources/daikintomqtt/package.json`).
3. **Réception** : mqtt2 appelle `daikinRCCloud::handleMqttMessage()`. Les clés sous le préfixe sont routées ainsi :
   - `jeedom` → `handleSystemJeedomEventV2` : définitions de commandes envoyées par le daemon ; `generateCMD()` crée/actualise les `cmd` Jeedom (le daemon est la source de vérité des commandes, le plugin ne les déclare pas lui-même).
   - `INSTANCE_ID` (UUID constant) → équipement « pont système » : état d'auth OAuth, notifications `_authorizationUrl` / `_authorizationTimeout`.
   - `system` → ignoré (et nettoyé comme équipement fantôme).
   - tout autre clé = UUID d'appareil → valeurs des commandes info (matchées par `logicalId`) + bloc `_device` synchronisé dans la configuration de l'eqLogic (`DEVICE_INFO_CONFIG_KEYS`, `SUPPORT_DEVICE_CONFIG_KEYS`).
4. **Envoi** : `daikinRCCloudCmd::execute()` résout la commande info liée (`getValue()`), en déduit la clé datapoint (`logicalId` de l'info ; suffixes `_ON`/`_OFF` pour les sous-types `other`) et publie `{prefix}/{uuid}/set` via mqtt2.


### Modes d'accès

`daikin_authMode` : `developer_portal` (quota ~200 GET/jour), `mobile_app` (identifiants Onecta, WebSocket, quota ~3000), `local` (LAN uniquement, sans cloud). Le contrôle LAN (« Online Controller ») ne concerne que les passerelles de `LAN_COMPATIBLE_GATEWAY_MODELS` (`BRP069A41`–`A44`, `BRP069A4X`, `BRP069B41`/`B42`/`B45`, `BRP069B4X`, `BRP084A42` ; suffixe de révision `-<chiffres>` ignoré) via `isLanCompatibleGatewayModel`, à garder aligné avec `LanCompatibility.ts` du daemon et avec la copie JS dans `desktop/js/daikinRCCloud.js` (vérifié par `tests/lan_test.php`). Les IP LAN viennent de `daikin_local_devices` (global), de la découverte UDP du daemon (`daikin_local_discovery`, daemon ≥ 2.3.0 ; en mode `local`, elle rend la liste d'IP facultative) et de `localIpOverride` (par équipement, transmis en `overrides: {uuid: ip}`). Priorité côté daemon : override, découverte, IP Onecta.

### Logique dupliquée à garder synchronisée

- `computePollingEstimate` n'existe qu'en JS (`desktop/js/daikinRCCloud.config.js`), miroir de `cron.ts` du daemon (règle « filet WebSocket » : en `mobile_app` + WebSocket, intervalles forcés à ≥ 30 min jour / ≥ 60 min nuit). Ses textes sont des `{{...}}` traduits dans la section `desktop/js/daikinRCCloud.config.js` des fichiers i18n.
- Les valeurs par défaut des clés de config apparaissent dans `configureSettings`, dans `plugin_info/install.php` (`daikinRCCloud_configurePlugin`, qui réécrit aussi les defaults et migre les anciennes branches V1 vers `release-beta`) et dans `plugin_info/configuration.php`. Une nouvelle option daemon implique en général : champ dans `configuration.php` → default dans `install.php` → écriture dans `configureSettings`.

### UI

- `plugin_info/configuration.php` + `desktop/js/daikinRCCloud.config.js` : page de configuration du plugin (champs `configKey data-l1key="daikin_*"`).
- `desktop/php/daikinRCCloud.php` + `desktop/js/daikinRCCloud.js` : page équipement (pastille Cloud/Local/Les deux via `accessMode`, panneau diagnostic/support affiché seulement si support partiel ou configuration incomplète, lien vers un post communauté pré-rempli).
- Widget HVAC optionnel (trait `daikinRCCloudWidget` dans `core/class/daikinRCCloud.widget.php`, templates `core/template/{dashboard,mobile,panelM}/`), actif seulement si l'équipement a `usePluginWidget = 1`. Les zones sont détectées dynamiquement à partir des commandes `_onOffMode<suffixe>` (suffixe `Tank` = ballon ECS).
- Panel mobile : `mobile/html/panel.html` + `mobile/js/panel.js`, alimenté par l'action AJAX `getInfoForMobilePanel` (`core/ajax/daikinRCCloud.ajax.php`).

## Conventions

- Code, commentaires, logs et chaînes UI sont en **français**. Les chaînes traduisibles s'écrivent `{{...}}` (PHP/HTML) ou `__('...', __FILE__)` ; les traductions sont dans `core/i18n/{en_US,es_ES,de_DE,it_IT}.json`, indexées par chemin de fichier (`plugins/daikinRCCloud/...`) puis par chaîne source française.
- Logs : canal `daikinRCCloud` (général) et `daikinRCCloud_mqtt` (trafic MQTT), messages préfixés `'[' . __FUNCTION__ . '] '`. Le daemon logue dans `daikinRCCloudd`.
- Le mot de passe Onecta est chiffré via `utils::encrypt` (`preConfig_daikin_onectaPassword` ; une valeur vide conserve l'ancienne valeur stockée) et déchiffré dans `configureSettings`.
- Version du plugin : `plugin_info/info.json` (`pluginVersion`).

## Documentation

`docs/` est un site GitHub Pages (Jekyll) en 5 langues ; `fr_FR/` est la référence. Les évolutions fonctionnelles sont consignées dans `docs/<lang>/changelog_beta.md` (section `[Unreleased]`) et `changelog.md`.
