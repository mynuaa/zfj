<?php
/**
*	接口文件，用于完成与纸飞机的同步登录实现
*	
*/

require_once "../bbs/source/class/class_core.php";
	$discuz = & DISCUZ_CORE::instance();
	$discuz->init();
	
	$UID = $_G['uid'];
	
	$sql = "SELECT `rnum` FROM `a_auser` WHERE `uid` = {$UID};";
	$U_confirm = DB::result_first( $sql);
	if( !empty($U_confirm))
	{
		print_r($U_confirm);
	}