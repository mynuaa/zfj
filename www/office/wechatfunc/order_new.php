<?

require_once ROOT_PATH . 'hacking.php';

if (get_setting('repair_status') == 0) sendText("【预约维修】\n预约维修已关闭！");

// 查找预约信息
$sql = "SELECT `record_id` FROM `repair_record` WHERE `openid` = '{$GLOBALS['fr']}' AND `status` = 0";
// 若已有预约信息
if ($record_id = DB::getOne($sql, 'record_id')) {
	// 提示用户不能重复预约
	sendText("【预约维修】\n您还有未受理的业务，不能一次性提交多次请求哦！\n（预约号：{$record_id}）\n如果想取消之前的业务，请在下方的菜单中选择【电脑维修→取消预约】。");
}
// 否则
else {
	// 发送预约维修的链接
	sendNews(
		"预约维修",
		"每周一到周六，西区艺术中心A212，服务部竭诚为您服务。（法定节假日休息不值班=。=）",
		"http://zfjwx.qiniudn.com/wechat_order.jpg",
		"http://my.nuaa.edu.cn/office/web/repair_order_new.php"
	);
}
