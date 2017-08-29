<?php

require_once ROOT_PATH . 'hacking.php';

$s = get_setting('wechat_help_text');
sendText($s);
