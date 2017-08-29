function go() {
	document.querySelector('.button.start').className += ' big';
	document.getElementById('part_one').style.opacity = 0;
	setTimeout(function(){
		document.getElementById('part_one').style.display = 'none';
		document.getElementById('part_two').style.visibility = 'visible';
		document.getElementById('part_two').style.opacity = 1;
	},1000);
}
var ap = new APlayer({
	element: document.getElementById('player1'),                       // Optional, player element
	narrow: false,                                                     // Optional, narrow style
	autoplay: false,                                                   // Optional, autoplay song(s), not supported by mobile browsers
	showlrc: 1,                                                        // Optional, show lrc, can be 0, 1, 2, see: ###With lrc
	mutex: true,                                                       // Optional, pause other players when this player playing
	preload: 'metadata',
	listmaxheight: '800px',
	music: info
});
wx.config({
	debug: false,
	appId: appid,
	timestamp: config.timestamp,
	nonceStr: config.nonceStr,
	signature: config.signature,
	jsApiList: [
		'onMenuShareTimeline',
		'onMenuShareAppMessage',
		'onMenuShareQQ',
		'onMenuShareWeibo',
		'onMenuShareQZone',
	]
});
window.shareConfig = function (config) {
	wx.ready(function() {
		wx.onMenuShareTimeline(config);
		wx.onMenuShareAppMessage(config);
		wx.onMenuShareQQ(config);
		wx.onMenuShareWeibo(config);
		wx.onMenuShareQZone(config);
	});
	wx.error(function (res) {
		console.log(JSON.stringify(res));
	});
};
window.shareConfig({
	title: '我的专属幸运歌曲是「' + info.title + '」',
	desc: '你要不要也看一看呢？',
	link: location.href,
	imgUrl: 'http://ohx8pqias.bkt.clouddn.com/christmas.jpg',
	success: function() {},
	cancel: function() {}
});
window.onload = function() {
	var loading = document.querySelector('.loading');
	loading.className += ' finished';
	setTimeout(function() {
		loading.parentNode.removeChild(loading);
		document.querySelector('.button.start').className += ' enter';
	}, 2000);
};
function unshare() {
	document.getElementById("part_three").style.visibility = "hidden";
}
function share() {
	document.getElementById("part_three").style.visibility = "visible";
}