var photoList = [];
var camera, scene, renderer;
var controls;
var players = [];
var targets = {};
var targetType = ["random", "sphere", "helix", "grid", "lucky"];
var total = 280;
var doms = [];
var luckyguys = [-1,-1,-1];

function show(state) {
	if (state == targetType.length) return;
	transform(targetType[state], 2000);
	setTimeout("show(" + (state + 1) + ")", 3000);
}

function init() {
	targets = [];
	for (var i in targetType)
		targets[targetType[i]] = [];
	//建立相机
	camera = new THREE.PerspectiveCamera(40, window.innerWidth / window.innerHeight, 1, 10000);
	camera.position.z = 3000;
	//建立场景
	scene = new THREE.Scene();
	var vector = new THREE.Vector3();
	var hash = [];
	players = [];
	var userList = cloneObject(UniqueUsers);
	var len = Object.keys(userList).length;
	if (len < 100) {
		for (var i = 0; i < len; i++) {
			if (userList[i] == null) continue;
			if (hash[userList[i].user] != null) continue;
			hash[userList[i].user] = true;
			var element = document.createElement('div');
			element.className = 'element';
			element.style.backgroundColor = 'rgba(0,127,127,' + (Math.random() * 0.5 + 0.25) + ')';
			var dom1=document.createElement('div');
			dom1.className='lucky_username';
			dom1.innerHTML=userList[i].user;
			element.appendChild(dom1);
			var image = new Image();
			if (userList[i].avatar) image.src = userList[i].avatar;
			else image.src = 'http://my.nuaa.edu.cn/ucenter/avatar.php?uid=' + userList[i].uid + '&size=middle';
			element.appendChild(image);
			doms.push(element);
			var object = new THREE.Object3D();
			var player = new THREE.CSS3DObject(element);
			object.position.x = player.position.x = Math.random() * 4000 - 2000;
			object.position.y = player.position.y = Math.random() * 4000 - 2000;
			object.position.z = player.position.z = Math.random() * 4000 - 2000;
			scene.add(player);
			players.push(player);
			targets.random.push(object);
		}
	}
	else {
		for (var i = len - 100; i < len; i++) {
			var rnd = 0;
			do {
				rnd = parseInt(Math.random()*100) + len - 100;
			} while (userList[rnd] == null);
			hash[userList[rnd].user] = true;
			var element = document.createElement('div');
			element.className = 'element';
			element.style.backgroundColor = 'rgba(0,127,127,' + (Math.random() * 0.5 + 0.25) + ')';
			var dom1=document.createElement('div');
			dom1.className='lucky_username';
			dom1.innerHTML=userList[rnd].user;
			element.appendChild(dom1);
			var image = new Image();
			if (userList[rnd].avatar) image.src = userList[rnd].avatar;
			else image.src = 'http://my.nuaa.edu.cn/ucenter/avatar.php?uid=' + userList[rnd].uid + '&size=middle';
			element.appendChild(image);
			doms.push(element);
			var object = new THREE.Object3D();
			var player = new THREE.CSS3DObject(element);
			object.position.x = player.position.x = Math.random() * 4000 - 2000;
			object.position.y = player.position.y = Math.random() * 4000 - 2000;
			object.position.z = player.position.z = Math.random() * 4000 - 2000;
			scene.add(player);
			players.push(player);
			targets.random.push(object);
		}
	}
	var len = players.length;
	luckyguys[0] = parseInt(Math.random() * len);
	do{luckyguys[1] = parseInt(Math.random() * len);}while(luckyguys[1]==luckyguys[0]);
	do{luckyguys[2] = parseInt(Math.random() * len);}while(luckyguys[2]==luckyguys[0]||luckyguys[2]==luckyguys[1]);
	// sphere
	var vector = new THREE.Vector3();
	for (var i = 0, l = players.length; i < l; i++) {
		var phi = Math.acos(-1 + (2 * i) / l);
		var theta = Math.sqrt(l * Math.PI) * phi;
		var object = new THREE.Object3D();
		object.position.x = 800 * Math.cos(theta) * Math.sin(phi);
		object.position.y = 800 * Math.sin(theta) * Math.sin(phi);
		object.position.z = 800 * Math.cos(phi);
		vector.copy(object.position).multiplyScalar(2);
		object.lookAt(vector);
		targets.sphere.push(object);
	}
	// helix
	var vector = new THREE.Vector3();
	for (var i = 0, l = players.length; i < l; i++) {
		var phi = i * 0.175 + Math.PI;
		var object = new THREE.Object3D();
		object.position.x = 900 * Math.sin(phi);
		object.position.y = i * 8 - players.length * 4;
		object.position.z = 900 * Math.cos(phi);
		vector.x = object.position.x * 2;
		vector.y = object.position.y;
		vector.z = object.position.z * 2;
		object.lookAt(vector);
		targets.helix.push(object);
	}
	// grid
	for (var i = 0; i < players.length; i++) {
		var planeNum = players.length / 25;
		var object = new THREE.Object3D();
		object.position.x = ((i % 5) * 400) - 800;
		object.position.y = (-(parseInt(i / 5) % 5) * 400) + 800;
		object.position.z = parseInt(i / 25) * 200 - 200 * parseInt(planeNum / 2);
		targets.grid.push(object);
	}
	// lucky
	for (var i = 0; i < players.length; i++) {
		var object = new THREE.Object3D();
		if (i == luckyguys[0]) {
			object.position.x = 0;
			object.position.y = 0;
			object.position.z = 1000;
		}
		/*if (i == luckyguys[0]) {
			object.position.x = -200;
			object.position.y = 0;
			object.position.z = 2000;
		}
		else if (i == luckyguys[1]) {
			object.position.x = 0;
			object.position.y = 0;
			object.position.z = 2000;
		}
		else if (i == luckyguys[2]) {
			object.position.x = 200;
			object.position.y = 0;
			object.position.z = 2000;
		}
		else {
			object.position.x = ((i % 5) * 400) - 800;
			object.position.y = (-(parseInt(i / 5) % 5) * 400) + 800;
			object.position.z = parseInt(i / 25) * 200 - 200 * parseInt(planeNum / 2);
		}*/
		targets.lucky.push(object);
	}
	//渲染器
	var parent = document.getElementById("lucky-draw");
	renderer = new THREE.CSS3DRenderer();
	renderer.setSize(parent.offsetWidth, parent.offsetHeight);
	renderer.domElement.style.position = 'absolute';
	parent.appendChild(renderer.domElement);
	//
	controls = new THREE.TrackballControls(camera, renderer.domElement);
	controls.rotateSpeed = 0.5;
	controls.minDistance = 500;
	controls.maxDistance = 6000;
	controls.addEventListener('change', render);
	window.addEventListener('resize', onWindowResize, false);
}

function transform(state, duration) {
	TWEEN.removeAll();
	for (var i = 0; i < players.length; i++) {
		var object = players[i];
		var target = targets[state][i];
		if (state == "lucky") {
			if (i != luckyguys[0] && i != luckyguys[1] && i != luckyguys[2])
				doms[i].className = "element hide";
			else
				doms[i].className = "element";
		}
		new TWEEN.Tween(object.position)
			.to({
				x: target.position.x,
				y: target.position.y,
				z: target.position.z
			}, Math.random() * duration + duration)
			.easing(TWEEN.Easing.Exponential.InOut)
			.start();
		new TWEEN.Tween(object.rotation)
			.to({
				x: target.rotation.x,
				y: target.rotation.y,
				z: target.rotation.z
			}, Math.random() * duration + duration)
			.easing(TWEEN.Easing.Exponential.InOut)
			.start();
	}
	new TWEEN.Tween(this)
		.to({}, duration * 2)
		.onUpdate(render)
		.start();
}

function onWindowResize() {
	camera.aspect = window.innerWidth / window.innerHeight;
	camera.updateProjectionMatrix();
	renderer.setSize(window.innerWidth, window.innerHeight);
}

function animate() {
	requestAnimationFrame(animate);
	TWEEN.update();
	controls.update();
}

function render() {
	renderer.render(scene, camera);
}

function start() {
	show(1);
}

function reset() {
	for (var i = 0; i < doms.length; i++)
		doms[i].className = "element";
	transform("random", 2000);
}

(function(window,$){
var displayLag=200,
	curRnd=0,
	currentDisplay=0,
	totalStar=3,
	state={
		pause:false,
		animating:false,
	},
	domBgAnimate=document.getElementById("pw-bg-animate"),
	controls={
		up:document.getElementById("pw-up"),
		down:document.getElementById("pw-down"),
		pause:document.getElementById("pw-pause"),
		live:document.getElementById("pw-live")
	};
// 用数组第arrPos项的内容来更新第htmlPos个块
function updateContent(arrPos,htmlPos){
	if(state.pause)return;
	state.animating=true;
	var domThis=$("#pw"+htmlPos);
	domThis.removeClass("zfj");
	domThis.addClass("flash");
	domThis.removeClass("normal");
	$("#pw"+htmlPos+" .pw-avatar img")[0].src="#";
	domThis.animate({"zoom":1},500,function(){
		var avatar='';
		if(Messages[arrPos].avatar)avatar=Messages[arrPos].avatar;
		else avatar="/ucenter/avatar.php?uid="+Messages[arrPos].uid+"&size=small";
		$("#pw"+htmlPos+" .pw-avatar img")[0].src=avatar;
		$("#pw"+htmlPos+" .pw-msg").html(Messages[arrPos].cont);
		$("#pw"+htmlPos+" .pw-author").text(Messages[arrPos].user);
		domThis.addClass("normal");
		domThis.removeClass("flash");
		setTimeout(function(){
			state.animating=false;
		},200);
	});
}
// 星星的闪烁效果
var domStar=[];
for(var i=1;i<=totalStar;i++){
	var mystar=document.createElement("div");
	mystar.id="star"+i;
	mystar.className="star";
	domBgAnimate.appendChild(mystar);
	domStar[i]=$("#star"+i);
}
function star(id){
	var x=Math.random()*750+960-375,
		y=Math.random()*750+960-375;
	domStar[id].animate({left:x+"px",top:y+"px"},0,function(){
		domStar[id].addClass("shining");
		domStar[id].animate({zoom:1},1000,function(){
			domStar[id].removeClass("shining");
		});
	})
}
for(var i=1;i<=totalStar;i++){
	(function(j){
		var id=j;
		setInterval(function(){star(id)},Math.random()*2000+2000);
	})(i);
}
// 切换全屏
function toggle(dom){
	if(state.animating)return;
	state.animating=true;
	var domThis=$(dom);
	// 若已经全屏
	if (domThis.hasClass("fullscr")){
		var hiddens=$(".hidden");
		hiddens.fadeIn(0);
		hiddens.removeClass("hidden").addClass("normal");
		domThis.removeClass("fullscr").addClass("normal");
		setTimeout(function(){
			state.animating=false;
			state.pause=false;
		},1000);
	}
	// 若还未全屏
	else {
		domThis.removeClass("normal").addClass("fullscr");
		$(".normal").removeClass("normal").addClass("hidden");
		var hiddens=$(".hidden");
		setTimeout(function(){
			hiddens.fadeOut(0);
			state.animating=false;
			state.pause=true;
		},1000);
	}
}
// 暂停
function togglePause(){
	state.pause=!state.pause;
	var t=controls.pause.innerText;
	controls.pause.innerText=(t=="▶")?"||":"▶";
}
// 前翻
function up(){
	if(currentDisplay<12||state.animating)return;
	currentDisplay-=6;
	for(var i=1;i<=6;i++)updateContent(currentDisplay-7+i,i);
	state.pause=true;
	controls.pause.innerText="▶";
}
// 后翻
function down(){
	if(LastPosition-currentDisplay<6||state.animating)return;
	for(var i=1;i<=6;i++)updateContent(currentDisplay+i-1,i);
	currentDisplay+=6;
	state.pause=true;
	controls.pause.innerText="▶";
}
// 开始抽奖
function startdraw(){
	if(document.body.className=="draw"){
		document.body.className="";
		setTimeout(reset,1000);
		for(var i=0;i<doms.length;i++)
			$(doms[i]).remove();
		$(".draw_bg").remove();
		doms=[];
	}
	else{
		document.body.className="draw";
		setTimeout(start,1000);
		init();
		render();
		animate();
	}
}
// 定时在页面上更新数据
var order=[1,2,3,6,5,4];
var first=1;
setInterval(function(){
	if(state.animating||state.pause)return;
	while(!Messages[currentDisplay] && currentDisplay<=LastPosition)currentDisplay++;
	if(!Messages[currentDisplay])return;
	if(first==1){
		currentDisplay=LastPosition-6;
		if(currentDisplay<=0)currentDisplay=1;
		first=0;
	}
	updateContent(currentDisplay,order[currentDisplay%6]);
	currentDisplay++;
},displayLag);
// 事件绑定
$(".normal").on("click",function(){toggle(this)});
$("#pw-lucky-draw").on("click",function(){startdraw()});
controls.pause.onclick=togglePause;
controls.up.onclick=up;
controls.down.onclick=down;
controls.live.onclick=function(){window.open("http://my.nuaa.edu.cn/plugin.php?id=live_party:live_party");};
})(window,jQuery);