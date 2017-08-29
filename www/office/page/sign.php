<?php

require_once ROOT_PATH . 'hacking.php';

// 统计签到记录总数
$sql = "SELECT COUNT(*)
		AS `cnt`
		FROM `sign_data`
		WHERE `sign_success` = 1";
$cnt = DB::getOne($sql, 'cnt');
// 每页显示的条数
$pagemax = 20;
// 计算总页数
$endpage = ceil(floatval($cnt) / floatval($pagemax));
if ($endpage == 0) alertAndJump("暂无历史记录！");
// 计算sql查询的起始点
$pn = (isset($_GET['pn']) ? $_GET['pn'] : 1);
$start = $pagemax * ($pn - 1);
if ($start < 0 || $start >= $cnt) alertAndJump("错误的页码！");

?>
<script src="resources/js/page/sign.js"></script>
<script src="/lib/sorttable/sorttable.min.js"></script>
<div id="content">
	<h3>签到面板</h3>
	<div class="scrollable">
		<table>
			<tbody>
				<tr>
					<td>
						<img id="sign_img" src="http://zfjwx.qiniudn.com/codeunavailable.png" width="300" height="300" style="margin:0.4em 0 0">
					</td>
					<td>
						<h2>如何签到：</h2>
						<ol>
							<li>打开公众号【南航纸飞机】</li>
							<li>点击菜单中的【纸飞机→万能扫码】</li>
							<li>将相机对准左边的二维码</li>
							<li>签到完毕~</li>
							<li>若无法签到，请联系技术部成员</li>
						</ol>
					</td>
				</tr>
			</tbody>
		</table>
	</div>
	<h3>签到信息</h3>
	<div class="scrollable">
		<table>
			<thead>
				<tr>
					<th width="20%">成员</th>
					<th width="20%">职位</th>
					<th width="20%">手机</th>
					<th width="20%">今日是否签到</th>
					<th width="20%">总签到次数</th>
				</tr>
			</thead>
			<tbody id="realtime_sign_data"><td colspan="5">加载中，请稍候……</td></tbody>
		</table>
	</div>
	<h3 id="a_history">签到历史</h3>
	<div class="scrollable">
		<table cellpadding="2">
			<thead>
				<tr><th style="line-height:48px" colspan="11">
					<a title="首页"<?=(($pn == 1) ? "" : (" href=\"?page=sign&pn=1#a_history\""))?>><i class="fa fa-angle-double-left"></i></a>
					<span style="padding:0 5px"></span>
					<a title="上一页"<?=(($pn == 1) ? "" : (" href=\"?page=sign&pn=" . ($pn - 1) . "#a_history\""))?>><i class="fa fa-angle-left"></i></a>
					<span style="padding:0 5px"></span>
					<span><?="第 ${pn} 页，共 ${endpage} 页"?></span>
					<span style="padding:0 5px"></span>
					<a title="下一页"<?=(($pn == $endpage) ? "" : (" href=\"?page=sign&pn=" . ($pn + 1) . "#a_history\""))?>><i class="fa fa-angle-right"></i></a>
					<span style="padding:0 5px"></span>
					<a title="尾页"<?=(($pn == $endpage) ? "" : (" href=\"?page=sign&pn=" . $endpage . "#a_history\""))?>><i class="fa fa-angle-double-right"></i></a>
				</th></tr>
				<tr>
					<th width="25%">日期</th>
					<th width="25%">成员</th>
					<th width="25%">身份</th>
					<th width="25%">重试次数</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$sql = "SELECT `sign_data`.*, `user`.`group`
						FROM `sign_data`
						LEFT JOIN `user`
						ON `sign_data`.`sign_member` = `user`.`realname`
						WHERE `sign_success` = 1
						ORDER BY `sign_date` DESC
						LIMIT $start, $pagemax";
				$sign = DB::getAll($sql);
				foreach ($sign as $row) {
					echo "<tr>";
					echo "<td>", $row['sign_date'], "</td>";
					echo "<td>", $row['sign_member'], "</td>";
					echo "<td>", Group::getName($row['group']), "</td>";
					echo "<td>", $row['sign_retry'], "</td>";
					echo "</tr>";
				}
				?>
			</tbody>
		</table>
	</div>
	<h3>清空操作</h3>
	<div class="scrollable">
		<table>
			<thead>
				<tr>
					<th>清空所有记录</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>这将清空所有的签到记录，请谨慎操作！</td>
				</tr>
			</tbody>
			<tfoot>
				<tr>
					<td><button class="mui-btn" data-mui-color="danger" onclick="truncate()">清空</button></td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>
<script>
var signCodeStatus=-1,
	signMemberStatus=-1,
	domData=document.getElementById("realtime_sign_data"),
	domSignImg=document.getElementById("sign_img"),
	signGroupList=[<?=implode(',', array(GRP_MSB_MI, GRP_MSB, GRP_FWB_MI, GRP_FWB))?>];
var gName=[];
gName[1]="系统管理员";
gName[2]="纸飞机元老";
gName[11]="管委会成员";
gName[21]="服务部部长";
gName[22]="秘书部部长";
gName[23]="网管部部长";
gName[31]="服务部干事";
gName[32]="秘书部干事";
gName[33]="网管部干事";
function getCode(){
	if(document.hidden)return;
	ajaxAction(
		"ajax.php",
		{
			"m":"gc",
			"s":signCodeStatus
		},
		function(d){
			if(!d.c)return;
			domSignImg.src="http://my.nuaa.edu.cn/mytools/?tool=qrcode&text="+d.c;
			signCodeStatus=d.m;
		}
	);
};
getCode();
setInterval(getCode,3000);
function updateInfo(){
	if(document.hidden)return;
	ajaxAction(
		"ajax.php",
		{
			"m":"gs",
			"g":signGroupList,
			"s":signMemberStatus
		},
		function(d){
			if(!d.d)return;
			var data=d.d;
			for(var i in data){
				var c=data[i];
				document.getElementById("today"+i).innerHTML=(c.today==1)?"<i class='fa fa-check'></i>":"";
				document.getElementById("total"+i).innerHTML=c.total;
			}
			signMemberStatus=d.m;
		}
	);
}
ajaxAction(
	"ajax.php",
	{
		"m":"gsm",
		"g":signGroupList
	},
	function(d){
		var ts="";
		var data=d.d;
		for(var i in data){
			var c=data[i];
			ts+="<tr>"+
				"<td>"+c.realname+"</td>"+
				"<td>"+gName[c.group]+"</td>"+
				"<td>"+c.mobile+"</td>"+
				'<td id="today'+i+'"></td>'+
				'<td id="total'+i+'"></td>'+
				"</tr>";
		}
		domData.innerHTML=ts;
		updateInfo();
		setInterval(updateInfo,3000);
	}
);
</script>
