<?php

if (!defined('IN_DISCUZ')) die();

$plugPosi = 'source/plugin/video';
$settings = $_G['cache']['plugin']['video'];
$videos = preg_replace('/[\r\n\t]/', '', $settings['videos']);
$videoName = $settings['videoName'];
$videoPath = $settings['videoPath'];

include template("video:video");
