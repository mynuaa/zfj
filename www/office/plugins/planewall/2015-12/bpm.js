function BPM() {
	var self = this;
	self.bpm = NaN;
	var count = 0;
	var startTime = 0;
	var lastClickTime = 0;
	// var $bpm = document.getElementById("bpm");
	self.test = function () {
		var currentTime = new Date().valueOf();
		if ((currentTime - lastClickTime) > 1000) {
			// $bpm.innerText = "正在重新测量当前BPM。";
			count = 0;
			startTime = currentTime;
		}
		lastClickTime = currentTime;
		timeRange = currentTime - startTime;
		if (timeRange > 0) {
			self.bpm = parseInt(60 * 1000 * count / timeRange);
			// if (count < 4)
			// 	$bpm.innerText = "当前BPM：" + self.bpm + "，请继续按键。";
			// else if (count < 7)
			// 	$bpm.innerText = "当前BPM：" + self.bpm + "，再按" + (7  - count) + "次。";
			// else
			// 	$bpm.innerText = "当前BPM：" + self.bpm;
		}
		else self.bpm = NaN;
		++count;
	};
	return self;
}