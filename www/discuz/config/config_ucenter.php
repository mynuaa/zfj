<?php

$mynuaa_config_all = require '/www/config_all.php';

define('UC_CONNECT', 'mysql');

define('UC_DBHOST', $mynuaa_config_all['db_host']);
define('UC_DBUSER', $mynuaa_config_all['db_user']);
define('UC_DBPW', $mynuaa_config_all['db_pass']);
define('UC_DBNAME', 'discuz');
define('UC_DBCHARSET', 'utf8');
define('UC_DBTABLEPRE', '`discuz`.ucenter_');
define('UC_DBCONNECT', 0);

define('UC_CHARSET', 'utf-8');
define('UC_KEY', 'IeQfCdifscIaH4d9r6x8e9afGe16P6L5c3J9A9r1c2l3JcB9Z2F6mcy125a5R9V2');
define('UC_API', "${mynuaa_config_all['site_host']}/uc_server");
define('UC_APPID', '1');
define('UC_IP', '');
define('UC_PPP', 20);
?>
