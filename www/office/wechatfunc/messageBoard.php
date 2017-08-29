<?

// 办公系统的客服功能
// $user = file_get_contents('https://api.weixin.qq.com/cgi-bin/user/info?access_token=' . access_token() . '&openid=' . $GLOBALS['fr'] . '&lang=zh_CN');
// $user = json_decode($user, true);
// $date = date('Y-m-d H:i:s');
// $sql = "INSERT INTO message_board (msg_openid, msg_username, msg_content, msg_date) VALUES ('{$GLOBALS['fr']}', '{$user['nickname']}', '{$content}', '{$date}')";
// DB::query($sql);
// sendText('你的问题已经收到，请等待回复吧！/:,@-D');

// 微信官方客服
switchToKf();
