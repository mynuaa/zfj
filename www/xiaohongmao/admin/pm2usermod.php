<?php
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
if($core->user['adminid']<6) exit('LIMIT !');
if(isset($_GET['ajax']))
{
	if( 1==$_GET['ajax'])
	{
		if(isset($_GET['aid']) && is_numeric($_GET['aid']))
		{
			$userStr = '';
			$aid = intval($_GET['aid']);
			$sql = "SELECT `uid` FROM `apply` WHERE `aid`='{$aid}' AND `status`= 1 ;";
			$queryRes = $db->query($sql);
			while( $row = mysqli_fetch_row($queryRes))
			{
				$userStr .= $row[0].',';
			}
			$userStr = trim( $userStr,',');
			
			$msgformdom = 
				'<div id="msgsendform">
					<form action="./index.php?a=msg2usermod" method="POST">
						<p><span>发给：</span><span><textarea id="msg_touser" rows="3" readonly=true >';
			$msgformdom.= $userStr;
			$msgformdom.='</textarea></span></p>
						<p><span>标题：</span><span><input type="text" id="msg_title" style="height:24px;" /></span></p>
						<p><span>内容：</span><span><textarea id="msg_cont" rows="6" ></textarea></span></p>
						<p><a href="javascript:;" onclick="msg_send()" style="margin-left:100px;" class="method" >发送</a><a href="javascript:;" onclick="msg_formhide();" style="margin-left:100px;" class="method" >取消</a></p>
					</form>
				</div>';
				
			echo $msgformdom;
		}
	}
}
else if(!empty($_POST))
{
	if(!isset($_POST['touser']))
	{
		echo 'E:4043';
	}
	else if(!isset($_POST['msgtitle']))
	{
		echo 'E:4044';
	}
	else if(!isset($_POST['msgcont']))
	{
		echo 'E:4045';
	}
	else
	{
		$issend = uc_pm_send( 0, $_POST['touser'], $_POST['msgtitle'], $core->user['name'].': '.$_POST['msgcont']);
		
		if($issend>1)
		{
			echo '1';
		}
		else
		{
			echo 'E:501'.$issend;
		}
	}
}
?>
