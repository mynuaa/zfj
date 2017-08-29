<?

require_once ROOT_PATH . 'hacking.php';

if (get_setting('repair_status') == 0) sendText("【预约维修】\n预约维修已关闭！");

// 若已绑定，则获取用户的预约信息
$sql = "SELECT `record_id` FROM `repair_record` WHERE `openid` = '{$GLOBALS['fr']}' AND `status` = 0";
$record_id = DB::getOne($sql, 'record_id');
if ($record_id === false) {
	// 若没有预约信息则提示
	sendText("【取消预约】\n您还没有预约哦，无需取消。");
}
else {
	$sql = "UPDATE `repair_record` SET `status` = -1 WHERE `record_id` = $record_id AND `status` = 0";
	DB::query($sql);
	$GLOBALS['cnt']->incr('RepairQueueStatus');
	sendText("【取消预约】\n取消预约成功！");
}
