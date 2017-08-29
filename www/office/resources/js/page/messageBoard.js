function reply(id,name,openid){
	showDialog("与 "+name+" 的对话历史",
		'<form action="?action=messageBoard&type=reply&id='+id+'" method="post">'+
			'<div class="history"><i class="fa fa-spin fa-spinner"></i> 加载中</div>'+
			'<div class="mui-form-group">'+
				'<input class="mui-form-control" type="text" name="reply" required>'+
				'<label class="mui-form-floating-label">回复</label>'+
			'</div>'+
			'<button type="submit" class="mui-btn" data-mui-color="primary">发送</button>'+
		'<form>');
	ajaxAction(
		"ajax.php",
		{
			"m" : "messageHistory",
			"openid" : openid,
		},
		function(d){
			var history = $('.history');
			var ts = "";
			for(var i in d.d){
				var className = (/^提问/.test(d.d[i].msg_content))?'red':'green';
				ts += '<p><div class="tip">'+d.d[i].msg_date+'</div><div class="'+className+'">'+d.d[i].msg_content+'</div></p>'
			}
			history.innerHTML = ts;
		}
	);
}