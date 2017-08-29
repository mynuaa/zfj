<?

if (!defined('ZFJ_AJAX')) die();

switch ($content['m']) {
	case 'getShowList':
		exit(html_entity_decode(get_setting('show_list')));
		break;
	case 'getCurrentShow':
		if (get_setting('enable_show_list') == 0) {
			$return['cur'] = -1;
		} else {
			// 防止长轮询时其它请求卡死
			session_write_close();
			set_time_limit(20);
			for ($i = 0; $i < 15; $i++) {
				$return['cur'] = get_setting('current_show');
				if ($return['cur'] != $content['last']) {
					break;
				}
				sleep(1);
			}
		}
		break;
}
