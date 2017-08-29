<?

define("ZFJ", true);

if (!isset($_POST['join_name'])) define('WECHATLOGIN', true);
require_once "../includes/init.inc.php";

if (isset($_POST['join_name'])) {
	$key = ['join_openid', 'join_name', 'join_qq', 'join_stu_num', 'join_mobile', 'join_type', 'join_username'];
	$values = [];
	$updates = [];
	$keys = array_map(function ($item) { return "`{$item}`"; }, $key);
	foreach ($key as $value) $values []= "'{$_POST[$value]}'";
	foreach ($key as $value) $updates []= "`{$value}` = '{$_POST[$value]}'";
	$keys = implode(',', $keys);
	$values = implode(',', $values);
	$updates = implode(',', $updates);
	$sql = "INSERT INTO `form_mc_join` ({$keys}) VALUES ({$values}) ON DUPLICATE KEY UPDATE {$updates}";
	DB::query($sql);
	require_once 'head.php';
	echo <<<EOF
<body>
	<h3>纸飞机南航青年网络社区<br>Minecraft大赛微信报名</h3>
	<div class="container">
		<h4>报名成功！请等待我们的通知吧！</h4>
	</div>
</body>
</html>
EOF;
	exit();
}

$sql = "SELECT * FROM `form_mc_join` WHERE `join_openid` = '{$openid}'";
$row = DB::getOne($sql);

require_once 'head.php';

?>
</head>
<body>
	<h3>纸飞机南航青年网络社区<br>Minecraft大赛微信报名</h3>
	<div class="container">
		<form action="form_mc_join.php" method="post">
			<? if ($_SESSION['user']['username'] != ''): ?>
			<h5 class="tip">* 你已绑定纸飞机，部分内容将自动填写</h5>
			<? endif; ?>
			<h5 class="tip" style="color:red">* 本页面包含登录信息，请勿将链接发给他人</h5>
			<h4>必填</h4>
			<input type="hidden" name="join_openid" value="<?=$openid?>">
			<div class="mui-form-group">
				<input type="text" name="join_name" class="mui-form-control" value="<?=$row['join_name']?>" required>
				<label class="mui-form-floating-label">姓名（name）</label>
			</div>
			<div class="mui-form-group">
				<input type="text" name="join_stu_num" class="mui-form-control" value="<?=($row?$row['join_stu_num']:$_SESSION['user']['stu_num'])?>" required>
				<label class="mui-form-floating-label">学号（student number）</label>
			</div>
			<div class="mui-form-group">
				<input type="tel" name="join_qq" class="mui-form-control" value="<?=$row['join_qq']?>" required>
				<label class="mui-form-floating-label">QQ（qq）</label>
			</div>
			<div class="mui-form-group">
				<input type="tel" name="join_mobile" class="mui-form-control" value="<?=$row['join_mobile']?>" required>
				<label class="mui-form-floating-label">手机（mobile）</label>
			</div>
			<div class="mui-form-group">
				<select name="join_type" class="mui-form-control" required>
					<option value="0"<?=($row['join_type'] == "0" ? " selected" : "")?>>建造</option>
					<option value="1"<?=($row['join_type'] == "1" ? " selected" : "")?>>生存</option>
					<option value="2"<?=($row['join_type'] == "2" ? " selected" : "")?>>极限</option>
				</select>
				<label class="mui-form-floating-label">参赛类型（type）</label>
			</div>
			<h4>选填</h4>
			<div class="mui-form-group">
				<input type="text" name="join_username" class="mui-form-control" value="<?=($row?$row['join_username']:$_SESSION['user']['username'])?>">
				<label class="mui-form-floating-label">纸飞机ID（forum username）</label>
			</div>
			<button type="submit" class="mui-btn" data-mui-color="primary">我要报名</button>
		</form>
	</div>
	<script src="js/join.js"></script>
<?

require_once 'footer.php';
