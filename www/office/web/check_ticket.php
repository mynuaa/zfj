<?php
    define("ZFJ", true);
    define('WECHATLOGIN', true);
    require_once "../includes/init.inc.php";
    $partyid = 1;
    $openid = (isset($_SESSION['openid'])) ? $_SESSION['openid'] : 1;
    $result = null;
    $sql = "SELECT `currentid` FROM `grab_ticket` WHERE `openid` ='{$openid}' AND `partyid` = '{$partyid}'";
    $result = DB::getOne($sql);
    $vip = null;
    $place[1] = "B区1排8座";
    $place[2] = "B区1排6座";
    $place[3] = "E区14排7座";
    $place[4] = "E区14排8座";
    $place[5] = "E区14排9座";
    $place[6] = "E区14排10座";
    $place[7] = "E区14排11座";
    $place[8] = "E区14排12座";
    $place[9] = "E区14排13座";
    $place[10] = "E区15排1座";
    $place[11] = "E区15排2座";
    $place[12] = "E区15排3座";
    $place[13] = "E区15排4座";
    $place[14] = "E区15排5座";
    $place[15] = "E区15排6座";
    $place[16] = "E区15排7座";
    $place[17] = "E区15排8座";
    $place[18] = "E区15排9座";
    $place[19] = "E区15排10座";
    $place[20] = "E区15排11座";
    $place[21] = "E区15排12座";
    $place[22] = "E区15排13座";
    $place[23] = "E区15排14座";
    $place[24] = "E区15排15座";
    $place[25] = "E区16排1座";
    $place[26] = "E区16排2座";
    $place[27] = "E区16排3座";
    $place[28] = "E区16排4座";
    $place[29] = "E区16排5座";
    $place[30] = "E区16排6座";
    $place[31] = "E区16排7座";
    $place[32] = "E区16排8座";
    $place[33] = "E区16排9座";
    $place[34] = "E区16排10座";
    $place[35] = "E区16排11座";
    $place[36] = "E区16排12座";
    $place[37] = "E区16排13座";
    $place[38] = "E区16排14座";
    $place[39] = "E区16排15座";
    $place[40] = "E区9排1座";
    $place[41] = "E区9排2座";
    $place[42] = "E区9排3座";
    $place[43] = "E区9排4座";
    $place[44] = "E区9排5座";
    $place[45] = "E区9排6座";
    $place[46] = "E区9排7座";
    $place[47] = "E区9排8座";
    $place[48] = "E区9排9座";
    $place[49] = "E区9排10座";
    $place[50] = "E区9排11座";
    $place[51] = "E区9排12座";
    $place[52] = "E区14排14座";
    $place[53] = "E区14排15座";

    $index = $result['currentid'];
    if($index <= 2) {
        $vip = 1;
    }
    ?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="keywords" content="第九届,蛋蛋晚会,纸飞机,南航,青年网络社区,飞机墙,直播">
    <meta name="description" content="蛋蛋晚会是纸飞机规模最大的线下活动之一，于每年圣诞与元旦之间举办，故取谐音为“蛋蛋晚会”。本次蛋蛋晚会在之前的基础上，添加了电子门票、电子节目单、飞机墙互动、弹幕直播等技术，让晚会变得更丰富多彩。">
    <link rel="stylesheet" href="../resources/css/web/christmas_party.css">
    <link rel="stylesheet" href="../resources/css/web/christmas_party_info.css">
    <link rel="stylesheet" href="../resources/css/web/grab_ticket.css">
    <title>第九届纸飞机蛋蛋晚会抢票入口</title>
</head>
<body>
    <div class="loading"></div>
    <div class="bg-top"></div>
    <div class="bg-bottom"></div>
    <div class="bg-gradient"></div>
    <div id="part_one">
        <div id="title">第九届纸飞机蛋蛋晚会</div>
        <hr>
        <div id="subtitle"><small>＞重新定义＜</small></div>
    <? if ($vip): ?>
        <h3>炫酷的vip票</h3>
        <h4>你的座位号是<?=($place[$index])?></h4>
        <h3>欢迎你到场观看蛋蛋晚会<</h3>
        <div class="img"><img src="../resources/img/ticket_vip.jpg""/></div>
    </div>
    <? elseif($result) : ?>
        <h4>你的座位号是<?=($place[$index])?></h4>
        <h4>欢迎你到场观看蛋蛋晚会</h4>
        <div class="img"><img src="../resources/img/ticket_common.jpg"/></div>
    <? else : ?>
        <h3>对不起，你没有电子门票哦</h3>
        <div class="img"><img src="../resources/img/fail.png"/></div>
    <? endif; ?>
    <script src="../resources/js/web/christmas_party_info.js"></script>
</body>
</html>