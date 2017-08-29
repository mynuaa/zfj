<?

/**
 * 模板
 * Author: Rex
 */

require_once ROOT_PATH . 'hacking.php';

class Template {
	private static $vars = [];
	public static function assign($vars) {
		self::$vars = array_merge(self::$vars, $vars);
	}
	public static function render($page) {
		foreach (self::$vars as $key => $value) {
			$$key = $value;
		}
		if (preg_match('/(\.\.|php)/', $page)) die();
		include ROOT_PATH . "page/template/{$page}.template.php";
	}
}
