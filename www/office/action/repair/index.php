<?

require_once ROOT_PATH . 'hacking.php';

if (!Group::is(D_FW | D_MS)) die();

switch (Request::$body[AJAX_METHOD_FIELD]) {
case 'getlist':
	// 将全部过期的数据标记为删除
	DB::query("UPDATE `repair_record` SET `status` = -1 WHERE DATEDIFF(CURDATE(), `add_time`) > 2 AND `status` = 0");
	$status = isset(Request::$body['status']) ? intval(Request::$body['status']) : 0;
	$repairStatus = isset(Request::$body['repairStatus']) ? intval(Request::$body['repairStatus']) : 0;
	$t = $GLOBALS['cnt']->get('RepairQueueStatus');
	if ($status != 0 || $repairStatus != $t) {
		$result = [
			'repairStatus' => $t,
			'list' => []
		];
		$sql = "SELECT `manual`, `record_id`, `stu_num`, `user_mobile`, `email`, `oem`, `prob`, `add_time`, `start_time`, `end_time`, `fwb_name`, `method` FROM `repair_record` WHERE `status` = {$status} ORDER BY `manual`";
		$list = DB::getAll($sql);
		foreach ($list as $row) {
			$result['list'] []= $row;
		}
	} else {
		$result = null;
	}
	Result::success($result);
	break;
case 'getmembers':
	$mask = D_FW;
	$sql = "SELECT `realname` FROM `user` WHERE `group` & {$mask} != 0";
	$result = DB::getAll($sql);
	$list = [];
	foreach ($result as $row) {
		$list []= $row['realname'];
	}
	Result::success(['members' => $list]);
	break;
case 'newrecord':
	// 获取用户数据
	$fields = ['stu_num', 'user_mobile', 'email', 'oem', 'prob'];
	foreach ($fields as $field) {
		(!isset(Request::$body[$field]) || Request::$body[$field] == '') && Result::error('请将项目填写完整。');
		$$field = Request::$body[$field];
	}
	$add_time = date("Y-m-d H:i:s");
	$sql = "INSERT INTO `repair_record` (`openid`, `stu_num`, `user_mobile`, `email`, `oem`, `prob`, `add_time`, `manual`) VALUES ('manual', '$stu_num', '$user_mobile', '$email', '$oem', '$prob', '$add_time', 1)";
	DB::query($sql);
	$record_id = DB::getOne("SELECT `record_id` FROM `repair_record` WHERE `add_time` = '{$add_time}' AND `stu_num` = '{$stu_num}'", 'record_id');
	Result::success([
		'record_id' => $record_id,
		'add_time' => $add_time
	]);
	break;
case 'start':
	// 获取用户数据
	$fields = ['record_id', 'fwb_name'];
	foreach ($fields as $field) {
		(!isset(Request::$body[$field]) || Request::$body[$field] == '') && Result::error('请将项目填写完整。');
		$$field = Request::$body[$field];
	}
	$start_time = date("Y-m-d H:i:s");
	$sql = "UPDATE `repair_record` SET `fwb_name` = '{$fwb_name}', `status` = 1, `start_time` = '{$start_time}' WHERE `record_id` = {$record_id}";
	DB::query($sql);
	$GLOBALS['cnt']->incr('RepairQueueStatus');
	Result::success(['start_time' => $start_time]);
	break;
// 拒绝和放弃本质相同
case 'refuse':
case 'giveup':
	$id = intval(Request::$body['id']);
	$sql = "UPDATE `repair_record` SET `status` = -1 WHERE `record_id` = {$id}";
	DB::query($sql);
	$GLOBALS['cnt']->incr('RepairQueueStatus');
	Result::success();
	break;
case 'finish':
	// 获取用户数据
	$fields = ['record_id', 'method'];
	foreach ($fields as $field) {
		(!isset(Request::$body[$field]) || Request::$body[$field] == '') && Result::error('请将项目填写完整。');
		$$field = Request::$body[$field];
	}
	// 数据库中结束维修
	DB::query("UPDATE `repair_record` SET `method` = '{$method}', `end_time` = NOW(), `status` = 2 WHERE `record_id` = {$record_id} AND `status` = 1");
	$result = DB::getOne("SELECT `email`, `stu_num` FROM `repair_record` WHERE `record_id` = {$record_id} AND `status` = 2");
	$email = $result['email'];
	$stu_num = $result['stu_num'];
	if ($email != '') {
		// 生成邮件内容
		require_once "web/feedback_email_content.php";
		// 发送邮件
		$mail = new PHPMailer();
		$mail->IsSMTP();
		$mail->Host = SMTP_HOST;
		$mail->SMTPAutoTLS = false;
		$mail->SMTPAuth = true;
		$mail->Username = SMTP_USER;
		$mail->Password = SMTP_PASS;
		$mail->Port = 25;
		$mail->From = 'zfj@nuaa.edu.cn';
		$mail->FromName = '纸飞机南航青年网络社区';
		$mail->AddAddress($email, $stu_num);
		$mail->IsHTML(true);
		$mail->Subject = '纸飞机电脑服务中心维修记录';
		$mail->Body = $message;
		$mail->CharSet = 'UTF-8';
	}
	if ($mail->send()) {
		Result::success([
			'send_status' => 0
		]);
	} else {
		Result::success([
			'email' => $email,
			'send_status' => -1,
			'errmsg' => $mail->ErrorInfo
		]);
	}
	break;
}
