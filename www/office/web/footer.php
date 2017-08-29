<? require_once ROOT_PATH . 'hacking.php'; ?>
	<footer>技术支持：纸飞机南航青年网络社区<br><a href="http://my.nuaa.edu.cn">http://my.nuaa.edu.cn</a></footer>
	<script src="http://my.nuaa.edu.cn/lib/mui/js/mui.min.js"></script>
	<? if (preg_match('/Windows Phone/', $_SERVER['HTTP_USER_AGENT'])): ?>
	<script>
	var err=document.createElement("div");
	err.className="err";
	err.innerText="检测到你正在使用 Windows Phone 设备，微信的 Windows Phone 版本不支持表单的 POST 提交，我们暂时无法解决这个问题。提交数据请使用安卓或 iOS 手机。感谢你支持纸飞机。";
	var container=$(".container");
	container.insertBefore(err,container.childNodes[0]);
	</script>
	<? endif; ?>
</body>
</html>