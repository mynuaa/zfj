<?

$mynuaa_config_all = require $_ENV['MYNUAA_ROOT_PATH'] . '/config_all.php';

// ucenter 数据库相关
define('UC_CONNECT', 'mysql');
define('UC_DBCONNECT', 0);
define('UC_DBHOST', $mynuaa_config_all['db_host']);
define('UC_DBUSER', $mynuaa_config_all['discuz']['db_user']);
define('UC_DBPW', $mynuaa_config_all['discuz']['db_pass']);
define('UC_DBNAME', $mynuaa_config_all['discuz']['db_name']);
define('UC_DBTABLEPRE', $mynuaa_config_all['discuz']['db_tablepre']);
define('UC_DBCHARSET', $mynuaa_config_all['db_charset']);
define('UC_KEY', '123456789');
define('UC_API', $mynuaa_config_all['uc_api']);
define('UC_CHARSET', $mynuaa_config_all['db_charset']);
define('UC_IP', '');
define('UC_APPID', 1);

// 证书路径
define('MYAUTH_CERT_PATH', __DIR__ . '/cert');

// CURL 相关
define('CURL_HOST', $mynuaa_config_all['curl_host']);

// 验证域名
define('DED_HOST', 'ded.nuaa.edu.cn');
define('GSM_HOST', 'gsmis.nuaa.edu.cn');

// sso 数据库相关
$dbhost = $mynuaa_config_all['db_host'];
$dbuser = $mynuaa_config_all['sso']['db_user'];
$dbpw = $mynuaa_config_all['sso']['db_pass'];
$dbname = $mynuaa_config_all['sso']['db_name'];
$pconnect = 0;
$tablepre = '';
$dbcharset = $mynuaa_config_all['db_charset'];

// 其它
$cookiedomain = '';
$cookiepath = '/';
