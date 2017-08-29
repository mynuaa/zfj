<?php

$docker_pre = 'mynuaa_';

return [
    // 用户浏览器中显示的域名
    'site_host' => 'http://test.my.nuaa.edu.cn:50080',

    // Ucenter 的路径
    'uc_api' => 'http://test.my.nuaa.edu.cn:50080/uc_server',

    // PHP 中用来 CURL 的域名
    'curl_host' => "http://${docker_pre}nginx",

    // 数据库设置
    'db_host' => "${docker_pre}db",
    'db_port' => 3306,
    'db_charset' => 'utf8mb4',

    // 不同应用的数据库账号
    'discuz' => [
        'db_user' => 'root',
        'db_pass' => '2147483647',
        'db_name' => 'discuz',
        'db_tablepre' => '`discuz`.ucenter_',
    ],
    'sso' => [
        'db_user' => 'root',
        'db_pass' => '2147483647',
        'db_name' => 'myauth',
        'db_tablepre' => '`discuz`.ucenter_',
    ],

    // Memcached 设置
    'mc_host' => "${docker_pre}mc",
    'mc_port' => 11211,
];
