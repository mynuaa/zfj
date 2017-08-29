<?

define("ZFJ", true);
define('WECHATLOGIN', true);

require_once "../includes/init.inc.php";
require_once "head.php";

if (isset($_GET['describe'])) {
	$sql = "UPDATE `wechat_pic_url` SET `pic_describe` = '{$_GET['describe']}' WHERE `pic_author_openid` = '{$openid}'";
	DB::query($sql);
	require_once 'head.php';
	echo <<<EOF
<body>
	<h3>纸飞机军训摄影大赛</h3>
	<div class="container">
		<h4>照片描述更新成功！</h4>
	</div>
</body>
</html>
EOF;
	exit();
}

$sql = "SELECT * FROM `wechat_pic_url` AS `cnt` WHERE `pic_author_openid` = '{$openid}'";

?>
</head>
<body>
<? if ($row = DB::getOne($sql)): ?>
	<h3>纸飞机军训摄影大赛</h3>
	<div class="container">
		<form action="" method="get">
			<h5 class="tip" style="color:red">* 本页面包含登录信息，请勿将链接发给他人</h5>
			<h5 class="tip"  style="color:red">* 为防止刷屏，限制一个微信号只可投一稿，重复上传会覆盖之前的投稿</h5>
			<div class="mui-form-group">
				<textarea class="mui-form-control" name="describe" rows="8" placeholder="在这里写下描述吧：拍摄场景、图片的寓意等……"><?=$row['pic_describe']?></textarea>
				<label class="mui-form-label">描述一下你的照片（describe your photo）</label>
			</div>
			<button type="submit" class="mui-btn" data-mui-color="primary">写好了</button>
		</form>
	</div>
<? else: ?>
	<h3>纸飞机军训摄影大赛</h3>
	<div class="container">
		<p class="tip">* 你还没有上传照片哦！把照片传给飞机娘就可以了！</p>
	</div>
<? endif; ?>
	<footer>
		<p>技术支持：纸飞机南航青年网络社区</p>
	</footer>
</body>
</html>