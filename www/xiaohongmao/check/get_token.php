<?php
header('Content-type: application/json;charset=utf-8');
(!isset($_POST['app_id']) || !isset($_POST['app_secret'])) && die();
require_once '../config/config.inc.php';
require_once '../config/db.inc.php';
require_once '../class/Db.class.php';
$db = new db($dbset);
$true_app_id = '15586';
$true_app_secret = 'b8869363f2bb9d58a2bafe3ff0607922';
$app_id = $_POST['app_id'];
$app_secret = $_POST['app_secret'];
if($app_id == $true_app_id && $app_secret == $true_app_secret) {
	$time = time();
	$token = md5($time + $app_id + $app_secret);
	$data = array('app_id'=>$app_id,
			'app_secret'=>$app_secret,
			'access_token'=>$token,
			'begin_time'=>$time);
	$condition = array('app_id'=>$app_id);
	$result = $db->update('token',$data,$condition);
	$return = array('msg' => 'success', 
			'access_token' => $token);
	echo json_encode($return);
}
else {
	die();
}

