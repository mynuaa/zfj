<?php

require_once ROOT_PATH . 'hacking.php';

$time = time();
$arr = explode(' ', $content);
$leagle = true;
if (sizeof($arr) < 3) {
	$leagle = false;
}
else {
	$musicname = $arr[1];
	$singer =  $arr[2];
	$description = '';
	if (isset($arr[3])) {
		$description = $arr[3];
	}
	$expire = $time+180;
}

if ($leagle) {
	$result = DB::query("INSERT INTO `act_form_ktv`(`musicname`, `singer`, `description`, `openid`, `expiretime`, `posttime`) VALUES ('{$musicname}', '{$singer}','{$description}', '{$GLOBALS['fr']}', 0, {$time})");
	sendText("你点的".$singer."的《".$musicname."》我们已经收到啦，期待你的声音！");
}
else {
	sendText(
		"发送\"点歌 歌名 歌手 描述\"告诉我们你想要在露天KTV上唱的歌".
		"注意各项之间一定要用空格隔开，歌曲名不要加空格。"
	);
}

// 分离参数
// 学号/姓名/联系方式/歌曲名称/意向时间段
// $arr = explode(' ', $content);
// $leagle = true;
// if (sizeof($arr) != 6) {
// 	$leagle = false;
// }
// else {
// 	$stu_num = $arr[1];
// 	$stuname = $arr[2];
// 	$contact = $arr[3];
// 	$musicname = $arr[4];
// 	$time = intval($arr[5]);
// 	if ($time < 1 || $time > 3) {
// 		$leagle = false;
// 	}
// }
// if ($leagle) {
// 	$result = DB::query("INSERT INTO
// 		`form_ktv` (`ktv_stuid`, `ktv_stuname`, `ktv_contact`, `ktv_musicname`, `ktv_time`, `ktv_addtime`, `ktv_openid`)
// 		VALUES ('$stu_num', '$stuname', '$contact', '$musicname', '$time', NOW(), '{$GLOBALS['fr']}')");
// 	sendText("【KTV预约】\n预约成功！");
// }
// else {
// 	sendText(
// 		"【KTV预约】\n" .
// 		"让你喜欢的歌回荡在校园里吧！\n" .
// 		"输入【KTV预约 学号 姓名 联系方式 歌曲名称 意向时间段】即可预约。\n" .
// 		"意向时间段可以选择：\n" .
// 		"1、20日18：00-19：00\n" .
// 		"2、20日19：00-20：00\n" .
// 		"3、20日20：00-21：00\n" .
// 		"4、27日18：00-19：00\n" .
// 		"5、27日19：00-20：00\n" .
// 		"6、27日20：00-21：00\n" .
// 		"例如输入\nKTV预约 161320213 张三 15812345678 威风堂堂 2\n就预约成功啦！\n" .
// 		"注意各项之间一定要用空格隔开，歌曲名不要加空格。"
// 	);
// }

?>