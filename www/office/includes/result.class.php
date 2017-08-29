<?

/**
 * 封装 AJAX 返回数据的类
 * Author: Rex
 */

require_once ROOT_PATH . 'hacking.php';
require_once ROOT_PATH . 'includes/db.class.php';

class Result {
	public static $return;
	public static function success($data = null) {
		self::$return = ['status' => AJAX_SUCCESS];
		$data && self::$return['data'] = $data;
		self::send();
	}
	public static function error($msg = null) {
		self::$return = ['status' => AJAX_ERROR];
		$msg && self::$return['msg'] = $msg;
		self::send();
	}
	public static function jump($url = null) {
		self::$return = ['status' => AJAX_JUMP];
		$url && self::$return['url'] = $url;
		self::send();
	}
	public static function send() {
		header('Content-type: application/json');
		!self::$return && self::$return = [];
		echo json_encode(self::$return, JSON_UNESCAPED_UNICODE);
		exit();
	}
}
