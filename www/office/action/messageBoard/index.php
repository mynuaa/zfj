<?

require_once ROOT_PATH . 'hacking.php';
switch ($_GET['type']) {
	case 'reply':
		$sql = "SELECT * FROM `message_board` WHERE `msg_id` = {$_GET['id']}";
		$result = DB::getAll($sql);
		$msg_content = '回复 ' . $_POST['reply'];
		$msg_date = date('Y-m-d H:i:s');
		DB::query("INSERT INTO `message_board`
					(`msg_openid`, `msg_username`, `msg_content`, `msg_date`)
					VALUES ('{$result[0]['msg_openid']}', '{$result[0]['msg_username']}', '{$msg_content}', '{$msg_date}')");
		$reply_content = str_replace("&#039;", "'", html_entity_decode(stripslashes($_POST['reply'])));
		$data = json_encode([
			'touser' => $result[0]['msg_openid'],
			'msgtype' => 'text',
			'text' => [
				'content' => $reply_content,
			]
		], JSON_UNESCAPED_UNICODE);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, 'https://api.weixin.qq.com/cgi-bin/message/custom/send?access_token=' . access_token());
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		$output = curl_exec($ch);
		curl_close($ch);
		alertAndJump("回复成功！");
	break;
}
