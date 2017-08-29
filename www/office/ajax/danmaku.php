<?php

$player = get_setting('current_pw_id');
$lastId = isset($_GET['lastId']) ? intval($_GET['lastId']) : 0;

// 防止长轮询时其它请求卡死
session_write_close();

if(isset($content['token']) && ($content['token'] == 'mynuaa-video')) {
    $author = $content['username'];
    $avatar = "U{$content['uid']}";
    $content = $content['text'];
    $msgid = time();
    $type = isset($content['type']) ? $content['type'] : 'right';
    $color = isset($content['color']) ? $content['color'] : '#FFF';
    $result = DB::query("INSERT INTO `pw_post` (
        `pw_id`, `pw_unique_id`, `pw_content`, `pw_author`, `pw_avatar_url`, `pw_msgid`
    ) (
        SELECT {$player}, MAX(`pw_unique_id`) + 1, '{$content}', '{$author}', '{$avatar}', '{$msgid}'
        FROM `pw_post`
        WHERE `pw_id` = {$player}
    )");
    if($result) {
        $return['code'] = 1;
        $return['msg'] = 'success';
    }
} else {
    if ($lastId == 0) {
        set_time_limit(20);
        for ($i = 0; $i < 15; $i++) {
            $sql = "SELECT
                `pw_unique_id` AS `id`,
                `pw_content` AS `text`,
                `pw_author` AS `author`,
                `pw_type` AS `type`,
                `pw_color` AS `color`
                FROM `pw_post` WHERE `pw_id` = {$player} ORDER BY `pw_unique_id` DESC LIMIT 10";
            $danmaku = DB::getAll($sql);
            if (count($danmaku) != 0) break;
            sleep(1);
        }
    } else {
        set_time_limit(20);
        for ($i = 0; $i < 15; $i++) {
            $sql = "SELECT
                `pw_unique_id` AS `id`,
                `pw_content` AS `text`,
                `pw_author` AS `author`,
                `pw_type` AS `type`,
                `pw_color` AS `color`
                FROM `pw_post` WHERE `pw_id` = {$player} AND `pw_unique_id` > {$lastId}";
            $danmaku = DB::getAll($sql);
            if (count($danmaku) != 0) break;
            sleep(1);
        }
    }
    $return['code'] = 1;
    $return['danmaku'] = $danmaku;
}
