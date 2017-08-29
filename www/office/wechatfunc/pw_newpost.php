<?

require_once ROOT_PATH . 'hacking.php';

// 截取字符串
$pattern = array("/\s(?=\s)/", "/[\n\r\t]/");
foreach ($pattern as $value)
	$content = preg_replace($value, "", $content);
//对图片消息进行特殊处理
if ($from_MsgType == 'image') {
	$filename = sha1($img_url . '.jpg');
	file_put_contents(ROOT_PATH . 'storage/planewall/' . $filename, file_get_contents($img_url));
	$img = get_shortlink('http://my.nuaa.edu.cn/office/storage/planewall/' . $filename, true);
	$content = '<img src="http://my.nuaa.edu.cn/office/link.php?'.$img.'" class="bigimg">';
}
$url = 'https://api.weixin.qq.com/cgi-bin/user/info?access_token=' . access_token() . '&openid=' . $GLOBALS['fr'] . '&lang=zh_CN';
$result = file_get_contents($url);
$result = json_decode($result, true);
$author = $result['nickname'];
$avatar = get_shortlink($result['headimgurl'], true);
DB::query("INSERT INTO `pw_post` (
	`pw_id`, `pw_unique_id`, `pw_content`, `pw_author`, `pw_avatar_url`, `pw_msgid`
) (
	SELECT {$pw_id}, MAX(`pw_unique_id`) + 1, '{$content}', '{$author}', '{$avatar}', '{$msgid}'
	FROM `pw_post`
	WHERE `pw_id` = {$pw_id}
)");
// 返回消息
$str = "【飞机墙】\n上墙成功！";
sendText($str);
