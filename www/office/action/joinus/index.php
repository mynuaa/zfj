<?

require_once ROOT_PATH . 'hacking.php';

header('Content-type: application/json');

$param = file_get_contents('php://input');
$param = json_decode($param, true);
$param = addslashes_deep($param);

$result = [];

switch ($param['type']) {
case 'accept':
	if (!isset($param['id'])) die();
	$sql = "SELECT `join_status` FROM `form_wechat_joinus` WHERE `join_id` = {$param['id']}";
	$status = DB::getOne($sql, 'join_status');
	$status_arr = explode('|', $status);
	$flag = false;
	for ($i = 0; $i < count($status_arr); $i++)
		if (preg_match('/' . $param['dep'] . '/', $status_arr[$i])) {
			$flag = true;
			$status_arr[$i] = $param['dep'] . '通过';
			break;
		}
	if (!$flag) {
		if ($status_arr[0] == '')
			$status_arr = [$param['dep'] . '通过'];
		else
			array_push($status_arr, $param['dep'] . '通过');
	}
	$new_status = implode('|', $status_arr);
	DB::query("UPDATE `form_wechat_joinus` SET `join_status` = '{$new_status}' WHERE `join_id` = {$param['id']}");
	$result['status'] = 1;
	break;
case 'reject':
	if (!isset($param['id'])) die();
	$sql = "SELECT `join_status` FROM `form_wechat_joinus` WHERE `join_id` = {$param['id']}";
	$status = DB::getOne($sql, 'join_status');
	$status_arr = explode('|', $status);
	$flag = false;
	for ($i = 0; $i < count($status_arr); $i++)
		if (preg_match('/' . $param['dep'] . '/', $status_arr[$i])) {
			$flag = true;
			$status_arr[$i] = $param['dep'] . '拒绝';
			break;
		}
	if (!$flag) {
		if ($status_arr[0] == '')
			$status_arr = [$param['dep'] . '拒绝'];
		else
			array_push($status_arr, $param['dep'] . '拒绝');
	}
	$new_status = implode('|', $status_arr);
	DB::query("UPDATE `form_wechat_joinus` SET `join_status` = '{$new_status}' WHERE `join_id` = {$param['id']}");
	$result['status'] = 1;
	break;
case 'show_detail':
	if (!isset($param['id'])) die();
	$sql = "SELECT * FROM `form_wechat_joinus` WHERE `join_id` = {$param['id']}";
	$result = DB::getOne($sql);
	unset($result['join_openid']);
	unset($result['join_status']);
	break;
}

echo json_encode($result);
