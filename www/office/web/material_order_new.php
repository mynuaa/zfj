<?

define("ZFJ", true);
define('WECHATLOGIN', true);

require_once "../includes/init.inc.php";
require_once "head.php";

?>
	<link rel="stylesheet" href="http://my.nuaa.edu.cn/lib/fontawesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="../resources/css/web/common.css">
	<link rel="stylesheet" href="../resources/css/web/material.css">
</head>
<body>
<body>
<? if (get_setting('repair_status') == 0): ?>
	<div class="container">
		<h4>当前无法预约</h4>
		<div>现在不属于纸飞机电脑服务部的值班日期。</div>
		<div>法定节假日前一天至结束当晚不值班。</div>
	</div>
<? else: ?>
	<h3>纸飞机南航青年网络社区<br>物资预约平台</h3>
	<div class="container">
		<form class="order-form">
			<h4>设置借用日期 (包含起止点)</h4>
			<div class="mui-form-group">
				<input class="mui-form-control time_borrow" type="date" name="time_start">
				~
				<input class="mui-form-control time_borrow" type="date" name="time_end">
			</div>
			<span class="tip">* 修改时间后请点击下方的“更新”按钮，以获取该时间段内各个物品可以提供的最大数量。<span class="red">此操作之后，当前页面的借用数据将清空，请谨慎操作！</span></span>
			<p>
				<button type="button" class="mui-btn" data-mui-color="danger" onclick="getAvailableCount()">更新</button>
				<span class="tip" id="update-tip">各物资剩余数量已更新</span>
			</p>
		</form>
		<form class="order-form">
			<h4>物资清单</h4>
			<div id="material-list"><p>物资加载中……</p></div>
			<br>
		</form>
		<form class="order-form" method="post" onsubmit="return order()">
			<h4>请确认</h4>
			<div class="mui-form-group">
				<p><b>物品清单</b>: <span id="ref_detail">空</span></p>
				<p><b>计费规则</b>: Σ(押金+租金·数量·系数)</p>
				<p class="tip red">* 三天之内系数为 1，第四天起每天 +1</p>
				<p><b>参考价格</b>: 租金 <span id="ref_rental">0</span> 元，押金: <span id="ref_deposit">0</span> 元</p>
				<p><b>抵押物品</b>: 校园卡/身份证/学生证/社保卡</p>
				<p><b>受理时间</b>: 每周日至周五 19:00~21:00，节假日开始前一天至结束当晚不值班</p>
				<p><b>受理地点</b>: 西区艺术中心 A212</p>
			</div>
			<h4>借用者信息</h4>
			<div class="mui-form-group">
				<input class="mui-form-control" type="text" name="department">
				<label class="mui-form-floating-label">组织名或个人姓名</label>
			</div>
			<div class="mui-form-group">
				<input class="mui-form-control" type="tel" name="person">
				<label class="mui-form-floating-label">联系方式</label>
			</div>
			<p>
				<input type="hidden" name="openid" value="<?=$openid?>">
				<button type="submit" class="mui-btn" data-mui-color="primary">提交</button>
			</p>
		</form>
	</div>
	<script src="../resources/js/web/material_order_new.js"></script>
<? endif; ?>
<?

require_once 'footer.php';
