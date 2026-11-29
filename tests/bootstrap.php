<?php
/*
 * Harnais de test sans Jeedom : stubs minimaux du core, puis chargement de la classe du plugin.
 * Lancer depuis la racine du dépôt : php tests/<fichier>_test.php
 */

class eqLogic
{
    /** Équipements renvoyés par byLogicalId(), indexés par logicalId */
    public static array $registry = array();

    public static function byLogicalId($_logicalId, $_eqType_name)
    {
        return self::$registry[$_logicalId] ?? false;
    }
}
class cmd {}

class log
{
    /** Appels reçus : array(canal, niveau, message) */
    public static array $entries = array();

    public static function add($_log, $_type, $_message, $_logicalId = '')
    {
        self::$entries[] = array($_log, $_type, $_message);
    }
}

class message
{
    public static array $added = array();

    public static function add(...$args)
    {
        self::$added[] = $args;
    }
}

class network
{
    public static function getNetworkAccess($_mode = '', $_protocol = '')
    {
        return '192.168.1.2';
    }
}

class config
{
    public static array $values = array();
    public static array $saved = array();

    public static function byKey($_key, $_plugin = 'core', $_default = '')
    {
        return array_key_exists($_key, self::$values) ? self::$values[$_key] : $_default;
    }

    public static function save($_key, $_value, $_plugin = 'core')
    {
        self::$saved[$_key] = $_value;
        self::$values[$_key] = $_value;
    }

    public static function remove($_key, $_plugin = 'core')
    {
        unset(self::$values[$_key]);
    }
}

function __($_content, $_name = '')
{
    return $_content;
}

$GLOBALS['daikinTestFailures'] = 0;

function check(string $label, bool $ok): void
{
    echo ($ok ? 'OK   ' : 'FAIL ') . $label . PHP_EOL;
    if (!$ok) {
        $GLOBALS['daikinTestFailures']++;
    }
}

function done(): void
{
    $failures = $GLOBALS['daikinTestFailures'];
    echo ($failures === 0 ? 'Tous les tests passent' : $failures . ' échec(s)') . PHP_EOL;
    exit($failures === 0 ? 0 : 1);
}

// La classe inclut le core Jeedom (absent ici) : on retire les require_once et on fige
// __DIR__/__FILE__ sur le vrai fichier, pour que les chemins relatifs du plugin restent justes.
require __DIR__ . '/../core/class/daikinRCCloud.widget.php';
$classFile = realpath(__DIR__ . '/../core/class/daikinRCCloud.class.php');
$source = preg_replace('/^require_once .*;\s*$/m', '', file_get_contents($classFile));
$source = str_replace(array('__DIR__', '__FILE__'), array(var_export(dirname($classFile), true), var_export($classFile, true)), $source);
eval('?>' . $source);
