var settingsVM = new Vue({
    el: '#content',
    data: {
        webhookLogs: [],
        consoleOutput: null,
    },
    ready: function () {
        var scope = this;
        ajaxAction('/webhook/log', null, function (data) {
            for (var i in data) {
                var item = data[i];
                item.oneline = false;
                item.trigger_user = (item.trigger_user === '' ? '手动触发' : item.trigger_user);
                item.status = '<i class="fa fa-' + (item.status == 1 ? 'check green' : 'remove red') + '"></i>';
                item.log_time = new Date(item.log_time).toLocaleString();
            }
            scope.webhookLogs = data;
        });
    },
    methods: {
        show: function (item) {
            this.consoleOutput = item.cmd_result || 'NULL';
        },
        close: function () {
            this.consoleOutput = null;
        },
    },
});

window.onload = function () {

    var domUseThis = document.getElementById("useThis"),
        domSaveSetting = document.getElementById("saveSetting"),
        domPWVersion = document.getElementById("pwver"),
        domNewPW = document.getElementById("newpw"),
        domPWTitle = document.getElementById("pw_title"),
        domPWHTML = document.getElementById("pw_html"),
        domPWCSS = document.getElementById("pw_css"),
        domPWJS = document.getElementById("pw_js"),
        modified = false;

    window.modify = function () {
        modified = true;
        domSaveSetting.disabled = null;
        domSaveSetting.value = "保存";
    }

    window.selChange = function (ver) {
        var flag;
        if (modified) flag = confirm("修改还未保存，确定继续？");
        else flag = true;
        if (flag) window.location.href = window.location.href = "?page=settings&ver=" + ver;
        else domPWVersion.value = selver;
    }

    window.save = function () {
        ajaxAction(
            "ajax.php", {
                "m": "spw",
                "title": domPWTitle.value,
                "html": domPWHTML.value,
                "css": domPWCSS.value,
                "js": domPWJS.value,
                "version": selver
            },
            function (d) {
                alert("保存成功！");
                window.location.reload();
            }
        );
    }

    window.use = function () {
        if (modified) save();
        ajaxAction(
            "ajax.php", {
                "m": "pv",
                "i": selver
            },
            function (d) {
                alert("设置成功！");
                window.location.reload();
            }
        );
    }

    window.prev = function () {
        if (modified) alert("您有未保存的修改！预览的版本将为最近一次保存的版本。");
        window.open(pwurl + "&ver=" + selver);
    }

    window.newPW = function () {
        if (modified) save();
        if (domNewPW.value == "") {
            alert("请填写飞机墙名称！");
            return false;
        }
        ajaxAction(
            "ajax.php", {
                "m": "npw",
                "t": domNewPW.value
            },
            function (d) {
                alert("添加飞机墙成功！");
                window.location.reload();
            }
        );
    }
};
