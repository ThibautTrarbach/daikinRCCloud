<?php
require __DIR__ . '/bootstrap.php';

class IconEq extends daikinRCCloud
{
    public function icon($_type, $_value, $_axis = '') { return $this->iconForValue($_type, $_value, $_axis); }
}

$eq = new IconEq();
// Libellé (dans la bulle) seulement quand il n'y a pas d'icône dédiée
foreach (array(array('fdir', 'swing', 'h'), array('fdir', 'stop', 'v'), array('fdir', 'windNice', 'v'), array('frate', 'auto', ''), array('frate', 'quiet', ''), array('mode', 'heating', '')) as $c) {
    check("{$c[0]} {$c[1]} : icône dédiée, sans texte", strpos($eq->icon($c[0], $c[1], $c[2]), 'DRC_iconLbl') === false);
}
check('fdir inconnue : libellé dans la bulle', strpos($eq->icon('fdir', 'nouveauMode', 'h'), '<span class="DRC_iconLbl">nouveauMode</span>') !== false);
check('frate fixed : libellé dans la bulle', strpos($eq->icon('frate', 'fixed'), '>fixed<') !== false);
check('mode inconnu : libellé dans la bulle', strpos($eq->icon('mode', 'ventilation'), '>ventilation<') !== false);
check('libellé échappé', strpos($eq->icon('fdir', '<b>', 'h'), '&lt;b&gt;') !== false && strpos($eq->icon('fdir', '<b>', 'h'), '<b>') === false);
check('swing horizontal ≠ swing vertical', $eq->icon('fdir', 'swing', 'h') !== $eq->icon('fdir', 'swing', 'v'));
check('stop ≠ swing', $eq->icon('fdir', 'stop', 'h') !== $eq->icon('fdir', 'swing', 'h'));

done();
