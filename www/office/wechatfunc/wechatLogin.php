<?php

require_once ROOT_PATH . 'hacking.php';

// 注意：code与openid需要分别使用my_encrypt进行加密
$code = preg_replace('/^wechat:\/\//', '', $content);
$salt = time();
$data = json_encode(array(
	'type' => 'wechat',
	'action' => 'set',
	'code' => my_encrypt($code, 'sso'),
	'openid' => my_encrypt($GLOBALS['fr'], 'sso'),
	'appid' => APPID
));

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, CURL_HOST . '/sso/?action=login');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
$output = curl_exec($ch);
curl_close($ch);

sendText($output);
