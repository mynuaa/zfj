<?php
class plugin_nuaa_calendar
{
	function global_usernav_extra3()
	{
		global $_G;
		if($_G['fid']==50) $ab="飞机日历";
		else $ab="校园日历";
		require_once "./source/plugin/nuaa_calendar/cal_admin_config.inc.php";
		$calendar="<!-- #### BUTTON FOR CALLENDAR #### -->
								<a id=\"calendar_con\" class=\"showmenu\" style=\"font-weight: bold;background: #FFCDCD;padding: 2px 3px;\" href=\"javascript:;\"  >$ab</a>
					<!-- #### BUTTON #### -->";
		if(in_array($_G['uid'], $CAL_ADMIN_ARRAY))
			$calendar.="<a href=\"./plugin.php?id=nuaa_calendar:add\" target=\"_blank\">日历管理</a>";
		return $calendar;
	}
	function global_header()
	{
		global $_G;
		$fid = $_G['fid']?$_G['fid']:0;
		include template("nuaa_calendar:c");
		return $return;

	}
}
?>
