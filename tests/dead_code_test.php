<?php
require __DIR__ . '/bootstrap.php';

foreach (array('preConfig_daikin_password', 'configureSettingsV2', 'handleMqttMessageV2', 'preInsert', 'postInsert', 'preUpdate', 'postUpdate', 'preSave', 'postSave', 'preRemove', 'postRemove') as $method) {
    check('daikinRCCloud::' . $method . ' supprimée', !method_exists('daikinRCCloud', $method));
}
check('handleMqttMessage (appelée par mqtt2) conservée', method_exists('daikinRCCloud', 'handleMqttMessage'));

$class = file_get_contents(__DIR__ . '/../core/class/daikinRCCloud.class.php');
check('plus de mention V3', stripos($class, 'V3') === false);
check('plus de dontRemoveCmd commenté', strpos($class, 'dontRemoveCmd') === false);
check('plus de $cmdDatas commenté', strpos($class, '$cmdDatas') === false);
check('cleanupPhantomEqLogics sans test INSTANCE_ID inutile', strpos($class, '$logicalId === self::INSTANCE_ID') === false);
check("install.php n'écrit plus la clé topic", strpos(file_get_contents(__DIR__ . '/../plugin_info/install.php'), "config::save('topic'") === false);
check('core/php/ supprimé', !file_exists(__DIR__ . '/../core/php'));

done();
