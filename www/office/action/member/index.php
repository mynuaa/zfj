<?php

require_once ROOT_PATH . 'hacking.php';

header('Content-type: application/json');

if (!Group::is(D_MS)) Result::failed('没有权限。');

switch(Request::$body['method']){
case 'getlist':
	$data = [
		'member' => DB::getAll("SELECT `user_id`, `username`, `group`, `realname`, `mobile` FROM `user` ORDER BY `group`"),
		'department' => $GLOBALS['role']['department'],
		'position' => $GLOBALS['role']['position']
	];
	// 允许编辑用户数据
	if (Group::is(P_BZ | P_FB | P_GW)) $data['can_edit'] = 1;
	Result::success($data);
	break;
case 'add':
	// 获取用户数据
	$fields = ['username', 'group', 'realname', 'mobile'];
	foreach ($fields as $field) {
		(!isset(Request::$body[$field]) || Request::$body[$field] == '') && Result::error('请将项目填写完整。');
		$$field = Request::$body[$field];
	}
	$group == 1 && Result::error('禁止添加系统管理员。');
	$flag = file_get_contents(CURL_HOST . '/sso/?action=check&param=username&value=' . rawurlencode($username));
	$flag = json_decode($flag, true);
	if ($flag['code'] != -3) {
		Result::error('未找到该用户。');
	} else {
		$uid = $flag['uid'];
		$exist = intval(DB::getOne("SELECT COUNT(*) AS `exist` FROM `user` WHERE `user_id` = $uid", 'exist'));
		if ($exist) {
			Result::error('该用户已存在。');
		} else {
			DB::query("INSERT INTO `user` (`user_id`, `username`, `group`, `realname`, `mobile`) VALUES ($uid, '$username', '$group', '$realname', '$mobile')");
			$id = DB::getOne("SELECT `user_id` FROM `user` WHERE `username` = '{$username}'", 'user_id');
			Result::success(['id' => $id]);
		}
	}
	break;
case 'edit':
	// 获取用户数据
	$fields = ['id', 'group', 'realname', 'mobile'];
	foreach ($fields as $field) {
		(!isset(Request::$body[$field]) || Request::$body[$field] == '') && Result::error('请将项目填写完整。');
		$$field = Request::$body[$field];
	}
	$group == 1 && Result::error('禁止修改为系统管理员。');
	DB::query("UPDATE `user` SET `group` = '$group', `realname` = '$realname', `mobile` = '$mobile' WHERE `user_id` = $id");
	Result::success();
	break;
case 'delete':
	$id = intval(Request::$body['id']);
	$isAdmin = intval(DB::getOne("SELECT COUNT(*) AS `result` FROM `user` WHERE `user_id` = {$id} AND `group` = 1", 'result'));
	if ($isAdmin) {
		Result::error('不能删除系统管理员！');
	} else {
		DB::query("DELETE FROM `user` WHERE `user_id` = {$id}");
		Result::success();
	}
	break;
}
