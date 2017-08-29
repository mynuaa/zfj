<?php

define("ZFJ", true);

require_once "../includes/init.inc.php";

require_once "head.php";
isset($_GET['openid']) ? ($openid = $_GET['openid']) : alertAndDie("请从微信中打开此页面！");

$sql = "SELECT `username`
	FROM `user`
	WHERE `openid` = '$openid'";
if (!($result = DB::getOne($sql))) {
	echo "<script>";
	echo "alert('您未绑定纸飞机帐号！请绑定纸飞机账号后继续。');";
	echo "window.location.href='http://zfjwx.sinaapp.com/web/bind.php?openid=${openid}&nonce=" . rand() . "';";
	echo "</script>";
	die();
}
?>
</head>
<body>
<h3>校园广播站点歌台</h3>
<h4>欢迎，<?=$result['username']?></h4>
<h4>为你的TA祝福吧！</h4>
<form action="dofm.php" method="get">
	<input type="hidden" name="openid" value="<?=$_GET['openid']?>">
	<div><label for="musicname" class="form_l">歌曲名称</label><input id="musicname" class="form_r" type="text" name="musicname" autofocus required></div>
	<div><label for="author" class="form_l">演唱者</label><input id="author" class="form_r" type="text" name="author" required></div>
	<div><label for="wish" class="form_l">祝福语</label><input id="wish" class="form_r" type="text" name="wish" required></div>
	<div><label for="anonymous" class="form_l">匿名点歌</label><input id="anonymous" class="form_r" type="checkbox" name="anonymous" style="margin:0 2px"></div>
	<input class="button" type="submit" value="提交">
	<input class="button" type="reset" value="重置">
</form>
</body>
</html>