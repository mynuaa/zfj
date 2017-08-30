<?php
/*
	1左侧导航两栏：
	意见列表  1
	发表意见  2
	2右侧显示意见列表或者某个意见

*/
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
include './common/common.php';
	//如果是意见列表则选择请求页码
	// 当前页码在数据库中的条数
	$pageno = 1;
	$pagesize = 20;
	if( isset($_GET['p']) && is_numeric($_GET['p'])){
		$pageno = intval( $_GET['p']);
	}
	// 获取当前页开始的行
	$pageBegin = $pagesize * ($pageno-1);
	
	
	//get vid
	$vid = 0;
	if (isset($_GET['vid']) && is_numeric($_GET['vid'])){
		$vid = intval($_GET['vid']);
	}
	if ($vid != 0){			//显示某条意见
		$method = 'vdetail.htm';
		//获取意见信息
		$V = array();
		$sql = "SELECT v.vid, v.title, v.content, v.time, v.reply, v.rtime, u.stu_num, u.name 
				FROM advises v LEFT JOIN user u USING( uid) WHERE v.vid={$vid}; ";
		if( $temp = $db->query( $sql))
		{
			$V =  $temp->fetch_assoc();
			$V['time'] = date( "Y-m-d", $V['time']);
			$V['rtime'] = date( "Y-m-d", $V['rtime']);
		}
		
		$smarty->assign( 'V', $V);
	}else if ($m == 1){		//显示列表
		$method = 'vlist.htm';
		$list = array();
		// 获取总条数
		$res = $db->query( 'SELECT COUNT(`vid`) AS t FROM `advises` ;');
		if($res)
		{
			$res_array =  $res->fetch_assoc();
			$totalrows = $res_array['t'];
		}else{
			$totalrows = 0;
		}
		// 获取总页码
		$totalpage = ceil( $totalrows/$pagesize );
		
		//获取列表信息
		$exten = "ORDER BY `vid` DESC  LIMIT {$pageBegin},{$pagesize} ";
		
		if(! $list = $db->select('advises', array(),array('vid', 'title', 'time'), $exten))
		{
			$list = array();
		}
		
		$smarty->assign( 'pageno', $pageno);
		$smarty->assign( 'totalpage',$totalpage);
		$smarty->assign('list',$list);
	}else if($m == 2){				//发表意见
		if($core->user['adminid'] < 1){
			//errorOut( '你还未登录，不能执行此操作！');
			mentionMsg("./index.php?a=login",'你还未登录，请登录后操作。');
		}
		
		$method = 'vadd.htm';		//ajax提交 另php处理提交数据
		if( !empty($_POST))
		{
			if( empty($_POST['title']))
				errorOut( '标题不能为空。');
			if( empty($_POST['content']))
				errorOut( '内容不能为空。');
			$title = check_input( $_POST['title']);
			$content = check_input( $_POST['content']);
			$content = nl2br($content);
			$time = time();
			$sql = "INSERT INTO `advises` ( `uid`, `title`, `time`,`content`) VALUES ( '".$core->user['uid']."', {$title}, '{$time}',{$content}) ;";
			if( $db->query( $sql))
			{
				header( 'location:./index.php?a=advice&vid='.mysqli_insert_id());
			}else{
				errorOut( '抱歉，发布失败了，因为数据库操作失败。');
			}
		}
	}else{
		$method = '404.htm';
	}

	$smarty->assign('leftmenu',$core->leftmenu['advice']);
	$smarty->assign('title','意见箱 - '.SYSTEM_NAME);
	$smarty->display( $method);
?>
