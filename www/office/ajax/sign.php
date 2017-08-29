<?

if (!defined('ZFJ_AJAX')) die();

if (!Group::is(D_MS | D_FW | P_BZ | P_FB)) die();

switch ($content['m']) {
	// 获取签到验证码
	case 'gc':
		$return['m'] = $GLOBALS['cnt']->get('SignCodeStatus');
		if (isset($content['s']) && ($content['s'] == $return['m'])) {
			unset($return['m']);
		}
		else {
			$return['m'] = $GLOBALS['cnt']->get('SignCodeStatus');
			if (isset($content['s']) && ($content['s'] == $return['m'])) {
				unset($return['m']);
			}
			else {
				$code = get_setting('sign_code');
				$return['c'] = $code;
			}
		}
		break;
	// 获取签到的用户列表
	case 'gsm':
		if (!isset($content['g'])) {
			$return['status'] = AJAX_LOST_KEY;
		}
		else {
			$return['d'] = [];
			// 获取符合条件的所有用户
			$groups = implode(' OR `group` = ', $content['g']);
			$sql = "SELECT *
				FROM `user`
				WHERE `group` = $groups";
			$user = DB::getAll($sql);
			foreach ($user as $row)
				$return['d'] []= [
					'realname' => $row['realname'],
					'group' => $row['group'],
					'mobile' => $row['mobile']
				];
			$return['status'] = AJAX_SUCCESS;
		}
		break;
	// 获取实时签到信息
	case 'gs':
		if (!isset($content['g'])) {
			$return['status'] = AJAX_LOST_KEY;
		}
		else {
			$return['m'] = $GLOBALS['cnt']->get('SignMemberStatus');
			if (isset($content['s']) && ($content['s'] == $return['m'])) {
				unset($return['m']);
			}
			else {
				$return['d'] = [];
				// 获取符合条件的所有用户
				$groups = implode(' OR `group` = ', $content['g']);
				$sql = "SELECT *
					FROM `user`
					WHERE `group` = $groups";
				$user = DB::getAll($sql);
				foreach ($user as $row) {
					// 当日签到
					$sql = "SELECT COUNT(*) AS `signed`
						FROM `sign_data`
						WHERE `sign_member` = '{$row['realname']}'
						AND `sign_success` = 1
						AND DATE(`sign_date`) = CURDATE()";
					$signed = DB::getOne($sql, 'signed');
					// 总签到数
					$sql = "SELECT COUNT(*) AS `total`
						FROM `sign_data`
						WHERE `sign_member` = '{$row['realname']}'
						AND `sign_success` = 1";
					$total = DB::getOne($sql, 'total');
					$return['d'] []= [
						'today' => $signed,
						'total' => $total
					];
				}
			}
		}
		break;
}
