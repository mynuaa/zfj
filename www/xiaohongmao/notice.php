<?php
/*
显示公告列表
左侧导航栏
	公告列表
*/
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
include 'common/common.php';

	$nid = 0;
	if(isset($_GET['nid']) && is_numeric($_GET['nid']))
	{
		$nid = intval( $_GET['nid']);
	}
	
	if(isset($_GET['type']) && is_numeric(($_GET['type'])))
	{
		$type = intval($_GET['type']);
		$type = $type!=0 ? $type:0;
	}
	else
	{
		$type=0;
	}
	$smarty->assign('type',$type);
	// 当前页码在数据库中的条数
	$pageno = 1;
	$pagesize = 10;
	if( isset($_GET['p']) && is_numeric($_GET['p'])){
		$pageno = intval( $_GET['p']);
	}
	// 获取当前页开始的行
	$pageBegin = $pagesize * ($pageno-1);
	
	
	$method = 'nlist.htm';
	if ( $nid != 0){
		$method = 'ndetail.htm';
		//读取对应nid的数据
		$N = array();
		$sql = "SELECT n.title, n.time, n.content, h.hoster_name FROM `notice` n LEFT JOIN `hoster` h USING(uid) WHERE n.status=1 AND n.`nid`={$nid} ;";
		if($tem = $db->query( $sql))
		{
			$N =  $tem->fetch_assoc();
			$N['time']=date( 'Y-m-d H:m', $N['time']);
		}
		
		$smarty->assign( 'N', $N);
	}else if(1==$m){
		//读取notice列表
		$method = 'nlist.htm';
		
		
		// 获取总条数
		$res = $db->query( 'SELECT COUNT(`nid`) AS t FROM `notice` WHERE `status`=1 AND `type`='.$type);
		if($res)
		{
			$res_array =  $res->fetch_assoc();
			$totalrows = $res_array['t'];
		}else{
			$totalrows = 0;
		}
		// 获取总页码
		$totalpage = ceil( $totalrows/$pagesize );
		
		
		$nlist = array();

		$exten = 'ORDER BY `priority` DESC, `nid` DESC LIMIT '.$pageBegin.','.$pagesize;
		if($nlist = $db->select( 'notice',array('status'=>'1','type'=>$type),array('nid','priority','title','time'),$exten))
		{
			for($i=0;$i<count($nlist);$i++)
				$nlist[$i]['time'] = date( 'Y-m-d', $nlist[$i]['time']);
		}else{
			$nlist = array();
		}
		
		$smarty->assign( 'totalpage',$totalpage);
		$smarty->assign( 'pageno',$pageno);
		$smarty->assign('nlist',$nlist);
		}else{
		
		}
	

	// 处理模板
	$smarty->assign('leftmenu',$core->leftmenu['notice']);
	$smarty->assign('title','公  告 - '.SYSTEM_NAME);
	$smarty->display( $method);