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

$inspection_id=$_SESSION['mqtu_inspection_id'];
$station=$_SESSION['mqtu_station'];
$outlet_code=$_SESSION['mqtu_outlet_code'];
$van_reg_num=$_SESSION['mqtu_van_reg_num'];
$inspected_by=$_SESSION['mqtu_inspected_by'];
$date=$_SESSION['mqtu_date'];
$time=$_SESSION['mqtu_time'];

$main_date = date('d-m-Y', strtotime($date));

$sql1 = oci_parse($conn, "select * from mqtu_inspections where mqtu_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$final_decision = $row1['COMMENTS'];

$sql_quality = oci_parse($conn, "select * from quality_test_values where inspection_id=$inspection_id and inspection_type_id=2");
$res_quality = oci_execute($sql_quality);

$sql_quantity = oci_parse($conn, "select * from quantity_test_values where mqtu_inspection_id=$inspection_id");
$res_quantity = oci_execute($sql_quantity);

$sql_answer_pool = oci_parse($conn, "select * from answer_pool where inspection_id=$inspection_id and inspection_type_id=2");
$res_answer_pool = oci_execute($sql_answer_pool);

$sql_price_test = oci_parse($conn, "select * from price_test where inspection_id=$inspection_id and inspection_type_id=2");
$res_price_test = oci_execute($sql_price_test);

$sql_dispense_return = oci_parse($conn, "select * from dispense_return where mqtu_inspection_id=$inspection_id");
$res_dispense_return = oci_execute($sql_dispense_return);

$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=2");
$result = oci_execute($query);

/*
$query = oci_parse($conn, "select distinct image_name from images where inspection_id = '$inspection_id'");
$result = oci_execute($query);

$bot_training = oci_parse($conn, "select wow_training from inspections where inspection_id = '$inspection_id'");
$result_bot = oci_execute($bot_training);
$row_bot = oci_fetch_row($bot_training);

$trainingCheck = ""; 
if($row_bot[0]==1){ 
$trainingCheck = 'Yes'; } else{ 
$trainingCheck = 'No'; }
*/
$username = oci_parse($conn, "select user_id from mqtu_inspections where mqtu_inspection_id = $inspection_id");
$resusername = oci_execute($username);
$rowusername = oci_fetch_row($username);

$fullname = oci_parse($conn, "select full_name from users where id='$rowusername[0]' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);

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
$spreadsheet->getActiveSheet()->setTitle('MQTU Inspections');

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
$spreadsheet->getActiveSheet()->getCell('B3')->setValue('MQTU INSPECTION REPORT');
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

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Outlet Code: '.$outlet_code);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Station Name: '.$station);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Van Reg Number: '.$van_reg_num);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Sales Officer: '.$rowfullname[0]);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date: '.$main_date);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Time: '.$time);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Quality Test');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount1)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount1)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount)->applyFromArray($styleArray);

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Test Name');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Method');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Product');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Dispenser No.');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Value');
$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Status');
$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'Is Disabled');

//$rowcount++;

while($row_quality = oci_fetch_array($sql_quality))
{
	$sql3 = oci_parse($conn, "select * from van_tests where van_test_id = $row_quality[VAN_TEST_ID] and is_deleted=0");
	$res3 = oci_execute($sql3);
	$row3 = oci_fetch_row($sql3);
	
	$sql4 = oci_parse($conn, "select * from products where id = $row_quality[PRODUCT_ID] and is_deleted=0");
	$res4 = oci_execute($sql4);
	$row4 = oci_fetch_row($sql4);
	
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$row3[1]);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row3[2]);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row4[1]);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row_quality['DISPENSER_NUMBER']);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row_quality['TEST_VALUE']);
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,$row_quality['TEST_STATUS']);
	if($row_quality['IS_DISABLED']==1){
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'Yes'); }else{
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'No'); }

}

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount)->applyFromArray($BiStyle);

$rowcount=$rowcount+2;
$rowcount11=$rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Quality Final Decision');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['QUALITY_FINAL_STATUS']);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Remarks');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['QUALITY_TEST_REMARKS']);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BiStyle);

///////////////////////////////////////////////////////////////////////////

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Quantity Test');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount1)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount1)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount)->applyFromArray($styleArray);

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Product');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Dispenser No.');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Actual Quantity');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Observed Quantity');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Deviation');
$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Out of Order');
$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'Status');

while($row_quantity = oci_fetch_array($sql_quantity))
{
	$sql4 = oci_parse($conn, "select * from products where id = $row_quantity[PRODUCT_ID] and is_deleted=0");
	$res4 = oci_execute($sql4);
	$row4 = oci_fetch_row($sql4);
	
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$row4[1]);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_quantity['DISPENSER_NUMBER']);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row_quantity['ACTUAL_QUANTITY']);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row_quantity['OBSERVED_QUANTITY']);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row_quantity['DEVIATION']);
	if($row_quantity['OUT_OF_ORDER']==1){
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Yes'); }else{
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'No'); }
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,$row_quantity['STATUS']);

}

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount)->applyFromArray($BiStyle);

$rowcount=$rowcount+2;
$rowcount11=$rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Remarks');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['QUANTITY_TEST_REMARKS']);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BiStyle);

///////////////////////////////////////////////////////////////////////////

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Product Price');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':C'.$rowcount1)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':C'.$rowcount1)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':C'.$rowcount)->applyFromArray($styleArray);

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Product');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'OGRA Price');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Displayed');

while($row_price_test = oci_fetch_array($sql_price_test))
{
	$sql4 = oci_parse($conn, "select * from products where id = $row_price_test[PRODUCT_ID] and is_deleted=0");
	$res4 = oci_execute($sql4);
	$row4 = oci_fetch_row($sql4);
	
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$row4[1]);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_price_test['OGRA_VALUE']);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row_price_test['OBSERVED_VALUE']);

}

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':C'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':C'.$rowcount)->applyFromArray($BiStyle);

$rowcount=$rowcount+2;
$rowcount11=$rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Remarks');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['PRICE_TEST_REMARKS']);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BiStyle);

///////////////////////////////////////////////////////////////////////////

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'General Information');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':B'.$rowcount1)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':B'.$rowcount1)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':B'.$rowcount)->applyFromArray($styleArray);

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Question');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Answer');

while($row_answer_pool = oci_fetch_array($sql_answer_pool))
{
	$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value from general_questions q, answers a where a.general_question_id=q.general_question_id and a.answer_pool_id = $row_answer_pool[ANSWER_POOL_ID]");
	$res_answers = oci_execute($sql_answers);
	while($row_answers = oci_fetch_row($sql_answers)){
	
		$rowcount++;
		
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$row_answers[0]);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_answers[1]);
	}
}

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':B'.$rowcount)->applyFromArray($BiStyle);

$rowcount=$rowcount+2;
$rowcount11=$rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Remarks');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['GENERAL_INFO_REMARKS']);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BiStyle);

///////////////////////////////////////////////////////////////////////////

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Dispensed Returns');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':C'.$rowcount1)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':C'.$rowcount1)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':C'.$rowcount)->applyFromArray($styleArray);

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Product');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Dispense');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Return');

while($row_dispense_return = oci_fetch_array($sql_dispense_return))
{ 
	$sql4 = oci_parse($conn, "select * from products where id = $row_dispense_return[PRODUCT_ID] and is_deleted=0");
	$res4 = oci_execute($sql4);
	$row4 = oci_fetch_row($sql4);

	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$row4[1]);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_dispense_return['DISPENSE_QUANTITY']);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row_dispense_return['RETURN_QUANTITY']);
}

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':C'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':C'.$rowcount)->applyFromArray($BiStyle);

///////////////////////////////////////////////////////////////////////////


$rowcount=$rowcount+2;
$rowcount_comments=$rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'COMMENTS');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Comment');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['COMMENTS']);
$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Attachment');

$offsetx=5;
$offsety=5;
/*
while($row = oci_fetch_array($query))
{
	$src =  '../../mqtu_files/images/inspection_images/'.$row[0];
	$objDrawing1 = new Drawing();
	$objDrawing1->setName('pso');
	$objDrawing1->setPath($src);
	if($objDrawing1->setPath($row[0])!=''){
	$objDrawing1->setCoordinates('B'.$rowcount);                      
	
	$objDrawing1->setOffsetX($offsetx); 
	$objDrawing1->setOffsetY($offsety);                
	
	$offsetx=$offsetx+35;
	$objDrawing1->setWidth(60); 
	$objDrawing1->setHeight(15); 
	$objDrawing1->setWorksheet($spreadsheet->getActiveSheet());
	
	}	
}*/


$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BiStyle);
///////////////////////////////////////////////////////////////////////////

ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=mqtu_inspection_report.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
