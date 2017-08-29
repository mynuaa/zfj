var Messages = [];
var LastPosition = -1;
var UniqueUsers = {};
function cloneObject(p) {
    if (p == null || p == undefined) return p;
    var o = {};
    for (var i in p)
        if (typeof(p[i]) == "object")
            o[i] = cloneObject(p[i]);
        else
            o[i] = p[i];
    return o;
}
(function(window, $) {
    var ajaxLag = 50,
        timeout = 20000,
        isGettingData = false;
    var list = [
        ["\\:\\)", "wx"],
        ["\\:\\~", "pz"],
        ["\\:B", "se"],
        ["\\:\\|", "fd"],
        ["8\\-\\)", "dy"],
        ["\\:<", "ll"],
        ["\\:\\$", "hx"],
        ["\\:X", "bz"],
        ["\\:Z", "shui"],
        ["\\:'\\(", "dk"],
        ["\\:\\-\\|", "gg"],
        ["\\:@", "fn"],
        ["\\:P", "tp"],
        ["\\:Q", "zk"],
        ["\\:T", "tuu"],
        ["\\,@P", "tx"],
        ["\\,@\\-D", "ka"],
        ["\\:d", "baiy"],
        ["\\,@o", "am"],
        ["\\:g", "jie"],
        ["\\|\\-\\)", "kun"],
        ["\\:\\!", "jk"],
        ["\\:L", "lh"],
        ["\\:>", "hanx"],
        ["\\:\\,@", "db"],
        ["\\,@f", "fendou"],
        ["\\:D", "cy"],
        ["\\:O", "jy"],
        ["\\:\\(", "ng"],
        ["\\:\\+", "kuk"],
        ["\\-\\-b", "lengh"],
        ["\\,@\\!", "shuai"],
        ["\\!\\!\\!", "kl"],
        ["xx", "qiao"],
        ["bye", "zj"],
        ["wipe", "ch"],
        ["dig", "kb"],
        ["handclap", "gz"],
        ["&\\-\\(", "qd"],
        ["\\:\\-S", "zhm"],
        ["\\?", "yiw"],
        ["\\,@x", "xu"],
        ["\\,@@", "yun"],
        ["\\:8", "zhem"],
        ["basketb", "lq"],
        ["oo", "pp"],
        ["coffee", "coffee"],
        ["eat", "eat"],
        ["pig", "pig"],
        ["rose", "mg"],
        ["fade", "dx"],
        ["B\\-\\)", "huaix"],
        ["<@", "zhh"],
        ["@>", "yhh"],
        ["\\:\\-O", "hq"],
        [">\\-\\|", "bs"],
        ["P\\-\\(", "wq"],
        ["\\:'\\|", "kk"],
        ["X\\-\\)", "yx"],
        ["\\:\\*", "qq"],
        ["@x", "xia"],
        ["8\\*", "kel"],
        ["pd", "cd"],
        ["<W>", "xig"],
        ["heart", "xin"],
        ["showlove", "sa"],
        ["break", "xs"],
        ["cake", "cake"],
        ["li", "li"],
        ["bome", "zhd"],
        ["kn", "kn"],
        ["footb", "zq"],
        ["ladybug", "pch"],
        ["shit", "shit"],
        ["moon", "yl"],
        ["sun", "ty"],
        ["gift", "lw"],
        ["hug", "yb"],
        ["beer", "pj"],
        ["weak", "ruo"],
        ["share", "ws"],
        ["v", "v"],
        ["@\\)", "bq"],
        ["jj", "gy"],
        ["@@", "qt"],
        ["bad", "cj"],
        ["lvu", "aini"],
        ["no", "no"],
        ["ok", "ok"],
        ["love", "aiq"],
        ["<L>", "fw"],
        ["jump", "tiao"],
        ["strong", "qiang"],
        ["shake", "fad"],
        ["<O>", "oh"],
        ["circle", "zhq"],
        ["kotow", "kt"],
        ["turn", "ht"],
        ["skip", "tsh"],
        ["oY", "oY"],
        ["#\\-0", "jd"],
        ["hiphot", "hiphop"],
        ["kiss", "xw"],
        ["<&", "zuotj"],
        ["&>", "youtj"],
    ];
    // 转义符号表情
    // TODO: 加速匹配
    function transfer(content) {
        // prevent xss
        content = content.replace(/<(.+?)>/g, function (item) {
            if (/<img/.test(item)) {
                return item;
            }
            return item.replace(/</g, '&lt;');
        });
        // QQ表情
        for (var i in list) {
            content = content.replace(
                RegExp("\\/\\:" + list[i][0], "g"),
                '<img src="../common/face/' + list[i][1] + '.gif">'
            );
        }
        return content;
    }
    // 获取数据
    function getData() {
        var ver = -1;
        var url = location.href, t;
        url = url.split("?")[1];
        if (url) url = url.split("&");
        for (var i in url) {
            if ((t = url[i].split("="))[0] == "ver") {
                ver = t[1];
                break;
            }
        }
        $.ajax({
            url: "/office/ajax.php",
            type: "POST",
            data: JSON.stringify({
                m: "getPWData",
                ver: ver,
                lastpos: LastPosition
            }),
            contentType: "application/json",
            timeout: timeout,
            beforeSend: function() {
                isGettingData = true;
            },
            success: function(d) {
                loadComplete();
                for (var i in d) {
                    var id = parseInt(d[i].id);
                    d[i].cont = transfer(d[i].cont);
                    Messages[id] = d[i];
                    // 统计上墙的用户
                    UniqueUsers[d[i].user] = {
                        username: d[i].user,
                        avatar: d[i].avatar
                    };
                    if (id > LastPosition) {
                        LastPosition = id;
                    }
                }
            },
            failed: function(d) {
                console.log("Network error!");
            },
            complete: function() {
                isGettingData = false;
            }
        });
    }

    function loadComplete() {
        var initial = $("#pw_initial");
        initial.addClass("finished");
        initial.animate({
            "zoom": 1
        }, 1000, function() {
            initial.remove();
        });
    }
    window.onload = function() {
        getData();
        setInterval(function() {
            if (document.hidden) return;
            if (isGettingData) return;
            getData();
        }, ajaxLag);
        with(document.body) {
          oncontextmenu=function(){return false;}//屏蔽右键菜单 for右键删除功能
    }
    };
})(window, jQuery);
