<?php
// 权斜
if(!defined("IN_DISCUZ"))
	exit("...");
$CAL_ADMIN_ARRAY = explode(',', $_G['cache']['plugin']['nuaa_calendar']['adminid']);
array_push($CAL_ADMIN_ARRAY,1);		//增加管理员权限
?>
