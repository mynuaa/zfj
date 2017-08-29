<?

define("ZFJ", true);
define('WECHATLOGIN', true);

require_once "../includes/init.inc.php";
require_once "head.php";

$sql = "SELECT * FROM `repair_record` WHERE (`openid` = '{$_SESSION['openid']}' OR `stu_num` = '{$_SESSION['user']['stu_num']}') AND `status` != -1 ORDER BY `status`, `record_id` DESC";
$records = DB::getAll($sql);

$status = [
	0 => 'hourglass-half',
	1 => 'wrench',
	2 => 'angellist'
];

?>
	<link rel="stylesheet" href="http://my.nuaa.edu.cn/lib/fontawesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="../resources/css/web/repair.css">
</head>
<body>
	<div style="display:none"><?=$_SESSION['openid']?></div>
	<h3>纸飞机电脑服务部<br>维修预约记录</h3>
	<div class="container">
		<!-- <div class="form order-form"> -->
			<h4>确认以下信息</h4>
			<ol>
				<li>值班时间：周日至周五 19:00~21:00，节假日前一天至结束当晚不值班</li>
				<li class="red">值班地点：西区艺术中心 A212，东区大学生发展中心 509</li>
				<li class="red">请在预约完毕之后三天内前来维修</li>
				<li>特殊情况（如蛋蛋晚会）时不值班，会有微信提前推送</li>
				<li>请提前备份好重要数据，或维修时务必向维修人员说明留意数据完整</li>
				<li>清灰/拆机服务暂不提供</li>
			</ol>
		<!-- </div> -->
		<h4>预约列表</h4>
		<? foreach ($records as $row): ?>
		<div class="status status_<?=$row['status']?>" id="record-<?=$row['record_id']?>">
			<? if ($row['status'] == 0): ?>
				<button type="button" class="mui-btn del-order" data-mui-color="danger" onclick="del(<?=$row['record_id']?>)"><i class="fa fa-trash"></i></button>
			<? elseif ($row['status'] == 2): ?>
				<button type="button" class="mui-btn show-score" data-mui-color="primary" onclick="location.href='feedback_mobile.php?code=<?=md5($row['record_id'] . $row['start_time'] . $row['end_time'])?>&record_id=<?=$row['record_id']?>'"><i class="fa fa-bar-chart"></i></button>
			<? endif; ?>
			<div class="order-list-name">
				<i class="fa fa-<?=$status[$row['status']]?>"></i>
				<span>#<?=$row['record_id']?>: <?=$row['stu_num']?>，<?=$row['oem']?></span>
			</div>
			<div>手机: <b><?=$row['user_mobile']?></b></div>
			<div>邮箱: <b><?=$row['email']?></b></div>
			<div>问题: <b><?=$row['prob']?></b></div>
			<? if ($row['status'] == 2 && $row['grade'] == null): ?>
			<div>点击右边的按钮可进入反馈页面评分。</div>
			<? elseif ($row['status'] == 2): ?>
			<div>评分: <b><?=$row['grade']?></b></div>
			<? endif; ?>
			<hr>
		</div>
		<? endforeach; ?>
		<button type="button" class="mui-btn" data-mui-color="primary" onclick="location.reload()">刷新</button>
	</div>
	<script src="../resources/js/web/repair_order_show.js"></script>
<?

require_once 'footer.php';
