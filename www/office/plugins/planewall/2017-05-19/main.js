var photoList = [];
var camera, scene, renderer;
var controls;
var players = [];
var targets = {};
var targetType = ["random", "sphere", "helix", "grid", "lucky"];
var total = 280;
var doms = [];
var luckyguys = [-1,-1,-1];
var rndUserCount = 200;

function show(state) {
	if (state == targetType.length) return;
	transform(targetType[state], 1000);
	setTimeout("show(" + (state + 1) + ")", 1500);
}

function get(userList, pos) {
	for (var i in userList) {
		if (pos == 0) break;
		--pos;
	}
	return userList[i];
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
	if (len < rndUserCount) {
		for (var i in userList) {
			var element = document.createElement('div');
			element.className = 'element';
			element.style.backgroundColor = 'rgba(0,127,127,' + (Math.random() * 0.5 + 0.25) + ')';
			var $dom1=document.createElement('div');
			$dom1.className='lucky_username';
			$dom1.innerHTML=userList[i].username;
			element.appendChild($dom1);
			var image = new Image();
			var t = userList[i].avatar.match(/^U(\d+)$/);
			try {
				if (t) {
					image.src = 'http://my.nuaa.edu.cn/ucenter/avatar.php?uid=' + t[1] + '&size=middle';
				} else {
					image.src = "http://my.nuaa.edu.cn/office/link.php?" + userList[i].avatar;
				}
			} catch (e) {
				image.src = '/ucenter/avatar.php?uid=0&size=middle';
			}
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
		for (var i = len - rndUserCount; i < len; i++) {
			var rnd = 0;
			var user = null;
			do {
				rnd = parseInt(Math.random()*rndUserCount) + len - rndUserCount;
				user = get(userList, rnd);
			} while (user == null);
			hash[user.user] = true;
			var element = document.createElement('div');
			element.className = 'element';
			element.style.backgroundColor = 'rgba(0,127,127,' + (Math.random() * 0.5 + 0.25) + ')';
			var $dom1=document.createElement('div');
			$dom1.className='lucky_username';
			$dom1.innerHTML=user.username;
			element.appendChild($dom1);
			var image = new Image();
			var t = user.avatar.match(/^U(\d+)$/);
			try {
				if (t) {
					image.src = 'http://my.nuaa.edu.cn/ucenter/avatar.php?uid=' + t[1] + '&size=middle';
				} else {
					image.src = "http://my.nuaa.edu.cn/office/link.php?" + user.avatar;
				}
			} catch (e) {
				image.src = '/ucenter/avatar.php?uid=0&size=middle';
			}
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
	// do{luckyguys[1] = parseInt(Math.random() * len);}while(luckyguys[1]==luckyguys[0]);
	// do{luckyguys[2] = parseInt(Math.random() * len);}while(luckyguys[2]==luckyguys[0]||luckyguys[2]==luckyguys[1]);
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
		object.position.y = 0;
		object.position.z = 2000;
		if (i == luckyguys[0]) {
			object.position.x = 0;
		}
		// else if (i == luckyguys[1]) {
		// 	object.position.x = -300;
		// }
		// else if (i == luckyguys[2]) {
		// 	object.position.x = 300;
		// }
		else {
			var dist = 5000;
			var angle = Math.random() * Math.PI * 2;
			object.position.x = Math.sin(angle) * dist;
			object.position.y = Math.cos(angle) * dist;
		}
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
	var len = players.length;
	for (var i in doms) doms[i].className = "element";
	luckyguys[0] = parseInt(Math.random() * len);
	// do{luckyguys[1] = parseInt(Math.random() * len);}while(luckyguys[1]==luckyguys[0]);
	// do{luckyguys[2] = parseInt(Math.random() * len);}while(luckyguys[2]==luckyguys[0]||luckyguys[2]==luckyguys[1]);
	targets.lucky = [];
	for (var i = 0; i < players.length; i++) {
		var object = new THREE.Object3D();
		object.position.y = 0;
		object.position.z = 2000;
		if (i == luckyguys[0]) {
			object.position.x = 0;
		}
		// else if (i == luckyguys[1]) {
		// 	object.position.x = -300;
		// }
		// else if (i == luckyguys[2]) {
		// 	object.position.x = 300;
		// }
		else {
			var dist = 5000;
			var angle = Math.random() * Math.PI * 2;
			object.position.x = Math.sin(angle) * dist;
			object.position.y = Math.cos(angle) * dist;
		}
		targets.lucky.push(object);
	}
	transform("random", 1000);
}

(function(window,$){
var currentDisplay=0,
	state={
		pause:false,
		animating:false,
	},
	controls={
		up:document.getElementById("pw-up"),
		down:document.getElementById("pw-down"),
		pause:document.getElementById("pw-pause"),
		live:document.getElementById("pw-live")
	};
// 用数组第arrPos项的内容来更新第htmlPos个块
function updateContent(arrPos,htmlPos){
	// if(state.pause)return;
	state.animating=true;
	var domThis=$("#pw"+htmlPos);
	domThis.removeClass("zfj");
	domThis.removeClass("move-in");
	domThis.addClass("move-out");
	domThis.removeClass("normal");
	$("#pw"+htmlPos+" .pw-avatar img")[0].src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAAkCAYAAABIdFAMAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAHhJREFUeNo8zjsOxCAMBFB/KEAUFFR0Cbng3nQPw68ArZdAlOZppPFIBhH5EAB8b+Tlt9MYQ6i1BuqFaq1CKSVcxZ2Acs6406KUgpt5/LCKuVgz5BDCSb13ZO99ZOdcZGvt4mJjzMVKqcha68iIePB86GAiOv8CDADlIUQBs7MD3wAAAABJRU5ErkJggg==";
	if (!Messages[arrPos]) {
		Messages[arrPos] = {
			avatar: "U0",
			cont: '……',
			id: '0',
			user: 'Anonymous',
		};
	}
	setTimeout(function(){
		var avatar='';
		var image = new Image();
		var t = Messages[arrPos].avatar.match(/^U(\d+)$/);
		try {
			if (t) {
				avatar = 'http://my.nuaa.edu.cn/ucenter/avatar.php?uid=' + t[1] + '&size=small';
			} else {
				avatar = "http://my.nuaa.edu.cn/office/link.php?" + Messages[arrPos].avatar;
			}
		} catch (e) {
			avatar = '/ucenter/avatar.php?uid=0&size=small';
		}
		$("#pw"+htmlPos+" .pw-avatar img")[0].src=avatar;
		$("#pw"+htmlPos+" .pw-msg").html(Messages[arrPos].cont);
		$("#pw"+htmlPos+" .pw-author").text(Messages[arrPos].user);
		domThis.addClass("normal");
		domThis.removeClass("move-out");
		domThis.addClass("move-in");
		setTimeout(function(){
			state.animating=false;
		},200);
	}, 500);
}
// 切换全屏
function toggle(dom){
	if(state.animating)return;
	state.animating=true;
	state.pause=true;
	var domThis=$(dom);
	// 若已经全屏
	if (domThis.hasClass("fullscr")){
		var hiddens=$(".hidden");
		hiddens.fadeIn(0);
		hiddens.removeClass("hidden").addClass("normal");
		domThis.removeClass("fullscr").addClass("normal");
		setTimeout(function(){
			state.animating=false;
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
	controls.pause.innerText=(t=="播放")?"暂停":"播放";
}
// 前翻
function up(){
	if(currentDisplay<12)return;
	currentDisplay-=6;
	state.pause=false;
	for(var i=1;i<=6;i++)updateContent(currentDisplay-7+i,i);
	state.pause=true;
	controls.pause.innerText="播放";
}
// 后翻
function down(){
	if(LastPosition-currentDisplay<6)return;
	state.pause=false;
	for(var i=1;i<=6;i++)updateContent(currentDisplay+i-1,i);
	currentDisplay+=6;
	state.pause=true;
	controls.pause.innerText="播放";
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
		currentDisplay=LastPosition-5;
		if(currentDisplay<=0)currentDisplay=1;
		first=0;
	}
	updateContent(currentDisplay,order[currentDisplay%6]);
	currentDisplay++;
},100);
// 事件绑定
$(".normal").on("click",function(){toggle(this)});
$("#pw-lucky-draw").on("click",startdraw);
$("#pw-lucky-draw-start").on("click",start);
$("#pw-lucky-draw-reset").on("click",reset);
controls.pause.onclick=togglePause;
controls.up.onclick=up;
controls.down.onclick=down;
})(window,jQuery);
// 背景特效
var network = new Network({
	id: "canvas"
});


//右键和谐内容
$(function(){
    $(".pw-msg").mousedown(function(e){
    if(e.which == 3){// 1 = 鼠标左键 left; 2 = 鼠标中键; 3 = 鼠标右键
    	$(this).append('<img src="kill.png" class="bigimg niang">');
    }
    if(e.which == 2){// 1 = 鼠标左键 left; 2 = 鼠标中键; 3 = 鼠标右键
        $(this).children(".niang").remove();
    }
    return false;
    })
})
