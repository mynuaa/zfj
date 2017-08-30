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
		$R = false;
		if( $core->user['adminid'] == 9)
		{
			$R = true;
			if( isset($_GET['del'])){
				if( isset($_GET['ajax']) )
				{
					if($db->delete('advises', array( 'vid'=>$vid))){
						echo '1';
					}else{
						echo '数据库操作失败！';
					}
					exit();
				}else if( isset( $_GET['confirm'])){
					if($db->delete('advises', array( 'vid'=>$vid))){
						header("location:./index.php?a=advice&m=1");
					}else{
						errorOut( '数据库操作失败！');
					}
				}
			}
			
			if( isset($_GET['reply'])) $method = 'vreply.htm';
			if( (!empty($_POST)) ){
				if( !empty( $_POST['content'])){
					$data = array(
							'rtime' => time(),
							'reply'=>$db->escape( $_POST['content']) 
					);
					
					if( $db->update('advises' , $data, array( 'vid'=>$vid ) )){
						header( "location:./index.php?a=advice&vid={$vid}");
					}else{
						errorOut( '数据库添加失败。');
					}
				}
			}
		}
		//获取意见信息
		$V = array();
		$sql = "SELECT v.uid, v.vid, v.title, v.content, v.time, v.reply, v.rtime, u.stu_num, u.name 
				FROM advises v LEFT JOIN user u USING(uid) WHERE v.vid={$vid}; ";
		if( $temp = $db->query( $sql))
		{
			$V =  $temp->fetch_assoc();
			$V['time'] = date( "Y-m-d H:i", $V['time']);
			$V['rtime'] = date( "Y-m-d H:i", $V['rtime']);
		}
		
		$smarty->assign( 'V', $V);
		$smarty->assign( 'R', $R);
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
		$exten = "ORDER BY `vid` DESC LIMIT {$pageBegin},{$pagesize} ";
		
		if(! $list = $db->select('advises', array(),array('vid', 'title', 'time'), $exten))
		{
			$list = array();
		}

		$smarty->assign( 'pageno', $pageno);
		$smarty->assign( 'totalpage',$totalpage);
		$smarty->assign('list',$list);
	}else{				//发表意见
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
	}

	
	if( $smarty->templateExists("admin/{$method}"))
		$method = "admin/{$method}";
	$smarty->assign('leftmenu',$core->leftmenu['advice']);
	$smarty->assign('title','意见箱 - '.SYSTEM_NAME);
	$smarty->display( $method);
?>
