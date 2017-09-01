<?php

if (!defined('IN_DISCUZ')) die();

header('Content-type: application/json');

echo $_G['cache']['plugin']['video']['videos'];
