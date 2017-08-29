<?

if (!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

class plugin_emoji_support {
	public $selector = [
		'a',
		'.t_f',
		'#thread_subject',
	];
	function global_footer() {
		$directory = '/source/plugin/emoji_support';
		$selector_str = implode(',', $this->selector);
		$str = <<<EOF
<link rel="stylesheet" href="{$directory}/emoji.css">
<script src="{$directory}/emoji.js"></script>
<script>
	var prepareEmojiList = document.querySelectorAll("{$selector_str}");
	for (var i = 0; i < prepareEmojiList.length; i++) {
		var item = prepareEmojiList[i];
		item.innerHTML = jEmoji.unifiedToHTML(item.innerHTML);
	}
</script>
EOF;
		return $str;
	}
	function global_footer_mobile() {
		$directory = '/source/plugin/emoji_support';
		$selector_str = implode(',', $this->selector);
		$str = <<<EOF
<link rel="stylesheet" href="{$directory}/emoji.css">
<script src="{$directory}/emoji.js"></script>
<script>
	var prepareEmojiList = document.querySelectorAll("{$selector_str}");
	for (var i = 0; i < prepareEmojiList.length; i++) {
		var item = prepareEmojiList[i];
		item.innerHTML = jEmoji.unifiedToHTML(item.innerHTML);
	}
</script>
EOF;
		return $str;
	}
}
