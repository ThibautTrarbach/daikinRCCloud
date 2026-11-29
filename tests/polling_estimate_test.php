<?php
require __DIR__ . '/bootstrap.php';

// L'estimation du polling n'existe plus qu'en JS (miroir de cron.ts du daemon), avec des textes traduisibles.
check('PHP : computePollingEstimate supprimée', !method_exists('daikinRCCloud', 'computePollingEstimate'));
check('PHP : formatPollingEstimateDetail supprimée', !method_exists('daikinRCCloud', 'formatPollingEstimateDetail'));

$js = file_get_contents(__DIR__ . '/../desktop/js/daikinRCCloud.config.js');
foreach (array('Intervalles invalides — estimation indisponible', 'polls jour (intervalle', 'min)', 'polls nuit (intervalle', 'stats énergie =', 'GET planifiés/jour', 'Filet WebSocket actif (Mobile App)', 'Hors commandes, refresh post-action et redémarrage du daemon (+1 GET).') as $text) {
    check('JS : "{{' . $text . '}}" présent', strpos($js, '"{{' . $text . '}}"') !== false);
}

$page = file_get_contents(__DIR__ . '/../plugin_info/configuration.php');
foreach (array('daikin_dailyQuotaLimit', 'daikin_totalRqPerDay', 'daikin_pollingCronPerDay') as $key) {
    check('page : plus de config::save(' . $key . ')', strpos($page, "config::save('" . $key . "'") === false);
    check('page : plus de champ configKey ' . $key, strpos($page, 'data-l1key="' . $key . '"') === false);
}

done();
