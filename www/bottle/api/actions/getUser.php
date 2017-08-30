<?php

$user = SSO::getUserInfo();

if (!$user) {
	Result::error('not login');
}

Result::success($user);
