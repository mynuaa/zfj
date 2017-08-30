<?php
/**
 *	 global : v
 *	声明全局变量v
 *	用户状态及信息
 *	uid=0 表示未登录
 */
	session_start();
	$_G = array(
		'uid' => 0,
		'username' => '',
		'mail' => '',
		'call' => '',
		'state' => '',
		'sid' => '',
		'gid' => ''
	);
	global $_G;
	if (isset($_COOKIE['id']))
	{
		$session_id = $_COOKIE['id'];
		session_id($session_id);
		$_G['uid'] = $_SESSION['uid'];
		$_G['username']=$_SESSION['username'];
		$_G['mail']=$_SESSION['mail'];
		$_G['call']=$_SESSION['call'];
		$_G['state']=$_SESSION['state'];
		$_G['sid']=$_SESSION['sid'];
		$_G['gid']=$_SESSION['gid'];
	}
?>