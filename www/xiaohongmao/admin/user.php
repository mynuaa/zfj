<?php
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
// 权限控制
if($core->user['adminid'] != 9)
	exit('LIMIT !');

include_once('./common/common.php');
	// 用户UID，个人信息查询项
	$uid = 0;
	if(!empty($_GET['uid']) && is_numeric($_GET['uid']))
	{
		$uid = intval($_GET['uid']);
	}
	// 组织者ID信息
	$h_id = 0;
	if (isset($_GET['h_id']) && is_numeric($_GET['h_id'])){
		$h_id = intval($_GET['h_id']);
	}

	// 当前页码在数据库中的条数
	$pageno = 1;
	$pagesize = 10;
	if(isset($_GET['p']) && is_numeric($_GET['p'])){
		$pageno = intval($_GET['p']);
	}
	// 获取当前页开始的行
	$pageBegin = $pagesize * ($pageno-1);
	$method = 'userlist.htm';
	if($uid!=0){
		// 优先处理ajax
		if(isset($_GET['ajax'])){
			if('resetpsw' == $_GET['ajax']){
				if($db->update('user',array('password'=>md5('mynuaa')),array('uid'=>intval($_GET['uid']))))
				{
					echo '1';
				}else{
					echo '数据库操作失败！';
				}
			}else{
				echo 'No this Method !';
			}
			exit(0);
		// ajax 情况处理结束
		}
		if(isset($_GET['del']) && 1==$_GET['del']){
				if($uid == $core->user['uid'])
				{
					errorOut('你不能删除自己。');
				}
				$del_security = $db->find('user',array('uid'=>$uid),array('uid','adminid'));

				if($del_security['adminid']>=6)
				{
					errorOut('该用户为管理员，请先在高级用户页面取消他的管理身份。');
				}
				else
				{
					$byUid = array('uid'=>$uid);
					$delAction = $db->delete('user', $byUid) &&
						$db->delete('join',$byUid) &&
						$db->delete('apply',$byUid) ;
					if($delAction){
						mentionMsg('./index.php?a=user');
					}else{
						errorOut('操作失败！');
					}
				}
		}else if(isset($_GET['reconize']) && 1==$_GET['reconize']){ // 认证信息页
			$U = $db->find('user',array('uid'=>$uid),array('name','stu_num','act_time'));
			if(!$U){
				exit('不存在此用户，请检查你的链接！');
			}
			$A_LIST = array();
			$sql = "SELECT `title`,`type`,`time_last`,`hoster` FROM `join` WHERE `uid`='{$uid}' AND `status`='1' ;";
			$res = $db->query($sql);
			$i = 0;
			if($res)
			{
				while($row = $res->fetch_assoc())
				{
					foreach($row as $k=>$v)
					{
						$A_LIST[$i][$k]=$v;
					}
					// 如果 主办方是超级管理员的 hoster_id 即为校级认证，约定值为 1
					$findBigBoss = $db->find('user',array('adminid'=>9),array('uid'));
					$isBigBoss = -1;
					if($findBigBoss)
					{
						$findBigBossHID = $db->find('hoster',$findBigBoss,array('hoster_id'));
						$isBigBoss = $findBigBossHID['hoster_id'];
					}
					if(!$isBigBoss)
						$isBigBoss = -1;
					$A_LIST[$i]['r_er'] = ($A_LIST[$i]['hoster'] == $isBigBoss )?1:2;
					$i++;
				}
			}

			$sql = "SELECT SUM(`time_last`) AS `act_time` FROM `join` WHERE `uid`='{$uid}' AND `status` = 1";
			$t = $db->query($sql);
			$row = $t->fetch_assoc();
			$U['act_time'] = $row['act_time'];


			$U['times'] = $i;
			if($core->user['adminid']==9)
				$is_master = TRUE;
			$smarty->assign('MASTER', $is_master);
			$smarty->assign('U', $U);
			$smarty->assign('A_LIST', $A_LIST);
			$smarty->assign('INTENTION_NAMES', $INTENTION_NAMES);
			$method='reconize.htm';
		}else{ // 用户信息页
			$user = $db->find('user',array('uid'=>$uid));
			$user['birthday'] = date('Y-m-d' ,$user['birthday']);
			$user['update'] = date('Y-m-d h:i:s' , $user['update']);

			$intention = $user['intention'];
			$free_time = $user['free_time'];
			$intention_selected = array();
			$i = 1;
			while($intention)
			{
				if($intention & 1 == 1)
					$intention_selected[] = $i;
				$i++;
				$intention = $intention >> 1;
				if($i>30) // -- 防止意外
					break;
			}

			$free_time_selected =array();
			$i = 1;
			while($free_time)
			{
				if($free_time & 1 == 1)
					$free_time_selected[] = $i;
				$i++;
				$free_time = $free_time >> 1;
				if($i>30) // -- 防止意外
					break;
			}

			//按照申请活动读取
			$ap_list = array();
			$sql = "SELECT
				ap.apply_id,ac.aid,ac.title,ac.type,ac.time_beg,ac.time_last, ac.hoster,ap.status
				FROM `apply` ap LEFT JOIN `activities`ac USING(aid)
				WHERE ap.`uid`='{$uid}'
				LIMIT 10";
			if($res = $db->query($sql))
			{
				$i = 0;
				while($row = $res->fetch_assoc())
				{
					foreach($row as $k=>$v)
					{
						$ap_list[$i][$k] = $v;
					}
					$ap_list[$i]['time'] = date('Y-m-d' , $ap_list[$i]['time_beg']);
					$i++;
				}
			}else{
				$ap_list = array();
			}

			$smarty->assign('COLLEGE_NAMES',$COLLEGE_NAMES );
			$smarty->assign('NATION_NAMES',$NATION_NAMES );
			$smarty->assign('SEX',array(1=>'男','女'));

			$smarty->assign('intention_option', $INTENTION_NAMES);
			$smarty->assign('intention_selected', $intention_selected);
			$smarty->assign('free_time_option', $FREETIME_NAMES);
			$smarty->assign('free_time_selected', $free_time_selected);

			$smarty->assign('ap_list', $ap_list);
			$smarty->assign('STATUS', array(0=>'未审核',1=>'已审核', 5=>'未通过'));
			$smarty->assign('INTENTION_NAMES', $INTENTION_NAMES);

			$smarty->assign('_user',$user);
			$method = 'userinfo.htm';
		}
	}else if($h_id!=0){
		$info = '';

		$mod_security = $db->find('hoster',array('hoster_id'=>$h_id));
		if($mod_security['uid'] == $core->user['uid'])
		{
			$info = '你不能修改自己';
		}
		else if(!empty($_POST))
		{
			if(empty($_POST['modify']))
			{
				$info = '请选择要修改的项目！';
			}else{// 如果没有异常，即修改成功！
				$info = '修改成功！';
				switch($_POST['modify'])
				{
					case '1': // 修改 主办方名字
						if(!empty($_POST['hoster_name']))
						{
							$hoster_name=$db->escape($_POST['hoster_name']);
							if(!$db->update('hoster',array('hoster_name'=>$hoster_name),array('hoster_id'=>$h_id)) )
								$info='修改失败！';
							$hoster_info = $db->find('hoster',array('hoster_id'=>$h_id),array('uid'));
							// 取消原UID的权限至未审核账户
							if(!empty($hoster_info)){
								$db->update('user',array('name'=>$hoster_name),array('uid'=>$hoster_info['uid']));
							}
						}else{
							$info = '主办方名字不能为空！';
						}
						break;
					case '2': // 修改UID
						if(!empty($_POST['manage_uid']) && is_numeric($_POST['manage_uid'])){
							$uid = intval($_POST['manage_uid']);
							$hoster_info = $db->find('hoster',array('hoster_id'=>$h_id),array('hoster_name','uid'));

							if(!empty($hoster_info)){// 取消原UID的权限至未审核账户 | 2012-10-14： 加入限制条件 adminid=6,避免修改到超级管理员的账户
								$db->update('user',array('adminid'=>0),array('uid'=>$hoster_info['uid'] ,'adminid'=>6));
								// 更新新的UID的权限
								// 2012-10-14：bug, 应先查证新的UID 是否存在
								if($db->find('user',array('uid'=>$uid),array('uid')))
								{
									if(	$db->update('user',array('name'=>$hoster_info['hoster_name'],'adminid'=>6),array('uid'=>$uid))){
										if(!$db->update('hoster',array('uid'=>$uid),array('hoster_id'=>$h_id)))
											$info='UID修改失败！';
									}else{
										$info = '新的UID增加权限失败！';
									}
								}
								else
								{
									if(!$db->insert('user',array(
												'uid'=>$uid,
												'stu_num'=>'h_'.$uid,
												'name'=>$hoster_info['hoster_name'],
												'act_time'=>0,
												'adminid'=>6,
												'update'=> time()
												)))
									{
										$info = '该用户还不是本系统的用户，但是向本系统添加此UID失败。';
									}
								}
							}
						}else{
							$info='不合法的UID！';
						}
						break;

					case '3': // 修改管理帐号名字 （管理帐号名字一致，为英文数字）
						if(!empty($_POST['manage_name'])){
							$name = $db->escape($_POST['manage_name']);
							$hoster_info = $db->find('hoster',array('hoster_id'=>$h_id),array('uid'));
							if(!empty($hoster_info)){
								if(! $db->update('user',
										array('name'=>$name),
										array('uid'=>$hoster_info['uid'])
										))
								{
									$info='修改失败！';
								}
							}else{
								$info = '主办方信息为空！';
							}
						}
						break;
					default:
						$info='意外的操作！';
						break;
				}
			}
		}
		// -------- 初始化要显示的信息  ---------------
		$hoster_info = $db->find('hoster',array('hoster_id'=>$h_id));
		if(!$hoster_info ){
			$info = '没有相应的组织者信息！';
		}else{
			$hoster_manage = $db->find('user',array('uid'=>$hoster_info['uid']),array('name'));
			if(NULL !=$hoster_manage['name'])
			{
				$hoster_info['name']=$hoster_manage['name'];
			}else{
				$hoster_info['name'] = '';
			}
		}

		$smarty->assign('info', $info);
		$smarty->assign('hoster_info',$hoster_info);
		$method = 'hosteredit.htm';
	}else if(1==$m)
	{
		// 获取总条数
		$res = $db->query('SELECT COUNT(`uid`) AS t FROM `user` WHERE `adminid` < 6 ;');
		if($res)
		{
			$res_array = $res->fetch_assoc();
			$totalrows = $res_array['t'];
		}else{
			$totalrows = 0;
		}
		// 获取总页码
		$totalpage = ceil($totalrows/$pagesize );

		// 获取显示数据
		$list = array();
		$fileds = array('uid', 'name', 'stu_num','college','adminid','act_time');
		$exten = "WHERE `adminid`<'6' LIMIT {$pageBegin},{$pagesize} ";
		$list = $db->select('user', array(), $fileds, $exten);

		$smarty->assign('totalpage',$totalpage);
		$smarty->assign('pageno',$pageno);
		$smarty->assign('list', $list);
		$smarty->assign('toNAME', $ADMIN_NAMES);
		$smarty->assign('COLLEGE_NAMES',$COLLEGE_NAMES );
		$method = 'userlist.htm';
	}else if(2==$m){
		// -------------- ajax 相关项 -------------------
		if(isset($_GET['ajax']))
		{
			if(1==$_GET['ajax'])
			{
				if(isset($_GET['a_uid']) && is_numeric($_GET['a_uid']))
				{
					if($db->update('user', array('adminid'=>3),array('uid'=>intval($_GET['a_uid']))))
					{ // 返回正确状态
						exit('1');
					}else{ // 返回失败状态
						exit('0');
					}
				}else{ // 意外终止
					echo '不是有效的ID格式。';
				}
			}else if(2==$_GET['ajax']){
				if(isset($_POST['a_uid']) && is_numeric($_POST['a_uid']))
				{
					$a_uid = intval($_POST['a_uid']);
						$sql = "UPDATE `user` SET `adminid` = 2 WHERE `uid`='{$a_uid}' ;";
						if($db->query($sql )){
							$data = array('record_id'=>'u'.$a_uid ,
								'manage_uid'=>$core->user['uid'],
								'content' => $db->escape($_POST['reason'])
							);
							if($db->insert('message',$data)){
								echo '1';
							}else{
								echo '拒绝原因添加失败！';
							}
						}else{
							echo '数据库操作错误。';
						}
				}else{ // 意外终止
					echo '不是有效的ID格式。';
				}
			}else if(3==$_GET['ajax'])
			{
				if(isset($_GET['a_uid']) && is_numeric($_GET['a_uid']))
				{
					$a_uid = intval($_GET['a_uid']);
					if($db->delete('user', array('uid'=>$a_uid)))
					{
						echo 1;
					}else{
						echo '删除失败，数据库操作失败！';
					}
				}
			}
			exit();
		}// ------------- ajax 结束 ---------------------
		// 获取未审核用户数据
		$list = array();
		$fileds = array('uid', 'name', 'stu_num');
		$exten = " LIMIT {$pageBegin},{$pagesize} ";
		$list = $db->select('user', array('adminid'=>'1'), $fileds, $exten);
		// 输出
		$smarty->assign('list', $list);
		$method = 'usercheck.htm';
	}else if(3==$m){
		//操作用户
		$method = 'searchuser.htm';
		$list = array();
		if(!empty($_POST))
		{
			// 可搜索字段列表
			$condition = array();
			$key_field = array('stu_num'=>'stu_num', 'name'=>'name', 'sex'=>'sex','in_Year'=>'grade', 'nation'=>'nation', 'major'=>'major', 'college'=>'college');
			foreach($key_field as $k => $v)
			{
				if(getPostVar($k))
					$condition[$v] = $db->escape( getPostVar($k));
			}
			// intention free_time 字段
			$exten = '';
			if(!empty($condition))
				$exten .= ' AND ';
			else
				$exten .= 'WHERE ';
			// 意向值按规定样式保存
			$intention = getPostVar('intention');
			if(!empty($intention))
			{
				$intention = 0;
				$flag = array(1=>'true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true');
				foreach($_POST['intention'] as $temp)
				{
					$t = 1;
					$temp = intval($temp);
					if ($temp<17 && $temp>=1 && $flag[$temp]){
						$flag[$temp] = false;
						$intention += $t<<($temp-1);
					}
				}
				// 根据 db 类的实现原理构造
				//$condition["intention` & {$intention} = {$intention} AND `uid"] = 'uid';
				$exten .=" (`intention` & {$intention} = {$intention}) ";
			}
			$free_time = getPostVar('free_time');
			if(!empty($free_time))
			{
				$free_time = 0;
				$flag = array(1=>'true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true');
				foreach($_POST['free_time'] as $temp)
				{
					$t = 1;
					$temp = intval($temp);
					if ($temp<22 && $temp>=1 && $flag[$temp]){
						$flag[$temp] = false;
						$free_time += $t<<($temp-1);
					}
				}
				//$condition["free_time` & {$free_time} = {$free_time} AND `uid"] = '`uid`';
				if($exten != 'WHERE ') $exten .= ' AND ';
				$exten .=" (`free_time` & {$free_time} = {$free_time}) ";
			}
			$fileds = array('uid', 'name', 'stu_num','college','adminid','act_time');
			if($exten == 'WHERE ' || $exten == ' AND ') $exten = ' ';
			$exten .=' LIMIT 100 ;';
			$list = $db->select('user', $condition, $fileds, $exten);
			if(!$list)
				$list = array();
			$smarty->assign('toNAME', $ADMIN_NAMES);
			$smarty->assign('COLLEGE_NAMES',$COLLEGE_NAMES );
			$smarty->assign('totalpage',1);
			$smarty->assign('pageno',1);
			$smarty->assign('list',$list);
		}

	}else if(4==$m){
		if(isset($_GET['ajax']))
		{
			if('1'==$_GET['ajax']){
					if(isset($_GET['d_h_id']) && is_numeric($_GET['d_h_id'])){
						$d_h_id = intval($_GET['d_h_id']);
						$h_uid = 0;
						if($h_uid = $db->find('hoster',array('hoster_id'=>$d_h_id),array('uid'))){
							$h_uid = $h_uid['uid'];

							if($h_uid == $core->user['uid']){
								echo '不能删除最高管理员。';
							}else if($db->delete('hoster',array('hoster_id'=>$d_h_id)))
							{
								if($db->delete('user',array('uid'=>$h_uid ))){
									echo '1';
								}else{
									echo '用户记录部分删除失败。';
								}
							}else{
								echo '操作失败，高级账户删除失败！';
							}
						}else{
							echo '没有找到相应高级用户记录。';
						}
					}else{
						echo 'ID不规范';
					}
			}

			exit('');
		}
		$info = '';
		$list = array();

		$res=$db->query("SELECT h.hoster_id, h.hoster_name, h.uid,u.name FROM `hoster` AS h LEFT JOIN `user` as u USING (uid);");
		while($row = $res->fetch_assoc())
		{
			if($row['uid'] != $core->user['uid'])
			{
				$list[]=$row;
			}
		}

		if(!empty($_POST))
		{
			$host_name = getPostVar('host_name');
			if(!$host_name)
			{
				errorOut('组织名称不能为空！');
			}
			if(strlen($host_name)>40)
			{
				errorOut('请把组织者名字缩减到40个字符以内！');
			}
			$uid = getPostVar('manage_uid');
			if(!$uid || !is_numeric($uid)){
				errorOut('请输入数字的管理者 UID ！');
			}
			$uid = intval($uid);
			// 禁止修改管理员自己
			if($uid == $core->user['uid'])
				errorOut('禁止对超级管理员进行此操作！');

			$isExistHoster= $db->find('hoster',array('hoster_name'=>$host_name));
			if($isExistHoster)
			{
				errorOut('已经存在此管理者。');
			}
			$isExistZfj = uc_get_user($uid, TRUE);
			$isExistHere = $db->find('user', array('uid'=>$uid) ,array('uid'));
			$insert = array('uid'=> $uid ,'hoster_name'=>$host_name );
			if(0 == $isExistZfj)
			{
				errorOut('这个UID不是有效的纸飞机用户。');
			}
			elseif(!$db->insert('hoster',$insert))
			{
				errorOut('添加失败！原因：数据库操作失败！');
			}
			else
			{
				if($isExistHere)
				{
					if(! $db->update('user',array('name'=>$host_name ,'adminid'=>6,'update'=> time()),array('uid'=>$uid)))
					{
						errorOut("不能对UID为{$uid}的用户赋予管理权限！");
					}
					else
					{
						$info = "组织者[{$host_name}]，管理帐号[{$uid}]添加成功！";
					}
				}
				else
				{
					$insert_user_here = array(
						'uid'=>$uid,
						'stu_num'=>'hn_'.$uid,
						'name'=>$host_name,
						'act_time'=>0,
						'adminid'=>6,
						'update'=> time()
						);
					if(!$db->insert('user',$insert_user_here ))
					{
						errorOut("UID为{$uid}的用户在本地添加失败！");
					}
					else
					{
						$info = "组织者[{$host_name}]，管理帐号[{$uid}]添加成功！";
					}
				}
			}

		}// POST 数据处理完成
		$smarty->assign('info',$info);
		$smarty->assign('list', $list);
		$method = 'hoster.htm';
	}else if($m == 5){
		$method = 'extend.htm';
		if(isset($_GET['ajax']) && $_GET['ajax']==1){
			if(isset($_GET['total']) && isset($_GET['status']) && is_numeric($_GET['total'])){
				$R = array('sta'=>'continue','total'=>1,'rest'=>1);
				$per_time = 100; // 每次核对100个用户

				$total = intval($_GET['total']);
				if('new'==$_GET['status']){
					$sql = 'CREATE TABLE IF NOT EXISTS `tempforcheckcredits`
							AS (SELECT `uid` FROM `user` WHERE `adminid`=3)';
					if($db->query($sql)){
						$qr = mysqli_fetch_row($db->query('SELECT count(*) FROM `tempforcheckcredits` '));
						$R['rest'] = $R['total']=$qr[0];
						$R['sta'] = 'continue';
					}
					else{
						$R['sta'] = 'error';
					}
				}
				else if('continue' == $_GET['status']){
					$R['total'] = $total;
					$sql = "SELECT `uid` FROM `tempforcheckcredits` LIMIT {$per_time} ";
					if($qr = $db->query($sql)){
						$uids = array();
						while($row = mysqli_fetch_row($qr))
							$uids[] = $row[0];
						foreach($uids as $uid){
							$sql = "SELECT SUM(`time_last`)
									FROM `join`
									WHERE `uid`='{$uid}'
										AND `status`='1' ";
							$qr = $db->query($sql);
							$row = mysqli_fetch_row($qr);
							$credit = $row[0];
							$sql = "UPDATE `user`
									SET `act_time`='{$credit}'
									WHERE `uid`='{$uid}' ";
							$db->query($sql);
							$sql = "DELETE FROM `tempforcheckcredits`
									WHERE `uid`='{$uid}' ";
							$db->query($sql);
						}

						$qr = mysqli_fetch_row($db->query('SELECT count(*) FROM `tempforcheckcredits` '));
						$R['rest'] = $qr[0];
						if($R['rest']>0)
							$R['sta'] = 'continue';
						else{
							$sql = 'DROP TABLE `tempforcheckcredits` ';
							$db->query($sql);
							$R['sta'] = 'done';
						}
					}
					else{
						$R['sta'] = 'error';
					}
				}

				echo json_encode($R);
			}
		exit();
		}

	}else{
		$method='404.htm';
	}

	// 处理模板
	if($smarty->templateExists("admin/{$method}"))
		$method = "admin/{$method}";
	$smarty->assign('leftmenu',$core->leftmenu['user']);
	$smarty->assign('title','用户管理 - '.SYSTEM_NAME );
	$smarty->display($method);
?>
