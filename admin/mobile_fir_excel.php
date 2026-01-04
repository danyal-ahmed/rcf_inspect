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

$inspection_id=$_GET['inspection_id'];
/* $station=$_SESSION['hse_station'];
$outlet_code=$_SESSION['hse_outlet_code'];
$inspected_by=$_SESSION['hse_inspected_by'];
$date=$_SESSION['hse_date'];
$time=$_SESSION['hse_time']; */


$query = oci_parse($conn, "select INSPECTION_TYPE_ID from INSPECTION_TYPE where INSPECTION_TYPE_NAME = 'FIR'");
$result = oci_execute($query);
$row = oci_fetch_row($query);
$inspection_type_id = $row[0];

$sql1 = oci_parse($conn, "select * from fir_inspections where fir_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$sqlStation = oci_parse($conn, "select s.name,s.outlet_code from fir_inspections m, stations s where m.station_id=s.id and m.fir_inspection_id=$inspection_id");
$resStation = oci_execute($sqlStation);
$rowStation = oci_fetch_row($sqlStation);
$station = $rowStation[0];
$outlet_code = $rowStation[1];

/* $sqlVan = oci_parse($conn, "select v.van_reg_num from fir_inspections m, vans v where m.van_id=v.van_id and m.fir_inspection_id=$inspection_id");
$resVan = oci_execute($sqlVan);
$rowVan = oci_fetch_row($sqlVan);
$van_reg_num = $rowVan[0]; */

$sqlUser = oci_parse($conn, "select u.user_name,u.full_name from fir_inspections m, users u where m.user_id=u.id and m.fir_inspection_id=$inspection_id");
$resUser = oci_execute($sqlUser);
$rowUser = oci_fetch_row($sqlUser);
$inspected_by = $rowUser[0];

$sqlDateTime = oci_parse($conn, "select inspection_date,inspection_time from fir_inspections where fir_inspection_id=$inspection_id");
$resDateTime = oci_execute($sqlDateTime);
$rowDateTime = oci_fetch_row($sqlDateTime);
$date = $rowDateTime[0];
$time = $rowDateTime[1];

$main_date = date('d-m-Y', strtotime($date));

$query = oci_parse($conn, "select INSPECTION_TYPE_ID from INSPECTION_TYPE where INSPECTION_TYPE_NAME = 'FIR'");
$result = oci_execute($query);
$row = oci_fetch_row($query);
$inspection_type_id = $row[0];

$sql1 = oci_parse($conn, "select * from fir_inspections where fir_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$sql_answer_pool = oci_parse($conn, "select * from answer_pool where inspection_id=$inspection_id and inspection_type_id=$inspection_type_id");
$res_answer_pool = oci_execute($sql_answer_pool);

$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=$inspection_type_id");
$result = oci_execute($query);

$station_details = oci_parse($conn, "select location,outlet_category,station_type from stations where outlet_code='$outlet_code' and is_deleted=0");
$res_station_details = oci_execute($station_details);
$row_station_details = oci_fetch_row($station_details);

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

$mainHeading = array(
	'font'  => array(
		'bold'  => true,
		//'color' => array('rgb' => 'FF0000'),
		'size'  => 12,
		'name'  => 'Arial'
	),
  );
  
  $heading = array(
	'font'  => array(
		'bold'  => true,
		//'color' => array('rgb' => 'FF0000'),
		'size'  => 10,
		'name'  => 'Arial'
	),
  );
  
$smallFont = array(
	'font'  => array(
		'size'  => 8,
		'name'  => 'Arial'
	),
  );
  
  $xsmallFont = array(
	'font'  => array(
		'size'  => 7,
		'name'  => 'Arial'
	),
  );
  
$mediumFont = array(
	'font'  => array(
		'size'  => 9,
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

$redFont = array(
	'font'  => array(
		'color' => array('rgb' => 'C12200')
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
$spreadsheet->getActiveSheet()->setTitle('FIR Inspections');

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

/* $spreadsheet->getActiveSheet()->mergeCells('A5:B5');
$spreadsheet->getActiveSheet()->getCell('A5')->setValue('Pakistan State Oil');
$spreadsheet->getActiveSheet()->getStyle('A5:B5')->applyFromArray($heading); */

$spreadsheet->getActiveSheet()->mergeCells('A3:F3');
$spreadsheet->getActiveSheet()->getCell('A3')->setValue('FACILITIES INSPECTION REPORT');
$spreadsheet->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A3:F3')->applyFromArray($mainHeading);

$spreadsheet->getActiveSheet()->getCell('F2')->setValue('OPS-13A');

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(14);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(14);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(14);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(14);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(14);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(14);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(14);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(14);

$rowcount = 7;
$rowcount0 = 7;
$new='';
$count=0;
$temp='';
$j=0;
$k=1;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Name of Outlet:');
$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$station);
$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount)->getFont()->setUnderline(true);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($mediumFont);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount.':F'.$rowcount)->applyFromArray($styleArray);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Location:');
$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_station_details[0]);
$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount)->getFont()->setUnderline(true);

$spreadsheet->getActiveSheet()->mergeCells('D'.$rowcount.':F'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Category:  '.$row_station_details[1]);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount.':F'.$rowcount)->applyFromArray($styleArray);
$rowcount++;
/* $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Note:');
$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Tick where applicable'); */

$spreadsheet->getActiveSheet()->mergeCells('D'.$rowcount.':E'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Category(Service By Sales):');
$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'A / B / C');
$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount)->getFont()->setUnderline(true);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':C'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount.':F'.$rowcount)->applyFromArray($styleArray);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row_station_details[2]);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);

$spreadsheet->getActiveSheet()->SetCellValue('E5','NO.');
$spreadsheet->getActiveSheet()->SetCellValue('F5','');
$spreadsheet->getActiveSheet()->SetCellValue('E6','DATE');
$spreadsheet->getActiveSheet()->SetCellValue('F6',$main_date);
$spreadsheet->getActiveSheet()->getStyle('E5:F6')->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('E5:F6')->applyFromArray($BiStyle);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->getFont()->setUnderline(true);

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount1.':C'.$rowcount1);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount1,'GENERAL');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->getFont()->setUnderline(true);
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount1,'STATUS');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount1,'REMARKS');
$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount1,'ACTION:DEALER/COMPANY');
$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount1)->applyFromArray($smallFont);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount1.':F'.$rowcount1)->getFont()->setUnderline(true);


$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':F'.$rowcount1)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':F'.$rowcount1)->applyFromArray($BiStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':F'.$rowcount1)->applyFromArray($styleArray);
$rowcount++;

$count=1;
$row_general = $rowcount;
while($row_answer_pool = oci_fetch_array($sql_answer_pool))
{
	$subcategory = oci_parse($conn, "select * from question_pool_subcategory where 
	question_pool_subcategory_id=$row_answer_pool[QUESTION_POOL_SUBCATEGORY_ID] and is_deleted=0");
	$res_subcategory = oci_execute($subcategory);
	$row_subcategory = oci_fetch_row($subcategory);

	$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':C'.$rowcount);
	$spreadsheet->getActiveSheet()->getCell('A'.$rowcount)->setValue($row_subcategory[1]);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($heading);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($bgColor);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray1);
	
	$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value,q.risk_status from general_questions q, answers a 
	where q.general_question_id=a.general_question_id and a.answer_pool_id=$row_answer_pool[ANSWER_POOL_ID]");
	$res_answers = oci_execute($sql_answers);
	$rowcountRemarks = $rowcount+1;
	while($row_answers = oci_fetch_row($sql_answers)){
		$rowcount++;
		$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':C'.$rowcount);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$row_answers[0]);
		$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row_answers[1]);
		/* $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row_answer_pool['COMMENTS']); */
		$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'');
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($smallFont);
		$count++;
	}
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcountRemarks,$row_answer_pool['COMMENTS']);
	$rowcount++;
}
$rowcount = $rowcount-1;
$spreadsheet->getActiveSheet()->getStyle('A'.$row_general.':D'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('E'.$row_general.':E'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('F'.$row_general.':F'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$row_general.':D'.$rowcount)->applyFromArray($BiStyle);		

///////////////////////////////////////////////////////////////////////////

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':H'.$rowcount)->getAlignment()->setWrapText(true);

/////////////////////////////////////////////////////////////////////////	

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':B'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'GENERAL REMARKS');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($heading);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->getFont()->setUnderline(true);
$spreadsheet->getActiveSheet()->mergeCells('C'.$rowcount.':E'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'(use reverse for additional remarks if necessary)');
$spreadsheet->getActiveSheet()->getStyle('C'.$rowcount)->applyFromArray($smallFont);
$rowcount++;
$rowcountRemarksEnd = $rowcount+1;
$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':F'.$rowcountRemarksEnd);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$row1['REMARKS']);

/////////////////////////////////////////////////////////////////////////

$rowcount = $rowcount+3;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Inspected By:');
$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$inspected_by);	
$rowcount++;
$rowcountNew = $rowcount+1;
$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcountNew);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Name');
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'with Sig.');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':C'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':A'.$rowcount1)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount1.':C'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount1.':C'.$rowcount)->applyFromArray($BiStyle);	
$rowcount++;
$rowcountFooter1 = $rowcount;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'ORIGINAL (WHITE): DM');
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'TRIPLICATE (BLUE): Action File, Inspection Personnel');
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Revised 17-01-09 PL');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcountFooter1.':A'.$rowcount)->applyFromArray($xsmallFont);

///////////////////////////////////////////
$spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount1.':F'.$rowcount1);
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount1,'Dealer SIG');
$rowcount3 = $rowcount1+1;
$rowcount4 = $rowcount3+1;
$spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount3.':F'.$rowcount4);
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount3,'');
$spreadsheet->getActiveSheet()->getStyle('E'.$rowcount1.':F'.$rowcount4)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('E'.$rowcount1.':F'.$rowcount4)->applyFromArray($BiStyle);	
$rowcount4++;
$rowcountFooter2 = $rowcount4;
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount4,'DUPLICATE (GREEN): ATTACHMENT,');
$rowcount4++;
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount4,'T.E STATEMENT');
$rowcount4++;
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount4,'QUADRUPLICATE (PINK): AT RETAIL OUTLET');
$spreadsheet->getActiveSheet()->getStyle('E'.$rowcountFooter2.':E'.$rowcount4)->applyFromArray($xsmallFont);
/* 
$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount1.':B'.$rowcount)->getFont()->setUnderline(true);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount1.':D'.$rowcount)->getFont()->setUnderline(true); */

/* $rowcount = $rowcount+1;
$rowcount2 = $rowcount+2;
$spreadsheet->getActiveSheet()->mergeCells('D'.$rowcount.':F'.$rowcount2);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount.':F'.$rowcount2)->applyFromArray($BStyle); */
///////////////////////////////////////////////////////////////////

/* $spreadsheet->getActiveSheet()->getHeaderFooter()->setOddFooter('FIR/17/F-05                Rev-6                Page &P of &N');
$spreadsheet->getActiveSheet()->getHeaderFooter()->setEvenFooter('FIR/17/F-0                Rev-6                Page &P of &N'); */
	
ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=".$station." (".$main_date.") FIR Inspection.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
