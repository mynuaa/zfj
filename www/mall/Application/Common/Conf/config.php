<?php

$mynuaa_config_all = require $_ENV['MYNUAA_ROOT_PATH'] . '/config_all.php';

return [
	/* 数据库设置 */
    'DB_TYPE'   => 'mysqli',
    'DB_HOST'   => $mynuaa_config_all['db_host'],
    'DB_NAME'   => $mynuaa_config_all['mall']['db_name'],
    'DB_USER'   => $mynuaa_config_all['mall']['db_user'],
    'DB_PWD'    => $mynuaa_config_all['mall']['db_pass'],
    'DB_PORT'   => $mynuaa_config_all['db_port'],
    'DB_PREFIX' => 'think_',
];
