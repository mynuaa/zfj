window.onload = function () {

var form = $("#form");
var list = $$("#form input[type=radio],#form input[type=checkbox]");

form.onclick = function() {
	localStorage.removeItem("choice_data");
	var choice_data = {};
	for (var i in list) {
		if (!list[i].checked) continue;
		var num = list[i].id.match(/\d+/)[0];
		if (choice_data[num]) choice_data[num] += list[i].id.substr(-1);
		else choice_data[num] = list[i].id.substr(-1);
	}
	localStorage.setItem("choice_data", JSON.stringify(choice_data));
};

function exam_time() {
	var hour = total_time / 3600 < 10 ? ('0'+parseInt(total_time/3600)) : parseInt(total_time/3600);
	var minute = (total_time-hour*3600)/60 < 10 ? ('0'+parseInt((total_time-hour*3600)/60)) :parseInt((total_time-hour*3600)/60);
	var second = total_time%60 < 10 ? ('0'+parseInt(total_time%60)) : parseInt(total_time%60);
	document.getElementById('time').innerHTML = hour+':'+minute+':'+second;
	total_time--;
	if(total_time == 0){
		document.getElementById('form').submit();
		return 0;
	}
	setTimeout(exam_time,1000);
}

exam_time();

var t;
if (t = localStorage.getItem("choice_data")) {
	t = JSON.parse(t);
	for (var i in t) for (var j in t[i])
		document.getElementById('i' + i + t[i][j]).checked = "checked";
}

};
