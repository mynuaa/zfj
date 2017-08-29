window.onload = function () {

window.del_order = function (id) {
	if (!confirm('确定要删除这条记录吗？该操作不可恢复！')) return false;
	ajaxAction('../ajax.php?class=material&method=delete', { id: id }, function (data) {
		location.reload();
	});
};

};
