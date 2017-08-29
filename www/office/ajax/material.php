<?

/**
 * 物资线上预约的操作
 */

if (!defined('ZFJ_AJAX')) die();

switch ($_GET['method']) {
	case 'getlist':
		$sql = "SELECT `id`, `name`, `count`, `rental`, `deposit`, `append` FROM `material_allmaterial` WHERE `can_borrow` = 1 AND `deleteornot` = 0";
		$list = DB::getAll($sql);
		$sql = "SELECT `mid`, `count`, `time_start`, `time_end` FROM `material_orders` WHERE (`status` = 1 OR `status` = 2 OR `status` = -3 OR `status` = -4) AND `deleteornot` = 0";
		$record = DB::getAll($sql);
		$return = [
			'list' => $list,
			'record' => $record
		];
		Result::success($return);
		break;
	case 'order':
		$sql = "SELECT `id`, `name`, `count`, `rental`, `deposit`, `append` FROM `material_allmaterial` WHERE `can_borrow` = 1 AND `deleteornot` = 0";
		$list = DB::getAll($sql);
		$items = [];
		foreach ($list as $row) {
			$items[$row['id']] = $row['count'];
		}
		$sql = "SELECT `mid`, `count`, `time_start`, `time_end` FROM `material_orders` WHERE (`status` = 1 OR `status` = 2 OR `status` = -3 OR `status` = -4) AND `deleteornot` = 0";
		$record = DB::getAll($sql);
		foreach ($record as $row) {
			if ($row['time_start'] >= $content['time_start'] && $row['time_start'] <= $content['time_end'] ||
				$row['time_end'] >= $content['time_start'] && $row['time_end'] <= $content['time_end'] ||
				$row['time_start'] <= $content['time_start'] && $row['time_end'] >= $content['time_end']) {
				$items[$row['mid']] -= $row['count'];
			}
		}
		// 判断是否与其它记录有冲突
		$conflict = false;
		foreach ($content['list'] as $mid => $count) {
			if (!isset($items[$mid]) || $items[$mid] < $count) {
				$conflict = true;
				Result::error('与其它借用记录有冲突。');
				break;
			}
		}
		if (!$conflict) {
			// 逐条插入数据库，若以后数据量大存在竞争，则需要使用事务
			foreach ($content['list'] as $mid => $count) {
				$mid = intval($mid);
				$count = intval($count);
				if ($count == 0) continue;
				$sql = "INSERT INTO `material_orders` (`mid`, `openid`, `count`, `time_start`, `time_end`, `department`, `person`) VALUES ({$mid}, '{$_SESSION['openid']}', {$count}, '{$content['time_start']}', '{$content['time_end']}', '{$content['department']}', '{$content['person']}')";
				DB::query($sql);
			}
			Result::success();
		}
		break;
	case 'delete':
		$id = intval($content['id']);
		$sql = "SELECT `openid` FROM `material_orders` WHERE `id` = {$id} AND `deleteornot` = 0";
		if (DB::getOne($sql, 'openid')) {
			DB::query("UPDATE `material_orders` SET `deleteornot` = 1 WHERE `id` = {$id}");
			Result::success();
		} else {
			Result::error('删除失败。');
		}
		break;
}
