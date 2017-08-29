<?php

require_once ROOT_PATH . 'hacking.php';

if (!Group::is(D_MS)) Result::error('没有权限！');

updateMaterialOrderStatus();

switch(Request::$body[AJAX_METHOD_FIELD]) {
case 'getlist':
	$sql = "SELECT `id`, `name`, `count`, `append`, `value`, `rental`, `deposit`, `note`, `consumables`, `can_borrow` FROM `material_allmaterial` WHERE `deleteornot` = 0 ORDER BY CONVERT(`name` USING GBK)";
	$result = DB::getAll($sql);
	$index = 1;
	foreach ($result as &$row) {
		$row['order'] = $index++;
		$list []= $row;
	}
	Result::success([
		'list' => $list
	]);
	break;
case 'getrecord':
	$fields = ['status', 'name', 'count', 'time_start', 'time_end', 'department', 'person', 'handler'];
	$condition = make_condition($fields, Request::$body);
	$sql = "SELECT o.*, a.`name` FROM `material_orders` o,`material_allmaterial` a WHERE o.`deleteornot` = 0 AND o.`mid` = a.`id` $condition ORDER BY ABS(o.`status`), o.`status` DESC, o.`time_start` DESC, o.`ordered_time` DESC";
	Result::success([
		'records' => array_reverse(DB::getPage($sql))
	]);
	break;
case 'add':
	$name = Request::$body['name'];
	$count = intval(Request::$body['count']);
	$append = Request::$body['append'];
	$value = intval(Request::$body['value']);
	$rental = intval(Request::$body['rental']);
	$deposit = intval(Request::$body['deposit']);
	$note = Request::$body['note'];
	$consumables = Request::$body['consumables'];
	$can_borrow = Request::$body['can_borrow'];
	$sql = "SELECT `id` FROM `material_allmaterial` WHERE `name` = '{$name}' AND `deleteornot` = 0";
	if (!DB::getOne($sql, 'id')) {
		$sql = "INSERT INTO `material_allmaterial` (`name`, `count`, `append`, `value`, `rental`, `deposit`, `note`, `consumables`, `can_borrow`) VALUES ('{$name}', {$count}, '{$append}', {$value}, {$rental}, {$deposit}, '{$note}', '{$consumables}', '{$can_borrow}')";
		DB::query($sql);
		$id = DB::getOne("SELECT `id` FROM `material_allmaterial` WHERE `name` = '{$name}'", 'id');
		Result::success(['id' => $id]);
	} else {
		Result::error('该物品已存在。');
	}
	break;
case 'edit':
	$id = intval(Request::$body['id']);
	$fields = ['id', 'name', 'count', 'append', 'value', 'rental', 'deposit', 'note', 'consumables', 'can_borrow'];
	$data = [];
	foreach ($fields as $field) {
		$$field = Request::$body[$field];
		$data []= "`{$field}` = '{$$field}'";
	}
	$set = implode($data, ', ');
	$sql = "UPDATE `material_allmaterial` SET {$set} WHERE `id` = '{$id}' AND `deleteornot` = 0";
	DB::query($sql);
	Result::success();
	break;
case 'delete':
	$id = intval(Request::$body['id']);
	$sql = "UPDATE `material_allmaterial` SET `deleteornot` = 1 WHERE `id` = {$id} AND `deleteornot` = 0";
	DB::query($sql);
	Result::success();
	break;
case 'alloworder':
	$id = intval(Request::$body['id']);
	$handler = User::$realname;
	$sql = "UPDATE `material_orders` SET `status` = 1, `handler` = '{$handler}' WHERE `id` = '{$id}' AND `status` = 0 AND `deleteornot` = 0";
	DB::query($sql);
	Result::success(['handler' => $handler]);
	break;
case 'rejectorder':
	$id = intval(Request::$body['id']);
	$handler = User::$realname;
	$sql = "UPDATE `material_orders` SET `handler` = '{$handler}', `status` = -1 WHERE `id` = '{$id}' AND `status` = 0 AND `deleteornot` = 0";
	DB::query($sql);
	Result::success(['handler' => $handler]);
	break;
case 'take':
	$id = intval(Request::$body['id']);
	$handler = User::$realname;
	$pawn = Request::$body['pawn'];
	$comment = Request::$body['comment'];
	$sql = "UPDATE `material_orders` SET `handler` = '{$handler}', `pawn` = '{$pawn}', `comment` = '{$comment}', `status` = 2 WHERE `id` = '{$id}' AND `status` = 1 AND `deleteornot` = 0";
	DB::query($sql);
	Result::success(['handler' => $handler]);
case 'giveback':
	$id = intval(Request::$body['id']);
	$sql = "SELECT `handler` FROM `material_orders` WHERE `id` = {$id} AND (`status` = 2 OR `status` = -3) AND `deleteornot` = 0";
	$handler = DB::getOne($sql, 'handler');
	if ($handler != User::$realname && !User::isAdministrator()) Result::error('需要联系当时的处理人归还。');
	$sql = "UPDATE `material_orders` SET `status` = 3 WHERE `id` = {$id}";
	DB::query($sql);
	Result::success(['handler' => $handler]);
	break;
}
