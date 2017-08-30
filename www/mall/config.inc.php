<?php

$mynuaa_config_all = require $_ENV['MYNUAA_ROOT_PATH'] . '/config_all.php';

define('UC_CONNECT', 'mysql');
define('UC_DBHOST', $mynuaa_config_all['db_host']);
define('UC_DBUSER', $mynuaa_config_all['discuz']['db_user']);
define('UC_DBPW', $mynuaa_config_all['discuz']['db_pass']);
define('UC_DBTABLEPRE', $mynuaa_config_all['discuz']['db_tablepre']);
define('UC_DBCHARSET', $mynuaa_config_all['db_charset']);
define('UC_DBCONNECT', '0');
define('UC_KEY', '123456');
define('UC_API', $mynuaa_config_all['uc_api']);
define('UC_CHARSET', 'utf-8');
define('UC_IP', '');
define('UC_APPID', '2');
define('UC_PPP', '20');
define('MYAUTH_CERT_PATH', __DIR__ . '/cert');

// cookie 作用域
$cookiedomain = '';
// cookie 作用路径
$cookiepath = '/';
