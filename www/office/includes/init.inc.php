<?

/**
 * 所有功能的主入口
 * Author: Rex
 */

// 获取根目录路径
define('ROOT_PATH', str_replace('includes/init.inc.php', '', str_replace('\\', '/', __FILE__)));
define('MYAUTH_CERT_PATH', ROOT_PATH . '/cert');

// 启动会话
session_start();

// 加载库文件
require_once ROOT_PATH . 'hacking.php';
require_once 'phpmailer/PHPMailerAutoload.php';
require_once ROOT_PATH . 'config.php';
require_once 'db.class.php';
require_once 'counter.class.php';
require_once 'defines.php';
require_once 'functions.class.php';
require_once 'group.class.php';
require_once 'request.class.php';
require_once 'result.class.php';
require_once 'user.class.php';
require_once 'template.class.php';

// 初始化 AJAX 的传入参数
Request::initialize();

// 对用户的请求进行过滤
$_GET = encode($_GET);
$_POST = encode($_POST);
$_COOKIE = encode($_COOKIE);
$_REQUEST = encode($_REQUEST);
$_GET = addslashes_deep($_GET);
$_POST = addslashes_deep($_POST);
$_COOKIE = addslashes_deep($_COOKIE);
$_REQUEST = addslashes_deep($_REQUEST);

DB::connect(MYSQL_HOST, MYSQL_USER, MYSQL_PASS, MYSQL_DB, MYSQL_PORT);

// 获取用户登录信息
User::login();

// 初始化计数器
$GLOBALS['cnt'] = new Counter();

// 微信自动登录用
if (!isset($_SESSION['openid'])) {
	$_SESSION['openid'] = '';
} else {
	$_SESSION['openid'] .= '';
}
if (!defined('WECHATLOGIN')) {
	$_SESSION['openid'] = '';
} else if (DEBUG) {
	$_SESSION['openid'] = DEBUG_OPENID;
	$_SESSION['user'] = [
		'uid' => DEBUG_UID,
		'stu_num' => DEBUG_STU_NUM,
		'username' => DEBUG_USERNAME,
		'realname' => DEBUG_REALNAME,
		'mobile' => DEBUG_MOBILE,
		'group' => DEBUG_GROUP
	];
} else if (!isset($_SESSION['openid']) || strlen($_SESSION['openid'] . '') < 2) {
	$openid = openid();
	if (!$openid || $openid == '') die('请点击微信号【南航纸飞机】的菜单进入本页面。');
	// 处理绑定/登录
	$user = file_get_contents("http://my.nuaa.edu.cn/sso/?action=getuserbyopenid&openid=" . $openid);
	$user = json_decode($user, true);
	// 将凭据存入 session
	$_SESSION['openid'] = $openid;
	$_SESSION['user'] = $user;
}

?>
