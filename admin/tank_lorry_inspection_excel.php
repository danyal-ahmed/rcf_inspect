<?php
//require_once(dirname(__FILE__).'/admin/header/header_session.php');
session_start();
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet;
$spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$inspection_id=$_SESSION['tl_inspection_id'];
$station=$_SESSION['tl_station'];
$station_outlet_code=$_SESSION['tl_station_outlet_code'];
$loc=$_SESSION['tl_loc'];
$loc_code=$_SESSION['tl_loc_code'];
$van_reg_num=$_SESSION['tl_van_reg_num'];
$inspected_by=$_SESSION['tl_inspected_by'];
$date=$_SESSION['tl_date'];
$time=$_SESSION['tl_time'];

$main_date = date('d-m-Y', strtotime($date));

$sql1 = oci_parse($conn, "select * from tank_lorry_inspections where tank_lorry_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$sql_samples = oci_parse($conn, "select * from tank_lorry_samples where tank_lorry_inspection_id=$inspection_id");
$res_samples = oci_execute($sql_samples);


function getColumnLetter( $number ){
    $prefix = '';
    $suffix = '';
    $prefNum = intval( $number/26 );
    if( $number > 25 ){
        $prefix = getColumnLetter( $prefNum - 1 );
    }
    $suffix = chr( fmod( $number, 26 )+65 );
    return $prefix.$suffix;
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
  
$styleArray1 = array(
	'font'  => array(
		'bold'  => true,
		'color' => array('rgb' => 'FFFFFF')
	)
  );  
   
$bgColor = array(
	'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => '2296BF')
	)
  ); 

$bgColor1 = array(
	'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => '4AD100')
	)
  );   

$bgColorR = array(
	'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => 'E94848')
	)
  ); 

$bgColorG = array(
	'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => '4AD100')
	)
  ); 
  
$BtStyle = [
    'borders' => [
        'top' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];

$BiStyle = [
    'borders' => [
        'inside' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];

$BStyle = [
    'borders' => [
        'outline' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];



///////////////////////// Main Sheet ////////////////////////
$spreadsheet->setActiveSheetIndex(0);
$spreadsheet->getActiveSheet()->setTitle('Tank Lorry Inspections');

$objDrawing = new Drawing();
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
$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

$spreadsheet->getActiveSheet()->mergeCells('B1:E1');
$spreadsheet->getActiveSheet()->getCell('B1')->setValue('SAY NO TO CORRUPTION');
$spreadsheet->getActiveSheet()->getStyle('B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->mergeCells('B3:E3');
$spreadsheet->getActiveSheet()->getCell('B3')->setValue('Tank Lorry INSPECTION REPORT');
$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(25);

$rowcount = 6;
$rowcount0 = 6;
$new='';
$count=0;
$temp='';
$j=0;
$k=1;
$outlet_code = '';
$loc_name = '';

if($station_outlet_code==null || $station_outlet_code==0){ 
	$outlet_code = $loc_code;
	$loc_name = $loc;
}else{ 
	$outlet_code = $station_outlet_code;	
	$loc_name = $station;	
}

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Location Type: '.$row1['LOC_TYPE']);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Outlet Code: '.$outlet_code);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Outlet Name: '.$loc_name);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Van Reg Number: '.$van_reg_num);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date: '.$main_date);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Time: '.$time);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Tank Lorry Samples');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':F'.$rowcount1)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':F'.$rowcount1)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':F'.$rowcount)->applyFromArray($styleArray);

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Test Name');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Method');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Product');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Value');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Status');
$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Is Disabled');

//$rowcount++;

while($row_samples = oci_fetch_array($sql_samples))
{
	$sql_quality = oci_parse($conn, "select * from quality_test_values where tank_lorry_sample_id = $row_samples[TANK_LORRY_SAMPLE_ID] and is_disabled=0");
	$res_quality = oci_execute($sql_quality);
	$row_quality = oci_fetch_array($sql_quality);
	
	$sql3 = oci_parse($conn, "select * from van_tests where van_test_id = $row_quality[VAN_TEST_ID] and is_deleted=0");
	$res3 = oci_execute($sql3);
	$row3 = oci_fetch_row($sql3);
	
	$sql4 = oci_parse($conn, "select * from products where id = $row_quality[PRODUCT_ID] and is_deleted=0");
	$res4 = oci_execute($sql4);
	$row4 = oci_fetch_row($sql4);
	
	$date1 = date('d-m-Y', strtotime($date));
	
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$row3[1]);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row3[2]);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row4[1]);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row_quality['TEST_VALUE']);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row_quality['TEST_STATUS']);
	if($row_quality['IS_DISABLED']==1){
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Yes'); }else{
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'No'); }

}

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':F'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':F'.$rowcount)->applyFromArray($BiStyle);

$rowcount=$rowcount+2;
$rowcount11=$rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Remarks');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['REMARKS']);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BiStyle);

///////////////////////////////////////////////////////////////////////////

ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=tank_lorry_inspection_report.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
