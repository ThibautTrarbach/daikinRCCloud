<?php
require __DIR__ . '/bootstrap.php';

class FakeCmd
{
    public array $conf = array();
    public $unite = '';
    public array $calls = array();

    public function __construct(public string $logicalId, array $conf = array(), $unite = '')
    {
        $this->conf = $conf;
        $this->unite = $unite;
    }
    public function getLogicalId() { return $this->logicalId; }
    public function getConfiguration($_key = '', $_default = '') { return $this->conf[$_key] ?? $_default; }
    public function getUnite() { return $this->unite; }
    public function setConfiguration($_key, $_value) { $this->calls[] = 'setConfiguration:' . $_key; $this->conf[$_key] = $_value; }
    public function setUnite($_unite) { $this->calls[] = 'setUnite'; $this->unite = $_unite; }
    public function setName($_name) { $this->calls[] = 'setName'; }
    public function setIsVisible($_v) {}
    public function setValue($_v) {}
    public function save() {}
}

class FakeEq
{
    public function __construct(public array $cmds) {}
    public function getCmd($_type = null, $_logicalId = null)
    {
        return ($_logicalId === null) ? array() : ($this->cmds[$_logicalId] ?? null);
    }
    public function getId() { return 1; }
}

function selectCmd()
{
    return new FakeCmd('_operationMode_Select', array('listValue' => 'cooling|Froid', 'minValue' => 18, 'maxValue' => 30), '°F');
}

$cmd = selectCmd();
daikinRCCloud::generateCMD(new FakeEq(array('_operationMode_Select' => $cmd)), array(array(
    'logicalID' => '_operationMode_Select', 'type' => 'action', 'subType' => 'select', 'name' => 'Mode',
    'listValue' => 'cooling|Froid;heating|Chaud', 'minValue' => 16, 'maxValue' => 32, 'unite' => '°C',
)));
check('listValue mise à jour', $cmd->conf['listValue'] === 'cooling|Froid;heating|Chaud');
check('minValue mise à jour', $cmd->conf['minValue'] === 16);
check('maxValue mise à jour', $cmd->conf['maxValue'] === 32);
check('unité mise à jour', $cmd->unite === '°C');
check('nom choisi par l\'utilisateur conservé', !in_array('setName', $cmd->calls, true));
check('valeur daemon mémorisée (daemon_maxValue)', ($cmd->conf['daemon_maxValue'] ?? null) === 32);

function sendMax($cmd, $max, $unite = '°C')
{
    daikinRCCloud::generateCMD(new FakeEq(array('_operationMode_Select' => $cmd)), array(array(
        'logicalID' => '_operationMode_Select', 'type' => 'action', 'subType' => 'select', 'name' => 'Mode',
        'maxValue' => $max, 'unite' => $unite,
    )));
}

// L'utilisateur a limité le max à 26 et changé l'unité après le dernier envoi du daemon (30, °C)
$cmd = new FakeCmd('_operationMode_Select', array('maxValue' => 26, 'daemon_maxValue' => 30, 'daemon_unite' => '°C'), '°F');
sendMax($cmd, 32);
check('max modifié par l\'utilisateur conservé', $cmd->conf['maxValue'] === 26);
check('unité modifiée par l\'utilisateur conservée', $cmd->unite === '°F');
check('nouvelle valeur daemon tout de même mémorisée', $cmd->conf['daemon_maxValue'] === 32);

// Valeur jamais touchée par l'utilisateur : suit le daemon
$cmd = new FakeCmd('_operationMode_Select', array('maxValue' => 30, 'daemon_maxValue' => 30, 'daemon_unite' => '°C'), '°C');
sendMax($cmd, 32);
check('max non modifié : suit le daemon', $cmd->conf['maxValue'] === 32);

$cmd = selectCmd();
daikinRCCloud::generateCMD(new FakeEq(array('_operationMode_Select' => $cmd)), array(array(
    'logicalID' => '_operationMode_Select', 'type' => 'action', 'subType' => 'select', 'name' => 'Mode',
    'listValue' => null, 'minValue' => null, 'maxValue' => null, 'unite' => null,
)));
check('valeurs null du daemon : rien n\'est effacé', $cmd->calls === array()
    && $cmd->conf === array('listValue' => 'cooling|Froid', 'minValue' => 18, 'maxValue' => 30) && $cmd->unite === '°F');

done();
