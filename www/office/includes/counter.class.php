<?

/**
 * Counter 计数器
 * Author: Rex
 */

require_once ROOT_PATH . 'hacking.php';

class Counter {
	function __construct() {}
	function get($key) {
		$sql = "SELECT `value` FROM `counter` WHERE `key` = '{$key}'";
		return DB::getOne($sql, 'value');
	}
	function set($key, $value) {
		$sql = "UPDATE `counter` SET `value` = '{$value}' WHERE `key` = '{$key}'";
		return DB::query($sql);
	}
	function incr($key) {
		$sql = "UPDATE `counter` SET `value` = `value` + 1 WHERE `key` = '{$key}'";
		return DB::query($sql);
	}
}
