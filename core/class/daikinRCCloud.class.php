<?php

/* * ***************************Includes********************************* */
require_once __DIR__ . '/../../../../core/php/core.inc.php';
require_once __DIR__ . '/daikinRCCloud.widget.php';

class daikinRCCloud extends eqLogic
{
	use daikinRCCloudWidget;

    const INSTANCE_ID = '960adb71-4632-4f53-bf47-8ffa5abd7581';
    const PHANTOM_LOGICAL_IDS = array('system');
    const SUPPORT_CMD_LOGICAL_IDS = array(
        '_supportStatus',
        '_configCoverage',
        '_configCoverageDetail',
        '_supportMessage',
        '_debugReport',
        '_unmappedDatapoints',
        '_unmappedDatapointsDetail',
        '_settableMismatches',
        '_settableMismatchesDetail',
        '_apiDatapointsDetail',
        '_unitModels',
        '_managementPointsList',
        '_githubIssueUrl',
    );
    const SUPPORT_DEVICE_CONFIG_KEYS = array(
        'supportStatus',
        'configCoverage',
        'configCoverageDetail',
        'gatewayModelRaw',
        'gatewayModelResolved',
        'unitModels',
        'unmappedDatapoints',
        'unmappedDatapointsDetail',
        'settableMismatches',
        'settableMismatchesDetail',
        'apiDatapointsDetail',
        'debugReport',
        'supportMessage',
        'managementPointsList',
        'githubIssueUrl',
    );
    const DEVICE_INFO_CONFIG_KEYS = array(
        'timeZone',
        'errorCode',
        'modelInfo',
        'serialNumber',
        'firmwareVersion',
        'wifiConnectionSSID',
        'wifiConnectionStrength',
        'ipAddress',
        'macAddress',
        'indoorUnitSoftwareVersion',
        'accessMode',
        'controlPath',
    );

    /**
     * Modèles Online Controller compatibles LAN (aligné daemon).
     * @param string $model
     * @return bool
     */
    public static function isLanCompatibleGatewayModel($model)
    {
        $normalized = strtoupper(preg_replace('/\s+/', '', trim((string) $model)));
        return in_array($normalized, array('BRP069A42', 'BRP069A43', 'BRP069B41'), true);
    }

    /**
     * Pastille Cloud / Local / Les deux selon _device.accessMode
     * @param string $accessMode
     * @param string $controlPath
     * @return string HTML
     */
    public static function accessModeBadgeHtml($accessMode, $controlPath = '')
    {
        $mode = strtolower(trim((string) $accessMode));
        if ($mode === '') {
            $mode = 'cloud';
        }
        $path = trim((string) $controlPath);
        $titleExtra = ($path !== '') ? (' — {{chemin actif}} : ' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8')) : '';
        if ($mode === 'local') {
            return '<span class="label label-success" title="{{Daikin Online Control}}' . $titleExtra . '">{{Local}}</span>';
        }
        if ($mode === 'hybrid') {
            return '<span class="label label-warning" title="{{Daikin Onecta + Daikin Online Control (local prioritaire)}}' . $titleExtra . '">{{Les deux}}</span>';
        }
        return '<span class="label label-info" title="{{Daikin Onecta}}' . $titleExtra . '">{{Cloud}}</span>';
    }
    const DEVICE_INFO_CMD_LOGICAL_IDS = array(
        '_gatewayIpAddress',
        '_gatewayMacAddress',
        '_gatewaySsid',
        '_indoorUnitSoftwareVersion',
    );

    /**
     * Vérifie si le daemon atteint une version minimale
     * @return bool
     */
    public static function isDaemonVersionAtLeast($minVersion)
    {
        $deamonVersion = self::getDeamonVersion();
        if ($deamonVersion === '0.0.0') {
            return false;
        }
        return version_compare($deamonVersion, $minVersion, '>=');
    }

    /**
     * Vérifie que le daemon installé respecte la version minimale requise
     * @throws Exception
     */
    public static function assertMinDaemonVersion($minVersion = '2.0.0')
    {
        $version = self::getDeamonVersion();
        if ($version === '0.0.0' || version_compare($version, $minVersion, '<')) {
            throw new Exception('{{Le daemon daikintomqtt >= 2.0.0 est requis. Réinstallez les dépendances du plugin.}}');
        }
    }

    public static function additionnalDependancyCheck()
    {
        $return = array();
        $return['state'] = 'ok';

        if (config::byKey('lastDependancyInstallTime', __CLASS__) == '') {
            $return['state'] = 'nok';
        } elseif (!file_exists(__DIR__ . '/../../resources/daikintomqtt/node_modules')) {
            $return['state'] = 'nok';
        } elseif (!file_exists(__DIR__ . '/../../resources/daikintomqtt/main.js')) {
            $return['state'] = 'nok';
        } elseif (!self::isDaemonVersionAtLeast('2.0.0')) {
            $return['state'] = 'nok';
        }

        return $return;
    }

    public static function deamon_start($_debug = false)
    {
        log::add('daikinRCCloud', 'debug', '[' . __FUNCTION__ . '] ' . 'Inscription au plugin mqtt2');
        self::deamon_stop();
        if (class_exists('mqtt2')) {
            mqtt2::removePluginTopicByPlugin('daikinRCCloud');
            mqtt2::addPluginTopic('daikinRCCloud', config::byKey('prefix', 'daikinRCCloud', 'daikinToMQTT'));
        }
        self::cleanupPhantomEqLogics();
        $deamon_info = self::deamon_info();
        if ($deamon_info['launchable'] != 'ok') {
            throw new Exception('{{Veuillez vérifier la configuration}}');
        }

        $daikin_path = realpath(dirname(__FILE__) . '/../../resources/daikintomqtt');
        $data_path = dirname(__FILE__) . '/../../data/deamon';
        if (!is_dir($data_path)) {
            mkdir($data_path, 0750, true);
        }
        self::secureDataDirectory();
        $data_path = realpath(dirname(__FILE__) . '/../../data/deamon');
        self::assertMinDaemonVersion('2.0.0');
        self::configureSettings($data_path);
        $mainScript = $daikin_path . '/main.js';
        if (!file_exists($mainScript)) {
            throw new Exception('{{Le daemon compilé (main.js) est introuvable. Réinstallez les dépendances du plugin.}}');
        }
        $cmd = 'STORE_DIR=' . $data_path;
        $cmd .= ' node --preserve-symlinks ' . $mainScript;
        log::add('daikinRCCloud', 'info', '[' . __FUNCTION__ . '] ' . 'Lancement démon Daikin : ' . $cmd);
        exec($cmd . ' >> ' . log::getPathToLog('daikinRCCloudd') . ' 2>&1 &');
        $i = 0;
        while ($i < 10) {
            $deamon_info = self::deamon_info();
            if ($deamon_info['state'] == 'ok') {
                break;
            }
            sleep(1);
            $i++;
        }
        if ($i >= 10) {
            log::add('daikinRCCloud', 'error', '{{Impossible de lancer le démon daikinRCCloud, vérifiez la log}}', 'unableStartDeamon');
            return false;
        }
        // Mise à jour de la version du daemon
        $deamonVersion = self::getDeamonVersion();
        config::save('deamonVersion', $deamonVersion, 'daikinRCCloud');
        config::save('lastStart', time(), 'daikinRCCloud');
        message::removeAll('daikinRCCloud', 'unableStartDeamon');
        log::add('daikinRCCloud', 'info', '{{Démon daikinRCCloud lancé}}');
        return true;
    }

    public static function deamon_stop()
    {
        log::add('daikinRCCloud', 'debug', '[' . __FUNCTION__ . '] ' . 'Stop démon');
        $find = 'daikintomqtt/main.js';
        $findEscaped = escapeshellarg($find);
        $cmd = "(ps ax || ps w) | grep -ie " . $findEscaped . " | grep -v grep | awk '{print $1}' | xargs " . system::getCmdSudo() . "kill -15 > /dev/null 2>&1";
        exec($cmd);
        $i = 0;
        while ($i < 5) {
            $deamon_info = self::deamon_info();
            if ($deamon_info['state'] == 'nok') {
                break;
            }
            sleep(1);
            $i++;
        }
        if ($i >= 5) {
            system::kill('daikintomqtt/main.js', true);
            $i = 0;
            while ($i < 5) {
                $deamon_info = self::deamon_info();
                if ($deamon_info['state'] == 'nok') {
                    break;
                }
                sleep(1);
                $i++;
            }
        }
        if (class_exists('mqtt2')) {
            mqtt2::removePluginTopicByPlugin('daikinRCCloud');
        }
    }

    public static function deamon_info()
    {
        $return = array();
        $return['log'] = 'daikinRCCloud';
        $return['launchable'] = 'ok';
        $return['state'] = 'nok';
        if (self::isRunning()) {
            $return['state'] = 'ok';
        }
        if (!class_exists('mqtt2')) {
            $return['launchable'] = 'nok';
            $return['launchable_message'] = '{{Le plugin mqtt2 n\'est pas installé}}';
        } else {
            if (mqtt2::deamon_info()['state'] != 'ok') {
                $return['launchable'] = 'nok';
                $return['launchable_message'] = '{{Le démon mqtt2 n\'est pas demarré}}';
            }
        }
        // Le daemon refuse de démarrer en mode local sans IP : le dire ici plutôt qu'un simple NOK
        if (config::byKey('daikin_authMode', 'daikinRCCloud', 'developer_portal') === 'local'
            && count(self::parseLocalDeviceIps(config::byKey('daikin_local_devices', 'daikinRCCloud', ''))) === 0) {
            $return['launchable'] = 'nok';
            $return['launchable_message'] = '{{Mode local : renseignez au moins une adresse IP de module}}';
        }
        return $return;
    }

    public static function isRunning(): bool
    {
        return !empty(system::ps('daikintomqtt/main.js'));
    }

    /**
     * Interdit l'accès HTTP au dossier data/ (settings.yml avec secrets en clair,
     * tokensets OAuth du daemon). Le dossier est sous la racine web de Jeedom.
     * Sans effet sous Nginx (pas de .htaccess).
     */
    public static function secureDataDirectory()
    {
        $dataDir = dirname(__FILE__) . '/../../data';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0750, true);
        }
        $htaccess = $dataDir . '/.htaccess';
        $content = "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n"
            . "<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n";
        if (!file_exists($htaccess) || file_get_contents($htaccess) !== $content) {
            if (@file_put_contents($htaccess, $content) === false) {
                log::add('daikinRCCloud', 'error', '[' . __FUNCTION__ . '] ' . '{{Impossible de protéger le dossier data (écriture .htaccess)}}');
            }
        }
    }

    /**
     * Copie des infos mqtt2 sans les identifiants, pour les logs.
     * @param array $mqttInfos
     * @return array
     */
    private static function maskMqttInfosForLog($mqttInfos)
    {
        if (!is_array($mqttInfos)) {
            return $mqttInfos;
        }
        foreach (array('password', 'user') as $key) {
            if (isset($mqttInfos[$key]) && $mqttInfos[$key] !== '') {
                $mqttInfos[$key] = '***';
            }
        }
        return $mqttInfos;
    }

    /**
     * Niveau de log Jeedom (100 debug, 200 info, 300 warning, 400 error, 1000 aucun)
     * vers un niveau winston accepté par le daemon (error|warn|info|debug|verbose).
     * @return string
     */
    private static function getDaemonLogLevel()
    {
        $lvlConfig = config::byKey('log::level::daikinRCCloud', 'core', array());
        if (!is_array($lvlConfig)) {
            return 'info';
        }
        if (isset($lvlConfig['100']) && $lvlConfig['100'] == '1') {
            return 'debug';
        }
        if (isset($lvlConfig['200']) && $lvlConfig['200'] == '1') {
            return 'info';
        }
        if (isset($lvlConfig['300']) && $lvlConfig['300'] == '1') {
            return 'warn';
        }
        if ((isset($lvlConfig['400']) && $lvlConfig['400'] == '1') || (isset($lvlConfig['1000']) && $lvlConfig['1000'] == '1')) {
            return 'error';
        }
        return 'info';
    }

    public static function configureSettings($_path)
    {
        self::assertMinDaemonVersion('2.0.0');
        // V3 — décommenter quand le daemon >= 3.0.0 sera disponible
        // if (self::isDaemonVersionAtLeast('3.0.0')) {
        //     self::configureSettingsV3($_path);
        //     return;
        // }
        self::configureSettingsV2($_path);
    }

    /**
     * Configuration pour daemon version 2.0.0+
     */
    private static function configureSettingsV2($_path)
    {
        $file = $_path . '/settings.yml';
        $settings = array();
        if (file_exists($file)) {
            unlink($file);
        }

        $logLevel = self::getDaemonLogLevel();

        $settings['system'] = array();
        $settings['daikin'] = array();
        $settings['mqtt'] = array();
        $settings['integration'] = array();
        $settings['system']['polling'] = array();
        $settings['integration']['homeassistant'] = array();

        $mqttInfos = mqtt2::getFormatedInfos();
        log::add('daikinRCCloud', 'debug', '[' . __FUNCTION__ . '] ' . 'Informations reçues de mqtt2 : ' . json_encode(self::maskMqttInfosForLog($mqttInfos)));

        $authMode = config::byKey('daikin_authMode', 'daikinRCCloud', 'developer_portal');
        $settings['daikin']['authMode'] = $authMode;
        $isLocalOnly = ($authMode === 'local');
        $settings['daikin']['clientID'] = config::byKey('daikin_clientID', 'daikinRCCloud', null);
        $settings['daikin']['clientSecret'] = config::byKey('daikin_clientSecret', 'daikinRCCloud', null);
        $settings['daikin']['clientURL'] = network::getNetworkAccess('internal', 'ip');
        $settings['daikin']['clientPort'] = intval(config::byKey('daikin_clientPort', 'daikinRCCloud', 8765) ?? 8765);
        $settings['daikin']['authorizationTimeoutSeconds'] = intval(config::byKey('daikin_authorizationTimeoutSeconds', 'daikinRCCloud', 600) ?? 600);
        $settings['daikin']['email'] = config::byKey('daikin_onectaEmail', 'daikinRCCloud', null);
        $onectaPassword = config::byKey('daikin_onectaPassword', 'daikinRCCloud', null);
        if ($onectaPassword !== null && $onectaPassword !== '') {
            $decryptedPassword = utils::decrypt($onectaPassword);
            $settings['daikin']['password'] = ($decryptedPassword !== false && $decryptedPassword !== '') ? $decryptedPassword : $onectaPassword;
        } else {
            $settings['daikin']['password'] = null;
        }
        $settings['daikin']['enableWebSocket'] = (bool) config::byKey('daikin_enableWebSocket', 'daikinRCCloud', 1);
        $settings['daikin']['httpTransport'] = config::byKey('daikin_httpTransport', 'daikinRCCloud', 'node');

        $localEnabled = $isLocalOnly || (bool) config::byKey('daikin_local_enabled', 'daikinRCCloud', 0);
        $localDevices = array_map(function ($ip) {
            return array('ip' => $ip);
        }, self::parseLocalDeviceIps(config::byKey('daikin_local_devices', 'daikinRCCloud', '')));
        $localOverrides = array();
        if (!$isLocalOnly) {
            foreach (eqLogic::byType('daikinRCCloud') as $eq) {
                if ($eq->getLogicalId() === self::INSTANCE_ID) {
                    continue;
                }
                $modelOk = self::isLanCompatibleGatewayModel($eq->getConfiguration('modelInfo', ''))
                    || self::isLanCompatibleGatewayModel($eq->getConfiguration('gatewayModelResolved', ''))
                    || self::isLanCompatibleGatewayModel($eq->getConfiguration('gatewayModelRaw', ''))
                    || strtolower((string) $eq->getConfiguration('accessMode', '')) === 'local';
                if (!$modelOk) {
                    continue;
                }
                $overrideIp = trim((string) $eq->getConfiguration('localIpOverride', ''));
                if ($overrideIp !== '' && filter_var($overrideIp, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                    $localOverrides[$eq->getLogicalId()] = $overrideIp;
                    $localEnabled = true;
                }
            }
        }
        if (count($localDevices) > 0) {
            $localEnabled = true;
        }
        // Ne pas caster en (object) : yaml_emit émettrait !php/object illisible par js-yaml.
        // Tableau associatif vide → [] ; non vide → mapping YAML { uuid: ip }.
        $pollInterval = intval(config::byKey('daikin_local_pollIntervalSeconds', 'daikinRCCloud', 60) ?? 60);
        if ($pollInterval < 5) {
            $pollInterval = 5;
        } elseif ($pollInterval > 300) {
            $pollInterval = 300;
        }
        $settings['daikin']['local'] = array(
            'enabled' => $localEnabled,
            'timeoutMs' => intval(config::byKey('daikin_local_timeoutMs', 'daikinRCCloud', 5000) ?? 5000),
            'probeIntervalMinutes' => intval(config::byKey('daikin_local_probeIntervalMinutes', 'daikinRCCloud', 5) ?? 5),
            'pollIntervalSeconds' => $pollInterval,
            'devices' => $localDevices,
            'overrides' => $localOverrides,
        );

        $settings['mqtt']['host'] = $mqttInfos['ip'];
        $settings['mqtt']['port'] = intval($mqttInfos['port']);
        $settings['mqtt']['auth'] = true;
        $settings['mqtt']['username'] = $mqttInfos['user'];
        $settings['mqtt']['password'] = $mqttInfos['password'];
        $settings['mqtt']['connectTimeout'] = 4000;
        $settings['mqtt']['reconnectPeriod'] = 1000;
        $settings['mqtt']['topic'] = config::byKey('prefix', 'daikinRCCloud', 'daikinToMQTT');

        $settings['system']['logLevel'] = $logLevel;
        $settings['system']['polling']['dayInterval'] = intval(config::byKey('daikin_polling_dayInterval', 'daikinRCCloud', 15));
        $settings['system']['polling']['nightInterval'] = intval(config::byKey('daikin_polling_nightInterval', 'daikinRCCloud', 30));
        $settings['system']['polling']['nightStart'] = intval(config::byKey('daikin_polling_nightStart', 'daikinRCCloud', 22));
        $settings['system']['polling']['nightEnd'] = intval(config::byKey('daikin_polling_nightEnd', 'daikinRCCloud', 7));
        $settings['system']['actionRefreshMode'] = intval(config::byKey('daikin_actionRefreshMode', 'daikinRCCloud', 3));
        $settings['system']['actionRefreshDelaySeconds'] = intval(config::byKey('daikin_actionRefreshDelaySeconds', 'daikinRCCloud', 60));
        $settings['system']['actionRefreshStrategy'] = config::byKey('daikin_actionRefreshStrategy', 'daikinRCCloud', 'merge_with_poll');
        $settings['system']['mergeWithPollWindowMinutes'] = intval(config::byKey('daikin_mergeWithPollWindowMinutes', 'daikinRCCloud', 5));
        $settings['system']['commandCoalesceMs'] = intval(config::byKey('daikin_commandCoalesceMs', 'daikinRCCloud', 400));
        $settings['system']['energyStatsRefreshTime'] = config::byKey('daikin_energyStatsRefreshTime', 'daikinRCCloud', '23:58');
        $settings['system']['dynamicFallback'] = (bool) config::byKey('daikin_dynamicFallback', 'daikinRCCloud', 1);
        $settings['system']['exposeReadOnly'] = (bool) config::byKey('daikin_exposeReadOnly', 'daikinRCCloud', 1);
        $settings['system']['publishOnDelta'] = (bool) config::byKey('daikin_publishOnDelta', 'daikinRCCloud', 1);

        $settings['integration']['jeedom'] = true;
        $settings['integration']['homeassistant']['enabled'] = false;

        // Le fichier contient des secrets en clair (mot de passe Onecta, client secret, MQTT) :
        // umask 0077 pour qu'il soit créé directement en 0600 (pas de fenêtre en 0644).
        $previousUmask = umask(0077);
        try {
            if (@yaml_emit_file($file, $settings, YAML_UTF8_ENCODING, YAML_CRLN_BREAK) === false) {
                log::add('daikinRCCloud', 'error', '[' . __FUNCTION__ . '] ' . '{{Impossible d\'écrire le fichier de configuration du daemon}}');
            }
        } finally {
            umask($previousUmask);
        }
        @chmod($file, 0600);
    }

    /**
     * IPv4 des modules locaux, uniques et dans l'ordre de saisie.
     * Accepte aussi un tableau : valeur héritée de l'ancien double champ de la page de configuration.
     * @param mixed $raw
     * @return string[]
     */
    public static function parseLocalDeviceIps($raw)
    {
        $ips = array();
        foreach ((array) $raw as $chunk) {
            foreach (preg_split('/[\s,;]+/', trim((string) $chunk)) as $ip) {
                if ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                    $ips[$ip] = $ip;
                }
            }
        }
        return array_values($ips);
    }

    /**
     * Répare daikin_local_devices enregistré en tableau JSON par l'ancien double champ.
     */
    public static function migrateLocalDevicesConfig()
    {
        $raw = config::byKey('daikin_local_devices', 'daikinRCCloud', '');
        if (is_array($raw)) {
            config::save('daikin_local_devices', implode("\n", self::parseLocalDeviceIps($raw)), 'daikinRCCloud');
        }
    }

    public static function preConfig_daikin_password($value)
    {
        return utils::encrypt($value);
    }

    public static function preConfig_daikin_onectaPassword($value)
    {
        if ($value === '' || $value === null) {
            $values = array(
                'plugin' => 'daikinRCCloud',
                'key' => 'daikin_onectaPassword',
            );
            $sql = 'SELECT `value` FROM config WHERE `key`=:key AND plugin=:plugin';
            $result = DB::Prepare($sql, $values, DB::FETCH_TYPE_ROW);
            return (is_array($result) && isset($result['value'])) ? $result['value'] : '';
        }
        return utils::encrypt($value);
    }

    public static function handleMqttMessage($_message)
    {
        // V3 — décommenter quand le daemon >= 3.0.0 sera disponible
        // if (self::isDaemonVersionAtLeast('3.0.0')) {
        //     self::handleMqttMessageV3($_message);
        //     return;
        // }
        self::handleMqttMessageV2($_message);
    }

    /**
     * Gestion des messages MQTT pour daemon version 2.0.0+
     */
    private static function handleMqttMessageV2($_message)
    {
        log::add('daikinRCCloud_mqtt', 'info', '[' . __FUNCTION__ . '] ' . 'Message Mqtt reçu');
        log::add('daikinRCCloud_mqtt', 'debug', json_encode($_message));
        
        $prefix = config::byKey('prefix', 'daikinRCCloud', 'daikinToMQTT');
        if (!isset($_message[$prefix]) || !is_array($_message[$prefix])) {
            log::add('daikinRCCloud_mqtt', 'warning', '[' . __FUNCTION__ . '] ' . '{{Format de message MQTT invalide ou préfixe incorrect}}');
            return;
        }
        
        $events = $_message[$prefix];

        foreach ($events as $key => $event) {
            if ($key == 'jeedom') {
                self::handleSystemJeedomEventV2($event);
                continue;
            }

            if ($key == 'system') {
                continue;
            }

            if ($key === self::INSTANCE_ID) {
                if (is_array($event)) {
                    self::handleSystemBridgeEventV2($event);
                }
                continue;
            }

            if (!is_array($event)) {
                log::add('daikinRCCloud_mqtt', 'warning', '[' . __FUNCTION__ . '] ' . "{{Événement invalide pour la clé : }} " . $key);
                continue;
            }

            log::add('daikinRCCloud_mqtt', 'debug', '[' . __FUNCTION__ . '] ' . "ID : " . $key . " | Value : " . json_encode($event));

            $eqLogic = eqLogic::byLogicalId($key, 'daikinRCCloud');
            if (!is_object($eqLogic) || ($eqLogic->getName() == $key)) {
                $eqLogic = self::createEqlogic($key, $event);
            }

            if (!is_object($eqLogic)) {
                log::add('daikinRCCloud_mqtt', 'error', '[' . __FUNCTION__ . '] ' . "{{Impossible de créer ou récupérer l'équipement pour : }} " . $key);
                continue;
            }

            if (isset($event['_device']) && is_array($event['_device'])) {
                self::syncDeviceInfoConfiguration($eqLogic, $event['_device']);
                self::syncSupportDeviceConfiguration($eqLogic, $event['_device'], $event);
                self::notifySupportStatusIfNeeded($eqLogic, $event['_device']);
                $eqLogic->save();
            }

            self::applyInfoValues($eqLogic, $event);
            // Le core ne redessine pas un widget d'équipement sur cmd::event()
            if ($eqLogic->getConfiguration('usePluginWidget', '0') == '1') {
                $eqLogic->refreshWidget();
            }
        }
    }

    /**
     * Normalise une valeur reçue du daemon avant cmd::event().
     * Ne jamais passer ces valeurs à jeedom::evaluateExpression() : elles proviennent
     * du réseau (broker MQTT, cloud, module LAN) et setTags() appellerait n'importe
     * quelle fonction PHP présente dans la chaîne (ex. "system(id)").
     * @param mixed $raw
     * @return mixed
     */
    private static function normalizeIncomingValue($raw)
    {
        if (is_bool($raw)) {
            return $raw ? 1 : 0;
        }
        if ($raw === null || is_scalar($raw)) {
            return $raw;
        }
        return json_encode($raw);
    }

    /**
     * Applique les valeurs d'un événement MQTT aux commandes info (matchées par logicalId).
     * @param eqLogic $eqLogic
     * @param array $event
     */
    private static function applyInfoValues($eqLogic, $event)
    {
        foreach ($eqLogic->getCmd('info') as $cmd) {
            $logicalID = $cmd->getLogicalId();
            if (!array_key_exists($logicalID, $event) || $event[$logicalID] === null) {
                continue;
            }
            try {
                $value = self::normalizeIncomingValue($event[$logicalID]);
                log::add('daikinRCCloud_mqtt', 'debug', '[' . __FUNCTION__ . '] ' . "logicalID : " . $logicalID . " | Value : " . json_encode($value));
                $cmd->event($value);
            } catch (Throwable $e) {
                log::add('daikinRCCloud_mqtt', 'error', '[' . __FUNCTION__ . '] ' . "{{Erreur lors de la mise à jour de la valeur pour }} " . $logicalID . " : " . $e->getMessage());
            }
        }
    }

    /**
     * Supprime les équipements fantômes créés par erreur à partir de topics MQTT internes.
     */
    public static function cleanupPhantomEqLogics()
    {
        foreach (self::PHANTOM_LOGICAL_IDS as $logicalId) {
            if ($logicalId === self::INSTANCE_ID) {
                continue;
            }
            $eqLogic = eqLogic::byLogicalId($logicalId, 'daikinRCCloud');
            if (!is_object($eqLogic)) {
                continue;
            }
            $name = $eqLogic->getName();
            $eqLogic->remove();
            log::add('daikinRCCloud', 'info', '[' . __FUNCTION__ . '] ' . '{{Équipement fantôme supprimé : }}' . $name . ' (' . $logicalId . ')');
        }
    }

    /**
     * Gestion du pont système Daikin2MQTT (INSTANCE_ID) : commandes et notifications d'auth.
     */
    private static function handleSystemBridgeEventV2($event)
    {
        $eqLogic = self::createEqlogic(self::INSTANCE_ID, $event);

        self::applyInfoValues($eqLogic, $event);

        self::notifyAuthorizationIfNeeded($eqLogic, $event);
    }

    private static function notifyAuthorizationIfNeeded($eqLogic, $event)
    {
        if (!is_array($event)) {
            return;
        }

        $authRequest = !empty($event['_authorizationRequest']);
        $authUrl = (isset($event['_authorizationUrl']) && is_string($event['_authorizationUrl'])) ? trim($event['_authorizationUrl']) : '';
        $authTimeout = !empty($event['_authorizationTimeout']);

        // Anti-phishing : quiconque peut publier sur le broker pourrait sinon faire afficher
        // « Authentification Daikin requise : https://site-pirate » dans le centre de messages.
        if ($authUrl !== '' && !self::isTrustedAuthorizationUrl($authUrl)) {
            log::add('daikinRCCloud', 'warning', '[' . __FUNCTION__ . '] ' . '{{URL d\'authentification refusée (ni Daikin, ni serveur local) : }}' . $authUrl);
            $authUrl = '';
        }

        if ($authRequest && $authUrl !== '') {
            if ($eqLogic->getConfiguration('authNotified', 0) != 1 || $eqLogic->getConfiguration('authNotifiedUrl', '') !== $authUrl) {
                message::add('daikinRCCloud', '{{Authentification Daikin requise : }}' . $authUrl, '', 'warning');
                $eqLogic->setConfiguration('authNotified', 1);
                $eqLogic->setConfiguration('authNotifiedUrl', $authUrl);
                $eqLogic->setConfiguration('authTimeoutNotified', 0);
                $eqLogic->save();
            }
        } elseif (!$authRequest && $eqLogic->getConfiguration('authNotified', 0) == 1) {
            $eqLogic->setConfiguration('authNotified', 0);
            $eqLogic->setConfiguration('authNotifiedUrl', '');
            $eqLogic->setConfiguration('authTimeoutNotified', 0);
            $eqLogic->save();
        }

        if ($authTimeout && $eqLogic->getConfiguration('authTimeoutNotified', 0) != 1) {
            message::add('daikinRCCloud', '{{Authentification Daikin expirée. Le délai est dépassé. Redémarrez le daemon et réessayez.}}', '', 'danger');
            $eqLogic->setConfiguration('authTimeoutNotified', 1);
            $eqLogic->save();
        }
    }

    /**
     * URL d'authentification acceptée pour notification : HTTPS uniquement, et
     * - soit un domaine Daikin (daikin.eu, daikineurope.com et sous-domaines),
     * - soit le serveur de callback local du daemon (mode developer_portal) :
     *   IPv4 privée / loopback ou IP interne Jeedom, sur le port daikin_clientPort.
     * @param string $url
     * @return bool
     */
    public static function isTrustedAuthorizationUrl($url)
    {
        $url = (string) $url;
        // Antislash, espaces et caractères de contrôle : interprétés différemment par les navigateurs
        if ($url === '' || preg_match('/[\\\\\s\x00-\x1f\x7f]/', $url)) {
            return false;
        }
        $parts = parse_url($url);
        if (!is_array($parts) || !isset($parts['scheme'], $parts['host']) || strtolower($parts['scheme']) !== 'https') {
            return false;
        }
        if (isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }
        $host = strtolower(rtrim($parts['host'], '.'));
        foreach (array('daikin.eu', 'daikineurope.com') as $domain) {
            if ($host === $domain || substr($host, -strlen('.' . $domain)) === '.' . $domain) {
                return true;
            }
        }

        if (filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
            return false;
        }
        $isLocal = false;
        $ip = ip2long($host);
        foreach (array(array('10.0.0.0', 8), array('172.16.0.0', 12), array('192.168.0.0', 16), array('127.0.0.0', 8)) as $range) {
            $mask = -1 << (32 - $range[1]);
            if (($ip & $mask) === (ip2long($range[0]) & $mask)) {
                $isLocal = true;
                break;
            }
        }
        if (!$isLocal && class_exists('network')) {
            $isLocal = ($host === (string) network::getNetworkAccess('internal', 'ip'));
        }
        $port = isset($parts['port']) ? intval($parts['port']) : 443;
        $expectedPort = intval(config::byKey('daikin_clientPort', 'daikinRCCloud', 8765));
        if ($expectedPort <= 0) {
            $expectedPort = 8765; // même défaut que configureSettingsV2()
        }
        return $isLocal && $port === $expectedPort;
    }

    /**
     * Gestion des événements système Jeedom pour daemon version 2.0.0+
     */
    private static function handleSystemJeedomEventV2($event)
    {
        foreach ($event as $uid => $module) {
            $eqLogic = eqLogic::byLogicalId($uid, 'daikinRCCloud');
            if (!is_object($eqLogic)) {
                $eqLogic = new eqLogic();
                $eqLogic->setEqType_name('daikinRCCloud');
                $eqLogic->setName($uid);
                $eqLogic->setLogicalId($uid);
                $eqLogic->setIsEnable(0);
                $eqLogic->save();
            }
            if (is_object($eqLogic)) {
                log::add('daikinRCCloud', 'debug', '[' . __FUNCTION__ . '] ' . "uid : " . $uid . " | Value : " . json_encode($module));
                self::generateCMD($eqLogic, $module);
            }
        }

    }

    public static function generateCMD($eqLogics, $data)
    {
        //$cmdDatas = json_decode($data, TRUE);
        $incomingLogicalIds = array();

        foreach ($data as $cmdData) {
            if (isset($cmdData['logicalID'])) {
                $incomingLogicalIds[$cmdData['logicalID']] = true;
            }
            $cmd = $eqLogics->getCmd($cmdData['type'], $cmdData['logicalID']);
            if (!is_object($cmd)) {
                $cmd = new cmd();
                $cmd->setEqLogic_id($eqLogics->getId());
                $cmd->setLogicalId($cmdData['logicalID']);
                $cmd->setName($cmdData['name']);
                $cmd->setType($cmdData['type']);
                $cmd->setSubType($cmdData['subType']);
                if (isset($cmdData['isHistorized'])) $cmd->setIsHistorized($cmdData['isHistorized'] ? 1 : 0);
                if (isset($cmdData['isVisible'])) $cmd->setIsVisible($cmdData['isVisible'] ? 1 : 0);
                if (isset($cmdData['generic_type'])) $cmd->setGeneric_type($cmdData['generic_type']);
                if (isset($cmdData['template'])) $cmd->setTemplate("dashboard", $cmdData['template']);
            }
            // Bornes, unité et liste viennent de l'appareil : toujours à jour. Nom, visibilité, historisation restent à l'utilisateur.
            if (isset($cmdData['minValue'])) $cmd->setConfiguration("minValue", $cmdData['minValue']);
            if (isset($cmdData['maxValue'])) $cmd->setConfiguration("maxValue", $cmdData['maxValue']);
            if (isset($cmdData['unite'])) $cmd->setUnite($cmdData['unite']);
            if (isset($cmdData['listValue'])) $cmd->setConfiguration("listValue", $cmdData['listValue']);
            if (isset($cmdData['value'])) {
                $valueCmd = $eqLogics->getCmd('info', $cmdData['value']);
                if (is_object($valueCmd)) {
                    $cmd->setValue($valueCmd->getId());
                }
            }
            if (isset($cmdData['logicalID']) && in_array($cmdData['logicalID'], self::SUPPORT_CMD_LOGICAL_IDS, true)) {
                $cmd->setIsVisible(0);
            }
            $cmd->save();
        }

        foreach ($eqLogics->getCmd('info') as $existingCmd) {
            $logicalId = $existingCmd->getLogicalId();
            if (in_array($logicalId, self::SUPPORT_CMD_LOGICAL_IDS, true) && !isset($incomingLogicalIds[$logicalId])) {
                $existingCmd->remove();
                continue;
            }
            if (in_array($logicalId, self::DEVICE_INFO_CMD_LOGICAL_IDS, true)) {
                $existingCmd->remove();
            }
        }
    }

    private static function needsSupportReporting($deviceInfo)
    {
        if (!is_array($deviceInfo)) {
            return false;
        }
        $supportStatus = isset($deviceInfo['supportStatus']) ? $deviceInfo['supportStatus'] : 'full';
        $configCoverage = isset($deviceInfo['configCoverage']) ? $deviceInfo['configCoverage'] : 'complete';
        return ($supportStatus !== 'full') || ($configCoverage === 'incomplete');
    }

    private static function syncDeviceInfoConfiguration($eqLogic, $deviceInfo)
    {
        if (!is_array($deviceInfo)) {
            return;
        }

        foreach (self::DEVICE_INFO_CONFIG_KEYS as $configKey) {
            if (isset($deviceInfo[$configKey]) && $deviceInfo[$configKey] !== '' && $deviceInfo[$configKey] !== null) {
                $eqLogic->setConfiguration($configKey, $deviceInfo[$configKey]);
            }
        }
    }

    private static function syncSupportDeviceConfiguration($eqLogic, $deviceInfo, $event)
    {
        if (!is_array($deviceInfo)) {
            return;
        }

        if (!self::needsSupportReporting($deviceInfo)) {
            foreach (self::SUPPORT_DEVICE_CONFIG_KEYS as $configKey) {
                $eqLogic->setConfiguration($configKey, '');
            }
            $eqLogic->setConfiguration('supportNotified', 0);
            $lightweightKeys = array(
                'supportStatus',
                'configCoverage',
                'configCoverageDetail',
                'gatewayModelRaw',
                'gatewayModelResolved',
            );
            foreach ($lightweightKeys as $configKey) {
                if (isset($deviceInfo[$configKey])) {
                    $eqLogic->setConfiguration($configKey, $deviceInfo[$configKey]);
                }
            }
            return;
        }

        foreach (self::SUPPORT_DEVICE_CONFIG_KEYS as $configKey) {
            if (isset($deviceInfo[$configKey])) {
                $eqLogic->setConfiguration($configKey, $deviceInfo[$configKey]);
            }
        }

        $debugReport = isset($deviceInfo['debugReport']) ? trim($deviceInfo['debugReport']) : '';
        if ($debugReport === '' && isset($event['_debugReport']) && trim($event['_debugReport']) !== '') {
            $eqLogic->setConfiguration('debugReport', $event['_debugReport']);
        }
    }

    private static function notifySupportStatusIfNeeded($eqLogic, $deviceInfo)
    {
        if (!self::needsSupportReporting($deviceInfo)) {
            return;
        }
        if ($eqLogic->getConfiguration('supportNotified', 0) == 1) {
            return;
        }

        $supportStatus = $deviceInfo['supportStatus'];
        $configCoverage = isset($deviceInfo['configCoverage']) ? $deviceInfo['configCoverage'] : 'complete';
        $deviceName = $eqLogic->getName();

        if ($supportStatus === 'unsupported') {
            $message = '{{Appareil non supporté détecté : }}' . $deviceName . '. {{Créez un post sur la communauté Jeedom avec les informations de debug de l\'équipement.}}';
            $level = 'danger';
        } elseif ($supportStatus === 'partial') {
            $message = '{{Support partiel détecté : }}' . $deviceName . '. {{Créez un post sur la communauté Jeedom pour améliorer la prise en charge.}}';
            $level = 'warning';
        } else {
            $message = '{{Configuration incomplète détectée : }}' . $deviceName . '. {{Signalez-le sur la communauté Jeedom avec le rapport de debug.}}';
            $level = 'warning';
        }

        message::add('daikinRCCloud', $message, '', $level);
        $eqLogic->setConfiguration('supportNotified', 1);
        $eqLogic->save();
    }

    private static function createEqlogic($key, $event)
    {
        $eqLogic = eqLogic::byLogicalId($key, 'daikinRCCloud');
        $deviceName = isset($event['_device']['name']) && !empty($event['_device']['name']) ? $event['_device']['name'] : $key;
        
        if (!is_object($eqLogic)) {
            $eqLogic = new eqLogic();
            $eqLogic->setEqType_name('daikinRCCloud');
            $eqLogic->setName("Daikin - " . $deviceName);
            $eqLogic->setLogicalId($key);
            $eqLogic->setIsEnable(1);
        }

        if ($eqLogic->getName() == $key) {
            $eqLogic->setName("Daikin - " . $deviceName);
            $eqLogic->setIsEnable(1);
        }

        $deviceConfigKeys = self::DEVICE_INFO_CONFIG_KEYS;

        foreach ($deviceConfigKeys as $configKey) {
            if (isset($event['_device'][$configKey])) {
                $eqLogic->setConfiguration($configKey, $event['_device'][$configKey]);
            }
        }

        if (isset($event['_device']) && is_array($event['_device'])) {
            self::syncDeviceInfoConfiguration($eqLogic, $event['_device']);
            self::syncSupportDeviceConfiguration($eqLogic, $event['_device'], $event);
            self::notifySupportStatusIfNeeded($eqLogic, $event['_device']);
        }

        $eqLogic->save();
        return $eqLogic;
    }

    public function preInsert() {}

    /*
    * Permet de déclencher une action après modification d'une variable de configuration du plugin
    * Exemple avec la variable "param3"
    public static function postConfig_daikin_password($value) {
      // no return value
    }
    */

    /*     * **********************Getteur Setteur*************************** */

    public function postInsert() {}

    public function preUpdate() {}

    public function postUpdate() {}

    public function preSave() {}

    public function postSave() {}

    public function preRemove() {}

    public function postRemove() {}

    public function publishMqttValue($_node, $_args = array())
    {
        log::add('daikinRCCloud_mqtt', 'debug', '[' . __FUNCTION__ . '] ' . 'Publication Mqtt Value' . $_node . ' ' . json_encode($_args));
        mqtt2::publish(config::byKey('prefix', 'daikinRCCloud', 'daikinToMQTT') . '/' . $_node . '/set', $_args);
    }

    public static function getPluginVersion()
    {
        $pluginVersion = '0.0.0';
        try {
            if (!file_exists(dirname(__FILE__) . '/../../plugin_info/info.json')) {
                log::add('daikinRCCloud', "warning", '[Plugin-Version] fichier info.json manquant');
            }
            $data = json_decode(file_get_contents(dirname(__FILE__) . '/../../plugin_info/info.json'), true);
            if (!is_array($data)) {
                log::add('daikinRCCloud', "warning", '[Plugin-Version] Impossible de décoder le fichier info.json');
            }
            try {
                $pluginVersion = $data['pluginVersion'];
            } catch (\Exception $e) {
                log::add('daikinRCCloud', "warning", '[Plugin-Version] Impossible de récupérer la version du plugin');
            }
        } catch (\Exception $e) {
            log::add('daikinRCCloud', 'debug', '[Plugin-Version] Get ERROR :: ' . $e->getMessage());
        }
        log::add('daikinRCCloud', 'info', '[Plugin-Version] PluginVersion :: ' . $pluginVersion);
        return $pluginVersion;
    }

    public static function getDeamonVersion()
    {
        $deamonVersion = '0.0.0';
        try {
            $packageJsonPath = dirname(__FILE__) . '/../../resources/daikintomqtt/package.json';
            if (!file_exists($packageJsonPath)) {
                log::add('daikinRCCloud', "warning", '[Deamon-Version] fichier package.json manquant : ' . $packageJsonPath);
                return $deamonVersion;
            }
            $data = json_decode(file_get_contents($packageJsonPath), true);
            if (!is_array($data)) {
                log::add('daikinRCCloud', "warning", '[Deamon-Version] Impossible de décoder le fichier package.json');
                return $deamonVersion;
            }
            if (isset($data['version'])) {
                $deamonVersion = $data['version'];
            } else {
                log::add('daikinRCCloud', "warning", '[Deamon-Version] Clé "version" introuvable dans package.json');
            }
        } catch (\Exception $e) {
            log::add('daikinRCCloud', 'debug', '[Deamon-Version] Get ERROR :: ' . $e->getMessage());
        }
        log::add('daikinRCCloud', 'info', '[Deamon-Version] DeamonVersion :: ' . $deamonVersion);
        return $deamonVersion;
    }

    /**
     * Sauvegarde la configuration des dépendances dans un fichier JSON
     * pour que le script pre_install.sh puisse l'utiliser
     */
    public static function saveDependencyConfig()
    {
        $configPath = dirname(__FILE__) . '/../../resources/dependency_config.json';
        $configDir = dirname($configPath);
        
        // Créer le répertoire s'il n'existe pas
        if (!is_dir($configDir)) {
            mkdir($configDir, 0755, true);
        }
        
        $dependencyType = config::byKey('daikin_dependency_type', 'daikinRCCloud', 'branch');
        $dependencyRef = config::byKey('daikin_dependency_ref', 'daikinRCCloud', 'release-beta');
        
        // Si aucune référence n'est définie, utiliser la valeur par défaut
        if (empty($dependencyRef)) {
            $dependencyRef = 'release-beta';
            config::save('daikin_dependency_ref', $dependencyRef, 'daikinRCCloud');
        }
        
        $config = array(
            'type' => $dependencyType,
            'ref' => $dependencyRef,
            'repository' => 'https://github.com/ThibautTrarbach/daikintomqtt.git'
        );
        
        $jsonContent = json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        file_put_contents($configPath, $jsonContent);
        chmod($configPath, 0644);
        
        log::add('daikinRCCloud', 'debug', '[Dependency-Config] Configuration sauvegardée : ' . $jsonContent);
    }

    /**
     * Hook appelé après la modification d'une configuration
     */
    public static function postConfig_daikin_dependency_type($value)
    {
        self::saveDependencyConfig();
    }

    public static function postConfig_daikin_dependency_ref($value)
    {
        self::saveDependencyConfig();
    }

    /**
     * Estime le nombre de requêtes GET planifiées par jour (miroir daikintomqtt cron.ts).
     *
     * @param array $params dayInterval, nightInterval, nightStart, nightEnd, authMode, enableWebSocket, dailyQuotaLimit
     * @return array
     */
    public static function computePollingEstimate(array $params = array())
    {
        $dayInterval = isset($params['dayInterval']) ? intval($params['dayInterval']) : 15;
        $nightInterval = isset($params['nightInterval']) ? intval($params['nightInterval']) : 30;
        $nightStart = isset($params['nightStart']) ? intval($params['nightStart']) : 22;
        $nightEnd = isset($params['nightEnd']) ? intval($params['nightEnd']) : 7;
        $authMode = isset($params['authMode']) ? $params['authMode'] : 'developer_portal';
        $enableWebSocket = array_key_exists('enableWebSocket', $params) ? (bool) $params['enableWebSocket'] : true;
        $dailyQuotaLimit = isset($params['dailyQuotaLimit']) ? intval($params['dailyQuotaLimit']) : 200;

        $invalid = ($dayInterval <= 0 || $nightInterval <= 0 || $nightStart < 0 || $nightStart > 23 || $nightEnd < 0 || $nightEnd > 23);
        if ($invalid) {
            return array(
                'valid' => false,
                'pollsDay' => 0,
                'pollsNight' => 0,
                'pollsCron' => 0,
                'energyStats' => 1,
                'total' => $dailyQuotaLimit,
                'effectiveDayInterval' => $dayInterval,
                'effectiveNightInterval' => $nightInterval,
                'wsSafetyNetApplied' => false,
                'dayHours' => 0,
                'nightHours' => 0,
            );
        }

        if ($nightStart > $nightEnd) {
            $nightHours = (24 - $nightStart) + $nightEnd;
        } else {
            $nightHours = max(0, $nightEnd - $nightStart);
        }
        $dayHours = 24 - $nightHours;

        $effectiveDayInterval = $dayInterval;
        $effectiveNightInterval = $nightInterval;
        $wsSafetyNetApplied = false;
        if ($authMode === 'mobile_app' && $enableWebSocket) {
            $newDayInterval = max($dayInterval, 30);
            $newNightInterval = max($nightInterval, 60);
            $wsSafetyNetApplied = ($newDayInterval !== $dayInterval || $newNightInterval !== $nightInterval);
            $effectiveDayInterval = $newDayInterval;
            $effectiveNightInterval = $newNightInterval;
        }

        $pollsDay = (int) ceil($dayHours * 60 / $effectiveDayInterval);
        $pollsNight = (int) ceil($nightHours * 60 / $effectiveNightInterval);
        $pollsCron = $pollsDay + $pollsNight;
        $energyStats = 1;

        return array(
            'valid' => true,
            'pollsDay' => $pollsDay,
            'pollsNight' => $pollsNight,
            'pollsCron' => $pollsCron,
            'energyStats' => $energyStats,
            'total' => $pollsCron + $energyStats,
            'effectiveDayInterval' => $effectiveDayInterval,
            'effectiveNightInterval' => $effectiveNightInterval,
            'wsSafetyNetApplied' => $wsSafetyNetApplied,
            'dayHours' => $dayHours,
            'nightHours' => $nightHours,
        );
    }

    /**
     * Texte descriptif de l'estimation polling pour l'UI de configuration.
     *
     * @param array $estimate Résultat de computePollingEstimate()
     * @return string
     */
    public static function formatPollingEstimateDetail(array $estimate)
    {
        if (empty($estimate['valid'])) {
            return '{{Intervalles invalides — estimation indisponible}}';
        }

        $detail = $estimate['pollsDay'] . ' {{polls jour (intervalle}} ' . $estimate['effectiveDayInterval'] . ' {{min)}} + '
            . $estimate['pollsNight'] . ' {{polls nuit (intervalle}} ' . $estimate['effectiveNightInterval'] . ' {{min)}} + '
            . $estimate['energyStats'] . ' {{stats énergie =}} ' . $estimate['total'] . ' {{GET planifiés/jour}}';

        if (!empty($estimate['wsSafetyNetApplied'])) {
            $detail .= ' — {{Filet WebSocket actif (Mobile App)}}';
        }

        $detail .= '. {{Hors commandes, refresh post-action et redémarrage du daemon (+1 GET).}}';

        return $detail;
    }

    // --- Daemon V3 (à implémenter quand daikintomqtt >= 3.0.0) ---
    // private static function configureSettingsV3($_path) { ... }
    // private static function handleMqttMessageV3($_message) { ... }
    // private static function handleSystemJeedomEventV3($event) { ... }

}

class daikinRCCloudCmd extends cmd
{
    /*     * *************************Attributs****************************** */

    /*     * ***********************Methode static*************************** */


    /*     * *********************Methode d'instance************************* */

    /*
    * Permet d'empêcher la suppression des commandes même si elles ne sont pas dans la nouvelle configuration de l'équipement envoyé en JS
    public function dontRemoveCmd() {
      return true;
    }
    */

    // Exécution d'une commande
    public function execute($_options = array())
    {
        if ($this->getLogicalId() == 'refresh') {
            $this->getEqLogic()->refresh();
            return true;
        }
        
        log::add('daikinRCCloud', 'debug', '[' . __FUNCTION__ . "] | Options : " . json_encode($_options));

        $deamon = daikinRCCloud::deamon_info();
        if ($deamon['state'] != 'ok') {
            return false;
        }

        $valueCmd = cmd::byId($this->getValue());
        if (!is_object($valueCmd)) {
            log::add('daikinRCCloud', 'error', '[' . __FUNCTION__ . "] | {{Commande info liée introuvable (ID: }} " . $this->getValue() . ")");
            return false;
        }
        $action = $valueCmd->getLogicalId();

        $actionValue = null;
        switch ($this->getSubType()) {
            case 'other':
                if ($action . "_ON" == $this->getLogicalId()) {
                    $actionValue = true;
                } elseif ($action . "_OFF" == $this->getLogicalId()) {
                    $actionValue = false;
                } else {
                    log::add('daikinRCCloud', 'warning', '[' . __FUNCTION__ . "] | {{Type 'other' non reconnu pour l'action : }} " . $action);
                    return false;
                }
                break;
            case 'slider':
                if (!is_array($_options) || !isset($_options['slider'])) {
                    log::add('daikinRCCloud', 'warning', '[' . __FUNCTION__ . "] | {{Options invalides pour slider : }} " . json_encode($_options));
                    return false;
                }
                $actionValue = $_options['slider'];
                break;
            case 'select':
                if (!is_array($_options) || !isset($_options['select'])) {
                    log::add('daikinRCCloud', 'warning', '[' . __FUNCTION__ . "] | {{Options invalides pour select : }} " . json_encode($_options));
                    return false;
                }
                $actionValue = $_options['select'];
                break;
            default:
                log::add('daikinRCCloud', 'warning', '[' . __FUNCTION__ . "] | {{Sous-type non géré : }} " . $this->getSubType());
                return false;
        }

        if ($actionValue === null) {
            log::add('daikinRCCloud', 'error', '[' . __FUNCTION__ . "] | {{Impossible de déterminer la valeur de l'action}}");
            return false;
        }

        $logicalID = $this->getEqLogic()->getLogicalId();
        $data = array(
            $action => $actionValue
        );
        $this->getEqLogic()->publishMqttValue($logicalID, $data);
        return true;
    }

    /*     * **********************Getteur Setteur*************************** */
}
