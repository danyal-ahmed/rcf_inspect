
<?php
require_once(dirname(__FILE__).'/header/header_session.php');

require_once 'PHPExcel.php';
require_once 'PHPExcel/IOFactory.php';
$objPHPExcel = new PHPExcel();

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}


///////////////////// Styling ///////////////////////

$heading = array(
	'font'  => array(
		'bold'  => true,
		//'color' => array('rgb' => 'FF0000'),
		'size'  => 10,
		'name'  => 'Arial'
	),
  );

$styleArray = array(
	'font'  => array(
		'bold'  => true
	)
  );
   
$bgColor = array(
	'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'E94848')
	)
  ); 

$bgColor1 = array(
	'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => '4AD100')
	)
  );   

$BtStyle = array(
  'borders' => array(
	'top' => array(
	  'style' => PHPExcel_Style_Border::BORDER_THIN
	)
  )
);

$BiStyle = array(
  'borders' => array(
	'inside' => array(
	  'style' => PHPExcel_Style_Border::BORDER_THIN
	)
  )
);

$BStyle = array(
  'borders' => array(
	'outline' => array(
	  'style' => PHPExcel_Style_Border::BORDER_THIN
	)
  )
);



///////////////////////// Main Sheet ////////////////////////
$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->setTitle('Inspections');

$objDrawing = new PHPExcel_Worksheet_Drawing();
$objDrawing->setName('pso');
$objDrawing->setDescription('pso_logo');
$objDrawing->setPath('logo.png');
$objDrawing->setCoordinates('A1');                      
//setOffsetX works properly
$objDrawing->setOffsetX(5); 
$objDrawing->setOffsetY(5);                
//set width, height
$objDrawing->setWidth(150); 
$objDrawing->setHeight(70); 
$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


$objPHPExcel->getActiveSheet()->mergeCells('B2:E2');
$objPHPExcel->getActiveSheet()->getCell('B2')->setValue('INSPECTIONS');
$objPHPExcel->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle('B2')->applyFromArray($heading);

$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);

$objPHPExcel->getActiveSheet()->getStyle('A6:G6')->applyFromArray($styleArray);

$query = oci_parse($conn, "select * from (select * from inspections where deactivate_status=0 and is_deleted=0 order by inspection_id desc)");
$export = oci_execute($query);

$rowcount = 6;
$rowcount1 = 7;
$new='';
$count=0;
$date='';
$temp='';
$j=0;
$k=1;
	
while($row=oci_fetch_array($query))
{
	$sql1 = oci_parse($conn, "select name,outlet_code from stations where id=$row[STATIONID] and is_deleted=0");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	$station = $row1[0];
	$outlet_code = $row1[1];
	
	$sql2 = oci_parse($conn, "select ss.salesarea_id, s.name from salesarea_station ss, sales_areas s where ss.salesarea_id=s.id and ss.station_id=$row[STATIONID] and ss.is_deleted=0");
	$res2 = oci_execute($sql2);
	$row2 = oci_fetch_row($sql2);
	$salesarea_id = $row2[0]; 
	$salesarea = $row2[1]; 
	
	if($salesarea_id!=''){
		$sql3 = oci_parse($conn, "select d.name from divisions d, sales_areas s where s.division_id=d.id and s.id=$salesarea_id and s.is_deleted=0 and d.is_deleted=0");
		$res3 = oci_execute($sql3);
		$row3 = oci_fetch_row($sql3);						
		$division = $row3[0];
	}
	else{
		$division='';
	}
	
	$inspected_by="";

	if(is_numeric($row['INSPECTEDBY'])){
		$inspection_user = oci_parse($conn, "select user_name from users where id=$row[INSPECTEDBY]");
		$resuser = oci_execute($inspection_user);
		$rowuser = oci_fetch_row($inspection_user);
		$inspected_by = $rowuser[0];
	} else{
		$inspected_by = $row['INSPECTEDBY'];
	}

	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'Station Name');
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,'Retail Outlet Code');
	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowcount,'Division');
	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowcount,'Sales Area');
	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowcount,'User ID');
	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$rowcount,'Date');
	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$rowcount,'Time');
	
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount1,$station);
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount1,$outlet_code);
	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowcount1,$division);
	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowcount1,$salesarea);
	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowcount1,$inspected_by);
	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$rowcount1,$row['INSPECTIONDATE']);
	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$rowcount1,$row['INSPECTIONTIME']);
	
	$rowcount1++;
}
$rowcount1 = $rowcount1-1;
$objPHPExcel->getActiveSheet()->getStyle('A6')->applyFromArray($BStyle);
$objPHPExcel->getActiveSheet()->getStyle('A6:G'.$rowcount1)->applyFromArray($BStyle);	
$objPHPExcel->getActiveSheet()->getStyle('A6:G'.$rowcount1)->applyFromArray($BiStyle);	


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=inspections.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5'); 
$objWriter->save('php://output');
?>
