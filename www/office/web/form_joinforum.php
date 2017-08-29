<?

define("ZFJ", true);
if (!isset($_POST['join_name'])) define('WECHATLOGIN', true);

require_once "../includes/init.inc.php";

if (isset($_POST['join_name'])) {
	$key = ['join_openid', 'join_name', 'join_qq', 'join_stu_num', 'join_major', 'join_username', 'join_mobile', 'join_departments', 'join_why', 'join_dream', 'join_sug'];
	$values = [];
	$updates = [];
	$keys = array_map(function ($item) { return "`{$item}`"; }, $key);
	foreach ($key as $value) $values []= "'{$_POST[$value]}'";
	foreach ($key as $value) $updates []= "`{$value}` = '{$_POST[$value]}'";
	$keys = implode(',', $keys);
	$values = implode(',', $values);
	$updates = implode(',', $updates);
	$sql = "INSERT INTO `form_wechat_joinforum` ({$keys}) VALUES ({$values}) ON DUPLICATE KEY UPDATE {$updates}";
	DB::query($sql);
	require_once 'head.php';
	echo <<<EOF
<body>
	<h3>纸飞机南航青年网络社区<br>2015学年版主招聘报名表</h3>
	<div class="container">
		<h4>报名成功！近期管理员会通过论坛的站内消息联系你，不要错过哦！</h4>
	</div>
</body>
</html>
EOF;
	exit();
}

$sql = "SELECT * FROM `form_wechat_joinforum` WHERE `join_openid` = '{$openid}'";
$row = DB::getOne($sql);

require_once 'head.php';

?>
</head>
<body>
	<h3>纸飞机南航青年网络社区<br>2015学年版主招聘报名表</h3>
	<div class="container">
		<form action="joinforum.php" method="post">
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
			<div class="mui-form-group">
				<input type="text" name="join_username" class="mui-form-control" value="<?=($row?$row['join_username']:$_SESSION['user']['username'])?>" required>
				<label class="mui-form-floating-label">纸飞机ID（forum username）</label>
			</div>
			<h5>区版选择</h5>
			<input type="hidden" name="join_departments" id="join_departments" value="<?=$row['join_departments']?>">
			<ul class="rs-checkbox-group">
				<li name="我的南航">我的南航</li>
				<div class="submenu">
					<li name="2015新生专版">2015新生专版</li>
					<li name="纸飞机军训摄影大赛">纸飞机军训摄影大赛</li>
					<li name="校园生活">校园生活</li>
					<li name="职场资讯">职场资讯</li>
					<li name="美食联盟">美食联盟</li>
					<li name="研究生专版">研究生专版</li>		
				</div>
				<li name="学术科技">学术科技</li>
				<div class="submenu">
					<li name="学习交流">学习交流</li>
					<li name="课业资料交流">课业资料交流</li>
					<li name="科创活动交流">科创活动交流</li>
					<li name="科学会不会">科学会不会</li>
					<li name="电脑技巧">电脑技巧</li>
					<li name="掌上电子">掌上电子</li>
				</div>
				<li name="文体艺术">文体艺术</li>
				<div class="submenu">
					<li name="青春思辨会">青春思辨会</li>
					<li name="文学天地">文学天地</li>
					<li name="艺术中心画室">艺术中心画室</li>
					<li name="影视放映厅">影视放映厅</li>
					<li name="音乐室">音乐室</li>
					<li name="体育沙龙">体育沙龙</li>
				</div>
				<li name="情感休闲">情感休闲</li>
				<div class="submenu">
					<li name="怦然心动">怦然心动</li>
					<li name="成长·感悟·人生">成长·感悟·人生</li>
					<li name="动漫领域">动漫领域</li>
					<li name="游戏空间站">游戏空间站</li>
					<li name="桌游天地">桌游天地</li>
					<li name="砚湖大水坑">砚湖大水坑</li>
				</div>
				<li name="青春南航">青春南航</li>
				<div class="submenu height7">
					<li name="校园合作伙伴">校园合作伙伴</li>
					<li name="校级学生组织">校级学生组织</li>
					<li name="社彩斑斓">社彩斑斓</li>
					<li name="志愿服务">志愿服务</li>
					<li name="挑战杯">挑战杯</li>
					<li name="暑期社会实践">暑期社会实践</li>
					<li name="五月的花海">五月的花海</li>
				</div>
				<li name="学院风采">学院风采</li>
				<div class="submenu height17">
					<li name="长空铸剑">长空铸剑（1院）</li>
					<li name="能动我心">能动我心（2院）</li>
					<li name="紫冬花开">紫冬花开（3院）</li>
					<li name="动感IT">动感IT（4院）</li>
					<li name="机电飞扬">机电飞扬（5院）</li>
					<li name="材满乾坤">材满乾坤（6院）</li>
					<li name="WIN7">WIN7（7院）</li>
					<li name="理行天下">理行天下（8院）</li>
					<li name="商统四海·理御八方">商统四海·理御八方（9院）</li>
					<li name="人仁忍韧">人仁忍韧（10院）</li>
					<li name="艺海扬帆">艺海扬帆（11院）</li>
					<li name="在外院">在外院（12院）</li>
					<li name="魅力航天">魅力航天（15院）</li>
					<li name="新鲜的石榴">新鲜的石榴（16院）</li>
					<li name="国防生专版">国防生专版</li>	
				</div>
			</ul>
			<div class="mui-form-group">
				<textarea name="join_why" class="mui-form-control" required><?=$row['join_why']?></textarea>
				<label class="mui-form-label">申请理由（why join）</label>
			</div>
			<h4>选填</h4>		
			<div class="mui-form-group">
				<textarea name="join_dream" class="mui-form-control"><?=$row['join_dream']?></textarea>
				<label class="mui-form-label">板块憧憬（dream）</label>
			</div>
			<div class="mui-form-group">
				<textarea name="join_sug" class="mui-form-control"><?=$row['join_sug']?></textarea>
				<label class="mui-form-label">网站建议（suggestion）</label>
			</div>
			<button type="submit" class="mui-btn" data-mui-color="primary">我要加入</button>
		</form>
	</div>
	<footer>技术支持：纸飞机南航青年网络社区<br><a href="http://my.nuaa.edu.cn">http://my.nuaa.edu.cn</a></footer>
	<script src="../resources/js/web/join.js"></script>
	<script src="../resources/js/mui.min.js"></script>
</body>
</html>