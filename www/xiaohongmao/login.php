<?php

if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}

header('Location: /sso/?page=login&redirect_uri=' . base64_encode($_SERVER['PHP_SELF']));
die();
