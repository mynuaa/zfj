<?

define('ZFJ', true);
if (!isset($_POST['flag'])) define('WECHATLOGIN', true);

require_once '../includes/init.inc.php';
require_once 'head.php';
$sql = "SELECT * FROM `ticket` WHERE `openid` = '$openid'";
$result = DB::query($sql);
if($result){
	// $sql = "SELECT `id` FROM `ticket` ORDER BY `id` DESC";
	// $results = DB::getOne($sql, 'id');
	// if (!$results || !isset($results)) $results = 0;
	// if($results<200){
	// 	$sql = "INSERT INTO `ticket`(`openid`) VALUES('{$_POST['flag']}') ";
	// 	$stmt = DB::query($sql);
	// 	if($stmt){
	// 		$msg = '抢票成功';
	// 	}else{
	// 		$msg = '抢票失败，请重新尝试';
	// 	}
	// }else{
	// 	$msg = '很遗憾，晚会门票已被抢光';
	// }
	$msg = '抢票成功,请在周三9点到21点于纸飞机办公室领票';		
}else{
	$msg = '很遗憾，未能抢到票';
}


?>
<link rel="stylesheet" type="text/css" href="../resources/css/web/ticket.css">
</head>
	<h3>纸飞机南航青年网络社区<br>第八届蛋蛋晚会抢票</h3>

	<div class="container">
		<?php
			if(isset($msg)){
				?>
					<div id="ticket-msg">
						<p><?= $msg?></p>		
					</div>
				<?php		
			}
		?>
		<div id="ticket-img">
			<img src="../resources/img/ticket.jpeg">
		</div>
		<br>
		<div id="ticket-con">
			<p>晚会主题“次元崩塌”</p>
			<p>意在表现次元壁破碎与次元崩塌后的秩序恢复，以此向2015年由文学作品改编而成的影视作品、各大动漫力作致敬</p>
			<p>晚会共计十三个节目三个章节，分别代表次元壁崩塌、崩塌后的混乱及恢复次元壁。</p>
			
		</div>
		<!-- <br> -->
		<!-- <form action="get_ticket.php" method="post">
			<input type="hidden" name="flag" value="<?= $openid?>">
			<button class="mui-btn" type="submit" data-mui-color="primary">我要抢票</button>
			<span>一人一票</span>
		</form> -->
	</div>
	
<?

require_once 'footer.php';
