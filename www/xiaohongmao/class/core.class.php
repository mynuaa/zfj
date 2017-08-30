<?php

//  adminid说明：
//		0 =>  游客
//		1 =>  纸飞机用户
//		2 =>  补充过信息的用户
//  	3 =>  注册且审核通过用户
//  	6 =>  学院管理员
//  	9 =>  [最高管理员]
//  	其他 =>  预留
// ----------------------
class core {
	var $init = false;
	var $user = array();
	var $menu = array();
	var $leftmenu = array();

	function __construct(){
		$this->init_config();
		$this->init_session();
		$this->init_user();
		$this->init_menu();
		$this->init = true;
	}
	function init_config(){
		global $config;
		$this->config = $config;
		$this->checkwechat();
	}
	function checkwechat() {
        if (!preg_match('/micromessenger/i', $_SERVER['HTTP_USER_AGENT'])) return;
        if (isset($_COOKIE['myauth_uid'])) return;
        if (isset($_GET['code'])) {
            // 获取openid
            $result = file_get_contents("https://api.weixin.qq.com/sns/oauth2/access_token?appid=wxa04c7656484a07d2&secret=66fe85f09de7ce2fac6d11e075886686&code={$_GET['code']}&grant_type=authorization_code");
            $result = json_decode($result, true);
            $openid = json_encode($result['openid']);
            // 处理绑定/登录
            $user = file_get_contents("http://my.nuaa.edu.cn/sso/?action=getuserbyopenid&openid={$openid}");
            $user = json_decode($user, true);
            $arr = ['uid' => $uid];
            setcookie('myauth_uid', $this->my_encrypt(json_encode($arr)), time() + 3600 * 10000, '/', NULL, NULL, true);
        }
        else {
            // 跳到授权页面
            header('Location: https://open.weixin.qq.com/connect/oauth2/authorize?appid=wxa04c7656484a07d2&redirect_uri=' . rawurlencode("http://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}") . '&response_type=code&scope=snsapi_base&state=mynuaa#wechat_redirect');
            exit();
        }
    }
	function my_encrypt($str, $appid = '') {
		if ($appid) $appid .= '_';
		$public_key = openssl_pkey_get_public(file_get_contents(MYAUTH_CERT_PATH . "/{$appid}public_key.pem"));
		if (!openssl_public_encrypt($str, $encrypted, $public_key)) return false;
		return base64_encode($encrypted);
	}
	function my_decrypt($str, $appid = '') {
		if ($appid) $appid .= '_';
		$encrypted = base64_decode($str);
		$private_key = openssl_pkey_get_private(file_get_contents(MYAUTH_CERT_PATH . "/{$appid}private_key.pem"));
		if (!openssl_private_decrypt($encrypted, $str, $private_key)) return false;
		return $str;
	}
	function get_pubkey_for_js() {
		return trim(file_get_contents(MYAUTH_CERT_PATH . "/js_public_key.dat"));
	}
	function getuid() {
		if (!($uid = $this->my_decrypt($_COOKIE['myauth_uid']))) {
			setcookie('myauth_uid', '', time() - 3600);
			return false;
		}
		if (!$uid) return false;
		$uid = json_decode($uid, true);
		$uid = intval($uid['uid']);
		return $uid;
	}
	function init_session() {
		$uid = $this->getuid();
		if (empty($_COOKIE['myauth_uid']) || !$uid) {
			$this->user = array('uid' => 0);
		}
		else {
			$this->user = array('uid' => intval($uid));
		}
	}
	function init_user(){
		global $db;
		if($this->user['uid'] && is_numeric($this->user['uid'])) {
			$uid = intval($this->user['uid']);
			$u_info = $db->find( 'user',
				array('uid'=>$uid),
				array('name','stu_num' ,'act_time','adminid')
			);
			if ( empty($u_info)){
				$this->user['name'] = '[未填写]';
				$this->user['stu_num'] = '0';
				$this->user['adminid'] = '0';
				$this->user['act_time'] = '0';
			}else{
				$this->user['name'] = $u_info['name'];
				$this->user['stu_num'] = $u_info['stu_num'];
				$this->user['adminid'] = $u_info['adminid'];
				$this->user['act_time'] = $u_info['act_time'];
			}
		}else{
			$this->user = array(
				'uid' => '0',
				'name'=>'0',
				'stu_num' => '0',
				'adminid' => '0',
				'act_time'=> '0'
			);
		}
	}
	function init_menu() {
		if ($this->user['adminid'] <= 5) {
			$this->menu = $this->config['menu'];
			$this->leftmenu = $this->config['leftmenu'];
		}
		else if ($this->user['adminid'] <= 8) {
			$this->menu = $this->config['menuM'];
			$this->leftmenu = $this->config['leftmenuM'];
		}
		else if (9 == $this->user['adminid']) {
			$this->menu = $this->config['M'];
			$this->leftmenu = $this->config['LM'];
		}
	}
}
