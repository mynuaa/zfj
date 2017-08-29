window.onload = function () {

var orderedList = {};
var materials = {};
var record = [];

window.getAvailableCount = function () {
	var time_start = document.forms[0].time_start.value;
	var time_end = document.forms[0].time_end.value;
	for (var i in materials) materials[i].left = materials[i].count;
	for (var i = 0; i < record.length; i++) {
		var rec = record[i];
		if (rec.time_start >= time_start && rec.time_start <= time_end ||
			rec.time_end >= time_start && rec.time_end <= time_end ||
			rec.time_start <= time_start && rec.time_end >= time_end) {
			materials[rec.mid].left -= rec.count;
		}
	}
	for (var i in materials) {
		var mat = materials[i];
		document.getElementById('material-' + mat.id).style.display = (mat.left <= 0) ? 'none' : 'block';
		document.getElementById('left-number-' + mat.id).innerText = mat.left;
		document.getElementById('ordered-count-' + mat.id).innerText = '0';
	}
	var form = document.forms[0];
	form.time_start.value = time_start;
	form.time_end.value = time_end;
	orderedList = {};
	updateStatistics();
	document.getElementById('update-tip').style.display = 'inline';
	setTimeout(function () {
		document.getElementById('update-tip').style.display = 'none';
	}, 2000);
};

function updateList() {
	var result = [];
	for (var i in orderedList) {
		var count = orderedList[i];
		var item = materials[i];
		if (count == 0) continue;
		result.push(item.name + ' × ' + count);
	}
	var text = (result.length == 0) ? '空' : result.join('，');
	document.getElementById('ref_detail').innerText = text;
}

function calcPrize() {
	var time_start = new Date(document.forms[0].time_start.value);
	var time_end = new Date(document.forms[0].time_end.value);
	var time = parseInt((time_end - time_start) / 86400000) - 1;
	if (time < 1) time = 1;
	var rental = 0;
	var deposit = 0;
	for (var i in orderedList) {
		var count = orderedList[i];
		var item = materials[i];
		rental += parseInt(item.rental) * count * time;
		deposit += parseInt(item.deposit);
	}
	document.getElementById('ref_rental').innerText = rental;
	document.getElementById('ref_deposit').innerText = deposit;
}

function updateStatistics() {
	updateList();
	calcPrize();
}

window.minus_count = function (id) {
	id = parseInt(id);
	if (!orderedList[id]) orderedList[id] = 0;
	if (orderedList[id] <= 0) return;
	orderedList[id]--;
	document.getElementById('ordered-count-' + id).innerText = orderedList[id];
	updateStatistics();
};

window.plus_count = function (id) {
	id = parseInt(id);
	if (!orderedList[id]) orderedList[id] = 0;
	if (orderedList[id] >= materials[id].left) return;
	orderedList[id]++;
	document.getElementById('ordered-count-' + id).innerText = orderedList[id];
	updateStatistics();
};

function getCurrentDate() {
	var a = new Date();
	var year = a.getYear() + 1900;
	var month = a.getMonth() + 1;
	var day = a.getDate();
	if (month < 10) month = '0' + month;
	if (day < 10) day = '0' + day;
	return year + '-' + month + '-' + day;
}

window.order = function () {
	var data = {
		list: orderedList,
		time_start: document.forms[0].time_start.value,
		time_end: document.forms[0].time_end.value,
		openid: document.forms[2].openid.value,
		department: document.forms[2].department.value,
		person: document.forms[2].person.value
	};
	ajaxAction('../ajax.php?class=material&method=order', data, function (data) {
		alert('预约成功！工作人员将在两天内处理，请留意。');
		location.href = 'material_order_show.php';
	});
	return false;
};

// 加载物品列表
function getMaterials() {
	ajaxAction("../ajax.php?class=material&method=getlist", {}, function (data) {
		record = data.record;
		var ts = '';
		for (var i = 0; i < data.list.length; i++) {
			if (i != 0) ts += '<hr>';
			var item = data.list[i];
			item.left = 0;
			materials[item.id] = item;
			ts += '<div id="material-' + item.id + '">' +
					'<div class="order-btns">' +
						'<span onclick="minus_count(' + item.id + ')"><i class="fa fa-minus"></i></span>' +
						'<span class="ordered-count" id="ordered-count-' + item.id + '">0</span>' +
						'<span onclick="plus_count(' + item.id + ')"><i class="fa fa-plus"></i></span>' +
					'</div>' +
					'<h5><b>' + item.name + '</b> (剩余: <span id="left-number-' + item.id + '">0</span>)</h5>' +
					'<div>租金 <b>' + item.rental + '</b> 元/件，押金 <b>' + item.deposit + '</b> 元</div>' +
					'<div>附属物品: <b>' + item.append + '</b></div>' +
				'</div>';
		}
		document.getElementById('material-list').innerHTML = ts;
		getAvailableCount();
	});
}

document.forms[0].time_start.value = getCurrentDate();
document.forms[0].time_end.value = getCurrentDate();
getMaterials();

};
