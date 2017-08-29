<?php
	if(!defined("IN_DISCUZ"))
		exit(".v..");
	if ( in_array($_G['uid'], $CAL_ADMIN_ARRAY))
	{
		if( isset($_POST['title'])&&$_POST['title']!='')
		{
			$fid = $_POST['fid'];
			$title = $_POST['title'];
			$url = $_POST['url'];
			$day_beg = $_POST['day_beg'];
			$day_end = $_POST['day_end'];	
			$group = $_POST['group'];
			
			if( !CheckWebAddr($url))
				exit('不是有效的链接！( 请注意添加 "http://" )');
			if($day_end >= $day_beg)
			{
				$sql = "INSERT INTO  `".DB::table('cdb_calendar_cont')."` 
					(`fid` , `day_beg` ,  `day_end` ,	`title` , `url` , `group`)
					VALUES 
					('$fid',  '$day_beg',  '$day_end',  '$title',  '$url' , '$group'
					); ";
				$res = DB::query( $sql);
				$res = $res?'成功！':'失败！';
				echo " 活动 【 $title 】 添加 【 $res 】";
				
			}else{
				exit('开始日期晚于结束日期！');
			}
		}else
		{
			exit('未提交数据！');
		}
	}else{
		echo '你没有足够的权限！'.$_G['uid'];
	}
	// 函数名：CheckWebAddr($C_weburl) 
	// 作 用：判断是否为有效网址 
	// 参 数：$C_weburl（待检测的网址） 
	// 返回值：布尔值 
	// 备 注：无 
	//----------------------------------------------------------------------------------- 
	function CheckWebAddr($C_weburl) 
	{ 
		if (!ereg("^http://[_a-zA-Z0-9-]+(.[_a-zA-Z0-9-]+)*$", $C_weburl)) 
		{ 
			return false; 
		}
		return true; 
	} 
?>
