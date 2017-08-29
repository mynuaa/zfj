<?php
	echo "string";
	require_once '../../class/class_core.php' ;
	$discuz = & DISCUZ_CORE::instance();
	$discuz->init();
	
	$sql = "ALTER table ".DB::table('cdb_calendar_cont')." ADD `fid` INT(4) NOT NULL AFTER `id`";
			
	$r = DB::query($sql);
	echo $r?'成功':'失败';
	echo 'a';
?>