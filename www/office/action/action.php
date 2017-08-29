<?

/**
 * 办公系统自身的各类操作
 * Author: Rex
 */

require_once ROOT_PATH . 'hacking.php';

if (file_exists(ROOT_PATH . "action/{$_GET['action']}/index.php")) {
	require_once "{$_GET['action']}/index.php";
	exit();
}

switch ($_GET['action']) {
case 'proxy_get_data':
	switch ($_GET['type']) {
	case 'access_token':
		echo _access_token();
		exit();
		break;
	case 'ticket':
		echo _jsapi_ticket();
		exit();
		break;
	case 'openid':
		echo _openid();
		exit();
		break;
	}
	break;
case 'show_list':
	set_setting('enable_show_list', $_POST['enable_show_list']);
	set_setting('show_list', $_POST['show_list']);
	set_setting('current_show', $_POST['current_show']);
	alertAndJump();
	break;
// 清空签到记录
case 'truncate':
	if (!Group::is(P_GW)) alertAndJump("没有权限！");
	DB::query("TRUNCATE `sign_data`");
	alertAndJump("签到记录已清空！");
	break;
case 'wechat_welcome_text':
	if (!Group::is(P_XX)) alertAndJump('没有权限！');
	set_setting('wechat_welcome_text', $_POST['text']);
	alertAndJump();
	break;
case 'wechat_help_text':
	if (!Group::is(P_XX)) alertAndJump('没有权限！');
	set_setting('wechat_help_text', $_POST['text']);
	alertAndJump();
	break;
// 退出
case 'logout':
	session_destroy();
	alertAndJump('', '.');
	break;
}
