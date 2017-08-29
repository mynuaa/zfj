window.$ = function (selector, context) {
	return (context || document).querySelector(selector);
};
window.$$ = function (selector, context) {
	return (context || document).querySelectorAll(selector);
};

function toast(msg) {
	alert(msg);
}

function ajaxAction(url, content, callback) {
	var xmlhttp = new XMLHttpRequest();
	var method = content ? 'POST' : 'GET';
	xmlhttp.open(method, url, true);
	xmlhttp.setRequestHeader('Content-Type', 'application/json');
	xmlhttp.onreadystatechange = function () {
		if (xmlhttp.readyState == 4)  {
			switch (xmlhttp.status) {
				case 200:
					var res = JSON.parse(xmlhttp.responseText);
					switch (res.status) {
						case 0:
							callback && callback(res.data || []);
							break;
						case -1:
							toast(res.msg ? res.msg : '后端报告了一个错误。');
							break;
						case -2:
							var timeout = 0;
							if (res.msg) {
								toast(res.msg);
								timeout = 5000;
							}
							setTimeout(function () {
								if (res.url) {
									location.href = res.url;
								} else {
									location.reload();
								}
							}, timeout);
							break;
					}
					break;
				case 500:
					toast('服务器错误，有人要请吃饭了。');
					break;
			}
		}
	}
	xmlhttp.send(JSON.stringify(content));
}

if (window.Vue) {
	Vue.component('c-pager', {
		template: '#c-pager',
		data: function () {
			return {
				page: 0,
				pageMax: 0,
				api: '#',
				pages: [1]
			};
		},
		events: {
			config: function (conf) {
				var scope = this;
				scope.page = conf.page;
				scope.pageMax = conf.pageMax;
				scope.api = conf.api;
			}
		},
		method: {
			switchTo: function (i) {
				var scope = this;
				ajaxAction(scope.api + '&_pn=' + scope.page, {}, function (data) {
					scope.page = i;
				});
			}
		}
	});
	Vue.component('c-popup', {
		template: '#c-popup',
		props: ['title', 'content', 'close'],
	});
}
