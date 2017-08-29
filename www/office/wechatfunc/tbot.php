<?php

require_once ROOT_PATH . 'hacking.php';

$timeout = 5;
$data['key'] = TBOT_APPID;
$data['info'] = $content;
$data['userid'] = $GLOBALS['fr'];
$data = json_encode($data);
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, TBOT_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Content-Length: ' . strlen($data))
);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
$file_contents = curl_exec($ch);
curl_close($ch);

$result = json_decode($file_contents, true);
sendText($result['text']);
