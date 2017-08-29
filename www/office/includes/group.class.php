<?

/**
 * 用户组的权限列表
 * Author: Rex
 */

require_once ROOT_PATH . 'hacking.php';
require_once ROOT_PATH . 'includes/user.class.php';

class Group {
	public static $gid;
	public static $gname;
	public static function getName($group) {
		if ($group == 1) return '系统管理员';
		return $GLOBALS['role']['department'][$group & 0xffff0000] . $GLOBALS['role']['position'][$group & 0xffff];
	}
	public static function is($role) {
		if (self::$gid == NULL) return false;
		if (self::$gid == 1) return true;
		$result = true;
		if (($role & 0xffff0000) != 0 && (($role & 0xffff0000) & (self::$gid & 0xffff0000)) == 0) return false;
		if (($role & 0xffff) != 0 && (($role & 0xffff) & (self::$gid & 0xffff)) == 0) return false;
		return $result;
	}
}
