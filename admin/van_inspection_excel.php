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

$inspection_id=$_SESSION['van_inspection_id'];
$van_reg_num=$_SESSION['van_van_reg_num'];
$inspected_by=$_SESSION['van_inspected_by'];
$date=$_SESSION['van_date'];
$time=$_SESSION['van_time'];

$main_date = date('d-m-Y', strtotime($date));

$sql1 = oci_parse($conn, "select * from van_inspections where van_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$sql_answer_pool = oci_parse($conn, "select * from answer_pool where inspection_id=$inspection_id and inspection_type_id=21");
$res_answer_pool = oci_execute($sql_answer_pool);

$count=0;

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
$spreadsheet->getActiveSheet()->setTitle('Van Inspections');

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
$spreadsheet->getActiveSheet()->getCell('B3')->setValue('VAN INSPECTION REPORT');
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

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Van Reg Number: '.$van_reg_num);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Inspected By: '.$inspected_by);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date: '.$main_date);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Time: '.$time);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Monthly CHecklist');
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
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['REMARKS']);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BiStyle);

///////////////////////////////////////////////////////////////////////////

ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=van_inspection_report.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
