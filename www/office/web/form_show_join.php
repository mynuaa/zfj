<?php 
define("ZFJ", true);

if(!isset($_POST['join_name']))
	define('WECHATLOGIN',true);
require_once "../includes/init.inc.php";

if(isset($_POST['join_name'])){
	$key = ['join_openid', 'join_name', 'join_stu_id', 'join_moblie', 'join_qq', 'join_showname', 'join_showtype', 'join_shownum', 'join_showtime'];
	$values = [];
	$updates = [];
	$keys = array_map(function ($item){ return "`{$item}`";}, $key);
	foreach ($key as $value)
		$values[] = "'{$_POST[$value]}'";
	foreach ($key as $value)
		$updates[] = "`{$value}` = '{$_POST[$value]}'";
	$keys = implode(',', $keys);
	$values = implode(',', $values);
	$updates = implode(',', $updates);
	$sql = "INSERT INTO `form_wechat_showjoin` ({$keys}) VALUES ({$values}) ON DUPLICATE KEY UPDATE {$updates}";
	DB::query($sql);
	require_once 'head.php';
	echo <<<EOF
<body>
	<h3>纸飞机南航青年网络社区<br>第八届蛋蛋晚会节目申请表</h3>
	<div class="container">
		<h4>报名成功！请等待我们的短信通知吧！</h4>
	</div>
</body>
</html>
EOF;
	exit();
}

$sql = "SELECT * FROM `form_wechat_showjoin` WHERE `join_openid` = '{$openid}'";
$row = DB::getone($sql);

require_once 'head.php';

?>
</head>
	<h3>纸飞机南航青年网络社区<br>第八届蛋蛋晚会节目申请表</h3>
	<div class="container">
		<form action="form_show_join.php" method="post">
			<h5 class="tip" style="color:red">本页面包含登录信息，请勿将链接发给他人</h5>
			<input type="hidden" name="join_openid" value="<?=$openid?>">
			<div class="mui-form-group">
				<input type="text" class="mui-form-control" name="join_name" value="<?=$row['join_name']?>">
				<label class="mui-form-floating-label">姓名</label>
			</div>	
			<div class="mui-form-group">
				<input type="text" class="mui-form-control" name="join_stu_id" value="<?=$row['join_stu_id']?>">
				<label class="mui-form-floating-label">学号</label>
			</div>			
			<div class="mui-form-group">
				<input type="text" class="mui-form-control" name="join_qq" value="<?=$row['join_qq']?>">
				<label class="mui-form-floating-label">QQ</label>
			</div>			
			<div class="mui-form-group">
				<input type="text" class="mui-form-control" name="join_mobile" value="<?=$row['join_moblie']?>">
				<label class="mui-form-floating-label">手机</label>
			</div>			
			<div class="mui-form-group">
				<input type="text" class="mui-form-control" name="join_showname" value="<?=$row['join_showname']?>">
				<label class="mui-form-floating-label">节目名称</label>
			</div>			
			<div class="mui-form-group">
				<input type="text" class="mui-form-control" name="join_showtype" value="<?=$row['join_showtype']?>">
				<label class="mui-form-floating-label">节目类别</label>
			</div>			
			<div class="mui-form-group">
				<input type="text" class="mui-form-control" name="join_shownum" value="<?=$row['join_shownum']?>">
				<label class="mui-form-floating-label">参演人数</label>
			</div>			
			<div class="mui-form-group">
				<input type="text" class="mui-form-control" name="join_showtime" value="<?=$row['join_showtime']?>">
				<label class="mui-form-floating-label">节目时长</label>
			</div>
			<button class="mui-btn" type="submit" data-mui-color="primary">我要申请</button>
		</form>
	</div>
	<?php 
	require_once 'footer.php';
	 ?>