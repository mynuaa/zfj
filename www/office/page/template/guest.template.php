<!--
                    _ooOoo_
                   o8888888o
                   88" . "88
                   (| -_- |)
                   O\  =  /O
                ____/`---'\____
              .'  \\|     |//  `.
             /  \\|||  :  |||//  \
            /  _||||| -:- |||||-  \
            |   | \\\  -  /// |   |
            | \_|  ''\---/''  |   |
            \  .-\__  `-`  ___/-. /
          ___`. .'  /--.--\  `. . __
       ."" '<  `.___\_<|>_/___.'  >'"".
      | | :  `- \`.;`\ _ /`;.`/ - ` : | |
      \  \ `-.   \_ __\ /__ _/   .-` /  /
 ======`-.____`-.___\_____/___.-`____.-'======
                    `=---='
 ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
            佛祖保佑       永无BUG
-->
<!DOCTYPE html>
<html>
<head>
	<script>if(location.href.match(/office$/))location.href=location.href+"/";</script>
	<meta charset="utf-8">
	<meta name="viewport" content="initial-scale=1,maximum-scale=1,user-scalable=no,width=device-width">
	<title>纸飞机电子办公系统</title>
	<link rel="stylesheet" type="text/css" href="/lib/mui/css/mui.min.css">
	<link rel="stylesheet" type="text/css" href="/lib/fontawesome/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="resources/css/common.css">
</head>
<body>
	<div class="background"></div>
	<div class="loginform">
		<p><img src="/template/newzfj/images/logo.png" alt="纸飞机南航青年网络社区"></p>
		<h3>点击下方按钮，在打开的窗口中输入你的登录信息。</h3>
		<button class="mui-btn" data-mui-color="primary" onclick="login()">登录</button>
		<h3 id="success"></h3>
		<div id="guest_links">
			<h3>游客也可以点击下面的链接</h3>
			<a href="?guestpage=knowledge"><button class="mui-btn" data-mui-color="dark">电脑服务部知识库</button></a>
		</div>
	</div>
	<script src="/lib/mui/js/mui.min.js"></script>
	<script src="resources/js/common.js"></script>
	<script>
	function login(){
		window.open(
			"<?=$request?>&origin="+location.hostname+"&port="+location.port,
			"_blank",
			"toolbar=no,location=no,directories=no,status=no,menubar=no,copyhistory=no,width=640,height=640"
		);
	}
	window.onmessage=function(event){
		document.cookie="myauth_info="+JSON.parse(event.data).access_token;
		document.getElementById("success").innerHTML="登录成功！即将跳转……";
		window.location.reload();
	}
	</script>
</body>
</html>
