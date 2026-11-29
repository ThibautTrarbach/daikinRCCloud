<?php
require __DIR__ . '/bootstrap.php';

check('chaîne avec séparateurs mixtes → 4 IP dans l\'ordre',
    daikinRCCloud::parseLocalDeviceIps("192.168.1.50, 192.168.1.51;192.168.1.52\n192.168.1.53") === array('192.168.1.50', '192.168.1.51', '192.168.1.52', '192.168.1.53'));
check('tableau avec valeur vide → IP seule',
    daikinRCCloud::parseLocalDeviceIps(array('192.168.1.50', '')) === array('192.168.1.50'));
check('tableau avec doublon → une seule IP',
    daikinRCCloud::parseLocalDeviceIps(array('192.168.1.50', '192.168.1.50')) === array('192.168.1.50'));
check('valeurs invalides et IPv6 ignorées',
    daikinRCCloud::parseLocalDeviceIps('300.1.1.1 abc ::1') === array());
check('null → liste vide', daikinRCCloud::parseLocalDeviceIps(null) === array());
check('chaîne vide → liste vide', daikinRCCloud::parseLocalDeviceIps('') === array());

config::$values['daikin_local_devices'] = array('192.168.1.50', '192.168.1.50', '');
config::$saved = array();
daikinRCCloud::migrateLocalDevicesConfig();
check('migration : tableau hérité réenregistré en chaîne',
    isset(config::$saved['daikin_local_devices']) && config::$saved['daikin_local_devices'] === '192.168.1.50');

// Deux anciens champs différents : on garde celui qui était visible
config::$values['daikin_local_devices'] = array('192.168.1.50', '192.168.1.60');
config::$saved = array();
daikinRCCloud::migrateLocalDevicesConfig();
check('migration hors mode local : champ de la section LAN gardé', (config::$saved['daikin_local_devices'] ?? null) === '192.168.1.60');

config::$values['daikin_authMode'] = 'local';
config::$values['daikin_local_devices'] = array('192.168.1.50', '192.168.1.60');
config::$saved = array();
daikinRCCloud::migrateLocalDevicesConfig();
check('migration en mode local : champ du bloc local gardé', (config::$saved['daikin_local_devices'] ?? null) === '192.168.1.50');

config::$values['daikin_local_devices'] = array('', '192.168.1.60');
config::$saved = array();
daikinRCCloud::migrateLocalDevicesConfig();
check('migration : champ visible vide → l\'autre est repris', (config::$saved['daikin_local_devices'] ?? null) === '192.168.1.60');
unset(config::$values['daikin_authMode']);

config::$values['daikin_local_devices'] = '192.168.1.50';
config::$saved = array();
daikinRCCloud::migrateLocalDevicesConfig();
check('migration : chaîne laissée telle quelle', config::$saved === array());

done();
