<? require_once ROOT_PATH . 'hacking.php'; ?>
<!DOCTYPE html>
<html lang="zh">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="initial-scale=1,maximum-scale=1,user-scalable=no,width=device-width">
	<link rel="stylesheet" href="resources/css/guestpage/knowledge.css">
	<title>纸飞机电脑服务部知识库</title>
</head>
<body>
	<div class="header"></div>
	<div class="wrapper">
		<form action="">
			<input type="hidden" name="search" value="0">
			<input type="text" name="key" placeholder="搜索问题...">
			<button type="submit">搜索</button>
		</form>
		<div id="content"></div>
	</div>
	<script src="resources/js/common.js"></script>
	<script src="resources/js/guestpage/knowledge.js"></script>
</body>
</html>