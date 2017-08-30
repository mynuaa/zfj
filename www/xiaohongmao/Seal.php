<?php
	require_once './config/config.inc.php';
	require_once './config/db.inc.php';
	require_once './class/Db.class.php';
	$db = new db( $dbset);
	unset($dbset);
	require_once './config/config_ucenter.inc.php';
	require_once './uc_client/client.php';
	require_once './class/user.class.php';
	$core = new core() ;
	if($core->user['adminid'] == 9)
	{
		header('Content-Type:image/png');
		ob_clean();
		readfile('./admin/nononosealhere');
	}
?>
