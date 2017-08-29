<?

/**
 * 全部常量的定义
 * Author: Rex
 */

require_once ROOT_PATH . 'hacking.php';

// 用户权限说明
// 高十六位为部门，低十六位为职位
define('D_ALL', 0xff0000);
define('D_WL', 0x010000);
define('D_MG', 0x020000);
define('D_XX', 0x040000);
define('D_FW', 0x080000);
define('D_CP', 0x100000);
define('D_JS', 0x200000);
define('D_MS', 0x400000);
define('D_HD', 0x800000);
define('P_ALL', 0xff);
define('P_GS', 0x01);
define('P_FB', 0x02);
define('P_BZ', 0x04);
define('P_GW', 0x08);

$GLOBALS['role']['department'] = [
	D_WL => '对外联系部',
	D_MG => '美工设计部',
	D_XX => '新闻宣传部',
	D_FW => '电脑服务部',
	D_CP => '产品运营部',
	D_JS => '网络技术部',
	D_MS => '秘书工作部',
	D_HD => '活动企划部'
];
$GLOBALS['role']['position'] = [
	P_GS => '干事',
	P_FB => '副部长',
	P_BZ => '部长',
	P_GW => '管委'
];

// AJAX返回码
define('AJAX_SUCCESS', 0);
define('AJAX_ERROR', -1);
define('AJAX_JUMP', -2);
define('AJAX_LOST_METHOD', 1);
define('AJAX_LOST_KEY', 2);
define('AJAX_SYSTEM_ERROR', 3);

// 页面设置
$GLOBALS['pagecfg'] = [
	'name' => [
		'data' => '数据',
		// 'user' => '个人',
		'repair' => '维修',
		'knowledge' => '知识库',
		'member' => '成员',
		'material' => '物资',
		// 'sign' => '签到',
		// 'joinus' => '招新',
		// 'messageBoard' => '客服',
		// 'exam' => '答题',
		'settings' => '设置',
		'ktv' => '露天ktv'
	],
	'navicon' => [
		'data' => 'line-chart',
		// 'user' => 'user',
		'repair' => 'wrench',
		'knowledge' => 'database',
		'member' => 'users',
		'material' => 'tv',
		// 'sign' => 'pencil-square-o',
		// 'joinus' => 'user-plus',
		// 'messageBoard' => 'comments-o',
		// 'exam' => 'graduation-cap',
		'settings' => 'cog',
		'ktv' => 'microphone'
	],
	'permission' => [
		'data' => D_ALL,
		// 'user' => D_ALL,
		'repair' => D_FW | D_MS,
		'knowledge' => D_FW,
		'member' => D_MS | P_FB | P_BZ | P_GW,
		'material' => D_MS,
		// 'sign' => D_FW | D_MS,
		// 'joinus' => D_ALL,
		// 'messageBoard' => D_XX,
		// 'exam' => D_JS,
		'settings' => D_JS | D_XX,
		'ktv' => D_HD | P_GS | P_GW | P_BZ
	]
];
