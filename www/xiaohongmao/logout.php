<?php

if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}

header('Location: /sso/?action=logout&redirect_uri=L3hpYW9ob25nbWFvL2luZGV4LnBocA==');
die();
