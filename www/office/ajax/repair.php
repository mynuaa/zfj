<?

/**
 * 预约维修的操作
 */

if (!defined('ZFJ_AJAX')) die();

if (get_setting('repair_status') == 0) {
	Result::error('假期等特殊时间段不允许预约。');
}

switch (Request::$body[AJAX_METHOD_FIELD]) {
	case 'neworder':
		// 获取用户数据
		$fields = ['stu_num', 'user_mobile', 'email', 'oem', 'prob'];
		foreach ($fields as $field) {
			!isset(Request::$body[$field]) && Result::error('请将项目填写完整。');
			$$field = Request::$body[$field];
		}
		$sql = "INSERT INTO `repair_record` (`openid`, `stu_num`, `user_mobile`, `email`, `oem`, `prob`, `add_time`) VALUES ('{$_SESSION['openid']}', '{$stu_num}', '{$user_mobile}', '{$email}', '{$oem}', '{$prob}', NOW())";
		DB::query($sql);
		$GLOBALS['cnt']->incr('RepairQueueStatus');
		Result::jump('repair_order_show.php');
		break;
	case 'delorder':
		$record_id = intval(Request::$body['record_id']);
		$sql = "UPDATE `repair_record` SET `status` = -1 WHERE `status` = 0 AND `record_id` = {$record_id} AND (`openid` = '{$_SESSION['openid']}' OR `stu_num` = '{$_SESSION['user']['stu_num']}')";
		DB::query($sql);
		$GLOBALS['cnt']->incr('RepairQueueStatus');
		Result::success();
		break;
}
