<?php
require __DIR__ . '/bootstrap.php';

// Textes de la page équipement : traduisibles, entre guillemets doubles (clé i18n sans antislash).
$js = file_get_contents(__DIR__ . '/../desktop/js/daikinRCCloud.js');
foreach (array(
    'L\'URL du post Community est très longue ; l\'ouverture peut échouer selon le navigateur.',
    'Appareil non supporté',
    'Cet appareil n\'est pas pilotable. Créez un post sur la communauté Jeedom avec le rapport de debug ci-dessous.',
    'Support partiel',
    'Cet appareil utilise un mapping automatique. Créez un post sur la communauté Jeedom pour améliorer la prise en charge.',
    'Écarts settable détectés',
    'Certains datapoints sont settable côté API mais mappés en lecture seule. Consultez le détail ci-dessous.',
    'Configuration incomplète',
    'La configuration statique ne couvre pas tous les datapoints API. Signalez-le sur la communauté Jeedom avec le rapport de debug.',
    'Aucun rapport de debug disponible.',
    'Rapport de debug copié dans le presse-papiers.',
    'Impossible de copier le rapport de debug.',
) as $text) {
    check('"{{' . $text . '}}" présent', strpos($js, '"{{' . $text . '}}"') !== false);
}
check('plus de {{...}} contenant \\\' (clé jamais trouvée par translate::exec)', !preg_match("/{{[^}]*\\\\'[^}]*}}/", $js));

done();
