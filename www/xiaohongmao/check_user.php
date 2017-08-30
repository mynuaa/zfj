<?php

if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}

require_once './libsso/libsso.class.php';

$input = addslashes($_GET['num']);
$user  = SSO::getUserByDed($input);
$name  = addslashes($_GET['name']);

if ($user['name'] == null) {
	echo 255;
}
else if ($user['name'] == $name) {
	echo 1;
}
else {
	echo 0;
}
