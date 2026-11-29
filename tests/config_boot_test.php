<?php
require __DIR__ . '/bootstrap.php';

// Un seul démarrage de l'UI de configuration : boot(15) + MutationObserver dans config.js.
$page = file_get_contents(__DIR__ . '/../plugin_info/configuration.php');
$js = file_get_contents(__DIR__ . '/../desktop/js/daikinRCCloud.config.js');
check('configuration.php : plus de boucle en ligne sur daikinRCCloud_initConfigUI', strpos($page, 'daikinRCCloud_initConfigUI') === false);
// boot(15) au chargement + boot(8) du MutationObserver ; l'ancien code avait aussi boot(10) et boot(5) en setTimeout
preg_match_all('/\bboot\((\d+)\)/', $js, $boots);
check('config.js : seuls boot(15) et boot(8) subsistent', $boots[1] === array('8', '15'));
check('config.js : MutationObserver conservé', strpos($js, 'new MutationObserver') !== false);

done();
