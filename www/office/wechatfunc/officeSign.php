<?

require_once ROOT_PATH . 'hacking.php';

// 查找微信号对应的人员
$user = file_get_contents('http://my.nuaa.edu.cn/sso/?action=getuserbyopenid&openid=' . $GLOBALS['fr']);
$user = json_decode($user, true);
$uid = $user['uid'];
$username = $user['username'];
$sql = "SELECT `realname`, `group` FROM `user` WHERE `user_id` = $uid";
$result = DB::getOne($sql);
if (!$result) sendText("【签到】\n你还没有在办公系统中登记呢！");
$grp = $result['group'];
// 若没有签到权限则退出
if (!Group::can(EDIT_DO_SIGN, $grp)) sendText("【签到】\n你没有权限签到哦！");
$sql = "SELECT `realname` FROM `user` WHERE `username` = '$username'";
$realname = DB::getOne($sql, 'realname');
// 获取该用户当日签到信息
$sql = "SELECT * FROM `sign_data` WHERE `sign_member` = '$realname' AND DATE(`sign_date`) = CURDATE()";
// 若没有记录
if (!($sign = DB::getOne($sql))) {
	// 添加一条空记录
	$sql = "INSERT INTO `sign_data` (`sign_member`, `sign_date`) VALUES ('$realname', '" . date('Y-m-d H:i:s') . "')";
	DB::query($sql);
}
// 若有记录，且已签到
if ($sign && isset($sign['sign_success']) && $sign['sign_success'] == 1) sendText("【签到】\n你已经签过到了。");
// 若有记录，且未签到
else {
	// 设置重试次数
	$retry = $sign['sign_retry'] + 1;
	$sql = "UPDATE `sign_data` SET `sign_retry` = $retry WHERE `sign_member` = '$realname' AND DATE(`sign_date`) = CURDATE()";
	DB::query($sql);
	// 获取验证码
	$codet = get_setting('sign_code');
	// 重新生成验证码
	$code = "";
	for ($i = 1; $i <= 6; $i++) $code .= rand(0, 9);
	set_setting('sign_code', $code);
	$GLOBALS['cnt']->incr('SignCodeStatus');
	// 验证码输入正确
	if ($codet == $content) {
		$time = date("Y-m-d H:i:s");
		$sql = "UPDATE `sign_data` SET `sign_success` = 1, `sign_date` = '$time' WHERE `sign_member` = '$realname' AND DATE(`sign_date`) = CURDATE()";
		DB::query($sql);
		$GLOBALS['cnt']->incr('SignMemberStatus');
		sendText("【签到】\n签到完毕！");
	}
	else sendText("【签到】\n验证码输入错误。");
}
