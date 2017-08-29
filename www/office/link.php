<?

define('ZFJ', true);
require_once 'includes/init.inc.php';

if (count($_GET) != 1) die();

foreach ($_GET as $key => $value) {
	$sql = "SELECT `origin_link` FROM `short_link` WHERE `short_link` = '{$key}'";
	$origin_link = DB::getOne($sql, 'origin_link');
	if (!$origin_link) die();
	header('Location: ' . $origin_link);
    exit();
}