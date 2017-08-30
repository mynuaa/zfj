<?php

	if(!defined('VOLUNTEER')) exit('Access Denied');
	include './common/common.php';

	if (isset($_GET['json']) && $_GET['json'] == 1) {
		ini_set('display_errors', 'On');
		error_reporting(E_ALL);
		if (isset($_GET['stu_num']) && $_GET['stu_num'] != '') {
			$uid = intval($db->find('user', ['stu_num' => $_GET['stu_num']], ['uid'])['uid']);
		}
		else if (isset($_GET['uid']) && $_GET['uid'] != '') {
			$uid = intval($_GET['uid']);
		}
		else die(json_encode(['error' => 'wrong uid or stu_num']));
		$core->user = ['uid' => $uid];
		$u_info = $db->find('user', ['uid' => $uid], ['name', 'stu_num', 'act_time', 'adminid']);
		if (empty($u_info)) {
			$core->user = [
				'uid' => '0',
				'name'=>'0',
				'stu_num' => '0',
				'adminid' => '0',
				'act_time'=> '0'
			];
		}
		else {
			$core->user['name'] = $u_info['name'];
			$core->user['stu_num'] = $u_info['stu_num'];
			$core->user['adminid'] = $u_info['adminid'];
			$core->user['act_time'] = $u_info['act_time'];
		}
		$json = true;
	}
	else $json = false;
	if (!$json) {
		if($core->user['uid'] == 0) {
			mentionMsg("./index.php?a=login", '在登录之前不能进行此操作。');
		}
		else if($core->user['adminid'] < 3) {
			mentionMsg("./index.php?a=selfinfo", '你当前的权限不能进行此操作。');
		}
	}
	$U['name'] = $core->user['name'];
	$U['stu_num'] = $core->user['stu_num'];
	$U['act_time'] = $core->user['act_time'];

	if (!$json) {
		// 如果 主办方是超级管理员的 hoster_id 即为校级认证，约定值为 1
		$findBigBoss = $db->find('user',array('adminid'=>9),array('uid'));
		$isBigBoss = -1;
		if( $findBigBoss)
		{
			$findBigBossHID = $db->find('hoster',$findBigBoss,array('hoster_id'));
			$isBigBoss = $findBigBossHID['hoster_id'];
		}
		if(!$isBigBoss)
			$isBigBoss = -1;
	}

	$A_LIST = array();
	$sql = "SELECT `title`,`type`,`time_last`,`hoster`,`hoster_name` FROM `join` WHERE `uid`='{$core->user['uid']}' AND `status` = 1 ;";
	$res = $db->query( $sql);
	$i = 0;
	if( $res)
	{
		while( $row =  $res->fetch_assoc())
		{
			foreach( $row as $k=>$v)
			{
				$A_LIST[$i][$k]=$v;
			}
			if (!$json) $A_LIST[$i]['r_er'] = ( $A_LIST[$i]['hoster'] == $isBigBoss )?1:2;
			$i++;
		}
	}
	$U['times'] = $i;

	$sql = "SELECT SUM(`time_last`) AS `act_time` FROM `join` WHERE `uid`='{$core->user['uid']}' AND `status` = 1 LIMIT 1";
	$U['act_time'] = $db->query($sql);
	$U['act_time'] = $U['act_time']->fetch_assoc();
	$U['act_time'] = $U['act_time']['act_time'];

	if ($json) {
		$return = [
			'u' => $U,
			'alist' => $A_LIST
		];
		echo json_encode($return, JSON_UNESCAPED_UNICODE);
	}
	else {
		$smarty->assign( 'U', $U);
		$smarty->assign( 'A_LIST', $A_LIST);
		$smarty->assign( 'INTENTION_NAMES', $INTENTION_NAMES);
		$method='reconize.htm';
		error_reporting(7);
		$smarty->assign('title','认证信息 - '.SYSTEM_NAME);
		$smarty->display($method);
	}

?>
