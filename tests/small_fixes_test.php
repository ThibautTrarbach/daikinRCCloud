<?php
require __DIR__ . '/bootstrap.php';

// Versions : bonne valeur, et rien au niveau info (appelées à chaque vérification des dépendances)
log::$entries = array();
$expected = json_decode(file_get_contents(__DIR__ . '/../plugin_info/info.json'), true)['pluginVersion'];
check('getPluginVersion() lit info.json', daikinRCCloud::getPluginVersion() === $expected);
daikinRCCloud::getDeamonVersion();
$infoLogs = array_filter(log::$entries, function ($e) { return $e[1] === 'info'; });
check('versions : aucun log au niveau info', count($infoLogs) === 0);

// Couverture incomplète sans supportStatus : pas d'avertissement PHP, notification « Configuration incomplète »
class SupportTestEq extends daikinRCCloud
{
    public array $conf = array();
    public function getName() { return 'Daikin - Salon'; }
    public function getConfiguration($_key = '', $_default = '') { return $this->conf[$_key] ?? $_default; }
    public function setConfiguration($_key, $_value) { $this->conf[$_key] = $_value; }
    public function save($_direct = false) {}
    public function getCmd($_type = null, $_logicalId = null) { return array(); }
}
$warnings = array();
set_error_handler(function ($no, $str) use (&$warnings) { $warnings[] = $str; return true; });
eqLogic::$registry = array('uuid-3' => new SupportTestEq());
message::$added = array();
daikinRCCloud::handleMqttMessage(array('daikinToMQTT' => array('uuid-3' => array(
    '_device' => array('configCoverage' => 'incomplete'),
))));
restore_error_handler();
check('supportStatus absent : aucun avertissement PHP' . ($warnings ? ' — ' . implode(' | ', $warnings) : ''), $warnings === array());
check('notification « Configuration incomplète » envoyée', count(message::$added) === 1 && strpos(message::$added[0][1], 'Configuration incomplète') !== false);

done();
