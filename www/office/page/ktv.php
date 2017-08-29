<?php

$sql = "SELECT `musicname`, `singer`, `description`, `posttime` FROM `act_form_ktv` ORDER BY `posttime` DESC";
$result = DB::getAll($sql);
$length = sizeof($result);

for ($i=0; $i < $length; $i++) { 
	$result[$i]['time'] = date('M-d G:i:s',intval($result[$i]['posttime']));
}
// $result = json_encode($result, 1);

Template::assign([
	'result' => $result
]);

Template::render('ktv');
