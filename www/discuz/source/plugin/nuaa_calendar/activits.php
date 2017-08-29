<?php
	require_once "../../class/class_core.php" ;
	$discuz = & DISCUZ_CORE::instance();
	$discuz->init();
	//echo $_G['uid'];
	
	if( isset($_GET['day_beg']))
	{
		$day_beg = $_GET['day_beg'];
		if( isset($_GET['day_end']))
		{
			$day_end = $_GET['day_end'];
		}else{
			$day_end = $day_beg;
		}
		if( isset($_GET['fid']))
		$fid = $_GET['fid'];
		$sql = "SELECT * FROM `".DB::table('cdb_calendar_cont')."` WHERE `fid`=$fid AND `day_end`>=$day_beg AND `day_beg`<=$day_end ;";
		//$sql = "SELECT * FROM `cdb_calendar_cont` WHERE `day_end`>=$day_beg AND `day_beg`<=$day_end ;";
		$res = DB::query( $sql);
		// 取出结果
		$i=$j=$k=0;
		
		while( $temp = DB::fetch($res))
		{		
			//echo gettype($temp['group']);
			switch( $temp['group'])
			{
				case '1':
					$acts[0][$i]['title']=$temp['title'];
					$acts[0][$i]['day_beg']=$temp['day_beg'];
					$acts[0][$i]['day_end']=$temp['day_end'];
					$acts[0][$i++]['url']=$temp['url'];
					break;
				case '2':
					$acts[1][$j]['title']=$temp['title'];
					$acts[1][$j]['day_beg']=$temp['day_beg'];
					$acts[1][$j]['day_end']=$temp['day_end'];
					$acts[1][$j++]['url']=$temp['url'];
					break;
				case '3':
					$acts[2][$k]['title']=$temp['title'];
					$acts[2][$k]['day_beg']=$temp['day_beg'];
					$acts[2][$k]['day_end']=$temp['day_end'];
					$acts[2][$k++]['url']=$temp['url'];
					break;
				default:
					break;
			}
			//$acts[$j]['title']=$temp['title'];
			//$acts[$j++]['url']=$temp['url'];							
		}
		
		// 储存其长度
		$acts[0]['long']=count($acts[0]);
		$acts[1]['long']=count($acts[1]);
		$acts[2]['long']=count($acts[2]);
		// 当没有数据时
	
			if( 0)//empty($group[0]))
			{
				echo "emptyTRUE";
				$group[0]['title']= '暂  无';
				$group[0]['url']='javascript:;';
			}
			echo json_encode($acts);
	}else
	{
		echo "No Date;".time();
	}
?>
