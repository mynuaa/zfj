<?

define("ZFJ", true);

define('WECHATLOGIN', true);
require_once "../includes/init.inc.php";

require_once 'head.php';
$sql = "SELECT * FROM `mc_vote_results`";
$result = DB::getAll($sql);
$count = [];
foreach ($result as $value) {
	if ($value['vote_items'] == '') continue;
	foreach (explode('|', $value['vote_items']) as $item) {
		$item = intval($item);
		if (isset($count[$item])) $count[$item]++;
		else $count[$item] = 1;
	}
}
arsort($count);
$countStr = '';
$i = 0;
foreach ($count as $key => $value) {
	$i++;
	$pic = DB::getOne("SELECT `pic_author`, `pic_url` FROM `mc_vote_works` WHERE `pic_id` = {$key}");
	$countStr .= "<div><b>#{$i}</b> {$pic['pic_author']} ： {$value} 票</div>";
	$countStr .= "<img src='{$pic['pic_url']}' style='max-width:100px;width:50%'><hr>";
}
echo <<<EOF
<body>
	<h3>纸飞机南航青年网络社区<br>MC大赛线上投票</h3>
	<div class="container">
		<h4>得票统计</h4>
		{$countStr}
	</div>
</body>
</html>
EOF;
exit();



$sql = "SELECT * FROM `mc_vote_works`";
$result = DB::getAll($sql);

$init_selected = DB::getOne("SELECT `vote_items` FROM `mc_vote_results` WHERE `vote_openid` = '{$openid}'", 'vote_items');
function show_pic($result) {
	$s = '';
	foreach ($result as $row ){
			$url = $row['pic_url'];
			$author = $row['pic_author'];
			$s .= '<li name="select_' . $row['pic_id'] . '">';
			$s .= '<div class="pic" style="background-image:url(' . $url . ')" onclick="show_full_pic(\''. $url .'\')"></div>';
			$s .= '<div class="pic_info"><b>' . $row['pic_author'] . '</b></div>';
			$s .= '</li>';
		}
	return $s;
}
require_once 'head.php';

?>
<link href="../resources/css/web/pic_vote.css" rel="stylesheet">
</head>
<body>
	<h3>纸飞机南航青年网络社区<br>MC大赛线上投票</h3>
	<div class="container">
		<p class="tip">* 点击图片查看大图，点击文字选中</p>
		<p>一个账号可以为<b>三名</b>玩家投票，选出你最喜欢的建筑和玩家！</p>
		<p>投票时间：12月6日~12月14日</p>
		<ul class="rs-checkbox-group" style="margin:25%"><?=show_pic($result)?></ul>
		<div style="clear:both;text-align:center">
			<button type="submit" class="mui-btn" data-mui-color="primary" onclick="Submit()">提交</button>
		</div>
		<p>更多图片，请上论坛MC大赛专版浏览</p>
		<p class="tip">!! 论坛账号仍然可以投票</p>
	</div>
	<script>
		var init_selected="<?=$init_selected?>";
		var openid="<?=$openid?>";
	</script>
	<script src="../resources/js/web/pic_vote.js"></script>
<?

require_once 'footer.php';
?>
