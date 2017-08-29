<?

if(!defined('IN_DISCUZ')) exit('Access Denied');

// 获取插件参数
$plugVars = $_G['cache']['plugin']['weather'];

$cache_time = $plugVars['cachetime'];
$cache_file = __DIR__ . '/cache.txt';
if (file_exists($cache_file)) {
	$weather_info = file_get_contents($cache_file);
	$weather_info = json_decode($weather_info, true);
}
$time = strtotime(date('Y-m-d H:i:s'));
// 缓存已过期
if ($time - $weather_info['cache_time'] > $plugVars['cachetime']) {
	$ctx = stream_context_create(['http' => ['timeout' => 3]]);
	$content = file_get_contents($plugVars['url'], false, $ctx);
	if ($content != '') {
		$content = json_decode($content, true);
		$weather_info = $content['results'][0];
		$weather_info['cache_time'] = $time;
		$cache = fopen($cache_file, 'w');
		fwrite($cache, json_encode($weather_info));
		fclose($cache);
	}
}
// 本学期的开学日期
$startDate = $plugVars['date'];
$startWeek = intval((strtotime(date('Y-m-d H:i:s')) - strtotime($startDate)) / (7 * 86400)) + 1;

$date = date('Y年m月d日');

$GLOBALS['pcstr'] = <<<EOF
<div class="z">
	<span>{$date}</span>
	<span>
		<a href="http://ded.nuaa.edu.cn/JwSys/Manager/Module/Calendar/Display/CalendarA.aspx" target="_blank">校历第{$startWeek}周</a>
	</span>
	<span>
		<span><b>【天气】</b></span>
		<span title="数据来源：百度">{$weather_info["currentCity"]}，{$weather_info["weather_data"][0]["weather"]}，温度：{$weather_info["weather_data"][0]["temperature"]}，PM2.5：{$weather_info["pm25"]}</span>
	</span>
</div>
EOF;
$GLOBALS['mobilestr'] = <<<EOF
<div>
	<span><a href="http://ded.nuaa.edu.cn/JwSys/Manager/Module/Calendar/Display/CalendarA.aspx" target="_blank">校历第{$startWeek}周</a></span>
	<span><b>【天气】</b>{$weather_info["currentCity"]}，{$weather_info["weather_data"][0]["weather"]}，温度：{$weather_info["weather_data"][0]["temperature"]}，PM2.5：{$weather_info["pm25"]}</span>
</div>
EOF;

class plugin_weather {
	function global_weather() {
		return $GLOBALS['pcstr'];
	}
}
class mobileplugin_weather {
	function global_weather_mobile() {
		return $GLOBAS['mobilestr'];
	}
}
