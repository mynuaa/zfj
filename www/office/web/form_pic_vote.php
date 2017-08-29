<?

define("ZFJ", true);

define('WECHATLOGIN', true);
require_once "../includes/init.inc.php";

require_once 'head.php';
$sql = "SELECT * FROM `form_pic_vote`";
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
	$countStr .= "<div><b>#{$i}</b> 作品 {$key} ： {$value} 票</div>";
	$pic = DB::getOne("SELECT `pic_describe`, `pic_url` FROM `wechat_pic_url` WHERE `pic_id` = {$key}");
	$url = preg_replace('/http:\/\/mmbiz\.qpic\.cn\/mmbiz\//', '/photo/', $pic['pic_url']);
	$url = preg_replace('/\/0/', '.jpg', $url);
	$thumb = preg_replace('/\/photo\//', '/photo/thumb_', $url);
	if ($pic['pic_describe'] == '') $pic['pic_describe'] = '暂无描述……';
	$countStr .= "<div>{$pic['pic_describe']}</div>";
	$countStr .= "<img src='{$thumb}' style='max-width:100px;width:50%'><hr>";
}
echo <<<EOF
<body>
	<h3>纸飞机南航青年网络社区<br>军训摄影大赛线上投票</h3>
	<div class="container">
		<h4>得票统计</h4>
		{$countStr}
	</div>
</body>
</html>
EOF;
exit();

$sql = "SELECT * FROM `wechat_pic_url` WHERE `pic_deleted` = 0 ORDER BY RAND()";
$result = DB::getAll($sql);

$init_selected = DB::getOne("SELECT `vote_items` FROM `form_pic_vote` WHERE `vote_openid` = '{$openid}'", 'vote_items');

function show_pic($result, $mod) {
	$s = '';
	$i = 0;
	foreach ($result as $row) {
		$i++;
		if ($i % 2 == $mod) {
			$url = preg_replace('/http:\/\/mmbiz\.qpic\.cn\/mmbiz\//', '/photo/', $row['pic_url']);
			$url = preg_replace('/\/0/', '.jpg', $url);
			$thumb = preg_replace('/\/photo\//', '/photo/thumb_', $url);
			$s .= '<li name="select_' . $row['pic_id'] . '">';
			$s .= '<div class="pic" style="background-image:url(' . $thumb . ')" onclick="show_full_pic(\'' . $url . '\')"></div>';
			$s .= '<div class="pic_info"><b>' . $row['pic_author'] . '</b></div>';
			$s .= '<div class="pic_info">' . ($row['pic_describe'] ? $row['pic_describe'] : '暂无描述……') . '</div>';
			$s .= '</li>';
		}
	}
	return $s;
}

require_once 'head.php';

?>
<link href="../resources/css/web/pic_vote.css" rel="stylesheet">
</head>
<body>
	<h3>纸飞机南航青年网络社区<br>军训摄影大赛线上投票</h3>
	<div class="container">
		<p class="tip">* 点击图片查看大图，点击文字选中</p>
		<p>一个账号可以为<b>两幅</b>作品投票，选出最代表军训生活的照片！</p>
		<p>投票时间：10月13日~10月20日</p>
		<ul class="rs-checkbox-group"><?=show_pic($result, 1)?></ul>
		<ul class="rs-checkbox-group"><?=show_pic($result, 0)?></ul>
		<div style="clear:both;text-align:center">
			<button type="submit" class="mui-btn" data-mui-color="primary" onclick="submit()">提交</button>
		</div>
	</div>
	<script>
		var init_selected="<?=$init_selected?>";
		var openid="<?=$openid?>";
	</script>
	<script src="../resources/js/web/pic_vote.js"></script>
<?

require_once 'footer.php';
?>