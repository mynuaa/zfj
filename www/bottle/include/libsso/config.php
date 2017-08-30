<?php

$mynuaa_config_all = require $_ENV['MYNUAA_ROOT_PATH'] . '/config_all.php';

$GLOBALS['__CONFIG'] = [
    'debug' => $mynuaa_config_all['is_debug'],
    'sso' => [
        'host' => $mynuaa_config_all['db_host'],
        'user' => $mynuaa_config_all['sso']['db_user'],
        'pass' => $mynuaa_config_all['sso']['db_pass'],
        'dbnm' => $mynuaa_config_all['sso']['db_name'],
        'port' => $mynuaa_config_all['db_port'],
        'cert' => __DIR__ . '/cert',
    ],
    'uc' => [
        'host' => $mynuaa_config_all['db_host'],
        'user' => $mynuaa_config_all['discuz']['db_user'],
        'pass' => $mynuaa_config_all['discuz']['db_pass'],
        'dbnm' => $mynuaa_config_all['discuz']['db_name'],
        'port' => $mynuaa_config_all['db_port'],
        'tablepre' => $mynuaa_config_all['discuz']['db_tablepre'],
    ],
];

if ($__CONFIG['debug']) {
    ini_set('display_errors', 'On');
    error_reporting(E_ALL);
}
