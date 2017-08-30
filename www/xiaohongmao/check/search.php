<?php
header('Content-type: application/json;charset=utf-8');
(!isset($_POST['action']) || !isset($_POST['access_token']) || !isset($_POST['app_id'])) && die();
require_once '../config/config.inc.php';
require_once '../config/db.inc.php';
require_once '../class/Db.class.php';
$db = new db($dbset);
unset($dbset);
$access_token = $_POST['access_token'];
$action = $_POST['action'];
$app_id = $_POST['app_id'];
$filed = array('access_token','begin_time');
$condition = array('app_id'=>$app_id);
$result = $db->find('token',$condition,$filed);
/*$verify = md5($uid . $common_str . $action);
if($access_token != $verify) {
	die('认证失败');
}*/
$time = time();
if($result['access_token'] == $access_token && ($time - $result['begin_time']) < 7200 ) {
	$action = $_POST['action'];
	switch ($action) {
		case 'search_info':
			$uid = $_POST['xhmid'];
			$condition = array( 'uid'=>$uid);
			$filed = array( 'stu_num','name','sex','adminid','act_time');
			$info = $db->find( 'user', $condition, $filed);
			if(count( $info) > 0) {
				$return = json_encode($info);
				echo $return;
			}
			else {
				$return  = array( 'errcode'=>'9',
					'errmsg'=>'没有找到该用户');
				echo json_encode($return);
			}
			break;
		case 'search_sug':
				$exten = '';
				if($_POST['exten']) {
					$exten = $_POST['exten'];
					$exten = 'limit 0,' . $exten;
				}
				else {
					$exten = 'limit 0,25';
				}
				$condition = array();
				$filed = array( 'vid','uid','title','content','reply','time','rtime');
				$info = $db->select( 'advises',$condition, $filed,$exten);
				if(count( $info) > 0) {
					echo json_encode($info);
				}
				else {
					$return  = array( 'errcode'=>'2',
						'errmsg'=>'没有任何意见');
					echo json_encode($return);
				}
			break;
		case 'reply_sug':
			if(!isset($_POST['uid'])) {
				die();
			}
			$uid = $_POST['xhmid'];
	        $condition = array( 'uid'=>$uid);
	        $filed = array('adminid');
	        $time = time();
	        $info = $db->find( 'user', $condition, $filed);
	        if(count( $info) > 0) {
	            (!isset($_POST['reply']) || !isset($_POST['vid'])) && die('请求信息不完整');
	            $reply = $_POST['reply'];
	            $vid = $_POST['vid'];
	            if($info['adminid'] == 9){
	                $data = array('reply'=>$reply,'rtime'=>$time);
	                $condition = array('vid'=>$vid);
	                $info = $db->update('advises',$data,$condition);
	                if($info) {
	                    $return  = array( 'errcode'=>'0',
	                    'errmsg'=>'回复成功');
	                    echo json_encode($return);
	                }
	                else {
	                    $return  = array( 'errcode'=>'3',
	                    'errmsg'=>'回复失败');
	                    echo json_encode($return);
	                }
	            }
	            else {
	                $return  = array( 'errcode'=>'2',
	                'errmsg'=>'你没有进入回复意见的权限');
	                echo json_encode($return);
	            }
	        }
	        else {
	            $return  = array( 'errcode'=>$uid,
	                'errmsg'=>'你没有进入小红帽的权限');
	            echo json_encode($return);
	        }
        	break;
		case 'search_notice':
				$exten = '';
				if($_POST['exten']) {
					$exten = $_POST['exten'];
					$exten = 'limit 0,' . $exten;
				}
				else {
					$exten = 'limit 0,25';
				}
				$condition = array();
				$filed = array( 'nid','priority','title','content','status','type');
				$info = $db->select( 'notice',$condition, $filed,$exten);
				if(count( $info) > 0) {
					echo json_encode($info);
				}
				else {
					$return  = array( 'errcode'=>'2',
						'errmsg'=>'没有任何意见');
					echo json_encode($return);
				}
			break;
		case 'add_notice':
			if(!isset($_POST['xhmid'])) {
				die();
			}
			$uid = $_POST['xhmid'];
			$condition = array( 'uid'=>$uid);
			$filed = array( 'stu_num','name','sex','adminid','act_time');
			$time = time();
			$info = $db->find( 'user', $condition, $filed);
			if(count( $info) > 0) {
				if($info['adminid'] > 5){
					if($info['adminid'] == 9) {
						$status = 1;
					}
					else {
						$status = 0;
					}
					$time = time();
					(!isset($_POST['title']) || !isset($_POST['content']) || !isset($_POST['type'])) && die('请求信息不完整');
					$title = $_POST['title'];
					$content = $_POST['content'];
					$type = $_POST['type'];
					$data = array('uid'=>$uid,'title'=>$title,'content'=>$content,'time'=>$time,'status'=>$status,'type'=>$type);
					$info = $db->insert('notice',$data);
					if($info) {
						$return  = array( 'errcode'=>'0',
						'errmsg'=>'发布成功');
						echo json_encode($return);
					}
					else {
						$return  = array( 'errcode'=>'3',
						'errmsg'=>'发布失败');
						echo json_encode($return);
					}
				}
				else {
					$return  = array( 'errcode'=>'5',
					'errmsg'=>'你没有发布动态的权限');
					echo json_encode($return);
				}
			}
			else {
				$return  = array( 'errcode'=>$uid,
					'errmsg'=>'你没有进入小红帽的权限');
				echo json_encode($return);
			}
			break;
		default:
			# code...
			break;
	}
}
else {
	$return['errcode'] = 404;
	$return['message'] = "认证错误";
	echo json_encode($return);
}