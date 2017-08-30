<?php
/*
*	通用函数项目
*/
function check_stu_num($stu_num){
	if ( !preg_match('/[^A-Za-z0-9]/',strtolower($stu_num)))
		if (strlen($stu_num) > 4 && strlen($stu_num) < 16)
			return true;
	return false;
}
//跳转到异常页面
function errorOut( $e)
{
	global $smarty;
	$smarty->assign( 'error',$e);
	$smarty->display('error.htm');
	exit();
}
// 跳转到成功提示
function mentionMsg( $url, $msg = '操作成功！', $wtime = 3)
{
	global $smarty;
	$smarty->assign( 'URL', $url);
	$smarty->assign( 'MSG', $msg);
	$smarty->assign( 'WAIT_TIME', $wtime);
	$smarty->display( 'success.htm');
	exit();
}
//获取$_POST变量函数
function getPostVar( $a)
{
	if( isset( $_POST[$a]) && $_POST[$a]!='')
	{
		return $_POST[$a];
	}else{
		return null;
	}
}
// 检测数据库语句安全
function check_input($value){
	$value = "'" . addslashes($value) . "'";
	return $value;
}

function getFID( $oid , $className )
{
	$pre = '';
	if( empty($className)) return $oid;
	switch( $className){
		case 'uid':
			$pre = 'u';
			break;
		case 'aid':
			$pre = 'a';
			break;
		case 'aplly':
			$pre = 'ap';
			break;
		case 'join':
			$pre = 'j';
			break;
		case 'notice':
			$pre = 'nt';
			break;
		default: break;
	}
	return ($pre.$oid);
}
?>