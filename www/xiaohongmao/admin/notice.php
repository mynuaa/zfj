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
	if( isset($_GET['mention'])){
		$smarty->display('admin/mention.htm');
		exit();
	}else if ( $nid != 0){
		if(isset($_GET['edit']))
		{
			if (isset($_POST['update'])) {
				if (empty($_POST['title'])) errorOut('标题不能为空。');
				if (empty($_POST['content'])) errorOut('内容不能为空。');
				if (!is_numeric($_POST['type'])) errorOut('类型数据错误。');
				$title = check_input($_POST['title']);
				$content = check_input( $_POST['content']);
				$content = nl2br($content);
				$time = time();
				$type = intval($_POST['type']);
				if ($core->user['adminid']==9) $status = 1;
				else if ($core->user['adminid']>=6) $status = 0;
				else exit();
				$sql = "UPDATE `notice` SET `uid` = {$core->user['uid']}, `title` = '{$_POST['title']}', `time` = '{$time}',`content` = '{$_POST['content']}', `status` = '{$status}', `type` = {$_POST['type']} WHERE `nid` = {$nid}";
				if ($db->query($sql)) header('location:./index.php?a=notice&mention=1');
				else errorOut('抱歉，更新失败了，因为数据库操作失败。' . mysqli_error());
			}
			$tem = $db->query("SELECT `title`, `content` FROM `notice` WHERE `nid` = {$nid}");
			$N = $tem->fetch_assoc();
			$smarty->assign('N',$N);
			$smarty->assign('leftmenu',$core->leftmenu['notice']);
			$smarty->assign('title','修改公告 - '.SYSTEM_NAME);
			$smarty->display('admin/nedit.htm');
			exit();
		}
		else if(isset($_GET['del']))
		{
			if($db->delete('notice',array('nid'=>$nid))){
				mentionMsg('./index.php?a=notice');
			}else{
				errorOut('操作失败！');
			}
		}
		else if(isset($_GET['top']))
		{
			if($db->query("UPDATE `notice` SET `priority`=`priority`+1 WHERE `nid`={$nid} "))
			{
				header("location:index.php?a=notice&m=1");
			}
			else
			{
				errorOut('操作失败。');
			}
		}
		else if(isset($_GET['notop']))
		{
			if($db->query("UPDATE `notice` SET `priority`='0' WHERE `nid`={$nid} "))
			{
				header("location:index.php?a=notice&m=1");
			}
			else
			{
				errorOut('操作失败。');
			}
		}
		$method = 'ndetail.htm';
		//读取对应nid的数据
		$N = array();
		$sql = "SELECT n.nid,n.title, n.time, n.content, h.hoster_name 
					FROM `notice` n 
						LEFT JOIN `hoster` h 
						USING(uid) 
					WHERE n.status=1 
						AND n.`nid`={$nid} ;";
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
		$res = $db->query( "SELECT COUNT(`nid`) AS t FROM `notice` WHERE `type`={$type}");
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
		if($nlist = $db->select( 'notice',array('status'=>1,'type'=>$type),array('nid', 'priority','title','time'),$exten))
		{
			for($i=0;$i<count($nlist);$i++)
				$nlist[$i]['time'] = date( 'Y-m-d H:i', $nlist[$i]['time']);
		}else{
			$nlist = array();
		}
		
		$smarty->assign( 'totalpage',$totalpage);
		$smarty->assign( 'pageno',$pageno);
		$smarty->assign('nlist',$nlist);
	}else if(2==$m){
		// 发布公告
		$method = 'nadd.htm';
		if( !empty($_POST))
		{
			if( empty($_POST['title']))
				errorOut( '标题不能为空。');
			if( empty($_POST['content']))
				errorOut( '内容不能为空。');
			if( !is_numeric($_POST['type']))
				errorOut('类型数据错误。');
			$title = check_input( $_POST['title']);
			$content = check_input( $_POST['content']);
			$content = nl2br($content);
			$time = time();
			$type = intval($_POST['type']);
			if($core->user['adminid']==9){
				$status = 1;
			}else if($core->user['adminid']>=6)
			{
				$status = 0;
			}else{
				exit();
			}
			$sql = "INSERT INTO `notice` ( `uid`, `title`, `time`,`content`,`status`,`type`) VALUES ( '".$core->user['uid']."', {$title}, '{$time}',{$content},{$status},{$type})";
			if ($db->query($sql))
				header('location:./index.php?a=notice&mention=1');
			else
				errorOut('抱歉，发布失败了，因为数据库操作失败。');
		}
	}else if(3==$m){
		// 权限控制
		if($core->user['adminid'] != 9)
			errorOut( '你没有足够的权限浏览此页。');
		if(isset($_GET['ajax']) ){
			if( '1' == $_GET['ajax']){
				if(isset($_GET['n_id']) && is_numeric( $_GET['n_id'])){
						$n_id = intval( $_GET['n_id']);
					if( $db->update("notice", array('status'=>1), array('nid'=>$n_id)))
					{
						echo '1';
					}else{
						echo '数据库操作失败。';
					}
				}else{
					echo '不是有效的公告序列号。';
				}
			}else if( 2 == $_GET['ajax']){ //拒绝申请
					if( isset($_POST['n_id']) && is_numeric($_POST['n_id']))
					{
						$n_id = intval( $_POST['n_id']);
						if( $db->update( 'notice', array('status'=>'2'), array('nid'=>$n_id) )){
							$data = array( 'record_id'=>'nt'.$n_id ,
								'manage_uid'=>$core->user['uid'],
								'content' => $db->escape( $_POST['reason'])
							);
							if( $db->insert( 'message',$data)){
								echo '1';
							}else{
								echo '拒绝原因添加失败！';
							}
						}else{
							echo '数据库操作错误。';
						}
					}else{
						echo '不是有效的公告序列号。';
					}
			}else if( 3 == $_GET['ajax']){ //删除操作
					if(isset($_GET['n_id']) && is_numeric( $_GET['n_id'])){
						$n_id = intval( $_GET['n_id']);	
						if( $db->delete( 'notice',array( 'nid'=>$n_id))){
							echo '1';
						}else{
							echo '删除失败，数据库操作失败。';
						}
					}else{
						echo '不是有效的公告序列号。';
					}
			}
			exit(0);
		}
		$nlist = array();
		$i = 0;
		$sql = "SELECT n.nid,n.title, n.time, n.content, h.hoster_name FROM `notice` n LEFT JOIN `hoster` h USING(uid) WHERE n.status = '0';";
		if($tem = $db->query( $sql))
		{
			while( $N =  $tem->fetch_assoc())
			{
				foreach( $N as $k => $v)
					$nlist[$i][$k] = $N[$k] ;
				$nlist[$i]['time']=date( 'Y-m-d', $N['time']);
				$i++;
			}
		}
		
		$smarty->assign( 'nlist', $nlist);
		$method = 'ncheck.htm';
	}
	
	
	// 处理模板
	if( $smarty->templateExists("admin/{$method}"))
		$method = "admin/{$method}";
	$smarty->assign('leftmenu',$core->leftmenu['notice']);
	$smarty->assign('title','公告管理 - '.SYSTEM_NAME);
	$smarty->display( $method);
