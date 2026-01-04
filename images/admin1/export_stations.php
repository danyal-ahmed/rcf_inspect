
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
$objPHPExcel->getActiveSheet()->setTitle('Stations');

$objDrawing = new PHPExcel_Worksheet_Drawing();
$objDrawing->setName('exd');
$objDrawing->setDescription('exd_logo');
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
$objPHPExcel->getActiveSheet()->getCell('B2')->setValue('STATIONS');
$objPHPExcel->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle('B2')->applyFromArray($heading);

$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);

$objPHPExcel->getActiveSheet()->getStyle('A6:I6')->applyFromArray($styleArray);

$query = oci_parse($conn, "select * from stations where is_deleted=0 order by id asc");
$export = oci_execute($query);

$rowcount = 6;
$rowcount1 = 7;
$new='';
$count=0;
$date='';
$temp='';
$j=0;
$k=1;
	
while($row=oci_fetch_row($query))
{
	$sql1 = oci_parse($conn, "select salesarea_id from salesarea_station where station_id=$row[0] and is_deleted=0");
	$res1 = oci_execute($sql1);
	$salesarea_id = oci_fetch_row($sql1);
	
	if($salesarea_id!=''){
		$sql2 = oci_parse($conn, "select name,division_id from sales_areas where id=$salesarea_id[0] and is_deleted=0");
		$res2 = oci_execute($sql2);
		$row2 = oci_fetch_row($sql2);
		$salesarea = $row2[0];
		$division_id = $row2[1];
		
		if($division_id!=''){
			$sql3 = oci_parse($conn, "select name from divisions where id=$division_id and is_deleted=0");
			$res3 = oci_execute($sql3);
			$row3 = oci_fetch_row($sql3);
			if($row3[0]!=''){
				$division = $row3[0];
			}
		}
	}
	else{
		$salesarea = '';
		$division = '';
	}
	$a=$row[1];
	$b=$row[2];
	
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'Station');
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,'Retail Outlet Code');
	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowcount,'Station Type');
	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowcount,'Division');
	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowcount,'Sales Area');
	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$rowcount,'Latitude');
	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$rowcount,'Longitude');
	$objPHPExcel->getActiveSheet()->SetCellValue('H'.$rowcount,'Location');
	$objPHPExcel->getActiveSheet()->SetCellValue('I'.$rowcount,'Outlet Category');
	
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount1,$row[1]);
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount1,$row[2]);
	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowcount1,$row[5]);
	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowcount1,$division);
	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowcount1,$salesarea);
	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$rowcount1,$row[3]);
	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$rowcount1,$row[4]);
	$objPHPExcel->getActiveSheet()->SetCellValue('H'.$rowcount1,$row[9]);
	$objPHPExcel->getActiveSheet()->SetCellValue('I'.$rowcount1,$row[10]);
	
	$rowcount1++;
	
}
$rowcount1 = $rowcount1-1;
$objPHPExcel->getActiveSheet()->getStyle('A6:I6')->applyFromArray($BStyle);
$objPHPExcel->getActiveSheet()->getStyle('A6:I'.$rowcount1)->applyFromArray($BStyle);	
$objPHPExcel->getActiveSheet()->getStyle('A6:I'.$rowcount1)->applyFromArray($BiStyle);	


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=stations.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5'); 
$objWriter->save('php://output');
?>
