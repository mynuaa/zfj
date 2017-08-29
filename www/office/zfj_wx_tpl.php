<?php
require_once ROOT_PATH . 'hacking.php';
$GLOBALS['textTpl'] = "<xml>
	<ToUserName><![CDATA[%s]]></ToUserName>
	<FromUserName><![CDATA[%s]]></FromUserName>
	<CreateTime>%s</CreateTime>
	<MsgType><![CDATA[text]]></MsgType>
	<Content><![CDATA[%s]]></Content>
	<FuncFlag>0</FuncFlag>
</xml>";
$GLOBALS['newsTpl'] = "<xml>
	<ToUserName><![CDATA[%s]]></ToUserName>
	<FromUserName><![CDATA[%s]]></FromUserName>
	<CreateTime>%s</CreateTime>
	<MsgType><![CDATA[news]]></MsgType>
	<ArticleCount>%s</ArticleCount>
	<Articles><item>
		<Title><![CDATA[%s]]></Title>
		<Description><![CDATA[%s]]></Description>
		<PicUrl><![CDATA[%s]]></PicUrl>
		<Url><![CDATA[%s]]></Url>
	</item></Articles>
	<FuncFlag>1</FuncFlag>
</xml>";
$GLOBALS['kfTpl'] = "<xml>
	<ToUserName><![CDATA[%s]]></ToUserName>
	<FromUserName><![CDATA[%s]]></FromUserName>
	<CreateTime>%s</CreateTime>
	<MsgType><![CDATA[transfer_customer_service]]></MsgType>
</xml>";
function sendText($content) {
	$result = sprintf($GLOBALS['textTpl'], $GLOBALS['fr'], $GLOBALS['to'], time(), $content);
	echo $result;
	exit();
}
function sendNews($title, $desc, $picUrl, $url) {
	$result = sprintf($GLOBALS['newsTpl'], $GLOBALS['fr'], $GLOBALS['to'], time(), 1, $title, $desc, $picUrl, $url);
	echo $result;
	exit();
}
function switchToKf() {
	$result  = sprintf($GLOBALS['kfTpl'], $GLOBALS['fr'], $GLOBALS['to'], time());
	echo $result;
	exit();
}
function sendMultipleNews($count, $content) {
	// under test
	$result = "<xml>
	<ToUserName><![CDATA[" . $GLOBALS['fr'] . "]]></ToUserName>
	<FromUserName><![CDATA[" . $GLOBALS['to'] . "]]></FromUserName>
	<CreateTime>" . time() . "</CreateTime>
	<MsgType><![CDATA[news]]></MsgType>
	<ArticleCount>" . $count . "</ArticleCount>\n";
	for ($i = 0; $i < $count; $i++) {
		$result .=
		"<Articles><item>
			<Title><![CDATA[" . $content[$i]['title'] . "]]></Title>
			<Description><![CDATA[" . $content[$i]['desc'] . "]]></Description>
			<PicUrl><![CDATA[" . $content[$i]['pic_url'] . "]]></PicUrl>
			<Url><![CDATA[" . $content[$i]['url'] . "]]></Url>
		</item></Articles>\n";
	}
	$result .= "<FuncFlag>1</FuncFlag></xml>";
	echo $result;
	exit();
}
?>
