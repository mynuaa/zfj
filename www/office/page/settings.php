<?

require_once ROOT_PATH . 'hacking.php';

$sql = "SELECT * FROM `pw_list` ORDER BY `pw_id` DESC";
$pw_history = DB::getAll($sql);
$curver = get_setting('current_pw_id');
$version = isset($_GET['ver']) ? $_GET['ver'] : $curver;
$pwurl = 'http://' . (DEBUG ? 'localhost' : 'my.nuaa.edu.cn') . '/plugin.php?id=NewPlaneWall:NewPlaneWall';
$enable_show_list = get_setting('enable_show_list');
$show_list = get_setting('show_list');
$current_show = get_setting('current_show');

Template::assign([
	'curver' => $curver,
	'version' => $version,
	'pwurl' => $pwurl,
	'wechat_welcome_text' => get_setting('wechat_welcome_text'),
	'wechat_help_text' => get_setting('wechat_help_text'),
	'access_token' => access_token(),
	'wifi_pass' => get_setting('wifi_pass'),
	'repair_status' => (get_setting('repair_status') == 1) ? '开启' : '停止',
	'pw_history' => $pw_history,
	'enable_show_list' => $enable_show_list,
	'show_list' => $show_list,
	'current_show' => $current_show,
	'auto_reply' => (get_setting('auto_reply') == 1) ? '开启' : '停止'
]);
Template::render('settings');
