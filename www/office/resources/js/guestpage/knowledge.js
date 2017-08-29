window.onload = function () {

var category = {};

ajaxAction("ajax.php", { m: "getAllKnowledge" }, function (data) {
	if (data.status !== 0) {
		alert("获取数据失败！");
		return;
	}
	data = data.data;
	for (var i = 0; i < data.length; i++) {
		var item = data[i];
		if (!category[item.tag]) category[item.tag] = [];
		category[item.tag].push(item);
	}
	var catKeys = Object.keys(category);
	var ts = '';
	for (var i = 0; i < catKeys.length; i++) {
		var cat = catKeys[i];
		var items = category[cat];
		ts += '<h1 class="category">' + cat + '</h1>';
		for (var j = 0; j < items.length; j++) {
			var item = items[j];
			ts += '' +
				'<div class="card" onclick="openDetail(' + item.id + ')">' +
					'<div class="title">' + item.title + '</div>' +
					'<div class="content">' + item.content + '</div>' +
				'</div>';
		}
		document.getElementById("content").innerHTML = ts;
	}
});

};