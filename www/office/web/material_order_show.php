<?

define("ZFJ", true);
define('WECHATLOGIN', true);

require_once "../includes/init.inc.php";
require_once "head.php";

updateMaterialOrderStatus();

$sql = "SELECT o.*, a.`name`, u.`mobile` FROM `material_orders` o, `material_allmaterial` a, `user` u WHERE o.`deleteornot` = 0 AND o.`mid` = a.`id` AND o.`openid` = '{$_SESSION['openid']}' AND o.`handler` = u.`realname` ORDER BY o.`id` DESC";
$res = DB::getAll($sql);
$status = [
	0 => '<i class="fa fa-hourglass-half"></i> 等待工作人员处理。',
	1 => '<i class="fa fa-check"></i> 工作人员已批准该请求。',
	2 => '<i class="fa fa-sign-out"></i> 请及时取走物品。',
	3 => '<i class="fa fa-angellist"></i> 所借的物品已归还。',
	-1 => '<i class="fa fa-ban"></i> 该请求被工作人员拒绝。',
	-2 => '<i class="fa fa-clock-o"></i> 该请求已过期，请重新预约。',
	-3 => '<i class="fa fa-warning"></i> 逾期未还，请尽快归还物品。',
	-4 => '<i class="fa fa-compress"></i> 与其它已通过的记录有冲突。'
];
foreach ($res as &$row) $row['status_text'] = $status[$row['status']];

?>
	<link rel="stylesheet" href="http://my.nuaa.edu.cn/lib/fontawesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="../resources/css/web/material.css">
</head>
<body>
	<h3>纸飞机南航青年网络社区<br>物资预约平台</h3>
	<div class="container">
		<h4>预约列表</h4>
		<? foreach ($res as &$row): ?>
		<div class="status status_<?=$row['status']?>">
			<? if ($row['status'] == 0 || $row['status'] == -4): ?>
			<button type="button" class="mui-btn del-order" data-mui-color="danger" onclick="del_order(<?=$row['id']?>)"><i class="fa fa-trash"></i></button>
			<? endif; ?>
			<div class="order-list-name">#<?=$row['id']?>: <?=$row['name']?> × <?=$row['count']?></div>
			<div><?=$row['time_start']?> ~ <?=$row['time_end']?></div>
			<div><?=$row['department']?>，<?=$row['person']?></div>
			<? if ($row['pawn'] != ''): ?>
			<div>抵押物品: <b><?=$row['pawn']?></b></div>
			<? endif; ?>
			<? if ($row['handler'] != ''): ?>
			<div>受理人员: <b><?=$row['handler']?></b></div>
			<div>联系方式: <b><?=$row['mobile']?></b></div>
			<? endif; ?>
			<div><?=$row['status_text']?></div>
		</div>
		<hr>
		<? endforeach; ?>
		<button type="button" class="mui-btn" data-mui-color="primary" onclick="location.reload()">刷新</button>
	</div>
	<script src="../resources/js/web/material_order_show.js"></script>
<?

require_once 'footer.php';
