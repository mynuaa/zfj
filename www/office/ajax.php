<?

/**
 * 可以从外界调用的全部接口
 * Author: Rex
 */

define('ZFJ', true);
define('ZFJ_AJAX', true);

header('Content-Type: application/json; charset=utf-8');
header('Cache-control: max-age=0');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');

$content = file_get_contents('php://input');
$content = json_decode($content, true);

$return = [];

if (isset($_GET['class'])) {
	switch ($_GET['class']) {
		case 'material':
			define('WECHATLOGIN', true);
			require_once 'includes/init.inc.php';
			require_once 'ajax/material.php';
			break;
		case 'repair':
			define('WECHATLOGIN', true);
			require_once 'includes/init.inc.php';
			require_once 'ajax/repair.php';
			break;
		case 'danmaku':
			require_once 'includes/init.inc.php';
			require_once 'ajax/danmaku.php';
			break;
	}
} else if (isset($content['m'])) {
	require_once 'includes/init.inc.php';
	switch ($content['m']) {
	case 'knowledge':
		require_once 'ajax/knowledge.php';
		break;
	case 'pic_vote':
		$valid = file_get_contents('https://api.weixin.qq.com/cgi-bin/user/info?access_token=' . access_token() . '&openid=' . $content['openid'] . '&lang=zh_CN');
		$valid = json_decode($valid, true);
		// 不正确的openid
		if (isset($valid['error_code'])) die(json_encode('不正确的openid。'));
		if (count(explode('|', $content['value'])) > 2) die(json_encode('票数过多。'));
		$sql = "INSERT INTO `pic_vote` (`vote_openid`, `vote_items`) VALUES ('{$content['openid']}', '{$content['value']}') ON DUPLICATE KEY UPDATE `vote_items` = '{$content['value']}'";
		DB::query($sql);
		$return['status'] = AJAX_SUCCESS;
		break;
	case 'mc_vote':
		$valid = file_get_contents('https://api.weixin.qq.com/cgi-bin/user/info?access_token=' . access_token() . '&openid=' . $content['openid'] . '&lang=zh_CN');
		$valid = json_decode($valid, true);
		// 不正确的openid
		if (isset($valid['error_code'])) die(json_encode('不正确的openid。'));
		if (count(explode('|', $content['value'])) > 3) die(json_encode('票数过多。'));
		$sql = "INSERT INTO `mc_vote_results` (`vote_openid`, `vote_items`) VALUES ('{$content['openid']}', '{$content['value']}') ON DUPLICATE KEY UPDATE `vote_items` = '{$content['value']}'";
		DB::query($sql);
		$return['status'] = AJAX_SUCCESS;
		break;
	case 'getShowList':
	case 'getCurrentShow':
		require_once 'ajax/showList.php';
		break;
	case 'p':
	case 'npw':
	case 'getPWData':
		require_once 'ajax/planeWall.php';
		break;
	case 'gc':
	case 'gsm':
	case 'gs':
		require_once 'ajax/sign.php';
		break;
	case 'segment':
	case 'updateFulltext':
		require_once 'ajax/segment.php';
		break;
	// 设置飞机墙的版本
	case 'pv':
		if (!Group::is(D_JS)) die();
		if (!isset($content['i'])) $return['status'] = AJAX_LOST_KEY;
		else {
			set_setting('current_pw_id', $content['i']);
			$return['status'] = AJAX_SUCCESS;
		}
		break;
	case 'messageHistory':
		$sql = "SELECT `msg_date`, `msg_content` FROM `message_board` WHERE `msg_openid` = '{$content['openid']}' AND DATEDIFF(NOW(), `msg_date`) <= 2 ORDER BY `msg_id` DESC LIMIT 20";
		$result = DB::getAll($sql);
		$result = array_reverse($result);
		$return['d'] = $result;
		$return['status'] = AJAX_SUCCESS;
		break;
	case 'exam':
		$content['que_id'] = str_replace(array("A", "B", "C", "D"), "", $content['que_id']);
		$sql = "SELECT `ans` FROM `exam_questions` WHERE `id` = '{$content['que_id']}'";
		$ans = DB::getOne($sql, 'ans');
		$sql = "SELECT `scores` FROM `exam_pe` WHERE `open_id` = '{$content['openid']}'";
		$scores = DB::getOne($sql, 'scores');
		if(strpos($ans, $content['ans']) !== false)
			$scores += ($content['type'] == 'add') ? 1 : -1;
		$sql = "UPDATE `exam_pe` SET `scores` = '{$scores}' WHERE `open_id` = '{$content['openid']}'";
		DB::query($sql);
		$return['status'] = AJAX_SUCCESS;
		break;
	case 'getAllKnowledge':
		if (isset($content['search'])) {
			// TODO: 模糊搜索
			$return['data'] = [];
			$return['status'] = AJAX_SUCCESS;
		}
		else {
			$sql = "SELECT `know_id` AS `id`, `know_tag` AS `tag`, `know_title` AS `title`, `know_content` AS `content` FROM `knowledge` WHERE `know_status` != 2 AND `know_status` != -1";
			$return['data'] = DB::getAll($sql);
			foreach ($return['data'] as $key => &$data) {
				$data['title'] = strip_tags(html_entity_decode($data['title']));
				$data['title'] = preg_replace('/(&nbsp;|　|\s)+/', ' ', $data['title']);
				$data['title'] = preg_replace('/^\s+/', '', $data['title']);
				$data['title'] = mb_substr($data['title'], 0, 20, 'utf-8');
				$data['content'] = strip_tags(html_entity_decode($data['content']));
				$data['content'] = preg_replace('/(&nbsp;|　|\s)+/', ' ', $data['content']);
				$data['content'] = preg_replace('/^\s+/', '', $data['content']);
				$data['content'] = mb_substr($data['content'], 0, 50, 'utf-8') . '...';
			}
			$return['status'] = AJAX_SUCCESS;
		}
		break;
	}
}
else {
	$return['status'] = AJAX_LOST_METHOD;
}

echo json_encode($return, JSON_UNESCAPED_UNICODE);
