<?php

$docker_pre = 'mynuaa_';

return [
    // 是否为调试模式，线上请改为 0，否则有被攻击的风险
    'is_debug' => 1,

    // 用户浏览器中显示的域名
    'site_host' => 'http://test.my.nuaa.edu.cn:50080',

    // 用户浏览器中显示的 Ucenter 路径
    'uc_api' => 'http://test.my.nuaa.edu.cn:50080/uc_server',

    // PHP 中用来 CURL 的域名
    'curl_host' => "http://${docker_pre}nginx",

    // 数据库设置
    'db_host' => "${docker_pre}db",
    'db_port' => 3306,
    'db_charset' => 'utf8mb4',

    // 邮件设置
    'smtp_host' => 'smtp.nuaa.edu.cn',
    'smtp_user' => 'test',
    'smtp_pass' => 'test',

    // Memcached 设置
    'mc_host' => "${docker_pre}mc",
    'mc_port' => 11211,

    // 不同应用的配置
    'baike' => [
        'db_user' => 'root',
        'db_pass' => '2147483647',
        'db_name' => 'baike',
    ],
    'bottle' => [
        'db_user' => 'root',
        'db_pass' => '2147483647',
        'db_name' => 'bottle',
    ],
    'discuz' => [
        'db_user' => 'root',
        'db_pass' => '2147483647',
        'db_name' => 'discuz',
        'db_tablepre' => '`discuz`.ucenter_',
    ],
    'evaluation' => [
        'db_user' => 'root',
        'db_pass' => '2147483647',
        'db_name' => 'evaluation',
        'key' => 'YIPdO0SdvKByuCSG2IvtlNkQfM6NZJpb',
        'cipher' => 'AES-256-CBC',
        'cache_driver' => 'memcached'
    ],
    'mall' => [
        'db_user' => 'root',
        'db_pass' => '2147483647',
        'db_name' => 'mall',
    ],
    'office' => [
        'db_user' => 'root',
        'db_pass' => '2147483647',
        'db_name' => 'office',
        'tbot_appid' => '',
        'default_page' => 'data',
        // sso 权限
        'appid' => 'office',
        'appsecret' => '123456',
        // 微信权限
        'wechat_appid' => '',
        'wechat_appsecret' => '',
        // 个人 openid，为了在微信以外的环境测试微信功能
        'debug_openid' => '',
        'debug_uid' => 1,
        'debug_username' => 'Click_04',
        'debug_stu_num' => 'TEST',
        'debug_realname' => '测试姓名',
        'debug_mobile' => '15800000000',
        'debug_group' => 1,
    ],
    'sso' => [
        'db_user' => 'root',
        'db_pass' => '2147483647',
        'db_name' => 'myauth',
    ],
    'xiaohongmao' => [
        'db_user' => 'root',
        'db_pass' => '2147483647',
        'db_name' => 'volunteer',
    ],
];
