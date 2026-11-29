<?php
require __DIR__ . '/bootstrap.php';

// Un seul démarrage de l'UI de configuration : boot(15) + MutationObserver dans config.js.
$page = file_get_contents(__DIR__ . '/../plugin_info/configuration.php');
$js = file_get_contents(__DIR__ . '/../desktop/js/daikinRCCloud.config.js');
check('configuration.php : plus de boucle en ligne sur daikinRCCloud_initConfigUI', strpos($page, 'daikinRCCloud_initConfigUI') === false);
// L'ancien code relançait boot(10) et boot(5) par setTimeout au chargement
check('config.js : boot() lancé au chargement', preg_match('/^\s*boot\(\d+\);/m', $js) === 1);
check('config.js : plus de boot() relancé par setTimeout', !preg_match('/setTimeout\(function\s*\(\)\s*\{\s*boot\(\d+\);\s*\}\s*,\s*\d+\)/', $js));
check('config.js : MutationObserver conservé', strpos($js, 'new MutationObserver') !== false);

done();
