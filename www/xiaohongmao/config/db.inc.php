<?php

$mynuaa_config_all = require $_ENV['MYNUAA_ROOT_PATH'] . '/config_all.php';

$dbset['host'] = $mynuaa_config_all['db_host'];
$dbset['user'] = $mynuaa_config_all['xiaohongmao']['db_user'];
$dbset['password'] = $mynuaa_config_all['xiaohongmao']['db_pass'];
$dbset['database'] = $mynuaa_config_all['xiaohongmao']['db_name'];
