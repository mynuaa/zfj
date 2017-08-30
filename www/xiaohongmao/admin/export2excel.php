<?php
if(!defined('VOLUNTEER')) exit('Access Denied');
if($core->user['adminid']<6) exit('LIMIT !');


if(isset($_GET['aid']) && is_numeric($_GET['aid']))
{
	$aid = intval($_GET['aid']);
	
	$act_info = $db->find('activities',array('aid'=>$aid),array('title','hoster'));
	
	if($core->user['adminid']<9)
	{
		$is_allow_uid = $db->find('hoster',array('hoster_id'=>$act_info['hoster']));
		if($is_allow_uid)
		{
			if($core->user['uid'] == $is_allow_uid['uid'])
				$is_allow = TRUE;
		}
		else
		{
			$is_allow = FALSE;
			exit('Denied !');
		}
	}

	$ap_status = array(
			'0' => '未审核',
			'1' => '已通过',
			'5' => '已拒绝'
		);
	$sql = "SELECT u.`stu_num`,u.`name`,u.`sex`,u.`college`,u.`phone_num`,ap.`status`
			FROM `apply` ap
			LEFT JOIN `user` u 
			USING(uid)
			WHERE `ap`.aid = '{$aid}'
			ORDER BY u.`stu_num` ;";
	$query_res = $db->query( $sql);
	
	/** 导入Excel处理类 */
	require_once './class/PHPExcel.php';
	$objPHPExcel = new PHPExcel();
	$objPHPExcel->getProperties()->setCreator("http://my.nuaa.edu.cn")
								 ->setLastModifiedBy("http://my.nuaa.edu.cn")
								 ->setTitle($act_info['title'])
								 ->setSubject("申请用户列表")
								 ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
								 ->setKeywords("office 2007 openxml php")
								 ->setCategory("Click_04");
	$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue('A1', '学号')
				->setCellValue('B1', '姓名')
				->setCellValue('C1', '性别')
				->setCellValue('D1', '学院')
				->setCellValue('E1', '联系方式')
				->setCellValue('F1', '审核状态');
				// Add some data

	$objActSheet = $objPHPExcel->getActiveSheet(0);
	
	$objActSheet->getColumnDimension('A')->setWidth(15);
	$objActSheet->getColumnDimension('B')->setWidth(20);
	$objActSheet->getColumnDimension('C')->setWidth(5);
	$objActSheet->getColumnDimension('D')->setWidth(20);
	$objActSheet->getColumnDimension('E')->setWidth(20);
	$objActSheet->getColumnDimension('F')->setWidth(10);
	
	for($i=2; $row = $query_res->fetch_assoc();$i++)
	{
		$objActSheet->setCellValueExplicit('A'.$i, $row['stu_num'],PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValue('B'.$i, $row['name'])
					->setCellValue('C'.$i, $row['sex']==1?'男':'女')
					->setCellValue('D'.$i, $COLLEGE_NAMES[$row['college']])
					->setCellValueExplicit('E'.$i, $row['phone_num'],PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValue('F'.$i, $ap_status[$row['status']]);
	}

	$objPHPExcel->getActiveSheet()->setTitle($act_info['title']);

	$objPHPExcel->setActiveSheetIndex(0);
	// Save Excel 2007 file
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="申请用户--['.$act_info['title'].'].xlsx"');
header("Content-Transfer-Encoding: binary");
header('Cache-Control: max-age=0');

ob_clean();
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');

//$objWriter->save(str_replace('.php', '.xlsx', __FILE__));
}
else
{

}
?>