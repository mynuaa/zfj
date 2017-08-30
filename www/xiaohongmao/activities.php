<?php
/*
	1左侧导航栏
	活动列表		m=1
	我申请的活动	m=2
	我参与的活动	m=3
	申请参与活动	直接链接到某个页面
	
	------------------
	// 活动状态信息 status
	  0 => 未审核
	  1 => 已审核
	  2 => 认证提交阶段 | 未启用
	  3 => 已关闭 | 未启用
	  
	  5 => 未通过
*/
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
include_once './common/common.php';
	// 定义状态对应值
	$STATUS = array( 0=>'未审核',1=>'已审核', 5=>'未通过');

	$aid = 0;
	if (isset($_GET['aid']) && is_numeric($_GET['aid'])){
		$aid = intval($_GET['aid']);
	}
	// 当前页码在数据库中的条数
	$pageno = 1;
	$pagesize = 10;
	if( isset($_GET['p']) && is_numeric($_GET['p'])){
		$pageno = intval( $_GET['p']);
	}
	// 获取当前页开始的行
	$pageBegin = $pagesize * ($pageno-1);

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
	
	if ($aid == 0){			//列表	
		$list = array();
		$method = 'alist.htm';
		if ($m == 1){
			// 查看活动页面
			// 数据筛选条件， 通过审核的活动
			$condition = array( 'status'=>'1');
		
			$def = 'all';
			$url_part = '';
			$where = '';
			if( isset($_GET['h_id']) && isset( $HOSTER[$_GET['h_id']]))
			{
				$condition['hoster'] = intval( $_GET['h_id']);
				$def = $condition['hoster'];
				$where = " AND `hoster`='{$def}' ";
				$url_part = '&h_id='.$def;
			}
			// 活动状态 未审核 0 | 已审核 1
			
			// 指定主办方的活动
			// 获取总条数
			$res = $db->query( "SELECT COUNT(`aid`) AS t FROM `activities` WHERE `status`=1 {$where}");
			if($res)
			{
				$res_array =  $res->fetch_assoc();
				$totalrows = $res_array['t'];
			}else{
				$totalrows = 0;
			}
			// 获取总页码
			$totalpage = ceil( $totalrows/$pagesize );
			
			$filed = array( 'aid','hoster','type','time_beg', 'time_end','time_last','title');
			$sql_extend = " ORDER BY `time_end` DESC LIMIT {$pageBegin},{$pagesize};";
			if( $list = $db->select( 'activities', $condition, $filed, $sql_extend))
			{
				for($i=0;$i<count($list);$i++)
				{
					$list[$i]['time_beg'] = date( 'Y-m-d' ,$list[$i]['time_beg']);
					$list[$i]['time_end'] = date( 'Y-m-d' ,$list[$i]['time_end']);
				}
			}else{
				$list = array();
			}
			
			$smarty->assign( 'totalpage',$totalpage);
			$smarty->assign( 'pageno',$pageno);
			$smarty->assign('DEF' , $def);
			$smarty->assign('curr_url_base',"index.php?a=activities{$url_part}&p=");
			$smarty->assign( 'list',$list);
		}else if ($core->user['adminid'] < 1){ 
			header('location:index.php?a=login');
			exit(0);
		}else if($core->user['adminid']<3){
			errorOut( '你是未认证用户，不能进行这些操作！');
		}else if ($m == 2){
			if( isset($_GET['ajax'])){
				$ajax = intval( $_GET['ajax']);
				if(1==$ajax){
					if( isset($_GET['ap_id']) && is_numeric( $_GET['ap_id']))
					{
						$ap_id = intval( $_GET['ap_id']);
						if( $msg = $db->find( 'message', array( 'record_id'=>'ap'.$ap_id)))
						{
							echo $msg['content'];
						}else{
							echo '0';
						}
					}
				}
				exit(0);
			}
			$method = 'aplist.htm';
			//按照申请活动读取
			$sql = "SELECT 
				ap.apply_id,ac.aid,ac.title,ac.type,ac.time_beg,ac.time_last, ac.hoster,ap.status
				FROM `apply` ap LEFT JOIN `activities`ac USING( aid) 
				WHERE ap.`uid`='{$core->user['uid']}'
				LIMIT 50";
			if( $res = $db->query( $sql))
			{
				$i = 0;
				while( $row =  $res->fetch_assoc())
				{
					foreach( $row as $k=>$v)
					{
						$list[$i][$k] = $v;
					}
					$list[$i]['time'] = date( 'Y-m-d' , $list[$i]['time_beg']);
					$i++;
				}
			}else{
				$list = array();
			}
			
			$smarty->assign( 'STATUS', $STATUS);
		}else if ($m == 3){
			$info_msg = '';
			if( isset($_GET['ajax']) && 1==$_GET['ajax']){
				if( isset($_GET['h_id']) && is_numeric( $_GET['h_id'])){
					$h_id = intval( $_GET['h_id']);
					$acts = array();
					// $time = time() - 8640000; // 须在活动结束100天内提交认证
					$sql = "SELECT 
						`aid`,`title` 
						FROM `activities` 
						WHERE `hoster` = '{$h_id}' AND `status`=1 
						ORDER BY `update` DESC
						LIMIT 60";
					$res = $db->query( $sql);
					if( !$res){
						$acts = array( '0'=>'近期没有活动');
					}else{
						while( $row = $res->fetch_assoc())
						{
							$acts[$row['aid']] = $row['title'];
						}
					}
					if( !$acts)
						$acts = array( '0'=>'近期没有活动');
					// 处理完毕，返回json形式结果
					exit( json_encode( $acts));
				}else{
					exit( '2');
				}
			}
			if( !empty($_POST))
			{
				if( !empty( $_POST['sub_mod']))
				{
					if( 'inlist'==$_POST['sub_mod'] )
					{
						$aid = intval($_POST['aid']);
						$act_info = $db->find( 'activities' , array( 'aid'=>$aid ,'status' =>1),array('title','hoster','type','time_last'));
						if( !$act_info)
						{
							$info_msg = '活动选择不合理 (请检查是否存在此活动！)！';
						}else if( isset($_POST['time_last'])&&is_numeric( $_POST['time_last'])){
							$time_last = intval( $_POST['time_last']);
							if( $time_last > $act_info['time_last'])
							{
								$info_msg = '你输入的时长超出了活动的总时长！请确认！';
							}else{
								$data = array(
									'uid'=>$core->user['uid'],
									'aid'=>$aid,
									'title'=>$act_info['title'],
									'hoster'=>$act_info['hoster'],
									'hoster_name'=>$HOSTER[$act_info['hoster']],
									'type'=>$act_info['type'],
									'time_last'=>$time_last,
									'sub_time'=>time(),
									'status'=>0
								);
								
								//  不允许多次提交
								$sql = "SELECT * FROM `join` WHERE `aid`='{$aid}' AND `uid`='{$core->user['uid']}' AND ( `status`='0' OR `status`=1)";
								$res = $db->query( $sql);
								if($res){
									if($res->fetch_assoc())
										$info_msg = '提交失败！你已经提交过申请！';
									else if( $db->insert( 'join',$data))
									{
										$info_msg = '申请提交成功！';
									}else
									{
										$info_msg = '操作失败！数据库操作错误!';
									}
								}else{
									$info_msg = '操作失败！数据库操作错误!';
								}
							}
						}else{
							$info_msg = '请输入数字的活动时长。';
						}
						
					}else if('other'==$_POST['sub_mod']){
						if( empty( $_POST['title']))
						{
							$info_msg = '请输入活动标题！';
						}else if( empty($_POST['hoster'])){
							$info_msg = '请选择活动主办方！';
						}else if( empty($_POST['time_last'])){
							$info_msg = '请输入活动时长！';
						}else if( !is_numeric($_POST['time_last'])){
							$info_msg = '活动时长应为数字！';
						}else if( empty($_POST['type'])){
							$info_msg = '请选择活动类型！';
						}else{
							 $title = $db->escape( $_POST['title']);
							 $hoster = intval( $_POST['hoster']);
							 $time_last = intval( $_POST['time_last']);
							 $type= intval( $_POST['type']);
							 
							$hoster_name = NULL ;
							
							if( -1 == $hoster){
								if(isset($_POST['hname']))
								{
									$hoster_name = $db->escape($_POST['hname']);
								}else{
									$info_msg = '请输入主办方的名称。';
								}
							}else if( isset( $HOSTER[$hoster])){
								$hoster_name = $HOSTER[$hoster];
							}
							
							 if( !isset($INTENTION_NAMES[$type])){
								$info_msg = '不是有效的活动类型。';
							 }else if(  NULL == $hoster_name ){
								$info_msg = '没有相应的活动组织者的信息！';
							 }else{
								$data = array(
										'uid'=>$core->user['uid'],
										'aid'=>'-0000001',
										'title'=>$title,
										'hoster'=>$hoster,
										'hoster_name'=>$hoster_name,
										'type'=>$type,
										'time_last'=>$time_last,
										'sub_time'=>time(),
										'status'=>0
								);
								 // 不允许多次提交
								$sql = "SELECT * FROM `join` WHERE `title`='{$title}' AND `uid`='{$core->user['uid']}' AND ( `status`='0' OR `status`=1)";
								$res = $db->query( $sql);
								if($res){
									if($res->fetch_assoc())
										$info_msg = '提交失败！你已经提交过申请！';
									else if( $db->insert( 'join',$data))
									{
										$info_msg = '申请提交成功！';
									}else
									{
										$info_msg = '操作失败！数据库操作错误!';
									}
								}else{
									$info_msg = '操作失败！数据库操作错误!';
								}
							 }
						}
					}
				}else{
					$info_msg = '请选择提交活动的范围！是否是已发布活动。';
				}
			}
			$def_hoster = 1 ;
			$def_act = array();
			$time = time();
			// $time -= 3600*24*40;// 须在活动结束40天内提交认证
			$sql = "SELECT `aid`,`title` FROM `activities` WHERE `hoster` = '{$def_hoster}'  AND `status`='1' ORDER BY `update` DESC  LIMIT 40;  ";
			$res = $db->query( $sql);
			if( !$res){
				$def_act = array( '0'=>'近期没有活动');
			}else{
				while( $row = $res->fetch_assoc())
				{
					$def_act[$row['aid']] = $row['title'];
				}
			}
			if( !$def_act)
				$def_act = array( '0'=>'近期没有活动');
				
			$method = 'joinsub.htm'; //表单用ajax提交	另php处理
			$smarty->assign( 'def_hoster', $def_hoster);
			$smarty->assign( 'def_act', $def_act);
			$smarty->assign( 'info_msg', $info_msg);
		}else if ($m == 4){
			if( isset($_GET['ajax'])){
				$ajax = intval( $_GET['ajax']);
				if(1==$ajax){
					if( isset($_GET['j_id']) && is_numeric( $_GET['j_id']))
					{
						$j_id = intval( $_GET['j_id']);
						if( $msg = $db->find( 'message', array( 'record_id'=>'j'.$j_id)))
						{
							echo $msg['content'];
						}else{
							echo '0';
						}
					}
				}
				exit(0);
			}
			$method = 'jlist.htm';
			/*
			//按照参与活动读取
			$sql = "SELECT j.join_id,j.aid, j.title,j.time_last,j.type,j.hoster, j.sub_time, j.status, h.hoster_name 
					FROM `join` j LEFT JOIN `hoster` h 
					ON j.hoster = h.hoster_id 
					WHERE j.`uid`={$core->user['uid']} LIMIT 50";*/
			$sql = "SELECT `join_id`, `aid`, `title`, `time_last`, `type`, `hoster`, `hoster_name`,`sub_time`, `status` 
						FROM `join`
						WHERE `uid`='{$core->user['uid']}'
						LIMIT 60 ;";
			if( $res = $db->query( $sql))
			{
				$i = 0;
				while( $row =  $res->fetch_assoc())
				{
					foreach( $row as $k=>$v)
					{
						$list[$i][$k] = $v;
					}
					$list[$i]['time'] = date( 'Y-m-d' , $list[$i]['sub_time']);
					$i++;
				}
			}else{
				$list = array();
			}

			$smarty->assign( 'STATUS', $STATUS);
		}
		
		$smarty->assign('list',$list);
	}else{		//某个活动信息
		$info_msg = '';
		
		// 读取活动的相关信息
		$act = array();
		if($aid < 0){
			$info_msg = '该活动不存在！';
		}else{
			$temp = $db->find( 'activities', array('aid'=>$aid));
			if( $temp)
			{
				$act = $temp;
				$act['update'] = date( 'Y-m-d H:i:s',$act['update']);
				$act['time_beg'] = date( 'Y-m-d',$act['time_beg']);
				$act['time_end'] = date( 'Y-m-d',$act['time_end']);
				$act['time_apply_end_str'] = date( 'Y-m-d',$act['time_apply_end']);
			}else{
				$info_msg = '该活动不存在！';
			}
		}
		
		// 如果申请参与
		if(empty($act))
		{
		}
		else if( isset($_GET['apply']) && 1==$_GET['apply'])
		{
			if( $core->user['adminid'] == 0){
				header('location:index.php?a=login');
			}else if( $core->user['adminid'] < 3){
				$info_msg = '你是未审核用户，不能申请活动！';
			}else if( $core->user['adminid'] > 5){
				$info_msg = '管理组请不要执行此操作！';
			}else if( time()>$act['time_apply_end'])
			{
				$info_msg = '报名已结束！';
			}
			else
			{
				$data=array(
					'uid'=>$core->user['uid'],
					'aid'=>$aid
				);
				$conflicte =  $db->select( 'apply',$data);
				if(!$conflicte){
					// 判断是否报名过同组别的其他活动
					$r = $db->query("SELECT `act_group_id` FROM `activities` WHERE `aid`='{$aid}' ");
					$row = mysqli_fetch_row($r);
					$group_id = $row[0];
					if(empty($group_id) || $group_id == 0)
						$group_conflicte = false;
					else
					{
						$r = $db->query("SELECT `apply`.`aid` FROM `apply` 
									LEFT JOIN `activities` USING(aid) 
									WHERE `apply`.`uid`='{$core->user['uid']}'
										AND `activities`.`act_group_id`='{$group_id}' ");
						$group_conflicte = mysqli_fetch_row($r);
					}
					if(!$group_conflicte )
					{
						$data['time'] = time();
						$data['status'] = 0;
						
						if(!$db->insert( 'apply',$data)){
							$info_msg='申请提交失败！原因：数据库操作失败！';
						}else{
							$info_msg = '申请已提交！请等待审核！';
						}
					}
					else
					{
						$info_msg = '你已经申请过同组别的其他活动！';
					}
				}else{
					$info_msg = '你已经提交过申请！';
				}
			}
		}
		
		$method='adetail.htm';
		$smarty->assign( 'modify',false);
		$smarty->assign( 'act', $act);
		$smarty->assign( 'info_msg', $info_msg);
	}
	$smarty->assign( 'HOSTER' , $HOSTER);
	$smarty->assign( 'INTENTION_NAMES', $INTENTION_NAMES);
	$smarty->assign('leftmenu',$core->leftmenu['activities']);
	$smarty->assign('title','志愿活动 - '.SYSTEM_NAME);
	$smarty->display($method);
?>
