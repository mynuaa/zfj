var del = function (record_id) {
	if (!confirm('确定要删除这条记录？')) return false;
	var data = {
		_method: 'delorder',
		record_id: record_id
	};
	ajaxAction('../ajax.php?class=repair', data, function (data) {
		$('#record-' + record_id).remove();
	});
};
