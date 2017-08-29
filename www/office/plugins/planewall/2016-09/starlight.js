function StarLight(param) {
	var self = this;
	var starCount = param.starCount;
	var starSpeed = param.starSpeed / 1000;
	var canvas = document.getElementById(param.id);
	var ctx = canvas.getContext('2d');
	var width = canvas.offsetWidth;
	var height = canvas.offsetHeight;
	var centerHeight = height / 2;
	var stars = {};
	var angle = 0;
	var targets = [];
	var targetStartPoint = { x: 0, y: 350 };
	var targetEndPoint = { x: 960, y: 250 };
	var analyser;
	var audioBuffer = new Uint8Array(256);
	function generateRandom(a) {
		return Math.random() * a;
	}
	function generateRandomInterval(a, b) {
		return Math.random() * (b - a) + a;
	}
	function cos(x) {
		return Math.cos(x);
	}
	function sin(x) {
		return Math.sin(x);
	}
	function initStars() {
		var length = width / 2;
		for (var i = 0; i < starCount; i++) {
			stars[i] = {
				x: generateRandomInterval(-length, length),
				y: generateRandomInterval(-length, length),
				z: generateRandomInterval(-length, length)
			};
		}
	}
	function initTargets() {
		targets.push({
			x: 150,
			y: 480,
			speed: generateRandomInterval(0.02, 0.03),
			angle: generateRandomInterval(0, Math.PI * 2),
			size: 100,
			color: 'rgba(83, 200, 255, 0.35)'
		});
		targets.push({
			x: 620,
			y: 130,
			speed: generateRandomInterval(0.04, 0.05),
			angle: generateRandomInterval(0, Math.PI * 2),
			size: 60,
			color: 'rgba(139, 195, 74, 0.35)'
		});
		targets.push({
			x: 800,
			y: 420,
			speed: generateRandomInterval(0.03, 0.04),
			angle: generateRandomInterval(0, Math.PI * 2),
			size: 80,
			color: 'rgba(255, 152, 0, 0.35)'
		});
	}
	function initWaves() {
		navigator.getUserMedia = (navigator.getUserMedia || navigator.mozGetUserMedia || navigator.webkitGetUserMedia || navigator.msGetUserMedia);
		navigator.getUserMedia({ audio: true }, function (stream) {
			var context = new AudioContext;
			var source = context.createMediaStreamSource(stream);
			// analyser = context.createAnalyser();
			analyser = context.createScriptProcessor(1024, 1, 1);
			analyser.onaudioprocess = function (e) {
				audioBuffer = e.inputBuffer.getChannelData(0);
			};
			source.connect(analyser);
			analyser.connect(context.destination);
		}, function () {});
	}
	function drawLine(p1, p2) {
		ctx.moveTo(p1.x, p1.y);
		ctx.lineTo(p2.x, p2.y);
	}
	function drawBackground() {
		ctx.fillStyle = '#000E2A';
		ctx.fillRect(0, 0, width, height);
	}
	function drawStar(point) {
		var xx = point.x * cos(angle) + point.y * sin(angle);
		var yy = -point.x * sin(angle) + point.y * cos(angle);
		var camera = 720;
		var x = 960 * xx / (yy + camera);
		var y = 960 * point.z / (yy + camera);
		ctx.fillStyle = 'rgba(255, 255, 255, 0.6)';
		var size = 4000 / (Math.sqrt(xx * xx + (yy + camera) * (yy + camera) + point.z * point.z) + 500);
		ctx.fillRect(x + 480, y + 300, size, size);
	}
	function drawTarget(target) {
		ctx.strokeStyle = target.color;
		ctx.beginPath();
		ctx.arc(target.x, target.y, target.size, target.angle, target.angle + Math.PI / 2.5, false);
		ctx.stroke();
		ctx.beginPath();
		ctx.arc(target.x, target.y, target.size * 0.8, target.angle * 1.5, target.angle * 1.5 + Math.PI / 3, false);
		ctx.stroke();
		ctx.beginPath();
		ctx.arc(target.x, target.y, target.size * 0.5, 0, Math.PI * 2, false);
		ctx.stroke();
		ctx.beginPath();
		ctx.arc(target.x, target.y, target.size * 0.4, 0, Math.PI * 2, false);
		ctx.stroke();
	}
	function updateStars() {
		for (var i = 0; i < starCount; i++) {
			drawStar(stars[i]);
		}
	}
	function updateTargets() {
		ctx.lineWidth = 2;
		for (var i = 0; i < targets.length; i++) {
			targets[i].angle += targets[i].speed;
			drawTarget(targets[i]);
		}
		ctx.beginPath();
		drawLine(targetStartPoint, targets[0]);
		drawLine(targets[0], targets[1]);
		drawLine(targets[1], targets[2]);
		drawLine(targets[2], targetEndPoint);
		ctx.closePath();
		ctx.strokeStyle = 'rgba(255, 255, 255, 0.3)';
		ctx.stroke();
	}
	function updateWaves() {
		if (analyser) {
			// analyser.getByteFrequencyData(audioBuffer);
			// ctx.moveTo(0, -audioBuffer[0] + centerHeight);
			ctx.strokeStyle = 'rgba(255, 255, 255, 0.4)';
			ctx.beginPath();
			for (var i = 1; i < 256; i++) {
				// ctx.lineTo(width * i / 256, -audioBuffer[i] + centerHeight);
				ctx.lineTo(width * i / 256, centerHeight + (height >> 2) * audioBuffer[audioBuffer.length * i / width | 0]);
			}
			ctx.stroke();
		}
	}
	function init() {
		initStars();
		initTargets();
		initWaves();
	}
	function update() {
		if (!window.hidden) {
			angle -= starSpeed;
			drawBackground();
			updateStars();
			updateTargets();
			updateWaves();
		}
		requestAnimationFrame(update);
	}
	init();
	update();
	return self;
}