<?php
/*
个人信息
*/
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
include_once './common/common.php';
	// 初始化操作类型参数 $m .
	
	if( 1==$m)
	{
		if ($core->user['uid'] == 0){
			//转到error.htm
			$method = 'error.htm';
			$error = '您未登录，不能查看个人信息！';
			$smarty->assign('error',$error);
		}elseif( 0==$core->user['adminid'])
		{
			mentionMsg( './index.php?a=register', '请先补充你的个人信息');
		}
		else
		{
			//数据库读取个人额信息
			//$smarty->assign('');
			$uid = $core->user['uid'];
			$sql = "select * from user where uid='{$uid}'";
			$_user = $db->query($sql);
			$_user = $_user->fetch_array();
			$free_time = $_user['free_time'];
			$intention = $_user['intention'];
			$free_time_more = $_user['free_time_more'];
			$intention_more = $_user['intention_more'];
			//志愿服务意向
				$array_intention = array();
				$i = 1;
				while ($intention){
					if( $intention % 2 == 1)
						$array_intention[] = $i;
					$i++;
					if ($i>22) break;
					$intention = $intention>>1;
				}
			//服务时间
				$array_free_time = array(1=>'0',2=>'0',3=>'0',4=>'0',5=>'0',6=>'0',7=>'0',8=>'0',9=>'0',10=>'0',11=>'0',12=>'0',13=>'0',14=>'0',15=>'0',16=>'0');
				$i = 1;
				while ($free_time){
					if ($free_time % 2)
						$array_free_time[] = $i;
					$i++;
					if ($i>16) break;
					$free_time = $free_time>>1;
				}
			$_user['intention'] = $array_intention;
			$_user['free_time'] = $array_free_time;
			$college_selected = $_user['college'];

			//学院选择
			$smarty->assign("college_option", $COLLEGE_NAMES); // $COLLEGE_NAMES is defined in config.inc.php
			$smarty->assign('college_selected', $college_selected);

			//民族选择
			$smarty->assign("nation_option", $NATION_NAMES);// $NATION_NAMES 在 config.inc.php 进行定义
			
			//志愿意向列表
			$smarty->assign('intention_option',$INTENTION_NAMES);// $INTENTION_NAMES 在 config.inc.php 进行定义
			$smarty->assign('intention_checked',$array_intention);
			
			//空闲时间列表
			$smarty->assign('free_time_option',$FREETIME_NAMES);
			$smarty->assign('free_time_checked',$array_free_time);
			$_user['birthday'] = date('Y-m-d',$_user['birthday']);

			$smarty->assign('_user',$_user);
			$smarty->assign('ADMIN_NAMES',$ADMIN_NAMES);
			$method = 'selfinfo.htm';
		}
	}else if( 2==$m){
		header("location:/home.php?mod=spacecp&ac=profile&op=password");
		//$method = 'selfinfo.htm';
	}else if( 3==$m){
		//修改个人信息提交
		if( 0 == count($_POST))
			errorOut( '无修改！');
			
		$table_user = array( 
				'birthday' => 'birthday',
				'phone_num' => 'phone_num',
				'email' => 'email',
				'nation' => 'nation',
				'height' => 'height',
				'college' => 'college',
				'grade' => 'in_Year',
				'major' => 'major',
				'intention' => 'intention',
				'intention_more' => 'intention_more',
				'free_time' => 'free_time',
				'free_time_more' => 'free_time_more',
				'hobby' => 'hobby',
				'experience' => 'experience',
				'award' => 'award',
				'address' => 'address',
			);
		//遍历将所需字段值初始化。$_POST 值中有的即从 $_POST 中取出
		foreach( $table_user as $key => $val)
		{
			// 将相应变量获取$_POST传来的值，没有则为 null（未定义）
			// $$key 等价于 以 $key 为字串的变量， 将 数据表字段 从 表单项取值
			$$key = getPostVar( $val);
			// 之后能直接以 $字段名 的形式引用表单提交的值
		}
		
		// $required_val 存储必须具有值的字段
		$required_val = array( 'birthday', 'phone_num', 'college', 'hobby');
		$required_error = array( 
			'birthday'=> '请选择出生日期！',
			'phone_num'=> '请填写电话号码！',
			'college'=> '必须选择所在学院！',
			'hobby'=>'请填写爱好特长选项！'
		);
		
		// 变量 $error 保存异常字段
		$error = false;
		// 遍历字段，判断必须字段是否有值
		foreach( $required_val as $temp)
		{
			if( !isset( $_POST[$temp]) || $_POST[$temp]=='')
			{
				$error = $required_error[$temp];
				if( !$error)
				{
					$error='未知错误！';
				}
				errorOut( $error);
			}
		}
		
				// 判断生日数值
		$birthday=strtotime( $birthday);
		if( !$birthday)
		{
			errorOut( '生日数据格式无效！');
		}
				// 志愿服务意向判断
		if( !isset( $intention) || count( $intention)<1)
		{
			errorOut( '志愿服务意向为必选项！');
		}
		// 空余时间选项判断
		if( !isset( $free_time)||count($free_time)<1)
		{
			errorOut( '服务时间为必选项！');
		}
		$college = intval( $college);
		if( $college<1 || $college>16)
		{
			errorOut( '所选学院不是期望的值！');
		}
		// 意向值按规定样式保存
		$intention = 0;
		$intention_more = '';
		$flag = array(1=>'true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true',true);
		foreach( $_POST['intention'] as $temp)
		{
			$t = 1;
			$temp = intval( $temp);
			if ($temp == 17){
				$intention_more = getPostVar( 'intention_more');
			}
			if ($temp<=17 && $temp>=1 && $flag[$temp]){
				$flag[$temp] = false;
				$intention += $t<<($temp-1);
			}
		}
		$free_time_more = '';
		$free_time = 0;
		$flag = array(1=>'true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true',true);
		foreach( $_POST['free_time'] as $temp)
		{
			$t = 1;
			$temp = intval( $temp);
			if ($temp == 22){
				$free_time_more = getPostVar( 'free_time_more');
			}
			if ($temp<=22 && $temp>=1 && $flag[$temp]){
				$flag[$temp] = false;
				$free_time += $t<<($temp-1);
			}
		}
		//-------------必选字段判断结束------------
		// 身高数值
		if( !empty( $height) && !is_numeric( $height))
		{
			errorOut( '身高应该为数字！');
		}
		// 声明 $sets 作为所有要插入表的字段名
		$sets='';
		foreach( $table_user as $key => $val)
		{
			// 如果为空，则跳过
			if( empty( $$key))
				continue;
			// 字段部分
			$sets.= " `$key` = ";
			// $$key 等价于 $key 字串为变量名的变量，即 $key 字段对应的值
			$sets.=check_input( $$key).' ,';
		}
		$sets = substr( $sets, 0 , -1);
		
		$sql = "UPDATE `user` SET {$sets} WHERE `uid`='{$core->user['uid']}';";
		if( !$db->query( $sql))
		{
			errorOut( '个人信息修改失败！原因：数据库操作失败！');
		}
		
		header('location:index.php?a=selfinfo');
	}else if(4==$m)
	{
		if($core->user['adminid'] == 1 || $core->user['adminid'] == 2)
		{
			$method = "reverify.htm";
			
			if(isset($_GET['ajax']) 
				&& isset($_GET['verifying']) 
				&& isset($_GET['num']) && isset($_GET['name']))
			{
				$mention = '';
				if(empty($_GET['num']))
					$mention = '请填写学号。';
				else if(empty($_GET['name']))
					$mention = '请输入姓名。';
				else
				{
					require_once "./libsso/libsso.class.php";
					$stu_num = $db->escape($_GET['num']);
					$name = $db->escape($_GET['name']);
					$stu_confirm =  false;
					// 判断是否为在校学生
					$check_stu_num = array();
					$check_stu_num = $db->select( 'fulldata', array( 'xh'=>$stu_num, 'xm'=>$name),array('xh') );
					
					$info = SSO::getUserByDed($stu_num);
					if ($name == $info['name']) {
						$stu_confirm = true;
					}
					if( count( $check_stu_num) > 0)
							$stu_confirm = true;
				
					if(!$stu_confirm)
						$mention = '对不起，该姓名学号未能通过实名认证。';
					else
					{
						// 判断是否有同样的用户
						$registed = $db->find( 'user',array( 'stu_num'=>$stu_num),array( 'uid'));
						if( !empty( $registed)){
							$mention = '该学号已经经过其他帐号进行过实名认证！';
						}
						else
						{
							if($db->update('user',
										array('stu_num'=>$stu_num,
												'name'=>$name,
												'adminid'=>3
											),
										array('uid'=>$core->user['uid'])
									))
								$mention = '1';
							else
								$mention = '对不起，数据库操作失败。';
						}
					}
				}
				echo $mention;
				exit();
			}
		}
		else
		{
			$U = $db->find('user',array('uid'=>$core->user['uid']),array('stu_num','name'));
			$smarty->assign('U',$U);
			$method = 'verifyinfo.htm';
		}
			
	}
	else{
		$method = "404.htm";
	}
	
	
	$smarty->assign('leftmenu', array( '1'=> '查看信息', '2' => '修改密码','4'=>'实名认证'));
	$smarty->assign('title','个人信息 - '.SYSTEM_NAME);
	$smarty->display($method);
?>