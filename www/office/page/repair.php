<?

require_once ROOT_PATH . 'hacking.php';

// 获取分页器
$gets = array();
if (isset($_GET['stu_num'])) $gets['stu_num'] = $_GET['stu_num'];
if (isset($_GET['user_mobile'])) $gets['user_mobile'] = $_GET['user_mobile'];
if (isset($_GET['email'])) $gets['email'] = $_GET['email'];
if (isset($_GET['fwb_name'])) $gets['fwb_name'] = $_GET['fwb_name'];
$condition = '';
foreach ($gets as $key => $value) if ($value != '') $condition .= " AND `$key` = '$value'";
list($pager, $start, $pagemax) = pager('repair_record', "`status` = 2 $condition", 'a_history');

// 获取维修历史数据
$sql = "SELECT * FROM `repair_record` WHERE `status` = 2 $condition ORDER BY `record_id` DESC LIMIT $start, $pagemax";
$history = DB::getAll($sql);
foreach ($history as &$row) {
	$row['feedback'] or $row['feedback'] = '';
}

// 渲染模板
Template::assign([
	'pager' => $pager,
	'history' => $history
]);
Template::render('repair');
