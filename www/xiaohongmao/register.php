<?php
/*
注册
*/
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
// 加载公用函数库
include_once( './common/common.php');
require_once "./libsso/libsso.class.php";

	if( 0 >= $core->user['uid'])
	{
		mentionMsg('/', '请先到纸飞机进行注册。');
	}
	elseif( 0 != $core->user['adminid']) 
	{
		//转到error.htm
		errorOut( '您已经补充过信息！如需修改请到个人信息页');
	}else if ( 0 != count($_POST)){
		//批量处理数据内容。将所有值从$_POST变成 索引（字段名）为变量名的变量
		$table_user = array( 
				'stu_num' => 'stu_num',
				'name' => 'name',
				'sex' => 'sex',
				'birthday' => 'birthday',
				'phone_num' => 'phone_num',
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
				'address' => 'address'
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
		$required_val = array( 'stu_num', 'name', 'sex', 'birthday', 'phone_num', 'nation', 'in_Year', 'college', 'hobby');
		$required_error = array( 
			'stu_num' => '学号不能为空！',
			'name' => '姓名不能为空！',
			'sex'=> '请选择性别！',
			'birthday'=> '请选择出生日期！',
			'phone_num'=> '请填写电话号码！',
			'nation'=> '民族不能为空！',
			'in_Year'=> '请选择年级',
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
		
		// 判断学号是否合理 （长度、范围）
		if( !check_stu_num( $stu_num))
		{
			errorOut( '学号格式不正确！');
		}
		// 保存实名认证信息
		$stu_confirm =  false;
		// 判断是否为在校学生
		$check_stu_num = array();
		$check_stu_num = $db->select( 'fulldata', array( 'xh'=>$db->escape($stu_num), 'xm'=>$db->escape($name) ),array('xh') );

		$info = SSO::getUserByDed($stu_num);
		if ($name == $info['name']) {
			$stu_confirm = true;
		}
		if( count( $check_stu_num) > 0)
				$stu_confirm = true;
		// 判断是否有同样的用户
		$registed = $db->find( 'user',array( 'stu_num'=>$stu_num),array( 'uid'));
		if( !empty( $registed)){
			errorOut( '该学号已经注册过！<br/>如果您觉得信息有误请到艺术中心校青工办公室<br/>清除个人实名认证信息。');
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
		// 学院值检测
		$college = intval( $college);
		if( $college<1 || $college>16)
		{
			errorOut( '所选学院不正确！');
		}
		// 初始化两个必选框的数据
		$intention = 0;
		$intention_more = '';
		$flag = array(1=>'true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true');
		foreach( $_POST['intention'] as $temp)
		{
			$t = 1;
			$temp = intval( $temp);
			if ($temp == 17){
				//$intention_more = htmlentities(	getPostVar( 'intention_more'),ENT_QUOTES);
				$intention_more = getPostVar( 'intention_more');
			}
			if ($temp<=17 && $temp>=1 && $flag[$temp]){
				$flag[$temp] = false;
				$intention += $t<<($temp-1);
			}
		}
		$free_time_more = '';
		$free_time = 0;
		$flag = array(1=>'true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true','true');
		foreach( $_POST['free_time'] as $temp)
		{
			$t = 1;
			$temp = intval( $temp);
			if ($temp == 22){
				//$free_time_more = htmlentities( getPostVar( 'free_time_more'),ENT_QUOTES);
				$free_time_more = getPostVar( 'free_time_more');
			}
			if ($temp<=22 && $temp>=1 && $flag[$temp]){
				$flag[$temp] = false;
				$free_time += $t<<($temp-1);
			}
		}
		//-------------必选字段判断结束------------
		// 身高数值
		if($height && !is_numeric( $height))
		{
			errorOut( '身高应该为数字！');
		}
		
		// 不再表单中的数值的
			$act_time=0;
			$adminid=1;
			if( $stu_confirm)
				$adminid = 3;
			$update=time();
		// 声明 $field 作为所有要插入表的字段名
		// 声明 $field_data 作为所有要插入表的字段值字符串
		$field_data='';
		$field='';
		foreach( $table_user as $key => $val)
		{
			// 如果为空，则跳过
			if( empty( $$key))
				continue;
			// 字段部分
			$field.= " `$key`,";
			// $$key 等价于 $key 字串为变量名的变量，即 $key 字段对应的值
			$field_data.=check_input( $$key).',';
		}
		//添加保留字段部分
		$field = ' `uid`, '.$field." `act_time`, `adminid`, `update`";
		$field_data = " '{$core->user['uid']}', ".$field_data." '{$act_time}', '{$adminid}', '{$update}' ";

		$sql = "INSERT INTO `user` ( $field) VALUES ( $field_data);";
		if( !$db->query( $sql))
		{
			errorOut( '数据库操作失败！');
		}
		echo "<hr/>";
		//注册成功，完成登录跳转index
		if( $stu_confirm)
			mentionMsg('./index.php','操作成功。即将进入首页<p> 或<a href="./index.php?a=activities">点击进入 志愿活动 页面</a></p>');
		else
			mentionMsg('./index.php', '你的学号和姓名未能通过实名认证，请联系校青协进行手工认证。');
	}else{
		$method = 'register.htm';
	}
	
	$smarty->assign('title','注 册 - '.SYSTEM_NAME);
	$smarty->display($method);

?>