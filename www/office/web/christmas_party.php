<?php
	define("ZFJ", true);
	define("WECHATLOGIN", true);

	require_once "../includes/init.inc.php";

	$num1 = $_SESSION['openid'][27];
	$num2 = $_SESSION['openid'][26];
	$id = (ord($num1) . ord($num2)) % 52 + 1;
	if(isset($_GET['mid'])) $id = $_GET['mid'];
	$sql = "SELECT `title`, `author`, `url`, `lrc` FROM `christmas_music_list` WHERE `id`={$id}";
	$result = DB::query($sql);
	$music_info = $result -> fetch_assoc();
	$music_info['url'] = "http://ohx8pqias.bkt.clouddn.com/music/" . $music_info['url'];
	$music_info['pic'] = '';
	$info = json_encode($music_info, JSON_UNESCAPED_UNICODE);

	$jsapi_ticket = jsapi_ticket();
	$nonceStr = create_uuid();
	$timestamp = time();
	$url = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
	$string1 = "jsapi_ticket={$jsapi_ticket}&noncestr={$nonceStr}&timestamp={$timestamp}&url={$url}";
	$config = json_encode([
		'nonceStr' => $nonceStr,
		'timestamp' => $timestamp,
		'signature' => sha1($string1)
	], JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="zh">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
	<link rel="stylesheet" href="../resources/css/web/christmas_party.css">
	<title>活动详情</title>
</head>
<body>
	<div class="loading"></div>
	<div class="bg-top"></div>
	<div class="bg-bottom"></div>
	<div class="bg-gradient"></div>

	<div id="part_one">
		<div id="title">给你一首专属幸运歌曲</div>
		<div id="tips">
			<p>据说每个人</p>
			<p>都有属于自己的幸运</p>
			<p>而每一次幸运</p>
			<p>都可以用一首歌曲表达</p>
			<p>你的幸运歌曲是什么呢</p>
			<p>让飞机娘陪你一起听听吧</p>
		</div>
		<button class="button start" onclick="go()">开始听歌</button>
	</div>

	<div id="part_two">
		<div id="title">你的专属幸运歌曲是</div>
		<div id="player1" class="aplayer"></div>
		<button class="button share" onclick="share()">分享给小伙伴</button>
		<div id="ad">
			<p class="ad">12月25日</p>
			<p class="ad">艺术中心小剧场</p>
			<p class="ad">纸飞机第九届蛋蛋晚会</p>
			<p class="ad">等你来</p>
		</div>
	</div>
	<div id="part_three">
		<div id="cover" onclick="unshare()"></div>
		<div id="guide" onclick="unshare()"><img src="../resources/img/shareGuide.png"></div>
	</div>
	<script>
		var info = <?=$info?>;
		var appid = '<?=WECHAT_APPID?>';
		var config = <?=$config?>;
	</script>
	<script src="//res.wx.qq.com/open/js/jweixin-1.0.0.js"></script>
	<script src="../../../../lib/aplayer/APlayer.min.js"></script>
	<script src="../resources/js/web/christmas_party.js"></script>
</body>
</html>