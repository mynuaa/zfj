<?

require_once ROOT_PATH . 'hacking.php';

// 获取内容并将空白字符替换为空格
$content = trim($GLOBALS['receive']->Content->__toString());
$content = preg_replace('/[\n\r\t]/', ' ', $content);
$content = addslashes($content);
$msgid = $GLOBALS['receive']->MsgId;

// 在这个文件中写入测试账号的内容
require_once 'wechatfunc/testaccount.php';
// require_once 'wechatfunc/act_form_ktv.php';

// 若飞机墙已开启则所有消息无条件转发到飞机墙
$pw_id = get_setting('current_pw_id');
if ($pw_id > 1) {
	require_once 'wechatfunc/pw_newpost.php';
}
else if (preg_match('/^@Rex!/i', $content)) {
	$content = preg_replace('/^@Rex!\s*/i', '', $content);
	$pw_id = 1;
	require_once 'wechatfunc/pw_newpost.php';
}

// 若以“提问”开头则转发到客服
// TODO: 研究一下微信的客服系统
// if (preg_match('/^提问/', $content))
	// require_once 'wechatfunc/messageBoard.php';

// 尝试匹配知识库
// TODO: 百度的分词引擎
// require_once 'wechatfunc/knowledge.php';

// 调用现有功能
// 关键字解析的先后顺序
// 数组内为||关系，数组间为&&关系
$keyWords = [
	'ktv' => [['点歌']],
	'freshman' => [['新人', '新生'], ['手册']],
	'welcome' => [['新人', '新生']],
	'wifipass' => [['wifi', '无线']],
	'help' => [['帮助', '说明']],
	'order_show' => [['修'], ['我的', '历史', '记录']],
	'order_del' => [['修'], ['取消'], ['不']],
	'order_new' => [['修']],
	'evaluation' => [['五四'], ['评优']],
    'minecraf' => [['我的世界', '建筑师', 'mc']],
];
// 对规则逐一进行匹配
foreach ($keyWords as $key => $value) {
	$matchAll = true;
	foreach ($value as $all) {
		$matchLocal = false;
		foreach ($all as $local) {
			$a = preg_match("/$local/i", $content);
			if ($a === 1) {
				$matchLocal = true;
				break;
			}
		}
		if ($matchLocal === false) {
			$matchAll = false;
			break;
		}
	}
	if ($matchAll === true) {
		require_once 'wechatfunc/' . $key . '.php';
		exit();
	}
}

// 若均未匹配，则引入聊天机器人
if (get_setting('auto_reply') == 1) {
	require_once 'wechatfunc/tbot.php';
}
