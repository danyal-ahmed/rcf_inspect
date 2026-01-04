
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
$objPHPExcel->getActiveSheet()->setTitle('Sales Areas');
/*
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
$objPHPExcel->getActiveSheet()->getCell('B2')->setValue('SALES AREAS');
$objPHPExcel->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle('B2')->applyFromArray($heading);

$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);

$objPHPExcel->getActiveSheet()->getStyle('A6:B6')->applyFromArray($styleArray);

$query = oci_parse($conn, "Select * from sales_areas where is_deleted=0 order by id asc";
$export = oci_execute($query);
*/
$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$rowcount = 1;
$rowcount1 = 2;
/*$new='';
$count=0;
$date='';
$temp='';
$j=0;
$k=1;
	
while($row=oci_fetch_row($query))
{
	$a=$row[1];
	$b=$row[2];
	
	$query1 = oci_parse($conn, "Select name from divisions where id=$b and is_deleted=0";
	$export1 = oci_execute($query1);
	$division = oci_fetch_row($query1);

	if($division[0]!=''){*/
		$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'Sales Area');
		$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,'Division ID');
		
		$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount1,'Sales Area 1');
		$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount1,'1');
	/*	
		$rowcount1++;
	}
}
$rowcount1 = $rowcount1-1;
$objPHPExcel->getActiveSheet()->getStyle('A6:B6')->applyFromArray($BStyle);
$objPHPExcel->getActiveSheet()->getStyle('A6:B'.$rowcount1)->applyFromArray($BStyle);	
$objPHPExcel->getActiveSheet()->getStyle('A6:B'.$rowcount1)->applyFromArray($BiStyle);	
*/

ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=sampleSalesAreaFile.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5'); 
$objWriter->save('php://output');
?>
