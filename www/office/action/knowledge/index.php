<?

if (!Group::is(D_FW)) die('[]');

if (isset($_GET['id'])) $id = intval($_GET['id']);

if (isset($_POST['know_content'])) {
	$str = $_POST['know_title'] . '：' . strip_tags(html_entity_decode($_POST['know_content'], ENT_QUOTES));
	$seg = new SaeSegment();
	$segments = $seg->segment($str, 1);
	$shown_word = [
		SaeSegment::POSTAG_ID_V,
		SaeSegment::POSTAG_ID_Z,
		SaeSegment::POSTAG_ID_VD,
		SaeSegment::POSTAG_ID_VN,
		SaeSegment::POSTAG_ID_N,
		SaeSegment::POSTAG_ID_N_Z,
		SaeSegment::POSTAG_ID_N_M,
		SaeSegment::POSTAG_ID_AN,
		SaeSegment::POSTAG_ID_VN,
		SaeSegment::POSTAG_ID_A,
		SaeSegment::POSTAG_ID_V_O,
		SaeSegment::POSTAG_ID_V_E,
		SaeSegment::POSTAG_ID_D_B,
		SaeSegment::POSTAG_ID_D_M,
	];
	$fulltext = [];
	foreach ($segments as $key => $value)
		if (in_array($value['word_tag'], $shown_word))
			$fulltext []= urlencode(base64_encode($value['word']));
	$know_fulltext = implode(' ', $fulltext);
}

function update($id) {
	DB::query("UPDATE `knowledge` SET `know_title` = '{$_POST['know_title']}', `know_content` = '{$_POST['know_content']}', `know_tag` = '{$_POST['know_tag']}', `know_fulltext` = '{$know_fulltext}' WHERE `know_id` = {$id}");
}
function accept($id) {
	DB::query("UPDATE `knowledge` SET `know_status` = 1 WHERE `know_id` = {$id}");
}

switch ($_GET['method']) {
	case 'search':
		break;
	case 'insert':
		if (!Group::is(D_FW)) {
			$know_status = 1;
			$know_uploader = $_POST['know_uploader'];
		}
		else {
			$know_status = 0;
			$know_uploader = file_get_contents("https://api.weixin.qq.com/cgi-bin/user/info?access_token=" . access_token() . "&openid={$_POST['openid']}&lang=zh_CN");
			$know_uploader = json_decode($know_uploader, true);
			if (isset($know_uploader['errcode'])) die();
			$know_uploader = $know_uploader['nickname'];
		}
		$know_type = $_POST['know_type'];
		if (!in_array($know_type, [0, 1])) die();
		$know_tag =	$_POST['know_tag'];
		$tago = DB::getOne("SELECT * FROM `knowledge` WHERE `know_id` = 15");
		$tags = explode('#', $tago['know_content']);
		$flag = true;
		foreach ($tags as $tag) {
			if($tag==$know_tag){
				$flag=false;
				break;
			}
		}
		if($flag){
			$ntag=$tago['know_content']."#".$know_tag;
			$sql="UPDATE `knowledge` SET `know_content` = '{$ntag}' WHERE `know_id` = 15";
			DB::query($sql);
		}
		$sql = "INSERT INTO `knowledge` (`know_status`, `know_title`, `know_uploader`, `know_content`, `know_type`, `know_tag`, `know_fulltext`)
				VALUES ('{$know_status}', '{$_POST['know_title']}', '{$know_uploader}', '{$_POST['know_content']}', '{$know_type}', '{$know_tag}', '{$know_fulltext}')";
		DB::query($sql);
		break;
	case 'update':
		update($id);
		break;
	case 'updateAndAccept':
		update($id);
		accept($id);
		break;
	case 'delete':
		DB::query("UPDATE `knowledge` SET `know_status` = -1 WHERE `know_id` = {$id}");
		break;
	case 'accept':
		accept($id);
		break;
	case 'reject':
		break;
}

if (isset($_GET['json']) && $_GET['json']) {
	$return['status'] = AJAX_SUCCESS;
	echo json_encode($return);
}
else {
	switch ($_GET['method']) {
		case 'search':
			break;
		case 'insert':
			echo '<script>alert("添加成功！本窗口将关闭。");window.close();</script>';
			break;
		case 'update':
		case 'updateAndAccept':
			echo '<script>alert("编辑成功！本窗口将关闭。");window.close();</script>';
			break;
		case 'delete':
			break;
		case 'accept':
			break;
		case 'reject':
			break;
	}
}
