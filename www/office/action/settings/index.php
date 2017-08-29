<?

require_once ROOT_PATH . 'hacking.php';

if (!Group::is(D_JS | D_XX)) die();

switch ($_GET['type']) {
// 新维修记录
case 'switch_auto_reply_status':
	$status = get_setting('auto_reply');
	set_setting('auto_reply', 1 - $status);
	alertAndJump('切换状态成功！');
	break;
}
