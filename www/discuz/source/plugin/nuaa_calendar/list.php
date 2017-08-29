 <?php
	require_once "../../class/class_core.php" ;
	$discuz = & DISCUZ_CORE::instance();
	$discuz->init();
	//echo $_G['uid'];
	
	// 样式定义
	$pagesize = 5;
	//权限控制
	require_once "cal_admin_config.inc.php";
	if($_G['adminid'] || in_array($_G['uid'], $CAL_ADMIN_ARRAY))
	{
		if( isset($_GET['day']))
		{
			$day = $_GET['day'];
			//初始化 $ pageno 。
			if(isset($_GET['pageno']))
				$pageno=intval($_GET['pageno']);
			else
				$pageno=1;

			if($pageno<1){
				$pageno=1;
			}

			
			$start_rowno=($pageno-1)*$pagesize;
			
			if(!isset($totalpage)){
				$query="SELECT id FROM `".DB::table('cdb_calendar_cont')."` WHERE `day_end`>=$day";
				$result= DB::query($query) ;
				
				$num_row = DB::num_rows($result);
				if( $num_row==0)
				{
					$acts['totalpage'] = $totalpage = 0;
					$acts['pageno'] = 0;
					exit(json_encode($acts));
				}
				else
					$totalpage=(int)( ($num_row -1)/$pagesize+1);
			}

			$sql = "SELECT * 
				FROM `".DB::table('cdb_calendar_cont')."`
				WHERE `day_end`>=$day
				ORDER BY `day_beg` ASC
				LIMIT $start_rowno , $pagesize
				;";
			$res = DB::query( $sql);
			// 取出结果
			$i=0;
			
			while( $temp = DB::fetch($res))
			{			
				$acts[$i]['id'] = $temp['id'];
				$acts[$i]['group'] = $temp['group'];
				$acts[$i]['title'] = $temp['title'];
				$acts[$i]['day_beg'] = $temp['day_beg'];
				$acts[$i]['day_end'] = $temp['day_end'];
				$acts[$i++]['url'] = $temp['url'];
			}
			$acts['length']=count( $acts);
			$acts['totalpage'] = $totalpage;
			$acts['pageno'] = $pageno;
			
			// 将结果以 JSON 方式传出
			echo json_encode($acts);
		}else
		{
		
		}
	}else{
	
	}
?>
