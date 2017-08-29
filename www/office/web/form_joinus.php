<?

define("ZFJ", true);

if (!isset($_POST['join_name'])) define('WECHATLOGIN', true);
require_once "../includes/init.inc.php";

require_once 'head.php';
// echo <<<EOF
// <body>
// 	<h3>纸飞机南航青年网络社区<br>2016学年招新报名</h3>
// 	<div class="container">
// 		<h4>线上报名通道已关闭，感谢你支持纸飞机！</h4>
// 	</div>
// </body>
// </html>
// EOF;
if (isset($_POST['join_name'])) {
	$key = ['join_openid', 'join_name', 'join_qq', 'join_stu_num', 'join_major', 'join_mobile', 'join_departments', 'join_why', 'join_duty', 'join_username', 'join_hobby', 'join_exp'];
	$values = [];
	$updates = [];
	$keys = array_map(function ($item) { return "`{$item}`"; }, $key);
	foreach ($key as $value) $values []= "'{$_POST[$value]}'";
	foreach ($key as $value) $updates []= "`{$value}` = '{$_POST[$value]}'";
	$keys = implode(',', $keys);
	$values = implode(',', $values);
	$updates = implode(',', $updates);
	$sql = "INSERT INTO `form_wechat_joinus` ({$keys}) VALUES ({$values}) ON DUPLICATE KEY UPDATE {$updates}";
	DB::query($sql);
	require_once 'head.php';
// 	echo <<<EOF
// <body>
// 	<h3>纸飞机南航青年网络社区<br>2016学年招新报名</h3>
// 	<div class="container">
// 		<h4>线上报名已截至，欢迎学弟学妹们12、13号晚7点来艺术中心一楼现场报名</h4>
// 	</div>
// </body>
// </html>
// EOF;
}
die('<body>
	<h3>纸飞机南航青年网络社区<br>2016学年招新报名</h3>
	<div class="container">
		<h4>线上报名已截至，欢迎学弟学妹们12、13号晚7点来艺术中心一楼现场报名</h4>
	</div>
</body>
</html>');

require_once 'head.php';

?>
</head>
<body>
	<h3>纸飞机南航青年网络社区<br>2016学年招新报名表</h3>
	<div class="container">
		<form action="form_joinus.php" method="post">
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
				<input type="tel" name="join_qq" class="mui-form-control" value="<?=$row['join_qq']?>" required>
				<label class="mui-form-floating-label">QQ（qq）</label>
			</div>
			<div class="mui-form-group">
				<input type="text" name="join_stu_num" class="mui-form-control" value="<?=($row?$row['join_stu_num']:$_SESSION['user']['stu_num'])?>" required>
				<label class="mui-form-floating-label">学号（student number）</label>
			</div>
			<div class="mui-form-group">
				<input type="text" name="join_major" class="mui-form-control" value="<?=$row['join_major']?>" required>
				<label class="mui-form-floating-label">专业（major）</label>
			</div>
			<div class="mui-form-group">
				<input type="tel" name="join_mobile" class="mui-form-control" value="<?=$row['join_mobile']?>" required>
				<label class="mui-form-floating-label">手机（mobile）</label>
			</div>
			<h5>部门（departments）</h5>
			<input type="hidden" name="join_departments" id="join_departments" value="<?=$row['join_departments']?>">
			<ul class="rs-checkbox-group">
				<? foreach ($GLOBALS['department'] as $value): ?>
				<li name="<?=$value?>"><?=$value?></li>
				<? endforeach; ?>
			</ul>
			<div class="mui-form-group">
				<textarea name="join_why" class="mui-form-control" required><?=$row['join_why']?></textarea>
				<label class="mui-form-label">为什么要加入（why join）</label>
			</div>
			<div class="mui-form-group">
				<textarea name="join_duty" class="mui-form-control" required><?=$row['join_duty']?></textarea>
				<label class="mui-form-label">你眼中的部门职责（duties in your thought）</label>
			</div>
			<h4>选填</h4>
			<div class="mui-form-group">
				<input type="text" name="join_username" class="mui-form-control" value="<?=($row?$row['join_username']:$_SESSION['user']['username'])?>">
				<label class="mui-form-floating-label">纸飞机ID（forum username）</label>
			</div>
			<div class="mui-form-group">
				<textarea name="join_hobby" class="mui-form-control"><?=$row['join_hobby']?></textarea>
				<label class="mui-form-label">爱好/特长（hobby/specialty）</label>
			</div>
			<div class="mui-form-group">
				<textarea name="join_exp" class="mui-form-control"><?=$row['join_exp']?></textarea>
				<label class="mui-form-label">任职经历（working experience）</label>
			</div>
			<button type="submit" class="mui-btn" data-mui-color="primary">我要加入</button>
		</form>
	</div>
	<script src="../resources/js/web/join.js"></script>
<?

require_once 'footer.php';
