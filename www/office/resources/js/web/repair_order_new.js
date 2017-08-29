var order = function () {
	var form = document.forms[0];
	var data = { _method: 'neworder' };
	var fields = ['stu_num', 'user_mobile', 'email', 'oem', 'prob'];
	for (var i in fields) {
		if (form[fields[i]].value == '') {
			alert('请将项目填写完整。');
			return false;
		}
		data[fields[i]] = form[fields[i]].value;
	}
	ajaxAction('../ajax.php?class=repair', data, function (data) {
		alert('提交成功！');
		location.href = 'repair_order_show.php';
	});
};
