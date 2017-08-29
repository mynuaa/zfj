<?

require_once ROOT_PATH . 'hacking.php';

if (isset($_GET['method'])) {
	if ($_GET['method'] == 'new') {
		if (!isset($_GET['type']) || !in_array($_GET['type'], ['question', 'article'])) die();
		$method = 'method=insert';
		$result = [
			'know_title' => '',
			'know_tag' => '',
			'know_content' => ''
		];
	}
	else if ($_GET['method'] == 'edit') {
		if (!isset($_GET['id'])) die();
		$id = intval($_GET['id']);
		$sql = "SELECT * FROM `knowledge` WHERE `know_id` = {$id} AND `know_status` = 1";
		$result = DB::getOne($sql);
		if (!$result) die();
		$method = 'method=update&id=' . $id;
	}
	else if ($_GET['method'] == 'accept') {
		if (!isset($_GET['id'])) die();
		$id = intval($_GET['id']);
		$sql = "SELECT * FROM `knowledge` WHERE `know_id` = {$id} AND `know_status` = 0";
		$result = DB::getOne($sql);
		if (!$result) die();
		$method = 'method=updateAndAccept&id=' . $id;
	}
	else die();
	Template::assign([
		'method' => $method,
		'result' => $result,
	]);
	Template::render('knowledge_edit');
}
else {
	$sql="SELECT * FROM `knowledge` WHERE `know_status` != 2 AND `know_status` != -1";
	if(isset($_GET['filter'])){
		$apd=" AND `know_tag` = '".$_GET['tag']."'";
		$tar="sql".intval($_GET['filter']);
		$$tar.=$apd;
	}
	$questions = DB::getAll($sql);
	foreach ($questions as &$row) {
		$c = strip_tags(html_entity_decode($row['know_content']));
		$c = preg_replace('/(&nbsp;|　)+/', ' ', $c);
		$c = preg_replace('/\s+/', ' ', $c);
		$c = substr($c, 0, 200);
		$row['content'] = $c;
	}
	Template::assign(['questions' => $questions]);
	Template::render('knowledge');
}
