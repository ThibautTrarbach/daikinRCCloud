<?php
require __DIR__ . '/bootstrap.php';

class StepCmd
{
    public function __construct(public string $logicalId, public $value = '', public array $conf = array()) {}
    public function getLogicalId() { return $this->logicalId; }
    public function getId() { return crc32($this->logicalId); }
    public function getName() { return $this->logicalId; }
    public function getUnite() { return ''; }
    public function getIsHistorized() { return 0; }
    public function execCmd() { return $this->value; }
    public function getConfiguration($_key = '', $_default = '') { return $this->conf[$_key] ?? $_default; }
}

class StepEq extends daikinRCCloud
{
    public array $info = array();
    public array $action = array();

    public function getConfiguration($_key = '', $_default = '') { return $_default; }

    public function getCmd($_type = null, $_logicalId = null)
    {
        $list = ($_type === 'action') ? $this->action : $this->info;
        return ($_logicalId === null) ? array_values($list) : ($list[$_logicalId] ?? null);
    }
}

$eq = new StepEq();
$eq->info['_onOffMode'] = new StepCmd('_onOffMode', 1);
// Plage froid classique 18–32 : Daikin accepte le demi-degré
$eq->info['_temperatureControl'] = new StepCmd('_temperatureControl', 22, array('minValue' => 18, 'maxValue' => 32));
$eq->action['_temperatureControl_Slider'] = new StepCmd('_temperatureControl_Slider');

$data = $eq->generateWidgetData();
$zones = json_decode($data['#zones-data-json#'], true);
check('#temp-step# (mobile, panel) = 0.5', $data['#temp-step#'] === '0.5');
check('stempStep de la zone (dashboard) = 0.5', $zones['default']['stempStep'] === '0.5');

done();
