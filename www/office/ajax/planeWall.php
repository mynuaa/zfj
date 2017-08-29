<?

if (!defined('ZFJ_AJAX')) die();


switch ($content['m']) {
	case 'npw':
		DB::query("INSERT INTO `pw_list` (`pw_title`) VALUES ('{$content['t']}')");
		$return['status'] = AJAX_SUCCESS;
		break;
	case 'getPWData':
		// 防止长轮询时其它请求卡死
		session_write_close();
		set_time_limit(20);
		$pw_id = (intval($content['ver']) > 0) ? $content['ver'] : get_setting('current_pw_id');
		$id = !(isset($content['id']) && $content['id'] == 0);
		$avatar = !(isset($content['avatar']) && $content['avatar'] == 0);
		$user = !(isset($content['user']) && $content['user'] == 0);
		for ($retry = 0; $retry < 15; $retry++) {
			$content['lastpos'] = isset($content['lastpos']) ? intval($content['lastpos']) : -1;
			if ($content['lastpos'] < -1) {
				// 获取最后的 abs(lastpos) 条数据
				$sql = "SELECT * FROM `pw_post` WHERE `pw_id` = $pw_id AND `pw_unique_id` > {$return['maxPos']} + ({$content['lastpos']})";
			}
			else if ($content['lastpos'] == -1) {
				// 获取全部数据
				$sql = "SELECT * FROM `pw_post` WHERE `pw_id` = $pw_id";
			}
			else {
				// 获取大于 lastpos 的数据
				$sql = "SELECT * FROM `pw_post` WHERE `pw_id` = $pw_id AND `pw_unique_id` > {$content['lastpos']}";
			}
			$result = DB::getAll($sql);
			if (count($result) != 0 || $content['lastpos'] <= -1) {
				$return = [];
				foreach ($result as $value) {
					$t = ['cont' => $value['pw_content']];
					if ($id) $t['id'] = $value['pw_unique_id'];
					if ($user) $t['user'] = $value['pw_author'];
					if ($avatar) $t['avatar'] = $value['pw_avatar_url'];
					$return []= $t;
				}
				break;
			}
			sleep(1);
		}
		break;
}
