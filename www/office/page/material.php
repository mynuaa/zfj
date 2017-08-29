<?

require_once ROOT_PATH . 'hacking.php';

// 获取数据
$gets = array();
if (isset($_GET['status'])) $gets['status'] = $_GET['status'];
if (isset($_GET['name'])) $gets['name'] = $_GET['name'];
if (isset($_GET['count'])) $gets['count'] = $_GET['count'];
if (isset($_GET['time_start'])) $gets['time_start'] = $_GET['time_start'];
if (isset($_GET['time_end'])) $gets['time_end'] = $_GET['time_end'];
if (isset($_GET['department'])) $gets['department'] = $_GET['department'];
if (isset($_GET['person'])) $gets['person'] = $_GET['person'];
if (isset($_GET['handler'])) $gets['handler'] = $_GET['handler'];

$status_select = [
	0 => ['待审', isset($_GET['status']) && $_GET['status'] == '0'],
	1 => ['同意', isset($_GET['status']) && $_GET['status'] == '1'],
	2 => ['已取', isset($_GET['status']) && $_GET['status'] == '2'],
	3 => ['已还', isset($_GET['status']) && $_GET['status'] == '3'],
	-1 => ['拒绝', isset($_GET['status']) && $_GET['status'] == '-1'],
	-2 => ['失效', isset($_GET['status']) && $_GET['status'] == '-2'],
	-3 => ['逾期', isset($_GET['status']) && $_GET['status'] == '-3'],
	-4 => ['冲突', isset($_GET['status']) && $_GET['status'] == '-4']
];

Template::assign([
	'status_select' => $status_select
]);
Template::render('material');
