<?php
require __DIR__ . '/bootstrap.php';

config::$values['daikin_clientPort'] = 8765;

$cases = array(
    'https://idp.onecta.daikineurope.com/v1/oidc/authorize?x=1' => true,
    'https://daikin.eu/' => true,
    'https://evildaikin.eu/' => false,
    'https://daikin.eu.evil.com/' => false,
    'http://daikin.eu/' => false,
    'https://user@daikin.eu/' => false,
    'https://192.168.1.10:8765/' => true,
    'https://192.168.1.10:9999/' => false,
    'https://8.8.8.8:8765/' => false,
    'https://daikin.eu/ x' => false,
);
foreach ($cases as $url => $expected) {
    check('isTrustedAuthorizationUrl(' . $url . ') === ' . var_export($expected, true), daikinRCCloud::isTrustedAuthorizationUrl($url) === $expected);
}

done();
