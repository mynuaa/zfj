<?php
	if(!defined("IN_DISCUZ"))
		exit("..a.");
	$mod=isset($_GET['mod'])?$_GET['mod']:$_GET['amp;mod'];
	if(in_array($mod, array("add2","del_act")))
		require_once "./source/plugin/nuaa_calendar/$mod.php";
	else
		include template("nuaa_calendar:add");
	
?>
