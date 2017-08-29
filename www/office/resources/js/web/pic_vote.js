window.onload = function () {

var list=$$(".rs-checkbox-group li");
for(var i=0;i<list.length;i++){
	var item=list[i];
	item.onclick=function(){
		if(event.srcElement.className=="pic")return;
		if(this.className.indexOf("rs-checkbox-checked")>-1) {
			this.className=this.className.replace(" rs-checkbox-checked","");
		}
		else {
			this.className+=" rs-checkbox-checked";
		}
	};
}
function show_full_pic(url){
	var wall=document.createElement("table");
	wall.id="wall_"+parseInt(Math.random()*10000);
	wall.className="wall";
	wall.onclick=function(){
		this.parentNode.removeChild(this);
	}
	var ts='';
	ts+='<tr><td><img src="'+url+'"></td></tr>';
	wall.innerHTML=ts;
	document.body.appendChild(wall);
}
function submit(){
	var list=$$(".rs-checkbox-checked");
	var selected=[];
	for(var i=0;i<list.length;i++)
		selected.push(list[i].getAttribute("name").replace("select_",""));
	var str=selected.join("|");
	ajaxAction("../ajax.php",
	{
		m:"pic_vote",
		openid:openid,
		value:str
	},function(d){
		if(d.status!=null&&d.status==0)
			alert("投票成功！");
		else alert(d);
	});
}
function Submit(){
	var list=$$(".rs-checkbox-checked");
	var selected=[];
	for(var i=0;i<list.length;i++)
		selected.push(list[i].getAttribute("name").replace("select_",""));
	var str=selected.join("|");
	ajaxAction("../ajax.php",
	{
		m:"mc_vote",
		openid:openid,
		value:str
	},function(d){
		if(d.status!=null&&d.status==0)
			alert("投票成功！");
		else alert(d);
	});
}
if(init_selected!=""){
	init_selected=init_selected.split("|");
	for(var i=0;i<init_selected.length;i++)
		$("[name=select_"+init_selected[i]+"]").className+=" rs-checkbox-checked";
}

};
