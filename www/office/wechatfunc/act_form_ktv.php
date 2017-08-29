<?php

require_once ROOT_PATH . 'hacking.php';

$openid = $GLOBALS['fr'];
$time = time();


$expire = $time+180;
$sql = "SELECT `status`, `expiretime` FROM `act_form_ktv` WHERE `openid`='{$openid}' AND `expiretime`!=0";
$status = DB::getOne($sql);
if (!$status || $status['expiretime']<$time) {
	$match = preg_match('/报名/i', $content) && preg_match('/ktv/i', $content);
	if ($match) {	
		$sql = "INSERT INTO `act_form_ktv`(`openid`, `expiretime`, `posttime`) VALUES ('{$openid}', {$expire}, {$time})";
		DB::query($sql);
		sendText("告诉我你想要唱的歌名和歌手。例如 青春纪念册-可米小子\n（如果国语粤语同名,请注明是国语版还是粤语版）");
	}
}elseif ($status['expiretime']>=$time) {
	switch ($status['status']) {
		case 0:
			$sql = "UPDATE `act_form_ktv` SET `musicname`='{$content}', `status`=`status`+1 WHERE `openid`='{$openid}' AND `expiretime`!=0";
			DB::query($sql);
			sendText("好的~还有其他描述吗？");
			break;
		case 1:
			$sql = "UPDATE `act_form_ktv` SET `description`='{$content}', `status`=`status`+1, `expiretime`=0 WHERE `openid`='{$openid}' AND `expiretime`!=0";
			DB::query($sql);
			sendText("收到~您要的歌我们会在活动当天为你准备好的，别忘了来");
			break;
		default:
			
			break;
	}
}



?>