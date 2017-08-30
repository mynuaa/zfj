<?php
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}

// 初始化主办方列表
	$HOSTER = array();		
	$hoster_list = $db->select( 'hoster');
	if($hoster_list){
		foreach($hoster_list as $v)
		{
			// 对应的 主办方ID 对应主办方名称
			$HOSTER[$v['hoster_id']] = $v['hoster_name'];
		}
	}else{
		// 没有数据
		$HOSTER = array();
	}//----------------
		//公告		读取公告信息前几个
		$alist = array();
		$condition = array( 'status'=>'1');

		// 活动状态 未审核 0 | 已审核 1
		$filed = array( 'aid','hoster','title','update');
		$sql_extend = " ORDER BY `aid` DESC LIMIT  10 ;";
		if( $alist = $db->select( 'activities', $condition, $filed, $sql_extend))
		{
			for($i=0;$i<count($alist);$i++)
			{
				$alist[$i]['time'] = date( 'Y-m-d' ,$alist[$i]['update']);
			}
		}else{
			$alist = array();
		}
		
		$nlist = array();
		$sql_extend = " ORDER BY `priority` DESC, `nid` DESC LIMIT  8 ;";
		if($nlist = $db->select( 'notice',array('status'=>'1'),array('nid','title','time'),$sql_extend))
		{
			for($i=0;$i<count($nlist);$i++)
			{
				$nlist[$i]['time'] = date( 'Y-m-d', $nlist[$i]['time']);
				$nlist[$i]['title'] = strip_tags($nlist[$i]['title']);
				$nlist[$i]['title'] = mb_strimwidth(  $nlist[$i]['title'], 0 , 26 , '  ...', 'UTF-8');
			}
		}else{
			$nlist = array();
		}

		$vlist = array();
		$sql_extend = " ORDER BY `vid` DESC LIMIT  3 ;";
		if($vlist = $db->select( 'advises',array(),array('vid','title','time'),$sql_extend))
		{
			for($i=0;$i<count($vlist);$i++)
			{
				$vlist[$i]['time'] = date( 'Y-m-d', $vlist[$i]['time']);
				$vlist[$i]['title'] = strip_tags($vlist[$i]['title']);
				$vlist[$i]['title'] = mb_strimwidth(  $vlist[$i]['title'], 0 , 26 , '  ...', 'UTF-8');
			}
		}else{
			$vlist = array();
		}
	
	$smarty->assign( 'alist',$alist);
	$smarty->assign( 'nlist',$nlist);
	$smarty->assign( 'vlist',$vlist);
	$smarty->assign( 'ADMIN_NAMES' , $ADMIN_NAMES);
	$smarty->assign( 'HOSTER' , $HOSTER);
	$smarty->assign('title','首页 - '.SYSTEM_NAME);
	$smarty->display('default.htm');
?>