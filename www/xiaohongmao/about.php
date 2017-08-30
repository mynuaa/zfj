<?php
/*
关于我们
*/
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
	$about = array(
		'title'=>'title_test1','content'=>'content_test1'
	);

	$method = 'about.htm';
	
	// 处理模板
	if( $core->user['adminid'] >= 6 && $smarty->templateExists("admin/{$method}"))
		$method = "admin/{$method}";
	$smarty->assign('leftmenu',$core->leftmenu['notice']);
	$smarty->assign('title','帮  助 - '.SYSTEM_NAME);
	$smarty->display( $method);
?>