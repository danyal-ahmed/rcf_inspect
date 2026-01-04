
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
$objPHPExcel->getActiveSheet()->setTitle('Users');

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
$objPHPExcel->getActiveSheet()->getCell('B2')->setValue('USERS');
$objPHPExcel->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle('B2')->applyFromArray($heading);

$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
/*
$objPHPExcel->getActiveSheet()->SetCellValue('A6', 'A');
$objPHPExcel->getActiveSheet()->SetCellValue('B6', 'B'); 
$objPHPExcel->getActiveSheet()->SetCellValue('C6', 'C'); 
$objPHPExcel->getActiveSheet()->SetCellValue('D6', 'D');
$objPHPExcel->getActiveSheet()->SetCellValue('E6', 'E');*/

$objPHPExcel->getActiveSheet()->getStyle('A6:F6')->applyFromArray($styleArray);

$query = oci_parse($conn, "Select * from users where is_deleted=0 and deactivate_status=0 order by id desc");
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
	$a=$row[5];
	$b=$row[1];
	$c=$row[9];
	$d=$row[3];
	$e=$row[6];
	$f=$row[2];
	
	$query1 = oci_parse($conn, "Select role from roles where id=$e and is_deleted=0");
	$export1 = oci_execute($query1);
	$role = oci_fetch_row($query1);

	$query2 = oci_parse($conn, "Select address from userlocation where user_id=$row[0]");
	$export2 = oci_execute($query2);
	$row2 = oci_fetch_row($query2);
	$address = $row2[0];
	
	if($address==''){
		$address='';	
	}
	
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'Username');
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,'User ID');
	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowcount,'Last Login');
	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowcount,'Location');
	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowcount,'Contact');
	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$rowcount,'Role');
	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$rowcount,'User Mode');
	
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount1,$a);
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount1,$b);
	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowcount1,$c);
	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowcount1,$address);
	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowcount1,$d);
	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$rowcount1,$role[0]);
	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$rowcount1,$f);
	
	$rowcount1++;
}
$rowcount1 = $rowcount1-1;
$objPHPExcel->getActiveSheet()->getStyle('A6:G6')->applyFromArray($BStyle);
$objPHPExcel->getActiveSheet()->getStyle('A6:G'.$rowcount1)->applyFromArray($BStyle);	
$objPHPExcel->getActiveSheet()->getStyle('A6:G'.$rowcount1)->applyFromArray($BiStyle);	


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=users.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5'); 
$objWriter->save('php://output');
?>
