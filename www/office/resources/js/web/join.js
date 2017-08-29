window.onload = function () {

var join_departments=document.getElementById("join_departments");
var dep_selected=join_departments.value.split("|");
var list=$$(".rs-checkbox-group li");
for(var i=0;i<list.length;i++){
	var item=list[i];
	item.onclick=function(){
		dep_selected=[];
		if(this.className.indexOf("rs-checkbox-checked")>-1) {
			this.className=this.className.replace(" rs-checkbox-checked","");
		}
		else {
			this.className+=" rs-checkbox-checked";
		}
		for(var j=0;j<list.length;j++){
			var it=list[j];
			if(it.className.indexOf("rs-checkbox-checked")>-1)
				dep_selected.push(it.getAttribute("name"));
		}
		join_departments.value=dep_selected.join("|");
	};
}
if(dep_selected!="")
	for(var i=0;i<dep_selected.length;i++)
		$("[name="+dep_selected[i]+"]").className+=" rs-checkbox-checked";

};
