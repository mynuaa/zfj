<?php

if (!SSO::getUserInfo()) {
    Result::jump(SSO::generateLoginUrl("http://my.nuaa.edu.cn/bottle/#/"));
}

if (!isset($_GET['id'])) {
	Result::error();
}

$id = intval($_GET['id']);
$time = time();
$user = SSO::getUserInfo();

$sql = "INSERT INTO `like` (`userId`, `postId`, `date`) VALUES ({$user['uid']}, {$id}, {$time})";

if(DB::query($sql)){
    $sql = "UPDATE `data` SET `likeCount` = `likeCount` + 1 WHERE `id` = {$id}";
    DB::query($sql);
    Result::success();
}else{
    Result::error();
}
