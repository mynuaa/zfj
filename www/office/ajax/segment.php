<?

/**
 * 测试分词与全文索引用
 * Author: Rex
 */

if (!defined('ZFJ_AJAX')) die();

switch ($content['m']) {
case 'segment':
	if (isset($content['context'])) $str = $content['context'];
	else die('No context.');
	$seg = new SaeSegment();
	$return['all'] = $seg->segment($str, 1);
	$shown_word = [
		SaeSegment::POSTAG_ID_V,
		SaeSegment::POSTAG_ID_Z,
		SaeSegment::POSTAG_ID_VD,
		SaeSegment::POSTAG_ID_VN,
		SaeSegment::POSTAG_ID_N,
		SaeSegment::POSTAG_ID_N_Z,
		SaeSegment::POSTAG_ID_N_M,
		SaeSegment::POSTAG_ID_AN,
		SaeSegment::POSTAG_ID_VN,
		SaeSegment::POSTAG_ID_A,
		SaeSegment::POSTAG_ID_V_O,
		SaeSegment::POSTAG_ID_V_E,
		SaeSegment::POSTAG_ID_D_B,
		SaeSegment::POSTAG_ID_D_M,
	];
	$return['result'] = [];
	foreach ($return['all'] as $key => $value)
		if (in_array($value['word_tag'], $shown_word))
			$return['result'] []= $value['word'];
	if (!isset($content['return_all']))
		unset($return['all']);
	$return['result'] = implode(' ', $return['result']);
	break;
case 'updateFulltext':
	$res = DB::getAll("SELECT `know_id`, `know_title`, `know_content` FROM `knowledge`");
	foreach ($res as $e) {
		$str = $e['know_title'] . '：' . strip_tags(html_entity_decode($e['know_content'], ENT_QUOTES));
		$seg = new SaeSegment();
		$segments = $seg->segment($str, 1);
		$shown_word = [
			SaeSegment::POSTAG_ID_V,
			SaeSegment::POSTAG_ID_Z,
			SaeSegment::POSTAG_ID_VD,
			SaeSegment::POSTAG_ID_VN,
			SaeSegment::POSTAG_ID_N,
			SaeSegment::POSTAG_ID_N_Z,
			SaeSegment::POSTAG_ID_N_M,
			SaeSegment::POSTAG_ID_AN,
			SaeSegment::POSTAG_ID_VN,
			SaeSegment::POSTAG_ID_A,
			SaeSegment::POSTAG_ID_V_O,
			SaeSegment::POSTAG_ID_V_E,
			SaeSegment::POSTAG_ID_D_B,
			SaeSegment::POSTAG_ID_D_M,
		];
		$fulltext = [];
		foreach ($segments as $key => $value)
			if (in_array($value['word_tag'], $shown_word))
				$fulltext []= urlencode(base64_encode($value['word']));
		$know_fulltext = implode(' ', $fulltext);
		DB::query("UPDATE `knowledge` SET `know_fulltext` = '{$know_fulltext}' WHERE `know_id` = {$e['know_id']}");
	}
	$return['status'] = 0;
	break;
}