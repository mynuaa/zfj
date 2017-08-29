<?

require_once ROOT_PATH . 'hacking.php';

// 当日维修总数
$sql = "SELECT COUNT(*) AS `dcnt` FROM `repair_record` WHERE `status` = 2 AND YEAR(`end_time`) = YEAR(CURDATE()) AND DATE(`end_time`) = CURDATE()";
$dcnt = DB::getOne($sql, 'dcnt');
// 当月维修总数
$sql = "SELECT COUNT(*) AS `mcnt` FROM `repair_record` WHERE `status` = 2 AND YEAR(`end_time`) = YEAR(CURDATE()) AND MONTH(`end_time`) = MONTH(CURDATE())";
$mcnt = DB::getOne($sql, 'mcnt');
// 学期维修总数
$year = date('Y');
$nextYear = $year + 1;
$month = date('m');
if ($month >= 9 || $month == 1) {
	$date_range = "一";
	if ($month == 1) $year--;
	$sql = "SELECT COUNT(*) AS `scnt` FROM `repair_record` WHERE `status` = 2 AND DATE(`end_time`) >= DATE('{$year}-09-01') AND DATE(`end_time`) <= DATE(CONCAT({$year}+1,'-01-31'))";
}
else {
	$date_range = "二";
	$sql = "SELECT COUNT(*) AS `scnt` FROM `repair_record` WHERE `status` = 2 AND DATE(`end_time`) >= DATE('{$year}-02-01') AND DATE(`end_time`) <= DATE('{$year}-06-30')";
}
$scnt = DB::getOne($sql, 'scnt');

// 获取全部成员信息
$mask = D_FW;
$sql = "SELECT * FROM `user` WHERE `group` & {$mask} != 0 ORDER BY `group`";
$information = DB::getAll($sql);
foreach ($information as &$row) {
	if ($date_range == "二")
		$sql_range = "DATE(`end_time`) >= DATE('{$year}-02-01') AND DATE(`end_time`) <= DATE('{$year}-06-30')";
	else
		$sql_range = "DATE(`end_time`) >= DATE('{$year}-09-01') AND DATE(`end_time`) <= DATE('{$nextYear}-01-31')";
	$sql = "SELECT COUNT(*) AS `cnt`, AVG(`grade`) AS `avg` FROM `repair_record` WHERE `fwb_name` = '{$row['realname']}' AND `status` = 2 AND {$sql_range}";
	$row['static'] = DB::getOne($sql);
}

// 渲染模板
Template::assign([
	'dcnt' => $dcnt,
	'mcnt' => $mcnt,
	'scnt' => $scnt,
	'date_range' => $date_range,
	'information' => $information
]);
Template::render('data');
