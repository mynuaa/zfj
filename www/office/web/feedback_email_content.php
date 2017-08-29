<?php

$result = DB::getOne("SELECT `r`.`user_mobile`, `r`.`email`, `r`.`oem`, `r`.`start_time`, `r`.`end_time`, `u`.`realname`, `u`.`mobile`, `r`.`prob`, `r`.`method` FROM `repair_record` r, `user` u WHERE `u`.`realname` = `r`.`fwb_name` AND `record_id` = {$record_id}");
$code = md5($record_id . $result['start_time'] . $result['end_time']);
$url = "http://my.nuaa.edu.cn/office/web/feedback_mobile.php?code={$code}&record_id={$record_id}";

// 获取短网址
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://dwz.cn/create.php');
curl_setopt($ch, CURLOPT_HEADER, 0);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, 'url=' . urlencode($url) . '&alias=&access_type=web');
$data = curl_exec($ch);
curl_close($ch);
$data = json_decode($data, true);
$tinyUrl = $data['tinyurl'];

// 邮件内容
$message = <<<EOF
<table cellpadding="5" style="border-collapse:collapse;border:1px solid #DDD;border-top:5px solid #6FC5E1;border-bottom:5px solid #6FC5E1;font-family:'微软雅黑','SimHei'">
<thead style="font-size:1.2em;background:#E4F1FC;color:#1181A7">
<tr><th colspan="2">南航纸飞机电脑服务中心</th></tr>
<tr><th colspan="2">电脑维修记录</th></tr>
</thead>
<tbody style="font-size:0.9em">
<tr style="border-top:1px solid #DDD"><th width="40%">手机</th><td width="60%">{$result['user_mobile']}</td></tr>
<tr style="border-top:1px solid #DDD"><th>邮箱</th><td>{$result['email']}</td></tr>
<tr style="border-top:1px solid #DDD"><th>电脑品牌</th><td>{$result['oem']}</td></tr>
<tr style="border-top:1px solid #DDD"><th>开始时间</th><td>{$result['start_time']}</td></tr>
<tr style="border-top:1px solid #DDD"><th>结束时间</th><td>{$result['end_time']}</td></tr>
<tr style="border-top:1px solid #DDD"><th>维修人员</th><td>{$result['realname']}</td></tr>
<tr style="border-top:1px solid #DDD"><th>维修人员手机</th><td>{$result['mobile']}</td></tr>
<tr style="border-top:1px solid #DDD"><th>问题</th><td>{$result['prob']}</td></tr>
<tr style="border-top:1px solid #DDD"><th>处理方法</th><td>{$result['method']}</td></tr>
</tbody>
<tfoot style="border-top:1px solid #DDD;font-size:0.9em;background:#E4F1FC;color:#1181A7">
<tr><th colspan="2" align="center">点击下面的链接，给我们的服务评分吧！</th></tr>
<tr><td colspan="2" align="center">{$tinyUrl}</td></tr>
<tr><td colspan="2" align="center">若链接无法点击，请将链接复制到地址栏。</td></tr>
</tfoot>
</table>
EOF;
