<?

require_once ROOT_PATH . 'hacking.php';

if (!Group::is(D_FW | D_MS)) die();

switch ($_GET['type']) {
// 切换预约维修状态
case 'switch_status':
	$status = get_setting('repair_status');
	set_setting('repair_status', 1 - $status);
	alertAndJump('切换状态成功！');
	break;
}
