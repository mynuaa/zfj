<?php
header('Content-type: application/json');
require_once '../config/config.inc.php';
require_once '../config/db.inc.php';
require_once '../class/Db.class.php';

require_once '../config/config_ucenter.inc.php';
require_once '../uc_client/client.php';
require_once '../class/core.class.php';
$core = new core() ;
$db = new db($dbset);
unset($dbset);
require '../smarty/Smarty.class.php';
function usrverify($stuid, $password) {
	$url = "http://ded.nuaa.edu.cn/NetEAn/User/check.asp";
	$post = "user=" . $stuid . "&pwd=" . $password;
	$cookie = tempnam('/tmp', 'MYAUTH_');
	$curl = curl_init();
	curl_setopt_array($curl, [
		CURLOPT_URL => $url,
		CURLOPT_POST => 1,
		CURLOPT_POSTFIELDS => $post,
		CURLOPT_COOKIEJAR => $cookie,
		CURLOPT_RETURNTRANSFER => 1,
	]);
	curl_exec($curl);
	curl_setopt_array($curl, [
		CURLOPT_COOKIEFILE => $cookie,
		CURLOPT_REFERER => 'http://ded.nuaa.edu.cn'
	]);
	$response = curl_exec($curl);
	curl_close($curl);
	return (strstr($response, 'switch (0){') != false);
}
function dedverify($username, $password) {
	$username = urlencode($username);
	$password = urlencode($password);
	return (
		(preg_match("/(^7020|^LZ)/i", $username) && hrverify($username, $password)) ||
		(preg_match("/(^SX|^SY|^SZ|^BX)/i", $username) && gsmverify($username, $password)) ||
		usrverify($username, $password)
	);
}
function qxverify($uid, $code) {
	$url = "http://nuaaqingxie.applinzi.com/index.php/mobile/xhm/verify_to_zfj/?";
	$common_str = 'zfjxhm';
	$verify = md5($uid . $common_str . $code);
	$url = $url . 'xhmid=' . $uid;
	$url = $url . '&code=' . $code;
	$url = $url . '&verify=' . $verify; 
	$cookie = tempnam('/tmp', 'MYAUTH_');
	$curl = curl_init();
	curl_setopt_array($curl, [
		CURLOPT_URL => $url,
		CURLOPT_COOKIEJAR => $cookie,
		CURLOPT_RETURNTRANSFER => 1,
	]);	
	$response = curl_exec($curl);
	curl_close($curl);
	return ($response);
}
$smarty = new Smarty();
$smarty->setTemplateDir('../templates/');
$smarty->setCompileDir('../templates_c/');
$smarty->setConfigDir('../configs/');
$smarty->setCacheDir('../cache/');
$smarty->debugging = false;
$smarty->caching = false;
$content = file_get_contents('php://input');
$code = $_POST['code'];
$username = $_POST['username'];
$password = $_POST['password'];
switch ($_POST['type']) {
	case 'ded':
		if(dedverify($username,$password)){
			/*$uid = $core->user['uid'];
			$sql = "select * from user where uid='{$uid}'";
			$_user = $db->query($sql);
			$_user = $_user->fetch_array();*/
			if(mysqli_connect_error()) {
				echo "fail";
			}
			else {
				$uid = $db->find('user',array( 'stu_num'=>$username),array('uid'));
				if(count($uid) > 0){
					$uid = $uid['uid'];
					$result = qxverify($uid,$code);
					$result = json_decode($result,true);
					if($result['errcode'] == 0) {
						header("Location: http://localhost/zhifeiji/xiaohongmao/check/success.html");
					}
					/*< ?php  
					$url = "http://bbs.lampbrother.net";  
					echo "< script language='javascript' 
					type='text/javascript'>";  
					echo "window.location.href='$url'";  
					echo "< /script>";  
					?> */
					else {
						echo $result['errmsg'];
						header("Location: http://localhost/zhifeiji/xiaohongmao/check/error.html");
					}
				}
			}
		}
		else {
					echo "教务处认证失败";
				}
		break;
	
	case 'zfj':
		header("Location: http://bbs.lampbrother.net");
		break;
	default:
		header("Location: http://bbs.lampbrother.net"); 
}

