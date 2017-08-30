<?php

$mynuaa_config_all = require $_ENV['MYNUAA_ROOT_PATH'] . '/config_all.php';

define('MYSQL_HOST', $mynuaa_config_all['db_host']);
define('MYSQL_PORT', $mynuaa_config_all['db_port']);

define('MYSQL_USER', $mynuaa_config_all['bottle']['db_user']);
define('MYSQL_PASS', $mynuaa_config_all['bottle']['db_pass']);
define('MYSQL_DB', $mynuaa_config_all['bottle']['db_name']);
