<?

require_once ROOT_PATH . 'hacking.php';

$gets = array();
if (isset($_GET['join_name'])) $gets['join_name'] = $_GET['join_name'];
if (isset($_GET['join_qq'])) $gets['join_qq'] = $_GET['join_qq'];
if (isset($_GET['join_stu_num'])) $gets['join_stu_num'] = $_GET['join_stu_num'];
if (isset($_GET['join_major'])) $gets['join_major'] = $_GET['join_major'];
if (isset($_GET['join_mobile'])) $gets['join_mobile'] = $_GET['join_mobile'];
if (!isset($_GET['dep'])) $_GET['dep'] = '@';

// 构造sql查询条件和页面跳转url
$condition_array = array();
foreach ($gets as $key => $value) {
	if ($value != '') {
		$condition_array[$key] = "`$key` = '$value'";
	}
}
$condition = implode(' AND ', $condition_array);
if ($condition != '') $condition = ' AND ' . $condition;

$cnts = [];
foreach ($GLOBALS['role']['department'] as $value) {
	$sql = "SELECT COUNT(*) AS `cnt` FROM `form_wechat_joinus` WHERE `join_departments` LIKE '%{$value}%' AND `join_time` >= '2016-08-01'";
	$cnts[$value] = DB::getOne($sql, 'cnt');
}
$cnts['total'] = DB::getOne("SELECT COUNT(*) AS `cnt` FROM `form_wechat_joinus` WHERE `join_time` >= '2016-08-01'", 'cnt');

$sql = "SELECT * FROM `form_wechat_joinus` WHERE `join_departments` LIKE '%{$_GET['dep']}%' {$condition} AND `join_time` >= '2016-08-01'";
if (isset($_GET['join_status'])) {
	switch ($_GET['join_status']) {
	case 'accepted':
		$sql .= " AND `join_status` LIKE '%{$_GET['dep']}通过%'";
		break;
	case 'rejected':
		$sql .= " AND `join_status` LIKE '%{$_GET['dep']}拒绝%'";
		break;
	case 'undeterminated':
		$sql .= " AND NOT `join_status` LIKE '%{$_GET['dep']}%'";
		break;
	}
}
$information = DB::getAll($sql);

Template::assign([
	'dep' => $_GET['dep'],
	'information' => $information,
	'cnts' => $cnts
]);
Template::render('joinus');
