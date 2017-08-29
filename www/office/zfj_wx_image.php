<?

require_once ROOT_PATH . 'hacking.php';

$img_url = $GLOBALS['receive']->PicUrl->__toString();

$pw_id = get_setting('current_pw_id');
if ($pw_id > 1 || userCanDebugImg($GLOBALS['fr'])) {
	$msgid = $GLOBALS['receive']->MsgId;
	require_once 'wechatfunc/pw_newpost.php';
	exit();
}

sendText('军训摄影大赛已经截止了哦，请等待投票结果吧！');


$info = file_get_contents('https://api.weixin.qq.com/cgi-bin/user/info?access_token=' . access_token() . '&openid=' . $GLOBALS['fr'] . '&lang=zh_CN');
$info = json_decode($info, true);

$nickname = addslashes($info['nickname']);

$sql = "INSERT INTO `wechat_pic_url` (`pic_author_openid`, `pic_url`, `pic_author`) VALUES ('{$GLOBALS['fr']}', '{$img_url}', '{$nickname}')
		ON DUPLICATE KEY UPDATE `pic_url` = '{$img_url}', `pic_author` = '{$nickname}'";
DB::query($sql);

sendNews(
	'上传成功！',
	'你的照片上传成功啦，快来添加一下描述吧！',
	$img_url,
	'http://my.nuaa.edu.cn/office/web/pic_upload.php'
);
