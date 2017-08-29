<?

/**
 * 微信+办公系统的用户类
 * Author: Rex
 */

require_once ROOT_PATH . 'hacking.php';
require_once ROOT_PATH . 'includes/db.class.php';

class User {
	public static $uid;
	public static $username;
	public static $group;
	public static $realname;
	public static $mobile;
	// 获取用户信息
	public static function login() {
		if (isset($_COOKIE['myauth_info'])) {
			// 若发现登录凭证
			$_SESSION['access_token'] = $_COOKIE['myauth_info'];
			setcookie('myauth_info', '', time() - 3600);
			$oauth = file_get_contents(CURL_HOST . '/sso/?page=oauth&access_token=' . $_SESSION['access_token'] . '&uid');
			$oauth = json_decode($oauth, true);
			$result = DB::getOne("SELECT * FROM `user` WHERE `user_id` = " . intval($oauth['uid']));
			// 设置用户组
			Group::$gid = $result['group'];
			Group::$gname = Group::getName(Group::$gid);
			// 判断是否有权限进入系统
			if ($result) {
				self::$uid = $_SESSION['user']['uid'] = $result['user_id'];
				self::$username = $_SESSION['user']['username'] = $result['username'];
				self::$realname = $_SESSION['user']['realname'] = $result['realname'];
				self::$mobile = $_SESSION['user']['mobile'] = $result['mobile'];
				self::$group = $_SESSION['user']['group'] = $result['group'];
			}
			else {
				self::$uid = 0;
				self::$username = '';
				self::$realname = '';
				self::$mobile = '';
				self::$group = 0;
				header('Content-type: text/html; charset=utf-8');
				alertAndDie('你没有权限进入办公系统:(');
			}
		}
		else if (isset($_SESSION['user'])) {
			// 若未发现登录凭证，但有设置过session
			self::$uid = $_SESSION['user']['uid'];
			self::$username = $_SESSION['user']['username'];
			self::$realname = $_SESSION['user']['realname'];
			self::$mobile = $_SESSION['user']['mobile'];
			self::$group = $_SESSION['user']['group'];
			Group::$gid = self::$group;
			Group::$gname = Group::getName(Group::$gid);
		}
		else {
			// 若未发现登录凭证且未设置session
			self::$uid = 0;
			self::$username = '';
		}
	}
	// 判断用户是否登录
	public static function isLogin() {
		return (self::$uid > 0);
	}
	// 判断是否是超级管理员
	public static function isAdministrator() {
		return (self::$group == 1);
	}
	// 获取用户的用户组
	public static function getGroup($username = null) {
		if ($username == null) $username = self::$username;
		$sql = "SELECT `group` FROM `user` WHERE `username` = '{$username}' UNION SELECT 0 LIMIT 1";
		$group = DB::getOne($sql, 'group');
		return $group;
	}
}
