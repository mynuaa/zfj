<?php

define("ZFJ", true);

require_once "../includes/init.inc.php";
require_once "head.php";

$code = isset($_GET['code']) ? $_GET['code'] : '';
$record_id = isset($_GET['record_id']) ? $_GET['record_id'] : '';
if ($record_id == '' && isset($_GET['id'])) {
	$record_id = $_GET['id'];
}

$sql = "SELECT `r`.* FROM `repair_record` r LEFT JOIN `user` u ON `r`.`fwb_name` = `u`.`realname` WHERE `record_id` = {$record_id}";
if (!($row = DB::getOne($sql))) alertAndDie("记录未找到！");
if (!isset($row['mobile'])) {
	$row['mobile'] = '-';
}
if ($code != md5($row['record_id'] . $row['start_time'] . $row['end_time'])) alertAndDie("请求的信息有误！");

?>
</head>
<body>
	<h3>南航纸飞机电脑服务中心<br>电脑维修记录</h3>
	<div class="container">
		<div class="form order-form">
			<h4>维修的详细信息</h4>
			<table width="100%">
				<tr><th>手机</th><td><?=$row['user_mobile']?></td></tr>
				<tr><th>邮箱</th><td><?=$row['email']?></td></tr>
				<tr><th>电脑品牌</th><td><?=$row['oem']?></td></tr>
				<tr><th>问题</th><td><?=$row['prob']?></td></tr>
				<tr><th>维修人员</th><td><?=$row['fwb_name']?></td></tr>
				<tr><th>维修人员手机</th><td><?=$row['mobile']?></td></tr>
				<tr><th>结束时间</th><td><?=$row['end_time']?></td></tr>
				<tr><th>处理方法</th><td><?=$row['method']?></td></tr>
			</table>
		</div>
		<? if ($row['grade'] == null): ?>
			<form action="doscore.php" method="get">
				<h4>给我们评个分吧</h4>
				<input type="hidden" name="code" value="<?=$code?>">
				<input type="hidden" name="record_id" value="<?=$record_id?>">
				<div class="mui-form-group">
					<input class="mui-form-control" type="range" min="1" max="10" value="10" name="score" required>
					<label class="mui-form-floating-label">得分（score）</label>
				</div>
				<div class="mui-form-group">
					<textarea class="mui-form-control" name="feedback" required></textarea>
					<label class="mui-form-label">反馈（feedback）</label>
				</div>
				<button type="submit" class="mui-btn" data-mui-color="primary">提交</button>
			</form>
		<? else: ?>
			<div class="form">
				<h4>你的评分</h4>
				<div>评分: <b><?=$row['grade']?></b></div>
				<div>理由: <b><?=$row['feedback']?></b></div>
				<div>我们会认真对待你的评价。</div>
			</div>
		<? endif; ?>
	</div>
<?

require_once 'footer.php';
