<?php
/*
 * 	****管理界面****
	左侧导航栏			m
	活动列表			1
	用户申请审核		2
	发布新活动			3
	用户已参与活动认证	4
	活动审核（最高管理员有） 5
*/
if(!defined('VOLUNTEER')){
	exit('Access Denied');
}

	include_once( './common/common.php');
	$m = 1;
	if (isset($_GET['m']) && is_numeric($_GET['m'])){
		$m = intval($_GET['m']);
	}

	$aid = 0;
	if (isset($_GET['aid']) && is_numeric($_GET['aid'])){
		$aid = intval($_GET['aid']);
	}
	// 当前页码在数据库中的条数
	$pageno = 1;
	$pagesize = 10;
	if( isset($_GET['p']) && is_numeric($_GET['p'])){
		$pageno = intval( $_GET['p']);
	}
	// 获取当前页开始的行
	$pageBegin = $pagesize * ($pageno-1);

	// 初始化主办方列表 及 当前用户权限
	$hoster_info = NULL;
	$HOSTER = array();
	$hoster_list = $db->select( 'hoster');
	if($hoster_list){
		foreach($hoster_list as $v)
		{
			// 对应的 主办方ID 对应主办方名称
			$HOSTER[$v['hoster_id']] = $v['hoster_name'];

			if( $core->user['adminid'] < 9){ //权限为二级用户
				if( $v['uid'] == $core->user['uid'])
				{
					$hoster_info = $v;
				}
			}
		}// 遍历结束

		if( $core->user['adminid'] < 9){ //权限为二级用户
			if( !$hoster_info)
			{
				exit( 'Access LIMIT .');
			}
		}
	}else{
		// 没有数据
		$HOSTER = array();
	}
	// ---------------- 初始化内容结束

	if ($aid == 0)
	{			//列表
		// 声明$list[]存储读取到的数据
		$list = array();
		if ($m == 1){
			// 查看活动页面
			// 数据筛选条件， 通过审核的活动
			$condition = array( 'status'=>'1');
			$def = 'all';
			$url_part = '';
			$where = '';
			if( isset($_GET['h_id']) && isset( $HOSTER[$_GET['h_id']]))
			{
				$condition['hoster'] = intval( $_GET['h_id']);
				$def = $condition['hoster'];
				$where = " AND `hoster`='{$def}' ";
				$url_part = '&h_id='.$def;
			}
			// 活动状态 未审核 0 | 已审核 1

			// 指定主办方的活动
			// 获取总条数
			$res = $db->query( "SELECT COUNT(`aid`) AS t FROM `activities` WHERE `status`=1 {$where}");
			if($res)
			{
				$res_array = $res->fetch_assoc();
				$totalrows = $res_array['t'];
			}else{
				$totalrows = 0;
			}
			// 获取总页码
			$totalpage = ceil( $totalrows/$pagesize );


			$filed = array( 'aid','hoster','type','time_beg', 'time_end','time_last','title');
			$sql_extend = " ORDER BY `aid` DESC LIMIT {$pageBegin},{$pagesize};";
			if( $list = $db->select( 'activities', $condition, $filed, $sql_extend))
			{
				for($i=0;$i<count($list);$i++)
				{
					$list[$i]['time_beg'] = date( 'Y-m-d' ,$list[$i]['time_beg']);
					$list[$i]['time_end'] = date( 'Y-m-d' ,$list[$i]['time_end']);
				}
			}else{
				$list = array();
			}

			$smarty->assign( 'totalpage',$totalpage);
			$smarty->assign( 'pageno',$pageno);
			$smarty->assign('DEF' , $def);
			$smarty->assign('curr_url_base',"index.php?a=activities{$url_part}&p=");
			$method = 'alist.htm';
		}else if ($core->user['adminid'] < 6){
			// 权限验证
			exit( 'Access LIMIT !');
		}else if ($m == 2)
		{
			// 处理 ajax 相关操作
			if( isset( $_GET['ajax']))
			{
				if( 1==$_GET['ajax']){
					if(isset($_GET['ap_id']) && is_numeric( $_GET['ap_id'])){
						$apply_id = intval( $_GET['ap_id']);
						if($hoster_info){
							$sql = "UPDATE
								`apply` AS ap LEFT JOIN  `activities` AS ac USING ( aid )
								SET ap.status =1
								WHERE ap.apply_id ='{$apply_id}' AND ac.hoster = {$hoster_info['hoster_id']};";
						}else{ // 最高管理员
							$sql = "UPDATE `apply` SET `status` = 1 WHERE `apply_id`='{$apply_id}' ;";
						}
						if( $db->query( $sql )){
							exit( '1');
						}else{
							exit( '2');
						}
					}else{
						exit( '2');
					}
				}else if( 2 == $_GET['ajax']){ //拒绝申请
					if( isset($_POST['ap_id']) && is_numeric($_POST['ap_id']))
					{
						$apply_id = intval( $_POST['ap_id']);
						if($hoster_info){
							$sql = "UPDATE
								`apply` AS ap LEFT JOIN  `activities` AS ac USING ( aid )
								SET ap.status = 5
								WHERE ap.apply_id ='{$apply_id}' AND ac.hoster = {$hoster_info['hoster_id']};";
						}else{ // 最高管理员
							$sql = "UPDATE `apply` SET `status` = 5 WHERE `apply_id`='{$apply_id}' ;";
						}
						if( $db->query( $sql )){
							$data = array( 'record_id'=>'ap'.$apply_id ,
								'manage_uid'=>$core->user['uid'],
								'content' => $db->escape( $_POST['reason'])
							);
							if( $db->insert( 'message',$data)){
								echo '1';
							}else{
								echo '拒绝原因添加失败！';
							}
						}else{
							echo '数据库操作错误。';
						}
					}else{
						echo '不是有效的申请序列号。';
					}
				}else if( 3 == $_GET['ajax']){ //删除操作
					if( $hoster_info){
						echo '你没有权限。只有最高管理员才能执行删除操作。';
					}else{
						if(isset($_GET['ap_id']) && is_numeric( $_GET['ap_id'])){
							$apply_id = intval( $_GET['ap_id']);

							if( $db->delete( 'apply',array( 'apply_id'=>$apply_id))){
								echo '1';
							}else{
								echo '删除失败，数据库操作失败。';
							}
						}else{
							echo '不是有效的申请序列号。';
						}
					}

				}
				exit(0); // ajax 强制结束
			}

			// 计数 | 不完善
			$sql = "SELECT count(`apply_id`) FROM `apply` WHERE `status`='0' ";
			$ap_count = mysqli_fetch_row( $db->query($sql));
			$ap_count = $ap_count[0];
			// 查活动列表 100天
			$ACT_LIST = array('0'=>'全部');
			$sql =" SELECT `aid`,`title`
					FROM `activities`
					ORDER BY `aid` DESC
					LIMIT 60 ";
			$result = $db->query($sql);
			while($row = $result->fetch_assoc())
			{
				$ACT_LIST[$row['aid']]=$row['title'];
			}
			// 如果限定了某个活动
			$act_limit = "";
			$act_limit_c = '';
			$url_more = '';
			$DEF = 0;
			if( isset($_GET['ionlychk']) && is_numeric($_GET['ionlychk']))
			{
				$act_limit = " AND ap.aid='{$_GET['ionlychk']}' ";
				$act_limit_c = " AND aid='{$_GET['ionlychk']}' ";
				$url_more = "&ionlychk={$_GET['ionlychk']}";
				$DEF = $_GET['ionlychk']; //记录这个限制，传到显示页面
			}


			//用户申请查看
			$i = 0;
			$admin_limit = ''; //  ---------- 二级用户限制，只能查看相应的申请 -----------
			if( $hoster_info){
				$admin_limit = " AND ac.hoster='{$hoster_info['hoster_id']}' ";
			}



			//分页
			$result = $db->query( "SELECT COUNT(`apply_id`) AS t FROM `apply` WHERE `status`=0 {$act_limit_c}");
			if($result)
			{
				$res_array =$result->fetch_assoc();
				$totalrows = $res_array['t'];
			}else{
				$totalrows = 0;
			}

			// 获取总页码
			$totalpage = ceil( $totalrows/$pagesize );


			$sql = "SELECT ap.apply_id,u.uid,u.name,u.stu_num,u.act_time,u.sex,ac.aid,ac.title,ac.time_beg
						FROM `apply` ap
							LEFT JOIN `user` u USING (uid)
							LEFT JOIN `activities` ac USING (aid)
						WHERE ap.`status`='0'
							{$admin_limit}
							{$act_limit}
						LIMIT {$pageBegin},{$pagesize} ";
			$res = $db->query( $sql);
			if( $res)
			{
				while( $row = $res->fetch_assoc())
				{
					foreach($row as $k=>$v){
						$list[$i][$k] = $v;
					}
					// 时间特殊转换成 Y-m-d 形式
					$list[$i]['time_beg'] = date( 'Y-m-d', $list[$i]['time_beg']);
					$i++;
				}
			}
			$smarty->assign('BaseUrl',"./index.php?a=activities&m=2{$url_more}");
			$smarty->assign('pageno',$pageno);
			$smarty->assign('totalpage',$totalpage);
			$smarty->assign('ap_count',$ap_count);
			$smarty->assign('ACT_LIST',$ACT_LIST);
			$smarty->assign('DEF',$DEF);
			$method = 'applylist.htm';
		}else if ($m == 3){
			//活动发布操作
			// 声明 $info_msg 做提示信息
			$info_msg ='';

			// 初始用户权限列表
			$h_access = array();
			if( !$hoster_info)
			{// 最高管理权，取全列表
				$h_access = $HOSTER;
			}else{// 二级主办方，取自己的信息
				$h_access[$hoster_info['hoster_id']] = $hoster_info['hoster_name'];
			}
			// 初始化后， $HOSTER 为 以主办方ID为索引，名字为值的数组

			// 初始化活动分组表
			$activite_group = array('newgroup'=>'添加新的分组:');
			if( $r = $db->query('SELECT * FROM `activite_group` ORDER BY `act_group_id` DESC LIMIT 12'))
			{
				while( $row = $r->fetch_assoc())
				{
					$activite_group[$row['act_group_id']] =$row['group_name'];
				}
			}
			if( !empty($_POST)){
				$table_activities = array(
					'hoster'=>'hoster',
					'type'=>'type',
					'group'=>'act_group_id',
					'place'=>'place',
					'time_beg'=>'time_beg',
					'time_end'=>'time_end',
					'apply_end'=>'time_apply_end',
					'time_last'=>'time_last',
					'title'=>'title',
					'content'=>'content',
					'status'=>'status',
					'update'=>'update'
				);
				foreach( $table_activities as $key => $var)
				{
					$$var = getPostVar( $key);
				}
				// 获得 hoster
				if( !isset( $h_access[$hoster]))
				{//
					errorOut( '不规范的主办方选项！');
				}

				if( !isset( $INTENTION_NAMES[$type]))
				{
					errorOut( '不是有效的活动类型！');
				}

				// 时间
				$time_beg =strtotime( $time_beg);
				if( !$time_beg)
				{
					errorOut( '活动开始日期不是有效的日期数据格式！');
				}
				$time_end =strtotime( $time_end);
				if( !$time_end)
				{
					errorOut( '活动结束日期不是有效的日期数据格式！');
				}
				$time_apply_end = strtotime($time_apply_end);
				if( !$time_apply_end)
				{
					errorOut('请选择报名截止日期。');
				}
				if( !is_numeric( $time_last))
				{
					errorOut( '活动持续时间应该为数字格式！');
				}
				if( !is_numeric($act_group_id))
				{
					if($act_group_id == 'newgroup')
					{
						$_g_name = $db->escape($_POST['n_group_name']);
						if(empty($_g_name))
						{
							errorOut( '请填写新活动分组名称！');
						}
						$sql = "INSERT INTO `activite_group`
								(`group_name`)
								VALUES
								('{$_g_name}')";
						if(! $db->query($sql))
						{
							errorOut( '新活动分组添加失败！');
						}
						else
							$act_group_id = mysqli_insert_id();
					}
					else
						$act_group_id = 0;
				}
				// 插入数据库前处理
				$status = 0;
				// 管理员发布活动跳过审核步骤
				if( $core->user['adminid'] == 9)
					$status = 1;

				$update = time();
				$filed = '';
				$filed_date ='';
				foreach( $table_activities as $val)
				{
					// 如果为空，则跳过
					if( empty( $$val))
						continue;
					// 字段部分
					$filed.= " `{$val}` ,";
					// $$key 等价于 $key 字串为变量名的变量，即 $key 字段对应的值
					$filed_date.=check_input( $$val).' ,';
				}
				$filed = rtrim( $filed,',');
				$filed_date = rtrim( $filed_date,',');
				$sql = "INSERT INTO `activities` ( {$filed}) VALUES ( {$filed_date});";
				if( !$db->query( $sql))
				{
					errorOut( '数据添加失败！');
				}else{
					$aid = mysqli_insert_id();
					$info_msg = "活动 <a href=\"?a=activities&aid={$aid}\" target=\"_blank\" >{$title}</a> 添加成功！";
				}
			}

			$smarty->assign( 'HOSTER_LI' , $h_access);
			$smarty->assign( 'ACTIVITE_GROUP' , $activite_group);
			$smarty->assign('info_msg',$info_msg);
			$method = 'addAct.htm';
		}else if ($m == 4){ // 认证
			if( isset( $_GET['ajax'])){
				if( '1' == $_GET['ajax']){
					if( isset( $_GET['j_id']) ){
						$join_id = intval( $_GET['j_id']);
						$condition = array('join_id'=> $join_id);
						if( $hoster_info){ // 二级用户增加限制
							$condition['hoster'] = $hoster_info['hoster_id'];
						}
						// 该认证请求的相关信息
						$join_info = $db->find('join',$condition,array( 'uid','time_last'));

						if( $join_info){
							// 认证通过
							if( $db->update( 'join',array('status'=>1),$condition)){
								// 用户积分自动添加
								$sql = "update
									`user` set `act_time` = `act_time` + {$join_info['time_last']}
									where `uid`='{$join_info['uid']}' ;";
								if( $db->query( $sql)){
									echo '1';
								}else{
									echo "用户积分添加失败！用户UID={$join_info['uid']},时长 = {$join_info['time_last']} ";
								}
							}else{
								echo '申请修改失败！请确认是否存在此申请。';
							}
						}else{
							echo '没有相关申请信息！' ;
						}
					}else{
						echo '提供了错误的参数！' ;
					}
				}else if( 2 == $_GET['ajax']){ //拒绝申请
					if( isset($_POST['j_id']) && is_numeric($_POST['j_id']))
					{
						$join_id = intval( $_POST['j_id']);
						if($hoster_info){
							$sql = "UPDATE
								`join` AS j LEFT JOIN  `activities` AS ac USING ( aid )
								SET j.status = 5
								WHERE j.join_id ='{$join_id}' AND ac.hoster = '{$hoster_info['hoster_id']}';";
						}else{ // 最高管理员
							$sql = "UPDATE `join` SET `status` = 5 WHERE `join_id`='{$join_id}' ;";
						}
						if( $db->query( $sql )){
							$data = array( 'record_id'=>'j'.$join_id ,
								'manage_uid'=>$core->user['uid'],
								'content' => $db->escape( $_POST['reason'])
							);
							if( $db->insert( 'message',$data)){
								echo '1';
							}else{
								echo '拒绝原因添加失败！';
							}
						}else{
							echo '数据库操作错误。';
						}
					}else{
						echo '不是正确的ID序列号';
					}
				}else if(3==$_GET['ajax']){ // 删除记录
					if($hoster_info) exit( 'Access Denied !');
					if( isset($_GET['j_id']) && is_numeric($_GET['j_id'])){
						$j_id = intval( $_GET['j_id']);
						if($db->delete( 'join', array('join_id'=>$j_id)))
							echo '1';
						else
							echo '数据操作失败！';
					}else
						echo '不是规范的ID格式！';
				}else if(4==$_GET['ajax']){ // 修改申请的活动时间
					if(isset($_GET['mjid']) && is_numeric($_GET['mjid'])){
						if(isset($_GET['mto']) && is_numeric($_GET['mto'])){
							$sql = "UPDATE `join`
									SET `time_last`='{$_GET['mto']}'
									WHERE `join_id`='{$_GET['mjid']}' ";
							if($hoster_info != null )
								$sql .= " AND `hoster`='{$hoster_info['hoster_id']}' ";
							if($db->query($sql)){
								echo 1;
							}else{
								echo 'ERROR 100!数据库操作错误';
							}
						}
					}
				}
				if (5 == $_GET['ajax']) { // 按用户查看
					if(isset($_GET['suid'])){
						$condition = "u.`uid`='{$_GET['suid']}'";
					}else if(isset($_GET['snum'])){
						$condition = "u.`stu_num` like '%{$_GET['snum']}%'";
					}else if(isset($_GET['snam'])){
						$condition = "u.`name`='{$_GET['snam']}'";
					}
					$i = 0;
					$admin_limit = '';
					if ($hoster_info) $admin_limit = "AND j.hoster='{$hoster_info['hoster_id']}'";
					$sql = "SELECT j.join_id,j.aid,j.title,j.hoster_name,j.time_last,j.sub_time,u.uid,u.name,u.stu_num,u.sex
							FROM `join` j
							LEFT JOIN `user` u
							USING (uid)
							WHERE j.`status`='0'
							AND {$condition}
								{$admin_limit}";
					$res = $db->query($sql);
					$i = 0;
					while ($row = $res->fetch_array()) {
						foreach($row as $k=>$v) $list[$i][$k] = $v;
						$list[$i]['sub_time'] = date('Y-m-d', $list[$i]['sub_time']);
						$i++;
					}
					$str = <<<EOF
<li style="font-weight:bold;">
	<span class="id">序号</span>
	<span class="title">活动标题</span>
	<span class="time">活动时间</span>
	<span class="act-time">时长</span>
	<span class="name">姓名</span>
	<span class="stu-num">学号</span>
	<span class="sex">性别</span>
	<span class="operate">操作</span>
</li>
EOF;
					if (count($list) > 0) {
						foreach ($list as $k => $ap) {
							$ap['sex'] = ($ap['sex'] == 1 ? '男' : '女');
							$str .= '<li';
							if ($k % 2 == 1) $str .= ' class="unusual"';
							$str .= '>';
							$str .= <<<EOF
							<span class="id jid{$ap['join_id']}">{$ap['join_id']}</span>
							<span class="title" title="{$ap['title']}" ><a href="index.php?a=activities&aid={$ap['aid']}" title="{$ap['title']}" target="_blank">{$ap['title']}</a></span>
							<span class="time">{$ap['sub_time']}</span>
							<span class="act-time">
								<span class="tvalue">{$ap['time_last']}</span>
								<span class="modify-time">修改</span>
							</span>
							<span class="name"><a href="index.php?a=user&uid={$ap['uid']}" target="_blank" >{$ap['name']}</a></span>
							<span class="stu-num">{$ap['stu_num']}</span>
							<span class="sex">{$ap['sex']}</span>
							<span class="operate">
								<a href="javascript:;" class="goThrough method">通过</a>
								<a href="javascript:;" class="forbiden method">拒绝</a>
								<a href="javascript:;" class="delete method">删除</a>
							</span>
							</li>
EOF;
						}
					}
					else $str .= '<li>暂时没有申请信息！</li>';
					echo $str;
				}
				else if (6 == $_GET['ajax']) { // 按主办方查看
					$i = 0;
					$admin_limit = ''; //  ---------- 二级用户限制，只能查看相应的申请 -----------
					$admin_limit_c  = '';
					if( $hoster_info){
						$admin_limit = " AND j.hoster='{$hoster_info['hoster_id']}' ";
						$admin_limit_c = " AND hoster='{$hoster_info['hoster_id']}' ";
					}
					$i = 0;
					$hoster = isset($_GET['hoster']) ? intval($_GET['hoster']) : 0;
					$sql = "SELECT j.join_id,j.aid,j.title,j.hoster_name,j.time_last,j.sub_time,u.uid,u.name,u.stu_num,u.sex
							FROM `join` j
							LEFT JOIN `user` u USING (uid)
							WHERE j.`status`='0' AND `hoster` = {$hoster} {$act_limit} {$admin_limit}";
					$res = $db->query( $sql);
					while($row =$res->fetch_array())
					{
						foreach($row as $k=>$v){
							$list[$i][$k] = $v;
						}
						// 时间特殊转换成 Y-m-d 形式
						$list[$i]['sub_time'] = date( 'Y-m-d', $list[$i]['sub_time']);
						$i++;
					}
					$str = <<<EOF
<li style="font-weight:bold;">
	<span class="id">序号</span>
	<span class="title">活动标题</span>
	<span class="time">活动时间</span>
	<span class="act-time">时长</span>
	<span class="name">姓名</span>
	<span class="stu-num">学号</span>
	<span class="sex">性别</span>
	<span class="operate">操作</span>
</li>
EOF;
					if (count($list) > 0) {
						foreach ($list as $k => $ap) {
							$ap['sex'] = ($ap['sex'] == 1 ? '男' : '女');
							$str .= '<li';
							if ($k % 2 == 1) $str .= ' class="unusual"';
							$str .= '>';
							$str .= <<<EOF
							<span class="id jid{$ap['join_id']}">{$ap['join_id']}</span>
							<span class="title" title="{$ap['title']}" ><a href="index.php?a=activities&aid={$ap['aid']}" title="{$ap['title']}" target="_blank">{$ap['title']}</a></span>
							<span class="time">{$ap['sub_time']}</span>
							<span class="act-time">
								<span class="tvalue">{$ap['time_last']}</span>
								<span class="modify-time">修改</span>
							</span>
							<span class="name"><a href="index.php?a=user&uid={$ap['uid']}" target="_blank" >{$ap['name']}</a></span>
							<span class="stu-num">{$ap['stu_num']}</span>
							<span class="sex">{$ap['sex']}</span>
							<span class="operate">
								<a href="javascript:;" class="goThrough method">通过</a>
								<a href="javascript:;" class="forbiden method">拒绝</a>
								<a href="javascript:;" class="delete method">删除</a>
							</span>
							</li>
EOF;
						}
					}
					else $str .= '<li>暂时没有申请信息！</li>';
					echo $str;
				}
				exit();
			}
			// 查活动列表 100天
			$ACT_LIST = array('0'=>'全部');
			$sql =" SELECT `aid`,`title`
					FROM `activities`
					WHERE `status`='1'
					ORDER BY `aid` DESC
					LIMIT 60 ";
			$result = $db->query($sql);
			while($row = $result->fetch_assoc())
			{
				$ACT_LIST[$row['aid']]=$row['title'];
			}
			// 如果限定了某个活动
			$act_limit = "";
			$act_limit_c = '';
			$url_more = "";
			$DEF = 0;
			if( isset($_GET['ionlychk']) && is_numeric($_GET['ionlychk']))
			{
				$act_limit = " AND j.aid='{$_GET['ionlychk']}' ";
				$act_limit_c = " AND aid='{$_GET['ionlychk']}' ";
				$url_more = "&ionlychk={$_GET['ionlychk']}";
				$DEF = $_GET['ionlychk']; //记录这个限制，传到显示页面
			}


			//用户申请查看
			$i = 0;
			$admin_limit = ''; //  ---------- 二级用户限制，只能查看相应的申请 -----------
			$admin_limit_c  = '';
			if( $hoster_info){
				$admin_limit = " AND j.hoster='{$hoster_info['hoster_id']}' ";
				$admin_limit_c = " AND hoster='{$hoster_info['hoster_id']}' ";
			}



			//分页
			$result = $db->query( "SELECT COUNT(`join_id`) AS t
								FROM `join`
								WHERE `status`=0 {$act_limit_c} {$admin_limit_c}");
			if($result)
			{
				$res_array = $result->fetch_array();
				$totalrows = $res_array['t'];
			}else{
				$totalrows = 0;
			}

			// 获取总页码
			$totalpage = ceil( $totalrows/$pagesize );

			$i = 0;
			$sql = "SELECT j.join_id,j.aid,j.title,j.hoster_name,j.time_last,j.sub_time,u.uid,u.name,u.stu_num,u.sex
					FROM `join` j
					LEFT JOIN `user` u
					USING (uid)
					WHERE j.`status`='0'
						{$act_limit}
						{$admin_limit}
					LIMIT {$pageBegin},{$pagesize}";
			$res = $db->query( $sql);
			while( $row = $res->fetch_array())
			{
				foreach($row as $k=>$v){
					$list[$i][$k] = $v;
				}
				// 时间特殊转换成 Y-m-d 形式
				$list[$i]['sub_time'] = date( 'Y-m-d', $list[$i]['sub_time']);
				$i++;
			}

			$hosters = [];
			$sql = "SELECT `hoster_id`, `hoster_name` FROM `hoster` WHERE `status` = 1";
			$res = $db->query($sql);
			while ($row = $res->fetch_array()) {
				$hosters[$row['hoster_id']] = $row['hoster_name'];
			}

			$smarty->assign('BaseUrl',"./index.php?a=activities&m=4{$url_more}");
			$smarty->assign('pageno',$pageno);
			$smarty->assign('totalpage',$totalpage);
			$smarty->assign('join_count',$totalrows);
			$smarty->assign('ACT_LIST',$ACT_LIST);
			$smarty->assign('DEF',$DEF);
			$smarty->assign('hosters',$hosters);
			$method = 'applyjoin.htm'; //表单用ajax提交	另php处理
		}else if( $m == 5){
			// 权限控制
			if($core->user['adminid'] != 9)
				exit( 'LIMIT !');

			if( isset( $_GET['ajax']))
			{
				if( '1' == $_GET['ajax'])
				{
					if( isset( $_GET['ac_id']) && is_numeric( $_GET['ac_id']))
					{
						if($db->update( 'activities',array('status'=>1),array('aid'=>intval($_GET['ac_id']))))
							echo  '1';
						else
							echo  '0';
					}else{
						echo 0;
					}
				}else if( '2'==$_GET['ajax'])
				{
					if( isset($_POST['ac_id']) && is_numeric($_POST['ac_id']))
					{
						$a_id = intval( $_POST['ac_id']);
						$sql = "UPDATE
							`activities`
							SET status = 5
							WHERE `aid` ='{$a_id}';";
						if( $db->query( $sql )){
							$data = array( 'record_id'=>'ac'.$a_id ,
								'manage_uid'=>$core->user['uid'],
								'content' => $db->escape( $_POST['reason'])
							);
							if( $db->insert( 'message',$data)){
								echo '1';
							}else{
								echo '拒绝原因添加失败！';
							}
						}else{
							echo '数据库操作错误。';
						}
					}
				}else if( '3'==$_GET['ajax']){
					if( isset( $_GET['ac_id']) && is_numeric( $_GET['ac_id']))
					{
						$a_id = intval( $_GET['ac_id']);
						if( $db->delete( 'activities', array( 'aid'=>$a_id)))
						{
							echo 1;
						}else{
							echo '删除失败，数据库操作失败！';
						}
					}
				}
				exit( 0);
			}
			$filed = array( 'aid','hoster','type','time_beg','time_last','title');
			$sql_extent = " LIMIT {$pageBegin},{$pagesize};";
			$list = $db->select( 'activities',array('status'=>'0'), $filed, $sql_extent);
			for( $i=0; $i<count( $list);$i++)
			{
				$list[$i]['time_beg'] = date( 'Y-m-d' , $list[$i]['time_beg']);
			}
			$method = 'achecklist.htm';
		}else if( $m=='6'){ //按用户处理
			if(isset($_GET['ajax']) && 1==$_GET['ajax']){ //查询指定用户的记录
				if(isset($_GET['suid'])){
					$condition = " u.`uid`='{$_GET['suid']}' ";
				}else if(isset($_GET['snum'])){
					$condition = " u.`stu_num` like '%{$_GET['snum']}%' ";
				}else if(isset($_GET['snam'])){
					$condition = " u.`name`='{$_GET['snam']}' ";
				}

				$aList = array();
				$jList = array();

				$admin_limit = ''; //  ---------- 二级用户限制，只能查看相应的申请 -----------
				if( $hoster_info){
					$admin_limit = " AND j.hoster='{$hoster_info['hoster_id']}' ";
					$admin_limit2 = " AND ac.hoster='{$hoster_info['hoster_id']}' ";
				}

				$sql = "SELECT ap.apply_id,u.uid,u.name,u.stu_num,u.act_time,u.sex,ac.aid,ac.title,ac.time_beg
					FROM `apply` ap
						LEFT JOIN `user` u USING (uid)
						LEFT JOIN `activities` ac USING (aid)
					WHERE ap.`status`='0'
						AND {$condition}
						{$admin_limit2}
					LIMIT 20 ";
				$res = $db->query($sql);
				$i = 0;
				while( $row = $res->fetch_array())
				{
					foreach($row as $k=>$v){
						$aList[$i][$k] = $v;
					}
					// 时间特殊转换成 Y-m-d 形式
					$aList[$i]['time_beg'] = date( 'Y-m-d', $aList[$i]['time_beg']);
					$i++;
				}

				$sql = "SELECT j.join_id,j.aid,j.title,j.hoster_name,j.time_last,j.sub_time,u.uid,u.name,u.stu_num,u.sex
							FROM `join` j
							LEFT JOIN `user` u
							USING (uid)
							WHERE j.`status`='0'
							AND {$condition}
							{$admin_limit}
						LIMIT 20 ";
				$res = $db->query( $sql);
				$i = 0;
				while( $row = $res->fetch_array())
				{
					foreach($row as $k=>$v){
						$jList[$i][$k] = $v;
					}
					// 时间特殊转换成 Y-m-d 形式
					$jList[$i]['sub_time'] = date( 'Y-m-d', $jList[$i]['sub_time']);
					$i++;
				}

				$smarty->assign('apply_list',$aList);
				$smarty->assign('join_list',$jList);
				$smarty->display('admin/ajaxapplyjoin.htm');
				exit();
			}

			$method = 'actofuser.htm';
		}else{
			$method = '404.htm';
		}
		$smarty->assign('list',$list);
	}else{	//单个活动信息查看
		// 声明 $info_msg 做提示信息
		$info_msg ='';
		// 修改权限控制
		$modify = false;

		if( isset( $_GET['ajax']))
		{
			if( '1' == $_GET['ajax'])
			{
				if(isset($_GET['ap_id'])&&is_numeric($_GET['ap_id']))
				{
					$apply_id = intval($_GET['ap_id']);
					$available = FALSE;
					if($hoster_info)
					{
						$act_info = $db->find( 'activities',array( 'aid'=>$aid),array('hoster'));
						if(!$act_info)
						{
							echo '未找到活动信息。';
						}
						else if($act_info['hoster'] == $hoster_info['hoster_id'])
						{
							$available = TRUE;
						}
						else
						{
							echo '你没有权限';
						}
					}
					else
					{
						$available = TRUE;
					}

					if($available)
					{
						if($db->delete('apply',array('apply_id'=>$apply_id)))
							echo '1';
						else
							echo '操作失败：数据库操作失败。';
					}
				}
			}
			exit();
		}
		// 详细信息页更多信息展示
		if( isset($_GET['edit'])&&( $_GET['edit']==1))
		{
			// 初始化后， $HOSTER 为 以主办方ID为索引，名字为值的数组
			if( !empty($_POST)){
				$table_activities = array(
					'hoster'=>'hoster',
					'type'=>'type',
					'group'=>'act_group_id',
					'place'=>'place',
					'time_beg'=>'time_beg',
					'time_end'=>'time_end',
					'apply_end'=>'time_apply_end',
					'time_last'=>'time_last',
					'title'=>'title',
					'content'=>'content',
					'update'=>'update'
				);
				foreach( $table_activities as $key => $var)
				{
					$$var = getPostVar( $key);
				}
				// 获得 hoster
				if( !isset( $HOSTER[$hoster]))
				{//不存在对应的主办方
					errorOut( '不规范的主办方选项！');
				}

				// 调整活动类型数值
				if( !isset( $INTENTION_NAMES[$type]))
				{
					errorOut( '不是有效的活动类型！');
				}
				// 时间
				$time_beg =strtotime( $time_beg);
				if( !$time_beg)
				{
					errorOut( '活动开始日期不是有效的日期数据格式。');
				}
				$time_end =strtotime( $time_end);
				if( !$time_end)
				{
					errorOut( '活动结束日期不是有效的日期数据格式。');
				}
				$time_apply_end = strtotime($time_apply_end);
				if( !$time_apply_end)
				{
					errorOut('请选择报名截止日期。');
				}
				if( !is_numeric( $time_last))
				{
					errorOut( '活动持续时间应该为数字格式！');
				}
				if( !is_numeric($act_group_id))
				{
					if($act_group_id == 'newgroup')
					{
						$_g_name = $db->escape($_POST['n_group_name']);
						if(empty($_g_name))
						{
							errorOut( '请填写新活动分组名称！');
						}
						$sql = "INSERT INTO `activite_group`
								(`group_name`)
								VALUES
								('{$_g_name}')";
						if(! $db->query($sql))
						{
							errorOut( '新活动分组添加失败！');
						}
						else
							$act_group_id = mysqli_insert_id();
					}
					else
						$act_group_id = 0;
				}
				// 插入数据库前处理
				$update = time();
				$date = array();
				foreach( $table_activities as $val)
				{
					// 如果为空，则跳过
					if( empty( $$val))
						continue;
					// 字段部分
					$date[$val] = $db->escape( $$val);
				}
				$condition = array( 'aid'=>$aid );
				if( $hoster_info){ //二级用户增加限制
					$condition['hoster']=$hoster_info['hoster_id'];
				}

				if( !$db->update( 'activities',$date, $condition))
				{
					errorOut( '数据修改失败！');
				}else{
					$info_msg = "活动 <a href=\"./index.php?a=activities&aid={$aid}\" target=\"_blank\" >{$title}</a> 修改成功！";
				}
			}
			$method = 'actedit.htm';
		}
		else if( isset($_GET['delete'])&&( $_GET['delete']==1)){
			if(isset($_GET['confirm'])){
				$sql = " DELETE FROM `apply` WHERE `aid`='{$aid}' ";
				if(!$db->query($sql))
					errorOut('操作失败，原因：用户申请删除失败。');
				$sql = " DELETE FROM `join` WHERE `aid`='{$aid}' ";
				if(!$db->query($sql))
					errorOut('操作失败，原因：用户认证信息删除失败。');
				$sql = " DELETE FROM `activities` WHERE `aid`='{$aid}' ";
				if(!$db->query($sql))
					errorOut('操作失败，原因：活动信息删除失败。');
				$info_msg = '活动删除成功。';
			}else{
				$info_msg = "<p>确认要删除此活动？相关的一切用户申请和认证信息将会被一并删除。</p>
					<a href=\"./index.php?a=activities&aid={$aid}&delete=1&confirm=1\" >确认</a>&nbsp;&nbsp;&nbsp;
					<a href=\"./index.php?a=activities&aid={$aid}\" >取消</a>";
			}
			$method = 'adetail.htm';
		}
		else{
			$apply = array();
			$apply['pass'] = array();
			$apply['reject'] = array();
			$apply['none'] = array();
			// 显示申请列表
			$sql = "SELECT ap.apply_id,ap.status,u.uid,u.stu_num, u.name, u.sex
					FROM `apply` ap
					LEFT JOIN `user` u
					USING(uid)
					WHERE `aid`='{$aid}' ;";
			if( $res = $db->query($sql))
			{
				$i = 0;
				while( $row = $res->fetch_assoc())
				{
					switch($row['status'])
					{
						case 1:
							$apply['pass'][] = $row;
							break;
						case 5:
							$apply['reject'][] = $row;
							break;
						case 0:
							$apply['none'][] = $row;
					}
				}
			}
			$smarty->assign( 'apply',$apply);
			$smarty->assign( 'STATUS_DE', array(
						'0' => '未审核',
						'1' => '已通过',
						'5' => '已拒绝'
					));
			$smarty->assign( 'sex', array( 1=>'男','女'));
			$method = 'adetail.htm';
		}
		// ----------- 初始化显示内容 -----------
		$act = array();
		$temp = $db->find( 'activities', array('aid'=>$aid));
		if( $temp)
		{
			$act = $temp;
			$act['update'] = date( 'Y-m-d H:i:s',$act['update']);
			$act['time_beg'] = date( 'Y-m-d',$act['time_beg']);
			$act['time_end'] = date( 'Y-m-d',$act['time_end']);
			$act['time_apply_end_str'] = date( 'Y-m-d',$act['time_apply_end']);

		}else{
			$info_msg = '该活动不存在！';
		}
		// 初始化活动分组表
		$activite_group = array();
		if( $r = $db->query("SELECT * FROM `activite_group` WHERE `act_group_id`='{$act['act_group_id']}' "))
		{
			$row = $r->fetch_assoc();
			$activite_group[$row['act_group_id']] = $row['group_name'];
		}
		if( $r = $db->query('SELECT * FROM `activite_group`  ORDER BY `act_group_id` DESC LIMIT 12 '))
		{
			while( $row = $r->fetch_assoc())
			{
				$activite_group[$row['act_group_id']] = $row['group_name'] ;
			}
		}
		$activite_group['newgroup'] = '添加新的分组:';
		$smarty->assign( 'ACTIVITE_GROUP' , $activite_group);

		if( $hoster_info){ // 二级用户权限判断
			if($hoster_info['hoster_id'] == $act['hoster']){
				$modify = true;
			}
			$master = false;
		}else{
			$master = true;
			$modify = true;
		}

		$smarty->assign( 'modify', $modify);
		$smarty->assign( 'master', $master);
		$smarty->assign( 'act', $act);
		$smarty->assign( 'info_msg', $info_msg);
	}

	$smarty->assign( 'HOSTER' , $HOSTER);
	$smarty->assign( 'INTENTION_NAMES', $INTENTION_NAMES);
	// 处理模板
	if( $smarty->templateExists("admin/{$method}"))
		$method = "admin/{$method}";
	$smarty->assign('leftmenu',$core->leftmenu['activities']);
	$smarty->assign('title','活动管理 - '.SYSTEM_NAME);
	$smarty->display( $method);
?>
