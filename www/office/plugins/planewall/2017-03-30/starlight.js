function StarLight(param) {
	var self = this;
	var pointCount = 0;
	var speed = param.speed;
	var canvas = document.getElementById(param.id);
	var ctx = canvas.getContext('2d');
	var width = canvas.offsetWidth;
	var height = canvas.offsetHeight;
	var centerHeight = height / 2;
	var lineCenter = {
		start: { x: 0, y: height * 0.5 },
		end: { x: width, y: height * 0.5 },
		color: '#EBF61E'
	};
	var points = [];
	var deltaZ = 0;
	var analyser;
	var khz = 1024;
	var audioBuffer = new Float32Array(khz);
	var cos = Math.cos;
	var sin = Math.sin;
	var bgGradient = ctx.createLinearGradient(0, 0, width, height);
	var bgGradient1 = ctx.createRadialGradient(730,0,50,730,50,60);//左上角的圆
	bgGradient1.addColorStop(0,'#793252');
	bgGradient1.addColorStop(0.5,'#4E2C47');
	bgGradient1.addColorStop(0.9,'#322543');
	bgGradient1.addColorStop(1,'#222341');
	bgGradient.addColorStop(0, '#000');
	bgGradient.addColorStop(0.15, '#200460');
	bgGradient.addColorStop(0.5, '#AD4216');
	bgGradient.addColorStop(0.85, '#200460');
	bgGradient.addColorStop(1, '#000');//todo 加上圆半径绘图
	var bgMask = new Image;
	bgMask.src = 'new-bg.jpg';
	var star = new Image;
	star.src = 'star.png';
	function rnd(a) {
		return Math.random() * a;
	}
	function rndInterval(a, b) {
		return Math.random() * (b - a) + a;
	}
	function drawLine(line) {
		ctx.strokeStyle = line.color;
		var p1 = line.start;
		var p2 = line.end;
		ctx.moveTo(p1.x, p1.y);
		ctx.lineTo(p2.x, p2.y);
		ctx.stroke();
	}
	function position2d(x, z) {
		return 600 * x / (1000 - z);
	}
	function drawPoint(point) {
		var x = point.x;
		var y = point.y;
		var z = deltaZ + point.z;
		var screenx = position2d(x, z);
		var screeny = position2d(y, z);
		ctx.fillStyle = 'rgba(255, 255, 255, 0.6)';
		var size = Math.min(position2d(20, z), 80);
		var halfSize = size / 2;
		// ctx.fillRect(screenx + 480 - halfSize, screeny + 300 - halfSize, size, size);
		ctx.globalCompositeOperation = 'lighter';
		ctx.drawImage(star, 0, 0, 60, 60, screenx + 480 - halfSize, screeny + 300 - halfSize, size, size);
		ctx.globalCompositeOperation = 'source-over';
	}
	function initWaves() {
		navigator.getUserMedia = (navigator.getUserMedia || navigator.mozGetUserMedia || navigator.webkitGetUserMedia || navigator.msGetUserMedia);
		navigator.getUserMedia({ audio: true }, function (stream) {
			var context = new AudioContext;
			var source = context.createMediaStreamSource(stream);
			analyser = context.createScriptProcessor(khz, 1, 1);
			analyser.onaudioprocess = function (e) {
				setTimeout(function () {
					var newBuffer = e.inputBuffer.getChannelData(0);
					for (var i = 0; i < khz; i++) {
						if (Math.abs(audioBuffer[i]) < Math.abs(newBuffer[i])) {
							audioBuffer[i] = newBuffer[i];
						} else {
							audioBuffer[i] = (audioBuffer[i] > 0) ? (audioBuffer[i] - 0.05) : (audioBuffer[i] + 0.05);
						}
					}
				});
			};
			source.connect(analyser);
			analyser.connect(context.destination);
		}, function () {});
	}
	function drawBackground() {
		ctx.globalCompositeOperation = 'source-over';
		ctx.fillStyle = bgGradient;
		ctx.fillRect(0, 0, width, height);
		// ctx.fillStyle = bgGradient1;
		// ctx.fillRect(0.5 * width, 0.5 * height, width, height);//为啥是梯形
		drawLine(lineCenter);
	}
	function initPoints() {
		for (var i = 0; i < 5; i++) {
			for (var j = 0; j < 7; j++) {
				for (var k = 0; k < 20; k++) {
					points[i * 140 + j * 20 + k] = {
						x: (i - 2) * 150 + 15,
						y: (j - 3) * 100 + 1,
						z: (k - 12) * 120,
					};
				}
			}
		}
		pointCount = i * j * k;
	}
	function updatePoints() {
		for (var i = 0; i < pointCount; i++) {
			drawPoint(points[i]);
		}
	}
	function updateWaves() {
		var avg = 0;
		if (analyser) {
			ctx.strokeStyle = 'rgba(255, 255, 255, 0.4)';
			ctx.beginPath();
			for (var i = 1; i < khz; i++) {
				var percent = i / khz;
				ctx.lineTo(width * percent, centerHeight + centerHeight * audioBuffer[parseInt(audioBuffer.length * percent)] * (i * (i - khz) / 262144));
				avg += Math.abs(audioBuffer[i]);
			}
			ctx.stroke();
		}
		// 
	}
	function init() {
		initPoints();
		initWaves();
	}
	function update() {
		if (!window.hidden) {
			deltaZ = (deltaZ + speed) % 120;
			drawBackground();
			ctx.drawImage(bgMask, 0, 0, 320, 200, 0, 0, width, height);
			updatePoints();
			updateWaves();
		}
		requestAnimationFrame(update);
	}
	init();
	update();
	return self;
}
