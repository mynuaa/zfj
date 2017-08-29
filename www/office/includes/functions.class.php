<?

/**
 * 常用函数
 * Author: Rex
 */

require_once ROOT_PATH . 'hacking.php';

// 注入页面刷新代码并结束程序
function reload_page() {
	exit('<script>location.reload()</script>');
}
// 创建UUID
function create_uuid($prefix = "") {
    $str = md5(uniqid(mt_rand(), true));
    $uuid  = substr($str,0,8) . '-';
    $uuid .= substr($str,8,4) . '-';
    $uuid .= substr($str,12,4) . '-';
    $uuid .= substr($str,16,4) . '-';
    $uuid .= substr($str,20,12);
    return $prefix . $uuid;
}
// 显示提示并终止程序
function alertAndDie($var) {
	die('<div id="content"><h2>' . $var . '</h2></div>');
}
// 弹框并跳转（默认为返回前一页面）
function alertAndJump($var = null, $url = null) {
	echo '<meta charset="utf-8"><script>';
	if ($var != null) echo 'alert("' . $var . '");';
	if ($url == null) echo 'window.history.go(-1);';
	else echo 'window.location.href="' . $url . '";';
	echo '</script>';
	die();
}
// 防止sql注入
function addslashes_deep($value) {
	if ($value === null || $value === false || $value === true) {
		return $value;
	}
	return is_array($value) ? array_map('addslashes_deep', $value) : addslashes($value);
}
// 防止xss注入
function safe_html($str) {
	return htmlentities($str, ENT_QUOTES, 'UTF-8');
}
function encode($value) {
	if (empty($value)) return $value;
	else return is_array($value) ? array_map('encode', $value) : safe_html($value);
}
// 获取数据库中的配置信息
function get_setting($name) {
	$t = DB::getOne("SELECT `value` FROM `config` WHERE `name` = '$name'");
	return $t['value'];
}
// 设置数据库中的配置信息
function set_setting($name, $value) {
	DB::query("UPDATE `config` SET `value` = '$value' WHERE `name` = '$name'");
}
// RSA加密解密
function my_encrypt($str, $appid = '') {
	if ($appid != '') $appid .= '_';
	$public_key = openssl_pkey_get_public(file_get_contents(MYAUTH_CERT_PATH . "/{$appid}public_key.pem"));
	if (!openssl_public_encrypt($str, $encrypted, $public_key)) return false;
	return base64_encode($encrypted);
}
function my_decrypt($str, $appid = '') {
	if ($appid != '') $appid .= '_';
	$encrypted = base64_decode($str);
	$private_key = openssl_pkey_get_private(file_get_contents(MYAUTH_CERT_PATH . "/{$appid}private_key.pem"));
	if (!openssl_private_decrypt($encrypted, $str, $private_key)) return false;
	return $str;
}
// 生成短网址
function get_shortlink($origin_link, $insert_if_non_exist = false) {
	if ($result = DB::getOne("SELECT `short_link` FROM `short_link` WHERE `origin_link` = '{$origin_link}'", 'short_link')) return $result;
	do {
		$short_link = substr(sha1(time() . rand()), 0, 10);
	} while (DB::getOne("SELECT `short_link` FROM `short_link` WHERE `origin_link` = '{$short_link}'", 'short_link'));
	if ($insert_if_non_exist) DB::query("INSERT INTO `short_link` (`origin_link`, `short_link`) VALUES ('{$origin_link}', '{$short_link}')");
	return $short_link;
}
// 返回原始网址
function get_originlink($short_link) {
	return DB::getOne("SELECT `short_link` FROM `short_link` WHERE `short_link` = '{$short_link}'", 'short_link');
}
// 与腾讯服务器通讯部分：获取access_token
function _access_token() {
	$token = get_setting('access_token');
	$expire = get_setting('access_token_expire');
	$now = strtotime(date('Y-m-d H:i:s'));
	if ($expire == '' || $now > $expire) {
		$result = file_get_contents('https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=' . WECHAT_APPID  . '&secret=' . WECHAT_APPSECRET);
		$result = json_decode($result, true);
		$token = $result['access_token'];
		$expire = $now + $result['expires_in'];
		set_setting('access_token', $token);
		set_setting('access_token_expire', $expire);
	}
	return $token;
}
// 与腾讯服务器通讯部分：获取微信 jsapi ticket
function _jsapi_ticket() {
	$token = get_setting('ticket');
	$expire = get_setting('ticket_expire');
	$now = strtotime(date('Y-m-d H:i:s'));
	if ($expire == '' || $now > $expire) {
		$result = file_get_contents('https://api.weixin.qq.com/cgi-bin/ticket/getticket?access_token=' . _access_token() . '&type=jsapi');
		$result = json_decode($result, true);
		$token = $result['ticket'];
		$expire = $now + $result['expires_in'];
		set_setting('ticket', $token);
		set_setting('ticket_expire', $expire);
	}
	return $token;
}
// 与腾讯服务器通讯部分：获取当前用户的 openid
function _openid() {
	// 找一下之前的缓存
	$openid = DB::getOne("SELECT `openid` FROM `wechat_code_cache` WHERE `code` = '{$_GET['code']}'", 'openid');
	if ($openid != false && $openid != '') {
		return $openid;
	}
	// 获取 openid
	$result = file_get_contents("https://api.weixin.qq.com/sns/oauth2/access_token?appid=" . WECHAT_APPID . "&secret=" . WECHAT_APPSECRET . "&code={$_GET['code']}&grant_type=authorization_code");
	$result = json_decode($result, true);
	// 获取失败
	if ($result['errcode'] == 40029) return '';
	// 因为微信这傻逼在这个接口中强行刷新了 access_token，因此需要在数据库中更新
	$now = strtotime(date('Y-m-d H:i:s'));
	$expire = $now + $result['expires_in'];
	set_setting('access_token', $result['access_token']);
	set_setting('access_token_expire', $expire);
	// 微信这傻逼每次生成同一个 code，但每个 code 只能用一次，因此需要存一下 code 与 openid 的对应关系
	DB::query("DELETE FROM `wechat_code_cache` WHERE `openid` = '{$result['openid']}'");
	DB::query("INSERT INTO `wechat_code_cache` (`code`, `openid`) VALUES ('{$_GET['code']}', '{$result['openid']}')");
	// 返回数据
	return $result['openid'];
}
// 获取access_token
function access_token() {
	$data = file_get_contents('http://my.nuaa.edu.cn/office/?action=proxy_get_data&type=access_token&action_token=iwanttofly');
	return $data;
}
// 获取微信 jsapi ticket
function jsapi_ticket() {
	$data = file_get_contents('http://my.nuaa.edu.cn/office/?action=proxy_get_data&type=ticket&action_token=iwanttofly');
	return $data;
}
// 获取当前用户的 openid
function openid() {
	if (!isset($_GET['code'])) {
		$redirect_uri = rawurlencode("http://my.nuaa.edu.cn{$_SERVER['REQUEST_URI']}");
    	// 跳到授权页面
		header("Location: https://open.weixin.qq.com/connect/oauth2/authorize?appid=" . WECHAT_APPID . "&redirect_uri={$redirect_uri}&response_type=code&scope=snsapi_base&state=mynuaa#wechat_redirect");
		die();
	} else {
		$data = file_get_contents("http://my.nuaa.edu.cn/office/?action=proxy_get_data&type=openid&code={$_GET['code']}&action_token=iwanttofly");
		return $data == '' ? false : $data;
	}
}
// 设置分页器
function pager($table, $condition = '', $hash = '', $pagemax = 20, $distinct = null) {
	if ($distinct) $sql = "SELECT COUNT(DISTINCT `{$distinct}`) AS `cnt` FROM `{$table}`";
	else $sql = "SELECT COUNT(*) AS `cnt` FROM `{$table}`";
	if ($condition) $sql .= " WHERE $condition";
	$cnt = DB::getOne($sql, 'cnt');
	// 计算总页数
	$endpage = ceil(floatval($cnt) / floatval($pagemax));
	if ($endpage == 0) return ['', 1, 0];
	// 计算sql查询的起始点
	$pn = (isset($_GET['pn']) ? $_GET['pn'] : 1);
	$pn = intval($pn);
	$err = '';
	if ($pn < 1) {
		$pn = 1;
		$err = '<div class="warning">页码过小，已自动修正。</div>';
	}
	else if ($pn > $endpage) {
		$pn = $endpage;
		$err = '<div class="warning">页码过大，已自动修正。</div>';
	}
	$start = $pagemax * ($pn - 1);
	// 生成不带页码的url
	unset($_GET['pn']);
	$url = preg_replace('/\?.*/', '', $_SERVER['REQUEST_URI']) . '?';
	$arr = [];
	foreach ($_GET as $key => $value) {
		$arr []= "{$key}={$value}";
	}
	$url .= implode('&', $arr);
// 生成分页器HTML代码
	$first = ($pn == 1) ? '' : (' href="' . $url . "&pn=1" . '"');
	$prev = ($pn == 1) ? '' : (' href="' . $url . "&pn=" . ($pn - 1) . '"');
	$next = ($pn == $endpage) ? '' : (' href="' . $url . "&pn=" . ($pn + 1) . '"');
	$last = ($pn == $endpage) ? '' : (' href="' . $url . "&pn=" . $endpage . '"');
	$first .= ($hash == '') ? '' : "#{$hash}";
	$prev .= ($hash == '') ? '' : "#{$hash}";
	$next .= ($hash == '') ? '' : "#{$hash}";
	$last .= ($hash == '') ? '' : "#{$hash}";
	$pager = <<<EOF
{$err}
<a title="首页"{$first}><i class="fa fa-angle-double-left"></i></a>
<span style="padding:0 5px"></span>
<a title="上一页"{$prev}><i class="fa fa-angle-left"></i></a>
<span style="padding:0 5px"></span>
<span>第 <input type="tel" name="pn" value="{$pn}" class="pager-number"> 页，共 {$endpage} 页</span>
<span style="padding:0 5px"></span>
<a title="下一页"{$next}><i class="fa fa-angle-right"></i></a>
<span style="padding:0 5px"></span>
<a title="尾页"{$last}><i class="fa fa-angle-double-right"></i></a>
EOF;
	return [$pager, $start, $pagemax];
}
function generateNavbar() {
	foreach ($GLOBALS['pagecfg']['name'] as $key => $value) {
		if (!Group::is($GLOBALS['pagecfg']['permission'][$key])) continue;
		echo '<a href="?page=' . $key . '" ' . ($GLOBALS['page'] == $key ? 'class="cur"' : '') . '><li><i class="fa fa-' . $GLOBALS['pagecfg']['navicon'][$key] . '">&nbsp;</i>' . $value . '</li></a>';
	}
}
function updateMaterialOrderStatus() {
	// 更新过期数据、逾期数据、冲突数据
	// 起始时间之后两天若未批准则过期
	$sql = "UPDATE `material_orders` SET `status` = -2 WHERE (`status` = 0 OR `status` = 1) AND DATEDIFF(NOW(), `time_start`) > 2 AND `deleteornot` = 0";
	DB::query($sql);
	// 已批准的请求两天后变为逾期未还
	$sql = "UPDATE `material_orders` SET `status` = -3 WHERE `status` = 2 AND DATEDIFF(NOW(), `time_end`) > 2 AND `deleteornot` = 0";
	DB::query($sql);
	// 为未处理和有冲突的请求重新计算冲突
	$materiallist = DB::getAll("SELECT `id`, `count` FROM `material_allmaterial` WHERE `deleteornot` = 0");
	$materials = [];
	foreach ($materiallist as $row) {
		$materials[$row['id']] = $row;
	}
	$judges = DB::getAll("SELECT `mid`, `count`, `time_start`, `time_end`, `id` FROM `material_orders` WHERE (`status` = 0 OR `status` = -4) AND `deleteornot` = 0");
	$orders = DB::getAll("SELECT `mid`, `count`, `time_start`, `time_end` FROM `material_orders` WHERE (`status` = 1 OR `status` = 2) AND `deleteornot` = 0");
	foreach ($judges as $judge) {
		foreach ($orders as $order) {
			// 若某条 order 与 judge 时间有重叠
			if ($order['mid'] != $judge['mid']) continue;
			if ($order['time_start'] >= $judge['time_start'] && $order['time_start'] <= $judge['time_end'] ||
				$order['time_end'] >= $judge['time_start'] && $order['time_end'] <= $judge['time_end'] ||
				$order['time_start'] <= $judge['time_start'] && $order['time_end'] >= $judge['time_end']) {
				// 则不断为 judge 加上 order 的数量
				$judge['count'] += $order['count'];
			}
		}
		// 若 judge 的数量大于物品总数，则说明有冲突，否则无冲突
		if ($judge['count'] > $materials[$judge['mid']]['count']) {
			$sql = "UPDATE `material_orders` SET `status` = -4 WHERE `id` = {$judge['id']}";
		} else {
			$sql = "UPDATE `material_orders` SET `status` = 0 WHERE `id` = {$judge['id']}";
		}
		DB::query($sql);
	}
}
function make_condition($fields, $datasrc, $restrict = null) {
	// 获取数据
	$data = [];
	foreach ($fields as $field) {
		if (isset($datasrc[$field])) $data[$field] = $datasrc[$field];
		if (is_array($restrict)) {
			if (isset($restrict[$field])) {
				if (!isset($restrict[$field]['optional'])) {
					die('请填写完整。');
				}
				if (isset($restrict[$field]['type'])) {
					if ($restrict[$field]['type'] == 'int') {
						$data[$field] = intval($data[$field]);
					} else if ($restrict[$field]['type'] == 'float') {
						$data[$field] = floatval($data[$field]);
					}
				}
			}
		}
	}
	$condition = '';
	foreach ($data as $key => $value) if ($value != '') $condition .= " AND `$key` = '$value'";
	return $condition;
}
function userCanDebugImg($openid) {
	return in_array($openid, [
		'oW0MZt2D3uSdilpypCFaRgUiKl0g',
		'oW0MZt-tLpd-n296SbbnkQZBRmeI',
	]);
}
