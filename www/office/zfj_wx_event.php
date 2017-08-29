<?

require_once ROOT_PATH . 'hacking.php';

$by = "event";
switch ($GLOBALS['receive']->Event) {
case 'subscribe':
	sendText(get_setting('wechat_welcome_text'));
	break;
case 'CLICK':
	switch ($GLOBALS['receive']->EventKey) {
	case 'help':
		require_once "wechatfunc/help.php";
		break;
	case 's2_1':
		require_once "wechatfunc/order_new.php";
		break;
	case 's2_2':
		require_once "wechatfunc/order_show.php";
		break;
	}
	break;
// 万能扫码
case 'scancode_waitmsg':
	$content = $GLOBALS['receive']->ScanCodeInfo->ScanResult;
	if (preg_match('/^wechat:\/\//', $content))
		require_once 'wechatfunc/wechatLogin.php';
	else if (preg_match('/^wechatbind:\/\//', $content))
		require_once 'wechatfunc/wechatBind.php';
	else if (preg_match('/^\d{6}$/', $content))
		require_once "wechatfunc/officeSign.php";
	else sendText('二维码识别结果：' . $content);
	break;
}
