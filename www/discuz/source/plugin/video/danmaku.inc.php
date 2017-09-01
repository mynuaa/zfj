<?php

if (!defined('IN_DISCUZ')) die();

header('Content-type: application/json');

if (isset($_GET['player'])) {
	$_GET['player'] = addslashes($_GET['player']);
	// 获取弹幕
	$sql = "SELECT `danmaku_author` AS `author`, `danmaku_time` AS `time`, `danmaku_text` AS `text`, `danmaku_color` AS `color`, `danmaku_type` AS `type` FROM `cdb_video_danmaku` WHERE `danmaku_player` = '{$_GET['player']}'";
	if (isset($_GET['max'])) {
		$sql .= ' LIMIT ' . intval($_GET['max']);
	}
	$return = [
		'code' => 1,
		'danmaku' => DB::fetch_all($sql)
	];
}
else {
	if (!$_G['uid']) {
		$return = [
			'code' => -1,
			'msg' => '只有登录用户才可以发弹幕哦！'
		];
	}
	else {
		// 发送弹幕
		$content = json_decode(file_get_contents('php://input'), true);
		$content = array_map('addslashes', $content);
		if (!preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $content['color'])) {
			$return = [
				'code' => -1,
				'msg' => '颜色不对~'
			];
		}
		else if (!in_array($content['type'], ['right', 'bottom', 'top'])) {
			$return = [
				'code' => -1,
				'msg' => '类型不对~'
			];
		}
		else {
			$sql = "INSERT INTO `cdb_video_danmaku` (`danmaku_author`, `danmaku_color`, `danmaku_player`, `danmaku_text`, `danmaku_time`, `danmaku_type`) VALUES ('{$_G['uid']}', '{$content['color']}', '{$content['player']}', '{$content['text']}', '{$content['time']}', '{$content['type']}')";
			DB::query($sql);
			$return = [
				'code' => 1,
				'msg' => 'success'
			];
		}
	}
}

echo json_encode($return, JSON_UNESCAPED_UNICODE);
