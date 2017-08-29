function accept(id,dep,name){
	if(!confirm("确定要通过【"+name+"】？"))return;
	ajaxAction(
		"?action=joinus",
		{
			"type":"accept",
			"dep":dep,
			"id":id
		},
		function(d){
			var dom=document.getElementById("joinus_"+id);
			dom.className="accepted";
		}
	);
}
function reject(id,dep,name){
	if(!confirm("确定要拒绝【"+name+"】？"))return;
	ajaxAction(
		"?action=joinus",
		{
			"type":"reject",
			"dep":dep,
			"id":id
		},
		function(d){
			var dom=document.getElementById("joinus_"+id);
			dom.className="rejected";
		}
	);
}
function open_detail(id){
	ajaxAction(
		"?action=joinus",
		{
			"type":"show_detail",
			"id":id
		},
		function(d){
			showDialog(d.join_name + '的报名信息',
				'<div class="mui-form-group">'+
					'<input class="mui-form-control" type="text" value="'+d.join_name+'">'+
					'<label class="mui-form-floating-label">姓名</label>'+
				'</div>'+
				'<div class="mui-form-group">'+
					'<input class="mui-form-control" type="text" value="'+d.join_qq+'">'+
					'<label class="mui-form-floating-label">QQ</label>'+
				'</div>'+
				'<div class="mui-form-group">'+
					'<input class="mui-form-control" type="text" value="'+d.join_stu_num+'">'+
					'<label class="mui-form-floating-label">学号</label>'+
				'</div>'+
				'<div class="mui-form-group">'+
					'<input class="mui-form-control" type="text" value="'+d.join_major+'">'+
					'<label class="mui-form-floating-label">专业</label>'+
				'</div>'+
				'<div class="mui-form-group">'+
					'<input class="mui-form-control" type="text" value="'+d.join_mobile+'">'+
					'<label class="mui-form-floating-label">联系方式</label>'+
				'</div>'+
				'<div class="mui-form-group">'+
					'<textarea class="mui-form-control">'+d.join_why+'</textarea>'+
					'<label class="mui-form-floating-label">为什么要加入</label>'+
				'</div>'+
				'<div class="mui-form-group">'+
					'<textarea class="mui-form-control">'+d.join_duty+'</textarea>'+
					'<label class="mui-form-floating-label">部门职责</label>'+
				'</div>'+
				'<div class="mui-form-group">'+
					'<input class="mui-form-control" type="text" value="'+d.join_username+'">'+
					'<label class="mui-form-floating-label">论坛ID（选填）</label>'+
				'</div>'+
				'<div class="mui-form-group">'+
					'<textarea class="mui-form-control">'+d.join_hobby+'</textarea>'+
					'<label class="mui-form-floating-label">爱好（选填）</label>'+
				'</div>'+
				'<div class="mui-form-group">'+
					'<textarea class="mui-form-control">'+d.join_exp+'</textarea>'+
					'<label class="mui-form-floating-label">任职经历（选填）</label>'+
				'</div>');
		}
	);
}
function cancel(){
	var dom = document.getElementById("wall");
	dom.parentNode.removeChild(dom);
}