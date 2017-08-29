window.requestAnimationFrame = window.requestAnimationFrame ||
	window.webkitRequestAnimationFrame ||
	window.mozRequestAnimationFrame;
function genRandSize(size, isInt) {
	if (isInt) return parseInt(Math.random() * size - size / 2);
	return Math.random() * size - size / 2;
}
function genRandomInterval(min, max, isInt) {
	if (isInt) return parseInt(min + Math.random() * (max - min));
	return min + Math.random() * (max - min);
}
function Kiai(p) {
	var self = this;
	var triangles = [];
	var stars = [];
	var imgStar = new Image;
	imgStar.src = p.starSrc;
	var channel = 0;
	var channelTime = 1;
	var flash = 0;
	var flashTime = -1;
	var flashMaxTime = 0;
	var canvas = document.getElementById(p.id);
	var width = canvas.offsetWidth;
	var height = canvas.offsetHeight;
	self.ctx = canvas.getContext("2d");
	function fillBackground() {
		var gradient = self.ctx.createLinearGradient(0, 0, 0, height);
		gradient.addColorStop(0, "#2070DE");
		gradient.addColorStop(1, "#B07F40");
		self.ctx.fillStyle = gradient;
		self.ctx.fillRect(0, 0, width, height);
	}
	function fillFinalShadow() {
		var gradient = self.ctx.createRadialGradient(width / 2, height / 2, height / 2, width / 2, height / 2, width / 2);
		gradient.addColorStop(0, "rgba(0, 0, 0, 0)");
		gradient.addColorStop(1, "rgba(0, 0, 0, 0.8)");
		self.ctx.fillStyle = gradient;
		self.ctx.fillRect(0, 0, width, height);
	}
	self.staring = function () {
		var globalReverse;
		var rnd = Math.random();
		if (rnd < 0.4) globalReverse = -1;
		else if (rnd > 0.5) globalReverse = 1;
		else globalReverse = 0;
		var globalAngle = Math.PI / 2.5;
		function createStar(count, total) {
			var angle;
			if (globalReverse < 0) angle = globalAngle * (count / total - 0.3);
			else if (globalReverse > 0) angle = globalAngle * ((total - count) / total - 0.3);
			else angle = 0;
			stars.push({
				x: p.starEdge,
				y: 600,
				size: genRandomInterval(p.starMinSize, p.starMaxSize),
				angle: -angle + genRandSize(0.01),
				life: p.starDuration + genRandSize(10, true),
				speed: p.starSpeed - genRandSize(2),
				rotation: genRandSize(Math.PI)
			});
			stars.push({
				x: width - p.starEdge,
				y: 600,
				size: genRandomInterval(p.starMinSize, p.starMaxSize),
				angle: angle + genRandSize(0.01),
				life: p.starDuration + genRandSize(10, true),
				speed: p.starSpeed - genRandSize(2),
				rotation: genRandSize(Math.PI)
			});
			for (var i = 1; i <= 2; ++i) {
				stars[stars.length - i].x -= stars[stars.length - i].size / 2;
				stars[stars.length - i].y -= stars[stars.length - i].size / 2;
			}
			if (count < total) {
				requestAnimationFrame(function () {
					createStar(count + 1, total);
				});
			}
		}
		createStar(1, p.starCount);
	};
	function updateStar(starId) {
		if (stars[starId] == undefined) return false;
		if (stars[starId].lifeRemain == undefined) stars[starId].lifeRemain = stars[starId].life;
		if (stars[starId].lifeRemain < 1) return false;
		--stars[starId].lifeRemain;
		var star = stars[starId];
		var percent = 1.0 * star.lifeRemain / star.life;
		var sizeDiv2 = star.size * (1 - p.starScale) / 2;
		star.x -= Math.sin(star.angle) * star.speed * percent - sizeDiv2;
		star.y -= 0.75 * star.speed * percent - 2 - sizeDiv2;
		star.size *= p.starScale;
		self.ctx.globalAlpha = percent;
		self.ctx.translate(star.x + sizeDiv2, star.y + sizeDiv2);
		self.ctx.rotate(-star.rotation);
		self.ctx.drawImage(imgStar, 0, 0, star.size, star.size);
		self.ctx.rotate(star.rotation);
		self.ctx.translate(-star.x - sizeDiv2, -star.y - sizeDiv2);
		self.ctx.globalAlpha = 1;
		return true;
	}
	self.triangling = function () {
		function createTriangle() {
			var rgb = Math.random() > 0.5 ? 255 : 0;
			var alpha = genRandomInterval(0, 0.1);
			triangles.push({
				x: Math.random() * width - 50,
				y: Math.random() * height,
				size: genRandomInterval(p.triangleMinSize, p.triangleMaxSize),
				color: { rgb: rgb, alpha: alpha }
			});
		}
		for (var i = 0; i <= p.triangleCount; ++i) createTriangle();
		for (var i in triangles) updateTriangle(i);
	};
	self.setBlur = function () {
		channelTime = 0;
	};
	self.toggleFlash = function (bpm) {
		if (flashTime >= 0) flashTime = -1;
		else {
			flashMaxTime = 3600 / bpm;
			flashTime = 0;
			self.staring();
		}
	};
	function drawTriangle(tri) {
		var i = 0;
		for (var i = -1; i <= 1; ++i) {
			var delta = channel * i;
			self.ctx.beginPath();
			self.ctx.moveTo(tri.x + tri.size / 2 + delta, tri.y);
			self.ctx.lineTo(tri.x + delta, tri.y + tri.size / 2 * Math.sqrt(3));
			self.ctx.lineTo(tri.x + tri.size + delta, tri.y + tri.size / 2 * Math.sqrt(3));
			self.ctx.closePath();
			var style = [0, 0, 0, tri.color.alpha];
			style[i + 1] = tri.color.rgb;
			self.ctx.fillStyle = "rgba(" + style.join(",") + ")";
			self.ctx.globalCompositeOperation = "lighter";
			self.ctx.fill();
			self.ctx.globalCompositeOperation = "source-over";
		}
	}
	function updateTriangle(triangleId) {
		if (triangles[triangleId].y <= -triangles[triangleId].size * Math.sqrt(3) / 2) {
			var rgb = 255;
			var alpha = genRandomInterval(0, 0.1);
			triangles[triangleId].x = Math.random() * width - 10,
			triangles[triangleId].y = height + p.triangleMaxSize;
			triangles[triangleId].size = genRandomInterval(p.triangleMinSize, p.triangleMaxSize);
			triangles[triangleId].color = { rgb: rgb, alpha: alpha };
		}
		var tri = triangles[triangleId];
		tri.y -= p.triangleSpeed * (1 - tri.size / p.triangleMaxSize * 0.4);
		drawTriangle(tri);
	}
	function updateChannel() {
		channel = -100 * channelTime * (channelTime - 1);
		channelTime += 0.02;
		if (channelTime > 1) channelTime = 1;
	}
	function flashFunc(x, xmax) {
		if (x <= xmax / 3) return -9 / (xmax * xmax) * (x - xmax / 3) * (x - xmax / 3) + 1;
		if (x <= xmax) return -9 / (6 * xmax * xmax) * (x - xmax / 3) * (x - xmax / 3) + 1;
		if (x <= 4 * xmax / 3) return -9 / (xmax * xmax) * (x - 4 * xmax / 3) * (x - 4 * xmax / 3) + 1;
		if (x <= 2 * xmax) return -9 / (6 * xmax * xmax) * (x - 4 * xmax / 3) * (x - 4 * xmax / 3) + 1;
		return 0;
	}
	function updateFlash() {
		flash = flashFunc(flashTime, flashMaxTime);
		var gradient = self.ctx.createRadialGradient(width / 2, height / 2, height / 2, width / 2, height / 2, width / 2);
		gradient.addColorStop(0, "rgba(255, 255, 255, 0)");
		gradient.addColorStop(1, "rgba(255, 255, 255, " + (flash * 0.3) + ")");
		self.ctx.fillStyle = gradient;
		self.ctx.globalCompositeOperation = "lighter";
		if (flashTime < flashMaxTime) self.ctx.fillRect(0, 0, width / 2, height);
		else self.ctx.fillRect(width / 2, 0, width / 2, height);
		self.ctx.globalCompositeOperation = "source-over";
		++flashTime;
		if (flashTime >= flashMaxTime * 2) flashTime = 0;
	}
	function update() {
		if (!(document.hidden)) {
			fillBackground();
			for (var i in triangles) updateTriangle(i);
			var hasActiveStar = false;
			for (var i in stars) if (updateStar(i)) hasActiveStar = true;
			if (!hasActiveStar) stars = [];
			if (channelTime <= 1) updateChannel();
			fillFinalShadow();
			if (flashTime >= 0) updateFlash();
		}
		requestAnimationFrame(update);
	}
	fillBackground();
	self.triangling();
	imgStar.onload = update;
	return self;
}