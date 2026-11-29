<?php
require __DIR__ . '/bootstrap.php';

foreach (array('preConfig_daikin_password', 'configureSettingsV2', 'handleMqttMessageV2') as $method) {
    check('daikinRCCloud::' . $method . ' supprimée', !method_exists('daikinRCCloud', $method));
}
check('handleMqttMessage (appelée par mqtt2) conservée', method_exists('daikinRCCloud', 'handleMqttMessage'));

$class = file_get_contents(__DIR__ . '/../core/class/daikinRCCloud.class.php');
// Les hooks Jeedom restent permis ; seuls les corps vides sont du code mort
check('plus de hook vide (preSave() {} …)', !preg_match('/function (pre|post)(Insert|Update|Save|Remove)\(\)\s*\{\s*\}/', $class));
check('plus de point d\'extension V3', !preg_match('/\w+V3\b/', $class));
check('plus de dontRemoveCmd commenté', strpos($class, 'dontRemoveCmd') === false);
check('plus de $cmdDatas commenté', strpos($class, '$cmdDatas') === false);
check('cleanupPhantomEqLogics sans test INSTANCE_ID inutile', strpos($class, '$logicalId === self::INSTANCE_ID') === false);
check("install.php n'écrit plus la clé topic", strpos(file_get_contents(__DIR__ . '/../plugin_info/install.php'), "config::save('topic'") === false);
check('core/php/ supprimé', !file_exists(__DIR__ . '/../core/php'));

done();
