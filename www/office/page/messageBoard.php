<?

require_once ROOT_PATH . 'hacking.php';

$sql = 'SELECT * FROM `message_board` WHERE `msg_id` IN ( SELECT MAX(`msg_id`) FROM `message_board` GROUP BY `msg_openid` ) AND DATEDIFF(NOW(), `msg_date`) <= 2 ORDER BY `msg_id` DESC';
$messages = DB::getAll($sql);
foreach ($messages as &$row) {
	$row['msg_content_show'] = $row['msg_content'];
	$row['msg_content_show'] = preg_replace('/^提问/', '<span class="red">提问</span>', $row['msg_content_show']);
	$row['msg_content_show'] = preg_replace('/^回复/', '<span class="green">回复</span>', $row['msg_content_show']);
}

Template::assign([ 'messages' => $messages ]);
Template::render('messageBoard');
