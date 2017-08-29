<?php

$pre = 'mynuaa_';

return [
    // 用户浏览器中显示的域名
    'site_host' => 'http://test.my.nuaa.edu.cn:50080',
    // PHP 中用来 CURL 的域名
    'curl_host' => "http://${pre}nginx",
    // 数据库设置
    'db_host' => "${pre}db",
    'db_port' => 3306,
    'db_user' => 'root',
    'db_pass' => '2147483647',
    'db_charset' => 'utf8mb4',
    // Memcached 设置
    'mc_host' => "${pre}mc",
    'mc_port' => 11211,
];
