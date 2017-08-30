<?php

require_once './config/config.inc.php';
require_once './config/db.inc.php';
require_once './class/Db.class.php';
$db = new db($dbset);
unset($dbset);

require_once './config/config_ucenter.inc.php';
require_once './uc_client/client.php';
require_once './class/core.class.php';
$core = new core() ;

require './smarty/Smarty.class.php';
$smarty = new Smarty();
$smarty->setTemplateDir('./templates/');
$smarty->setCompileDir('./templates_c/');
$smarty->setConfigDir('./configs/');
$smarty->setCacheDir('./cache/');
$smarty->debugging = false;
$smarty->caching = false;

$action = 'homepage';
if (isset($_GET['a'])) {
	$action = $_GET['a'];
}
if (!isset($core->menu[$action]) && !in_array($action , array('login', 'logout','register', 'selfinfo' ,'check_user','pm2usermod','export2excel'))) {
	$action = 'homepage';
}
$m = 1;
if (isset($_GET['m']) && is_numeric($_GET['m'])) {
	$m = intval($_GET['m']);
}

// 如果是未通过用户，则跳至修改个人信息页修改个人信息
$UN_VERIFY = 0;
if ($core->user['adminid'] == 2 || $core->user['adminid'] == 1) $UN_VERIFY = 1;

$smarty->assign('user', $core->user);
$smarty->assign('menu', $core->menu);
$smarty->assign('files', $core->config['files']);
$smarty->assign('a', $action); // 供leftmenu模板 使用
$smarty->assign('m', $m); // 供leftmenu模板 使用
$smarty->assign('UN_VERIFY', $UN_VERIFY); // 在header中使用，添加认证指引提示

// 根据模式输出模板
if ($core->user['adminid'] >= 6)
	if (file_exists("./admin/$action.php"))
		$action = './admin/'.$action;
require "./$action.php";
