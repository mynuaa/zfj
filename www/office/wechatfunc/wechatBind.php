<?

require_once ROOT_PATH . 'hacking.php';

$content = preg_replace('/^wechatbind:\/\//', '', $content);
$uid = my_decrypt($content);
$hash = my_encrypt(json_encode([
	'uid' => $uid,
	'openid' => $GLOBALS['fr']
]), 'sso');
$data = json_encode([
	'type' => 'wechat',
	'action' => 'bind',
	'hash' => $hash
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, CURL_HOST . '/sso/?action=login');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
$output = curl_exec($ch);
curl_close($ch);

sendText($output);
