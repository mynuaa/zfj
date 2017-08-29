<?

define('ZFJ', true);

if (isset($_GET["signature"]) && isset($_GET["timestamp"]) && isset($_GET["nonce"]) && isset($_GET["echostr"])) {
	// 验证消息的确来自微信服务器
	$token = "skiij57j23";
	$arr = array($token, $_GET["timestamp"], $_GET["nonce"]);
	sort($arr, SORT_STRING);
	if (sha1(implode($arr)) == $_GET["signature"]) {
		echo $_GET["echostr"];
	}
	exit();
}

require_once 'includes/init.inc.php';
require_once 'zfj_wx_tpl.php';

$postStr = file_get_contents('php://input');
if (!empty($postStr)){
	$GLOBALS['receive'] = simplexml_load_string($postStr, 'SimpleXMLElement', LIBXML_NOCDATA);
	$GLOBALS['fr'] = $GLOBALS['receive']->FromUserName->__toString();
	$GLOBALS['to'] = $GLOBALS['receive']->ToUserName->__toString();
	$from_MsgType = $GLOBALS['receive']->MsgType->__toString();
	switch ($from_MsgType) {
	case 'event':
		require_once 'zfj_wx_event.php';
		break;
	case 'text':
		require_once 'zfj_wx_text.php';
		break;
	case 'image':
		require_once 'zfj_wx_image.php';
		break;
	}
}
