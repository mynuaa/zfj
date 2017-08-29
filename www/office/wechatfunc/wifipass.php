<?php

require_once ROOT_PATH . 'hacking.php';

$sql = "SELECT `username` FROM `user` WHERE `openid` = '${GLOBALS['fr']}'";
if ($user = DB::getOne($sql)) {
	$pass = get_setting('wifi_pass');
	sendText("【WiFi密码】\n目前的WiFi密码是【${pass}】，您可以通过此密码连入纸飞机提供的WiFi，免费上网。");
}
else {
	sendText("【WiFi密码】\n您还没有绑定纸飞机账号哦！\n绑定纸飞机账号可以获取办公室的WiFi密码！");
}

?>