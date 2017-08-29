function truncate() {
	var wall=document.createElement("div");
	wall.id="wall";
	document.body.appendChild(wall);
	dom=document.getElementById("wall");
	dom.innerHTML=
	'<div id="conf">'+
		'<div style="margin-top:12px"><b>清空签到记录</b></div>'+
		'<div style="margin:10px 0">确定要删除所有的签到记录吗？</div>'+
		'<div>此操作不可恢复！</div>'+
		'<input type="submit" class="danger" value="确定" onclick="window.location.href=\'?action=truncate\'"> <input type="reset" value="关闭" onclick="cancel()">'+
	'</div>';
}
function cancel() {
	var dom = document.getElementById("wall");
	dom.parentNode.removeChild(dom);
}