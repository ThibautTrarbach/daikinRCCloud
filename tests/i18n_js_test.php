<?php
require __DIR__ . '/bootstrap.php';

// Chaque {{texte}} d'un JS du plugin doit être traduit dans chaque langue, sans guillemet double
// (Jeedom échappe les ' des traductions JS, pas les ").
$langs = array('fr_FR', 'en_US', 'es_ES', 'de_DE', 'it_IT');
foreach (array('desktop/js/daikinRCCloud.js', 'desktop/js/daikinRCCloud.config.js') as $jsFile) {
    preg_match_all('/{{(.*?)}}/s', file_get_contents(__DIR__ . '/../' . $jsFile), $matches);
    $texts = array_unique($matches[1]);
    foreach ($langs as $lang) {
        $i18n = json_decode(file_get_contents(__DIR__ . '/../core/i18n/' . $lang . '.json'), true);
        $section = $i18n['plugins/daikinRCCloud/' . $jsFile] ?? array();
        $missing = array_values(array_filter($texts, function ($t) use ($section) {
            return !isset($section[$t]) || $section[$t] === '';
        }));
        $withQuote = array_values(array_filter($texts, function ($t) use ($section) {
            return isset($section[$t]) && strpos($section[$t], '"') !== false;
        }));
        check($lang . ' ' . $jsFile . ' : toutes les chaînes traduites' . ($missing ? ' — manque : ' . implode(' | ', $missing) : ''), $missing === array());
        check($lang . ' ' . $jsFile . ' : aucune traduction avec "', $withQuote === array());
    }
}

done();
