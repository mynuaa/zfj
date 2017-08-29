function insert(type) {
    var win = window.open("?page=knowledge&type=" + type + "&method=new&unique", "编辑窗口", "width=500,height=400,top=0,left=0,toolbar=no,menu=no,location=no");
    win.moveTo(0, 0);
    win.resizeTo(screen.availWidth, screen.availHeight);
}
function update(id, type) {
    var win = window.open("?page=knowledge&method=edit&unique&id=" + id, "编辑窗口", "width=500,height=400,top=0,left=0,toolbar=no,menu=no,location=no");
    win.moveTo(0, 0);
    win.resizeTo(screen.availWidth, screen.availHeight);
}
function del(id) {
    if (confirm("确定要删除这一条吗？")) {
        ajaxAction("?action=knowledge&method=delete&id=" + id + "&json=1&unique", null, function() {
            var a = document.getElementById("row_" + id);
            a.parentNode.removeChild(a);
        });
    }
}
function tagSelectChange(dom) {
	console.log(dom.value);
	var new_tag = document.getElementById("new_tag");
	new_tag.value = dom.value;
	if (dom.value != "") {
		new_tag.style.opacity = "0";
	}
	else {
		new_tag.style.opacity = "1";
		new_tag.focus();
	}
}
