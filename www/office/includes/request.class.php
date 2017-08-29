<?

/**
 * 封装 AJAX 传入数据的类
 * Author: Rex
 */

require_once ROOT_PATH . 'hacking.php';
require_once ROOT_PATH . 'includes/db.class.php';

class Request {
	public static $body;
	public static $pager;
	public static function initialize() {
		if ($_SERVER['REQUEST_METHOD'] != 'GET') {
			self::$body = [];
			$param = file_get_contents('php://input');
			$param = json_decode($param, true);
			$param = addslashes_deep($param);
			if (is_array($param)) {
				foreach ($param as $key => $value) {
					if (is_bool($value)) {
						self::$body[$key] = intval($value);
					} else {
						self::$body[$key] = $value;
					}
				}
			}
		}
		if (isset($_GET['_pn'])) {
			self::$pager = [
				'page' => intval($_GET['_pn']),
				'pageSize' => DEFAULT_PAGE_SIZE
			];
			if (isset($_GET['_ps'])) {
				self::$pager['pageSize'] = intval($_GET['_ps']);
			}
		} else {
			self::$pager = null;
		}
	}
}
