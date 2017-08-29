<?

define('ZFJ', true);

require_once "includes/init.inc.php";

// 微信端的自动登录
if (empty($_POST) && preg_match('/micromessenger/i', $_SERVER['HTTP_USER_AGENT'])) {
	if (!User::isLogin()) {
		if (isset($_GET['code'])) {
			// 获取openid
			$result = file_get_contents("https://api.weixin.qq.com/sns/oauth2/access_token?appid=wxa04c7656484a07d2&secret=66fe85f09de7ce2fac6d11e075886686&code={$_GET['code']}&grant_type=authorization_code");
			$result = json_decode($result, true);
			if ($result['errcode'] == 40029) die('请点击微信号【南航纸飞机】的菜单进入本页面。');
			$openid = json_encode($result['openid']);
			$openid = preg_replace('/"/', '', $openid);
			// 处理绑定/登录
			$user = file_get_contents("http://my.nuaa.edu.cn/sso/?action=getuserbyopenid&openid=" . $openid);
			$user = json_decode($user, true);
			$result = DB::getOne("SELECT * FROM `user` WHERE `user_id` = " . intval($user['uid']));
			// 设置用户组
			// 判断是否有权限进入系统
			if ($result) {
				// 有权限
				Group::$gid = $result['group'];
				Group::$gname = Group::getName(Group::$gid);
				User::$uid = $_SESSION['user']['uid'] = $result['user_id'];
				User::$username = $_SESSION['user']['username'] = $result['username'];
				User::$realname = $_SESSION['user']['realname'] = $result['realname'];
				User::$mobile = $_SESSION['user']['mobile'] = $result['mobile'];
				User::$group = $_SESSION['user']['group'] = $result['group'];
			}
			else {
				// 无权限
				User::$uid = 0;
				User::$username = '';
				User::$realname = '';
				User::$mobile = '';
				User::$group = 0;
				alertAndDie('你没有权限进入办公系统:(');
			}
		}
		else {
			// 跳到授权页面
			header('Location: https://open.weixin.qq.com/connect/oauth2/authorize?appid=wxa04c7656484a07d2&redirect_uri=' . rawurlencode("http://my.nuaa.edu.cn{$_SERVER['REQUEST_URI']}") . '&response_type=code&scope=snsapi_base&state=mynuaa#wechat_redirect');
			exit();
		}
	}
}

if (isset($_GET['guestpage'])) {
	if (preg_match('/(\.\.|php)/', $_GET['guestpage'])) die();
	$file = 'guestpage/' . $_GET['guestpage'] . '.php';
	if (!file_exists($file)) die();
	require_once $file;
	exit();
} else if (isset($_GET['action_token']) && $_GET['action_token'] == 'iwanttofly') {
	// 临时加一个特例
	if (isset($_GET['action'])) {
		require_once 'action/action.php';
		exit();
	}
} else if (!User::isLogin()) {
	$arr = [
		'appid' => APPID,
		'appsecret' => rawurlencode(my_encrypt(APPSECRET, 'sso'))
	];
	$request = SITE_HOST . '/sso/?page=oauth';
	foreach ($arr as $key => $value)
		$request .= '&' . $key . '=' . $value;
	Template::assign([ 'request' => $request ]);
	Template::render('guest');
	exit();
} else {
	if (isset($_GET['action'])) {
		require_once 'action/action.php';
		exit();
	}
	$page = isset($_GET['page']) ? $_GET['page'] : DEFAULT_PAGE;
	if (preg_match('/(\.\.|php)/', $GLOBALS['page'])) die();
	$require = "page/{$GLOBALS['page']}.php";
	$path = dir('page/component');
}

?>
<!--
                    _ooOoo_
                   o8888888o
                   88" . "88
                   (| -_- |)
                   O\  =  /O
                ____/`---'\____
              .'  \\|     |//  `.
             /  \\|||  :  |||//  \
            /  _||||| -:- |||||-  \
            |   | \\\  -  /// |   |
            | \_|  ''\---/''  |   |
            \  .-\__  `-`  ___/-. /
          ___`. .'  /--.--\  `. . __
       ."" '<  `.___\_<|>_/___.'  >'"".
      | | :  `- \`.;`\ _ /`;.`/ - ` : | |
      \  \ `-.   \_ __\ /__ _/   .-` /  /
 ======`-.____`-.___\_____/___.-`____.-'======
                    `=---='
 ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
            佛祖保佑       永无BUG
-->
<!DOCTYPE html>
<html>
<head>
	<script>if(location.href.match(/office$/))location.href=location.href+"/";</script>
	<meta charset="utf-8">
	<meta name="viewport" content="initial-scale=1,maximum-scale=1,user-scalable=no,width=device-width">
	<title>纸飞机电子办公系统</title>
	<link rel="stylesheet" href="/lib/mui/css/mui.min.css">
	<link rel="stylesheet" href="/lib/fontawesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="resources/css/common.css">
</head>
<body>
	<div class="background"></div>
	<div id="header">
		<div class="navbar">
			<img src="<?=UC_API?>/avatar.php?uid=<?=User::$uid?>&size=middle">
			<ul class="nav" onclick="this.classList.toggle('expand')">
				<? generateNavbar(); ?>
				<a href="?action=logout"><li><i class="fa fa-sign-out">&nbsp;</i>注销</li></a>
			</ul>
		</div>
	</div>
	<script src="/lib/mui/js/mui.min.js"></script>
	<script src="/lib/vue/vue.js"></script>
	<? while ($file = $path->read()): ?>
	<? if (preg_match('/\.component\.html$/', $file)): ?>
	<?=file_get_contents('page/component/' . $file)?>
	<? endif; ?>
	<? endwhile; ?>
	<script src="resources/js/common.js"></script>
	<? if (file_exists($require)) require_once $require; ?>
</body>
</html>
