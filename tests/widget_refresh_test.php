<?php
require __DIR__ . '/bootstrap.php';

class WidgetTestCmd
{
    public function __construct(public string $logicalId, public $value = '') {}
    public function getLogicalId() { return $this->logicalId; }
    public function execCmd() { return $this->value; }
    public function event($_value) { $this->value = $_value; }
}

class WidgetTestEq extends daikinRCCloud
{
    public array $conf = array();
    public int $refreshCount = 0;
    public array $infos;

    public function __construct() { $this->infos = array(new WidgetTestCmd('_roomTemperature', 20)); }
    public function getName() { return 'Daikin - Salon'; }
    public function getCmd($_type = null, $_logicalId = null) { return ($_type === 'info') ? $this->infos : array(); }
    public function getConfiguration($_key = '', $_default = '') { return $this->conf[$_key] ?? $_default; }
    public function refreshWidget() { $this->refreshCount++; }
}

function receive(WidgetTestEq $eq, $value)
{
    eqLogic::$registry = array('uuid-1' => $eq);
    daikinRCCloud::handleMqttMessage(array('daikinToMQTT' => array('uuid-1' => array('_roomTemperature' => $value))));
}

$withWidget = new WidgetTestEq();
$withWidget->conf['usePluginWidget'] = '1';
receive($withWidget, 21);
check('widget plugin actif : refreshWidget() appelé quand une valeur change', $withWidget->refreshCount === 1);
receive($withWidget, 21);
check('widget plugin actif : pas de refreshWidget() si rien ne change', $withWidget->refreshCount === 1);

$withoutWidget = new WidgetTestEq();
receive($withoutWidget, 21);
check('widget du core : refreshWidget() jamais appelé', $withoutWidget->refreshCount === 0);

// jeedom.eqLogic.refreshValue() (core) lit tile.childNodes[0].getAttribute() : un commentaire ou un blanc en tête casse le redessin
foreach (array('dashboard', 'mobile', 'panelM') as $version) {
    $tpl = file_get_contents(__DIR__ . '/../core/template/' . $version . '/daikinRCCloud.html');
    check("template $version : la div racine est le premier nœud", strncmp($tpl, '<div', 4) === 0);
}

done();
