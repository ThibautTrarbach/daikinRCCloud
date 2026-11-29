<?php
require __DIR__ . '/bootstrap.php';

class WidgetTestEq extends daikinRCCloud
{
    public array $conf = array();
    public int $refreshCount = 0;

    public function getName() { return 'Daikin - Salon'; }
    public function getCmd($_type = null, $_logicalId = null) { return array(); }
    public function getConfiguration($_key = '', $_default = '') { return $this->conf[$_key] ?? $_default; }
    public function refreshWidget() { $this->refreshCount++; }
}

function receive(WidgetTestEq $eq)
{
    eqLogic::$registry = array('uuid-1' => $eq);
    daikinRCCloud::handleMqttMessage(array('daikinToMQTT' => array('uuid-1' => array('_roomTemperature' => 21))));
}

$withWidget = new WidgetTestEq();
$withWidget->conf['usePluginWidget'] = '1';
receive($withWidget);
check('widget plugin actif : refreshWidget() appelé une fois par message', $withWidget->refreshCount === 1);

$withoutWidget = new WidgetTestEq();
receive($withoutWidget);
check('widget du core : refreshWidget() jamais appelé', $withoutWidget->refreshCount === 0);

done();
