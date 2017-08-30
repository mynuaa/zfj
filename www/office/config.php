<?

require_once ROOT_PATH . 'hacking.php';

$mynuaa_config_all = require $_ENV['MYNUAA_ROOT_PATH'] . '/config_all.php';

// 是否为调试，线上请改为 0
define('DEBUG', $mynuaa_config_all['is_debug']);

define('SITE_HOST', $mynuaa_config_all['site_host']);
define('CURL_HOST', $mynuaa_config_all['curl_host']);
define('UC_API', $mynuaa_config_all['uc_api']);

// 数据库设置
define('MYSQL_HOST', $mynuaa_config_all['db_host']);
define('MYSQL_USER', $mynuaa_config_all['office']['db_user']);
define('MYSQL_PASS', $mynuaa_config_all['office']['db_pass']);
define('MYSQL_DB', $mynuaa_config_all['office']['db_name']);
define('MYSQL_PORT', $mynuaa_config_all['db_port']);

// 微信设置
define('WECHAT_APPID', $mynuaa_config_all['office']['wechat_appid']);
define('WECHAT_APPSECRET', $mynuaa_config_all['office']['wechat_appsecret']);

// 应用相关
define('APPID', $mynuaa_config_all['office']['appid']);
define('APPSECRET', $mynuaa_config_all['office']['appsecret']);

// 图灵机器人appid
define('TBOT_APPID', $mynuaa_config_all['office']['tbot_appid']);
define('TBOT_URL', 'http://www.tuling123.com/openapi/api');

// 默认页面
define('DEFAULT_PAGE', $mynuaa_config_all['office']['default_page']);

// 微信调试用的信息
define('DEBUG_OPENID', $mynuaa_config_all['office']['debug_openid']);
define('DEBUG_UID', $mynuaa_config_all['office']['debug_uid']);
define('DEBUG_USERNAME', $mynuaa_config_all['office']['debug_username']);
define('DEBUG_STU_NUM', $mynuaa_config_all['office']['debug_stu_num']);
define('DEBUG_REALNAME', $mynuaa_config_all['office']['debug_realname']);
define('DEBUG_MOBILE', $mynuaa_config_all['office']['debug_mobile']);
define('DEBUG_GROUP', $mynuaa_config_all['office']['debug_group']);

// 邮件设置
define('SMTP_HOST', $mynuaa_config_all['smtp_host']);
define('SMTP_USER', $mynuaa_config_all['smtp_user']);
define('SMTP_PASS', $mynuaa_config_all['smtp_pass']);

// AJAX 相关
define('AJAX_METHOD_FIELD', '_method');
define('DEFAULT_PAGE_SIZE', 20);
