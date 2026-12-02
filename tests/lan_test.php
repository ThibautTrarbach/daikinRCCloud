<?php
require __DIR__ . '/bootstrap.php';

// Stubs du core utilisés par deamon_info() et configureSettings()
class system
{
    public static function ps($_find)
    {
        return array();
    }
}
class mqtt2
{
    public static function deamon_info()
    {
        return array('state' => 'ok');
    }

    public static function getFormatedInfos()
    {
        return array('ip' => '127.0.0.1', 'port' => 1883, 'user' => 'u', 'password' => 'p');
    }
}
if (!function_exists('yaml_emit_file')) {
    define('YAML_UTF8_ENCODING', 1);
    define('YAML_CRLN_BREAK', 1);
    function yaml_emit_file($_file, $_data, $_encoding = 0, $_linebreak = 0)
    {
        $GLOBALS['emittedSettings'] = $_data;
        return true;
    }
}

// Passerelles compatibles LAN (alignées sur LanCompatibility.ts du daemon 2.3.0)
foreach (array('BRP069A44', 'BRP069B45', 'BRP069A4x', ' brp069b4x ', 'BRP084A42-1', 'BRP069A42') as $model) {
    check('compatible LAN : ' . $model, daikinRCCloud::isLanCompatibleGatewayModel($model));
}
foreach (array('BRP069C41', 'BRP072C42', 'BRP069A61', 'BRP069A78', '', null) as $model) {
    check('non compatible LAN : ' . var_export($model, true), !daikinRCCloud::isLanCompatibleGatewayModel($model));
}

// La copie JS garde la même liste et la même normalisation
$js = file_get_contents(__DIR__ . '/../desktop/js/daikinRCCloud.js');
preg_match('/function isLanCompatibleGatewayModel\(raw\) \{(.*?)\n\}/s', $js, $fn);
preg_match_all("/'(BRP[0-9A-Z]+)'/", $fn[1] ?? '', $jsModels);
check('JS : même liste de passerelles que le PHP', $jsModels[1] === daikinRCCloud::LAN_COMPATIBLE_GATEWAY_MODELS);
check('JS : suffixe de révision ignoré', strpos($fn[1] ?? '', ".replace(/-\\d+$/, '')") !== false);

// deamon_info : mode local sans IP → nok, sauf si la découverte est activée
config::$values = array('daikin_authMode' => 'local', 'daikin_local_devices' => '');
$info = daikinRCCloud::deamon_info();
check('mode local sans IP ni découverte → nok', $info['launchable'] === 'nok' && strpos($info['launchable_message'], 'découverte') !== false);
config::$values['daikin_local_discovery'] = '1';
check('mode local sans IP avec découverte → ok', daikinRCCloud::deamon_info()['launchable'] === 'ok');
config::$values = array('daikin_authMode' => 'local', 'daikin_local_devices' => '192.168.1.50');
check('mode local avec IP sans découverte → ok', daikinRCCloud::deamon_info()['launchable'] === 'ok');

// settings.yml : discovery est un vrai booléen
$configure = new ReflectionMethod('daikinRCCloud', 'configureSettings');
$configure->setAccessible(true);
$tmp = sys_get_temp_dir();
config::$values = array('daikin_authMode' => 'local', 'daikin_local_discovery' => '1');
$configure->invoke(null, $tmp);
check('settings : discovery === true', ($GLOBALS['emittedSettings']['daikin']['local']['discovery'] ?? null) === true);
check('settings : devices vide accepté', ($GLOBALS['emittedSettings']['daikin']['local']['devices'] ?? null) === array());
config::$values = array('daikin_authMode' => 'local', 'daikin_local_devices' => '192.168.1.50');
$configure->invoke(null, $tmp);
check('settings : discovery === false par défaut', ($GLOBALS['emittedSettings']['daikin']['local']['discovery'] ?? null) === false);

done();
