<?php

require_once ROOT_PATH . 'hacking.php';

if (get_setting('repair_status') == 0) sendText("【预约维修】\n预约维修已关闭！");

// 查找预约信息
$sql = "SELECT `record_id`, `manual` FROM `repair_record` WHERE `openid` = '{$GLOBALS['fr']}' AND `status` = 0";
if ($r = DB::getOne($sql)) {
	// 若有预约信息，则先统计之前有多少人
	if ($r['manual'] == 0) {
		// 统计之前通过微信预约的等待维修的人数
		$sql = "SELECT COUNT(*) AS `cnt` FROM `repair_record` WHERE `status` = 0 AND `record_id` < ${r['record_id']} AND `manual` = 0";
		$cnt = DB::getOne($sql, 'cnt');
	}
	else {
		// 统计之前全部等待维修的人数
		$sql = "SELECT COUNT(*) AS `cnt` FROM `repair_record` WHERE `status` = 0 AND `record_id` < ${r['record_id']}";
		$cnt = DB::getOne($sql, 'cnt');
	}
	$message = "【我的预约】\n您的预约号为【${r['record_id']}】，请到纸飞机办公室维修吧！";
	// if ($cnt <= 1) $message .= "\n当前队伍中您是第一位哦~";
	// else $message .= "\n您的前面还有 $cnt 人。";
}
else {
	// 若没有预约信息
	$message .= "【我的预约】\n未找到您的预约号。\n可以点击菜单中的【电脑维修→马上预约】来预约电脑维修。";
}
$message .= "\n\n【维修历史】";
// 获取该用户已完成的维修信息
$sql = "SELECT * FROM `repair_record` WHERE `openid` = '{$GLOBALS['fr']}' AND `status` = 2";
if ($records = DB::getAll($sql)) {
	// 若有历史记录
	foreach ($records as $row) {
		$code = md5($row['record_id'] . $row['start_time'] . $row['end_time']);
		$message .= "\n" . (($row['grade'] == NULL) ? "*" : "") .
			"<a href='http://my.nuaa.edu.cn/office/web/feedback_mobile.php?code={$code}&id={$row['record_id']}'>{$row['prob']}</a>";
	}
	sendText($message . "\n\n* 表示您未对该条记录评分");
}
else
	sendText($message . "\n空");
