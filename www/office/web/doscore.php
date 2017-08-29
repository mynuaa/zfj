<?php

define("ZFJ", true);

require_once "../includes/init.inc.php";

require_once "head.php";
isset($_GET['code']) ? ($code = $_GET['code']) : alertAndDie("请求的信息有误！");
isset($_GET['record_id']) ? ($record_id = $_GET['record_id']) : alertAndDie("请求的信息有误！");
isset($_GET['score']) ? ($score = $_GET['score']) : alertAndDie("没有评分！");
isset($_GET['feedback']) ? ($feedback = $_GET['feedback']) : alertAndDie("没有对我们做出评价！");

$sql = "SELECT * FROM `repair_record` WHERE `record_id` = {$record_id} AND `status` = 2";
if (!($row = DB::getOne($sql))) alertAndDie("记录未找到！");
if ($code != md5($row['record_id'] . $row['start_time'] . $row['end_time'])) alertAndDie("请求的信息有误！");

?>
</head>
<body>
	<?php
	if ($row['grade'] == NULL) {
		$sql = "UPDATE `repair_record` SET `grade` = {$score}, `feedback` = '{$feedback}' WHERE `record_id` = {$record_id}";
		DB::query($sql);
		echo "<script>";
		echo "alert('评分成功！');";
		echo "window.location.href='feedback_mobile.php?code=${code}&record_id={$row['record_id']}'";
		echo "</script>";
	}
	else alertAndDie("<h2>您已经对该条记录评分。</h2>");
	?>
</body>
</html>