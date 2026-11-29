<?php
require __DIR__ . '/bootstrap.php';

class CreateTestEq extends daikinRCCloud
{
    public string $name = 'uuid-2';
    public array $conf = array();
    public array $setCalls = array();
    public int $saves = 0;
    public $enabled = 0;

    public function getName() { return $this->name; }
    public function setName($_name) { $this->name = $_name; }
    public function setIsEnable($_enable) { $this->enabled = $_enable; }
    public function getConfiguration($_key = '', $_default = '') { return $this->conf[$_key] ?? $_default; }
    public function setConfiguration($_key, $_value) { $this->setCalls[] = $_key; $this->conf[$_key] = $_value; }
    public function save($_direct = false) { $this->saves++; }
    public function getCmd($_type = null, $_logicalId = null) { return array(); }
    public function refreshWidget() {}
}

// Équipement créé par les définitions « jeedom » (nom = UUID), premier message de valeurs avec _device
$eq = new CreateTestEq();
eqLogic::$registry = array('uuid-2' => $eq);
daikinRCCloud::handleMqttMessage(array('daikinToMQTT' => array('uuid-2' => array(
    '_device' => array('name' => 'Salon', 'modelInfo' => 'BRP069A42', 'supportStatus' => 'full'),
))));

$modelInfoWrites = count(array_keys($eq->setCalls, 'modelInfo', true));
check('renommé « Daikin - Salon »', $eq->name === 'Daikin - Salon');
check('activé', $eq->enabled === 1);
check('modelInfo enregistré', $eq->conf['modelInfo'] === 'BRP069A42');
check('modelInfo recopié une seule fois (était 3)', $modelInfoWrites === 1);

done();
