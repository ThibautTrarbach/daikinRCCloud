<?php
require __DIR__ . '/bootstrap.php';

// Un seul démarrage de l'UI de configuration : boot(15) + MutationObserver dans config.js.
$page = file_get_contents(__DIR__ . '/../plugin_info/configuration.php');
$js = file_get_contents(__DIR__ . '/../desktop/js/daikinRCCloud.config.js');
check('configuration.php : plus de boucle en ligne sur daikinRCCloud_initConfigUI', strpos($page, 'daikinRCCloud_initConfigUI') === false);
check('config.js : un seul boot() au chargement', preg_match_all('/^    boot\(\d+\);/m', $js) === 1);
check('config.js : MutationObserver conservé', strpos($js, 'new MutationObserver') !== false);

done();
