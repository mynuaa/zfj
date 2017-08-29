<body>
<?
	if ($row) {
?>
		<h3>纸飞机电脑服务部<br>预约维修平台</h3>
		<div class="container">
			<h4>提交失败</h4>
			<p>你还有未受理的业务，不能一次性提交多次请求哦！</p>
			<p>如果想取消之前的业务，请在菜单中选择：<b>电脑维修</b>→<b>取消预约</b>。</p>
			<p class="tip">* 你当前的预约请求：</p>
			<table width="100%">
				<tr><th>预约号</th><td><?=$row['record_id']?></td></tr>
				<tr><th>学号</th><td><?=$row['stu_num']?></td></tr>
				<tr><th>手机</th><td><?=$row['user_mobile']?></td></tr>
				<tr><th>电子邮箱</th><td><?=$row['email']?></td></tr>
				<tr><th>电脑品牌</th><td><?=$row['oem']?></td></tr>
				<tr><th>故障情况</th><td><?=$row['prob']?></td></tr>
			</table>
		</div>
<?
		require_once 'footer.php';
		exit();
	}
	// 添加数据
	$time = date("Y-m-d H:i:s");
	$sql = "INSERT INTO `repair_record`
		(`stu_num`, `user_mobile`, `email`, `oem`, `prob`, `add_time`, `openid`)
		VALUES
		('$stu_num', '$mobile', '$email', '$oem', '$prob', '$time', '$openid')";
	DB::query($sql);
	$GLOBALS['cnt']->incr('RepairQueueStatus');
	// 获取受理编号
	$sql = "SELECT `record_id` FROM `repair_record` WHERE `openid` = '$openid' AND `status` = 0";
	$get = DB::getOne($sql, 'record_id');
?>
	<h3>纸飞机电脑服务部<br>预约维修平台</h3>
	<div class="container">
		<h4>提交成功</h4>
		<p>服务部的小伙伴们已经收到信息了。</p>
		<p>你的受理编号为<b>【<?=$get?>】</b>，你可以从【电脑维修→我的预约】中查看本条预约信息。</p>
		<p class="tip">* 时间：周日至周五，晚上7点至9点半（9点之后不接单）</p>
		<p class="tip">* 地点：<b>西区艺术中心A212、东区大学生发展中心509</b></p>
		<p class="tip">* 流程：<b>向值班人员出示受理编号，等待维修人员接单</b></p>
		<p class="tip">* 预约三天内有效，逾期自动删除。</p>
		<p class="tip">* 请务必注意带上电源。</p>
<!-- 		<? if ($remain == 0): ?>
		<p>你是预约队伍中的第一个人。</p>
		<? else: ?>
		<p>在你前面还有 <?=$remain?> 位同学。不过没关系，由于维修人员多，处理问题的速度快，前面的人不会占用太多时间的，因此直接带上电脑过来就好啦！</p>
		<? endif; ?>
 -->	</div>
<?

require_once 'footer.php';
