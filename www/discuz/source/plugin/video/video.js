(function(window) {

    // ie language polyfill
    if (!navigator.language) navigator.language = navigator.browserLanguage.toLowerCase();

    var G = window.G;

    window.toggle = function (menuId) {
        document.getElementById('video-' + menuId).classList.toggle('expand');
    };

    var play = window.play = function (path, name) {
        if (!G.dp) {
            var useHotKey = !/mobile/i.test(navigator.userAgent);
            G.dp = new DPlayer({
                element: document.getElementsByClassName('dplayer')[0],
                autoplay: false,
                theme: '#FADFA3',
                loop: false,
                hotkey: useHotKey,
                video: {
                    url: '//' + G.host + '/' + G.plugPosi + '/mov/' + path + '.mp4',
                    pic: '/' + G.plugPosi + '/img/play.png'
                },
                danmaku: {
                    id: path,
                    api: '/plugin.php?id=video:danmaku',
                    token: 'mynuaa-video'
                }
            });
        } else {
            G.dp.switchVideo({
                url: '//' + G.host + '/' + G.plugPosi + '/mov/' + path + '.mp4',
                pic: '/' + G.plugPosi + '/img/play.png'
            }, {
                id: path,
                api: '/plugin.php?id=video:danmaku',
                token: 'mynuaa-video'
            });
        }
        !!sessionStorage && sessionStorage.setItem('nowPlay', JSON.stringify({
            path: path,
            name: name
        }));
        document.getElementById('video-title').innerText = '《' + name + '》';
        document.getElementById('video-download').href = '//' + G.host + '/' + G.plugPosi + '/mov/' + path + '.mp4';
    };

    var nowPlay = JSON.parse(!!sessionStorage && sessionStorage.getItem('nowPlay') || 'null');
    if (nowPlay && nowPlay.path != '' && nowPlay.name != '') {
        play(nowPlay.path, nowPlay.name);
    } else {
        play(G.defaultVideoPath, G.defaultVideoName);
    }
    document.getElementById('video-left').innerHTML = G.videos.map(function (v) {
        var li = v.files.map(function (f) {
            return [
                '<li onclick="play(\'' + v.path + '/' + f.src + '\',\'' + v.name + '：' + f.name + '\')">',
                f.name,
                '</li>',
            ].join('');
        }).join('');
        return [
            '<div onclick="toggle(\'' + v.path + '\')">' + v.name + '</div>',
            '<ul id="video-' + v.path + '">' + li + '</ul>',
        ].join('');
    }).join('');

})(window);
