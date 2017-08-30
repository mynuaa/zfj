<?php
header("Content-type: text/html; charset=utf-8");
$content = file_get_contents('php://input');
if(isset($_GET['code'])){
    $code = $_GET['code'];
    ?>
    <!DOCTYPE html>
<html lang="zh-cmn-Hans">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=0">
    <title>小红帽绑定 - 南航青年志愿者</title>
    <link rel="stylesheet" type="text/css" href="http://nuaaqingxie.applinzi.com/Public/jqueryweui/lib/weui.min.css" />
    <link rel="stylesheet" type="text/css" href="http://nuaaqingxie.applinzi.com/Public/jqueryweui/lib/demos.css" />
    <link rel="stylesheet" type="text/css" href="http://nuaaqingxie.applinzi.com/Public/jqueryweui/css/jquery-weui.min.css" />
</head>
<body>
<script language="javascript">
    function checkall(form){
        if (form.username.value=="")  {
            $.toptip('学号/账号不可为空', 'error');
            return false;
        }
        if (form.password.value=="")  {
            $.toptip('密码不可为空', 'error');
            return false;
        }
        return true;
    }
    function dedok(){
        var form = document.getElementById("dedloginform");
        if(checkall(form)){
            form.submit();
        }
    }
    function zfjok(){
        var form = document.getElementById("zfjloginform");
        if(checkall(form)){
            form.submit();
        }
    }
</script>
<div class="demos-header">
    <h1 class="demos-title">小红帽绑定</h1>
    <p class="demos-sub-title">请确保本业域名在my.nuaa.edu.cn下</p>
</div>


<div class="weui_tab">
    <div class="weui_navbar">
        <a href='#tab1' class="weui_navbar_item weui_bar_item_on">
              学号/工号
        </a>
        <a href='#tab2' class="weui_navbar_item">
              论坛账号
        </a>
    </div>

 
    <div class="weui_tab_bd">
        <div id="tab1" class="weui_tab_bd_item weui_tab_bd_item_active">
            <form id="dedloginform" action="./binding.php" method="post" onsubmit="return checkall(this)">
                <div class="weui_cells weui_cells_form" >
                    <div class="weui_cell">
                        <div class="weui_cell_hd">
                            <label class="weui_label">学 号</label>
                        </div>
                        <div class="weui_cell_bd weui_cell_primary">
                            <input class="weui_input" type="number" id="username" name="username" placeholder="请输入你的学号">
                        </div>
                    </div>
                    <div class="weui_cell">
                        <div class="weui_cell_hd">
                            <label class="weui_label">密 码</label>
                        </div>
                        <div class="weui_cell_bd weui_cell_primary">
                            <input class="weui_input" type="password" id="password" name="password" placeholder="请输入你的教务处密码">
                        </div>
                    </div>
                </div>
                <input type="hidden" name="code" value="{$code}" >
                <input type="hidden" name="type" value="ded" >
                <div class="weui_btn_area">
                    <a href="javascript:;dedok()" class="weui_btn weui_btn_primary">登陆</a>
                </div>
            </form>
        </div>
        <div id="tab2" class="weui_tab_bd_item">
            <form id="zfjloginform" action="./binding.php" method="post" onsubmit="return checkall(this)">
                <div class="weui_cells weui_cells_form" >
                    <div class="weui_cell">
                        <div class="weui_cell_hd">
                            <label class="weui_label">账 号</label>
                        </div>
                        <div class="weui_cell_bd weui_cell_primary">
                            <input class="weui_input" type="number" id="username" name="username" placeholder="纸飞机论坛账号">
                        </div>
                    </div>
                    <div class="weui_cell">
                        <div class="weui_cell_hd">
                            <label class="weui_label">密 码</label>
                        </div>
                        <div class="weui_cell_bd weui_cell_primary">
                            <input class="weui_input" type="password" id="password" name="password" placeholder="纸飞机密码">
                        </div>
                    </div>
                </div>
                <input type="hidden" name="code" value="{$code}" >
                <input type="hidden" name="type" value="zfj" >
                <div class="weui_btn_area">
                    <a href="javascript:;zfjok()" class="weui_btn weui_btn_primary">登陆</a>
                </div>
            </form>
        </div>
    </div>  

</div>


</script>
    <script src="http://libs.baidu.com/jquery/2.1.4/jquery.min.js"></script>
    <script src="http://nuaaqingxie.applinzi.com/Public/jqueryweui/js/jquery-weui.js"></script>
</body>
</html>
<?php
}
else {
    echo "没有传递code参数";
}

