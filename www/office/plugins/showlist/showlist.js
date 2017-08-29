var menuList = {};
var lastShowNumber;
getInfo();
checkInfo();

function getInfo() {
	$.ajax({
		url: '../../ajax.php',
		type: 'POST',
		data: JSON.stringify({
			'm': 'getShowList',
		}),
		contentType: 'application/json',
		success: function (data) {
			lastShowNumber = data.list[0].id;
			creat(data.list);
		}
	});
}

function checkInfo() {
	$.ajax({
		url: '../../ajax.php',
		type: 'POST',
		data: JSON.stringify({
			'm': 'getCurrentShow',
			'last': lastShowNumber,
		}),
		contentType: 'application/json',
		success: function (data) {
			update(data.cur);
			lastShowNumber = data.cur;
			if (data.cur >= 0) checkInfo();
		},
		error: function () {
			checkInfo();
		}
	});
}

function creat(list) {
	for (var i = 0; i < list.length; i++) {
		menuList[list[i].id] = list[i];
	};
	var ts = '';
	for (var i = 0; i < list.length; i++) {
		ts += '<div class="program" id="' + list[i].id + '">' +
				'<div class="name">' + list[i].name + '</div>' +
				'<div class="actors">' + list[i].actors + '</div>' +
			'</div>';
	}
	document.getElementById('showList').innerHTML = ts;
	update(list[0].id);
}

function update(cur) {
	var showAll = true;
	if (cur == -1) {
		showAll = false;
	}
	var cShow = menuList[showAll ? cur : 0];
	if (cShow == undefined || cShow == null) return;
	document.getElementById('current').src = 'http://my.nuaa.edu.cn/forum_static/showlist/2016-12-25/' + cShow.id + '.png';
	var dom = document.querySelector('.current');
	if (dom) {
		dom.className = 'program';
	}
	var listCurrent = document.getElementById(showAll ? cur : 0);
	listCurrent.className = 'program current';
	listCurrent.scrollIntoView();
	var list = document.querySelectorAll('.program');
	if (!showAll) {
		for (var i = 1; i < list.length; i++) {
			list[i].parentNode.removeChild(list[i]);
		}
	}
}
