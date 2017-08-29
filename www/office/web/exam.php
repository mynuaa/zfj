<?

define("ZFJ", true);
if (!isset($_POST['stu_openid']) && !isset($_POST['finish'])) define('WECHATLOGIN', true);

require_once "../includes/init.inc.php";
require_once "head.php";

if (defined('WECHATLOGIN') && (
	DB::getOne("SELECT `finish` FROM `exam_pe` WHERE `open_id` = '{$openid}'", 'finish') == 1 ||
	date("Y-m-d", strtotime("2016-3-16")) != date("Y-m-d")
)) {
	$sql = "SELECT `stu_num`, `stu_name`, `gen_order`, `ans` FROM `exam_pe` WHERE `finish` = 1";
	$res = DB::getAll($sql);
	$questions = DB::getAll("SELECT `ans` FROM `exam_questions`");
	for ($k = 0; $k < count($res); $k++) {
		$e = $res[$k];
		$gen_order = explode('-', $e['gen_order']);
		$ans = explode('-', substr($e['ans'], 2));
		$scores = 0;
		for ($i = 0; $i < count($ans); $i++) {
			$user_ans = $ans[$i];
			$real_ans = $questions[$gen_order[$i]]['ans'];
			if ($user_ans == $real_ans) {
				$scores += 7;
			}
			else if (strstr($real_ans, $user_ans)) {
				$scores += 4;
			}
		}
		$res[$k]['scores'] = $scores;
	}
	usort($res, function ($a, $b) {
		if ($a['scores'] < $b['scores']) return 1;
		if ($a['scores'] == $b['scores']) return 0;
		return -1;
	});
	$max = intval($res[0]['scores']);
	for ($i = 0; $i < count($res); $i++)
		$res[$i]['scores'] = intval(intval($res[$i]['scores']) * 100 / $max) . '%';
?>
	</head>
<body>
	<h3>南航网络文明促进会</br>&纸飞机南航青年网络社区</br>知识竞赛</h3>
	<div class="container">
		<h4>统计结果</h4>
		<style>
			.gold>td, .silver>td, .brownze>td { font-weight: bold; }
			.gold { color: #FFC107; }
			.silver { color: #9E9E9E; }
			.brownze { color: #795548; }
		</style>
		<table width="100%">
			<thead>
				<tr>
					<th>名次</th>
					<th>姓名</th>
					<th>学号</th>
					<th>分数</th>
				</tr>
			</thead>
			<tbody>
				<? $i = 0; ?>
				<? foreach ($res as $e): ?>
				<? $i++; ?>
				<? if ($i <= 3): ?>
				<tr class="gold">
				<? elseif ($i <= 9): ?>
				<tr class="silver">
				<? elseif ($i <= 39): ?>
				<tr class="brownze">
				<? else: ?>
				<tr>
				<? endif; ?>
					<td><?=$i?></td>
					<td><?=$e['stu_name']?></td>
					<td><?=$e['stu_num']?></td>
					<td><?=$e['scores']?></td>
				</tr>
				<? endforeach; ?>
			</tbody>
		</table>
	</div>
<?
	require_once 'footer.php';
	exit();
}

// 获取用户的数据库数据
$start_time = null;
if (!isset($_POST['stu_openid']) && !isset($_POST['finish'])) {
	$sql = "SELECT `stu_name`, `finish`, `start_time` FROM `exam_pe` WHERE `open_id` = '{$openid}'";
	$result = DB::getOne($sql);
	$stu_name = $result['stu_name'];
	$finish = $result['finish'];
	$start_time = $result['start_time'];
}

// 收到登记的提交数据
if(isset($_POST['stu_num'])){
	$sql = "SELECT `stu_name` FROM `exam_pe` WHERE `open_id` = '{$_POST['stu_openid']}'";
	$stu_name = DB::getOne($sql, 'stu_name');
	if($stu_name != ''){
		echo <<<EOF
</head>
<body>
	<h3>南航网络文明促进会</br>&纸飞机南航青年网络社区</br>知识竞赛</h3>
	<div class="container">
		<h4>错误</h4>
		<div><?=$stu_name?>同学，你的信息已经被另一个微信号登记了，因此你将无法使用这个微信号参加比赛。如有疑问，请发邮件至rex@lairen.la咨询。</div>
		<button class="mui-btn" data-mui-color="primary" onclick="history.go(-1)">返回</button>
	</div>
EOF;
		require_once 'footer.php';
		die();
	}
	else{
		$question_count = intval(DB::getOne("SELECT COUNT(*) AS `cnt` FROM `exam_questions`", 'cnt'));
		$arr = [];
		for ($i = 0; $i < $question_count; $i++) $arr []= $i + 1;
		for ($i = 0; $i < $question_count - 1; $i++) {
			$j = mt_rand($i, $question_count - 1);
			$t = $arr[$i];
			$arr[$i] = $arr[$j];
			$arr[$j] = $t;
		}
		$order = implode('-', $arr);
		$sql = "INSERT INTO `exam_pe` (`open_id`, `stu_num`, `stu_name`, `stu_tel`, `gen_order`) VALUES ('{$_POST['stu_openid']}', '{$_POST['stu_num']}', '{$_POST['stu_name']}', '{$_POST['stu_tel']}', '{$order}')";
		DB::query($sql);
		reload_page();
	}
}
// 收到比赛的提交数据
else if($finish == 1 || ($start_time != null && strtotime('now') - strtotime($start_time) >= 3600) || isset($_POST['finish'])){
	if (isset($_POST['finish'])) {
		$count = intval(DB::getOne("SELECT COUNT(*) AS `cnt` FROM `exam_questions`", 'cnt'));
		$order = explode('-', DB::getOne("SELECT `gen_order` FROM `exam_pe` WHERE `open_id` = '{$_POST['open_id']}'", 'gen_order'));
		$arr = [];
		for ($i = 0; $i <= $count; $i++) $arr []= '0';
		foreach ($_POST as $key => $value) {
			if (preg_match('/^n\d+$/', $key)) {
				$key = intval(substr($key, 1)) - 1;
				if (is_array($value)) $value = implode('', $value);
				$arr[intval($order[$key])] = $value;
			}
		}
		// 用户提交的答案
		$ans = implode('-', $arr);
		$scores = 0;
		$answers = DB::getAll("SELECT `ans` FROM `exam_questions`");
		$order = explode('-', DB::getOne("SELECT `gen_order` FROM `exam_pe` WHERE `open_id` = '{$_POST['open_id']}'", 'gen_order'));
		for ($i = 1; $i <= $count; $i++) {
			if ($arr[$i] == $answer[$order[$i - 1]]) $scores += 2;
			else if (strstr($answer[$order[$i - 1]], $arr[$i])) $scores += 1;
		}
		DB::query("UPDATE `exam_pe` SET `scores` = {$scores}, `ans` = '{$ans}' WHERE `open_id` = '{$_POST['open_id']}'");
	}
	DB::query("UPDATE `exam_pe` SET `finish` = 1 WHERE `open_id` = '{$_POST['open_id']}'");
	echo <<<EOF
</head>
<body>
	<h3>南航网络文明促进会</br>&纸飞机南航青年网络社区</br>知识竞赛</h3>
	<div class="container">
		<h4>答题结束</h4>
		<div>你的答案已经提交，请耐心等待比赛结果吧！</div>
	</div>
EOF;
	require_once 'footer.php';
	exit();
}
// 尚未登记
else if ($stu_name == '') {
?>
</head>
<body>
	<h3>南航网络文明促进会</br>&纸飞机南航青年网络社区</br>知识竞赛</h3>
	<div class="container">
		<h4>说明</h4>
		<div>一共30道题，限时1h完成。比赛系统开放时间：3月16日全天。</div>
		<div>比赛系统开放后，请在下方填写你的个人信息（之前绑定了纸飞机微信也需重新填写），点击“开始答题”即可跳转到答题界面，并立即开始计时。<span style="color:red">请在1小时内完成答题，1小时后系统将自动提交你的答案。</span></div>
		<div>比赛过程中，系统将随时在本地缓存你的选项，防止意外刷新或关闭页面造成的数据丢失（由于用到了LocalStorage技术，请使用新版微信）。</div>
		<div><span style="color:red">同一微信号，个人信息一旦确认不可修改。</span>如果出现因为信息有误而无法领取奖品，南航网络文明促进会&amp;纸飞机南航青年网络社区将不负任何责任。</div>
		<h5 class="tip" style="color:red">* 本页面包含登录信息，请勿将链接发给他人</h5>
		<form action="exam.php" method="post">
			<input type="hidden" name="stu_openid" value="<?=$openid?>">
			<div class="mui-form-group">
				<input type="text" name="stu_name" class="mui-form-control" value="" required>
				<label class="mui-form-floating-label">姓名（name）</label>
			</div>
			<div class="mui-form-group">
				<input type="text" lang="en" name="stu_num" class="mui-form-control" value="" required>
				<label class="mui-form-floating-label">学号（student number）</label>
			</div>
			<div class="mui-form-group">
				<input type="tel" name="stu_tel" class="mui-form-control" value="" required>
				<label class="mui-form-floating-label">手机（phone number）</label>
			</div>
			<input type="submit" value="开始答题" class="mui-btn" data-mui-color="primary">
		</form>
	</div>
<?
}
// 已登记
else {
	$res = DB::getAll("SELECT * FROM `exam_questions`");
	$count = DB::getOne("SELECT COUNT(*) AS `cnt` FROM `exam_questions`", 'cnt');
	$order = explode('-', DB::getOne("SELECT `gen_order` FROM `exam_pe` WHERE `open_id` = '{$openid}'", 'gen_order'));
	$questions = [];
	for ($i = 0; $i < $count; $i++) $questions []= $res[$order[$i] - 1];
?>
</head>
<body>
	<h3>南航网络文明促进会</br>&纸飞机南航青年网络社区</br>知识竞赛</h3>
	<div id="time" style="text-align: center;">--:--:--</div>
	<script>
		var openid="<?=$openid?>";
		var total_time=3600-parseInt((new Date()-new Date("<?=$start_time?>"))/1000);
	</script>
	<div class="container">
		<form action="exam.php" method="post" id="form">
			<? $i = 0; ?>
			<? foreach ($questions as $q): ?>
			<? $i++; ?>
			<? $q['select'] = explode("-", $q['select']); ?>
			<div class="rs-form-group">
			<?if($q['type'] == 1): ?>
				<p><?=$i?>.【单选】<?=$q['content']?></p>
				<label for="i<?=$i?>A"><input type="radio" name="n<?=$i?>" id="i<?=$i?>A" value="A"><?=$q['select'][0]?></label>
				<label for="i<?=$i?>B"><input type="radio" name="n<?=$i?>" id="i<?=$i?>B" value="B"><?=$q['select'][1]?></label>
				<label for="i<?=$i?>C"><input type="radio" name="n<?=$i?>" id="i<?=$i?>C" value="C"><?=$q['select'][2]?></label>
				<label for="i<?=$i?>D"><input type="radio" name="n<?=$i?>" id="i<?=$i?>D" value="D"><?=$q['select'][3]?></label>
			<?else:?>
				<p><?=$i?>.【多选】<?=$q['content']?></p>
				<label for="i<?=$i?>A"><input type="checkbox" name="n<?=$i?>[]" id="i<?=$i?>A" value="A"><?=$q['select'][0]?></label>
				<label for="i<?=$i?>B"><input type="checkbox" name="n<?=$i?>[]" id="i<?=$i?>B" value="B"><?=$q['select'][1]?></label>
				<label for="i<?=$i?>C"><input type="checkbox" name="n<?=$i?>[]" id="i<?=$i?>C" value="C"><?=$q['select'][2]?></label>
				<label for="i<?=$i?>D"><input type="checkbox" name="n<?=$i?>[]" id="i<?=$i?>D" value="D"><?=$q['select'][3]?></label>
			<? endif; ?>
			</div>
			<? endforeach; ?>
			<input type="hidden" name="finish" value="over">
			<input type="hidden" name="open_id" value="<?=$openid?>">
			<input type="submit" value="完成答题" class="mui-btn" data-mui-color="primary" onclick="return confirm('一旦提交则不可修改，确认提交？')">
		</form>
	</div>
	<script src="../resources/js/web/exam.js"></script>
<?
}

require_once 'footer.php';
