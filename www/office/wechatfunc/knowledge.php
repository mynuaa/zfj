<?php

require_once ROOT_PATH . 'hacking.php';

$seg = new SaeSegment();
$segments = $seg->segment($content, 1);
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
		$fulltext []= '+' . urlencode(base64_encode($value['word']));
$know_fulltext = implode(' ', $fulltext);

$sql = "SELECT `know_title`, `know_content` FROM `knowledge` WHERE MATCH(`know_fulltext`) AGAINST('{$know_fulltext}' IN BOOLEAN MODE)";
$result = DB::getOne($sql);
if ($result) {
	$result = html_entity_decode($result['know_title'] . "：\n" . $result['know_content'], ENT_QUOTES);
	$result = preg_replace('/<.+?>/', '', $result);
	sendText($result);
}
