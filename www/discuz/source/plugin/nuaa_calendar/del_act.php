<?php
	if(!defined("IN_DISCUZ"))
		exit("...");
	if( in_array($_G['uid'],$CAL_ADMIN_ARRAY))
	{
		if( isset($_POST['aid']))
		{
			$sql = 'DELETE FROM `'.DB::table('cdb_calendar_cont').'`
			WHERE `id`='.$_POST['aid'];
			$res = DB::query( $sql);
			$succeed = ($res?'1':'0');
			exit($succeed);
		}else
		{
			exit('没有正确的ID！');
		}
	}else{
		exit("你没有足够的权限！");
	}