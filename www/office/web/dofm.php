<?php

define("ZFJ", true);

require_once "../includes/init.inc.php";

require_once "head.php";
isset($_GET['openid']) ? ($openid = $_GET['openid']) : alertAndDie("请从微信中打开此页面！");

?>
</head>
<body>
<?php
	// 获取用户数据
	$musicname = isset($_GET['musicname']) ? $_GET['musicname'] : "";
	$author = isset($_GET['author']) ? $_GET['author'] : "";
	$wish = isset($_GET['wish']) ? $_GET['wish'] : "";
	$anonymous = isset($_GET['anonymous']) ? $_GET['anonymous'] : "";
	if ($musicname == "" || $author == "" || $wish == "" || $anonymous == "") alertAndJump("请将表格填写完整！");
	// 查找openid对应的用户名
	$sql = "SELECT `username`
		FROM `user`
		WHERE `openid` = '$openid'";
	$username = DB::getOne($sql, 'username');
	$sql = "INSERT INTO `fm_record`
		(`fm_musicname`, `fm_author`, `fm_wish`, `fm_anonymous`, `fm_time`, `fm_add_user`)
		VALUES
		('$musicname', '$author', '$wish', '" . ($anonymous == 'on' ? 1 : 0) . "', '" . date("Y-m-d H:i:s") . "', '$username')";
	DB::query($sql);
?>
	<h2>提交成功</h2>
	<p>我们已经收到您的请求啦~</p>
	<table class="center">
		<tr><th>歌曲名称</th><td><?=$musicname?></td></tr>
		<tr><th>演唱者</th><td><?=$author?></td></tr>
		<tr><th>祝福语</th><td><?=$wish?></td></tr>
		<tr><th>匿名点歌</th><td><?=($anonymous == 'on' ? '√' : '×')?></td></tr>
	</table>
</body>
</html>