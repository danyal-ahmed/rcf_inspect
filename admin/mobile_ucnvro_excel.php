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


$query = oci_parse($conn, "select INSPECTION_TYPE_ID from INSPECTION_TYPE where INSPECTION_TYPE_NAME = 'Under Construction'");
$result = oci_execute($query);
$row = oci_fetch_row($query);
$inspection_type_id = $row[0];

$sql1 = oci_parse($conn, "select * from ucnvro_inspections where ucnvro_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$sqlStation = oci_parse($conn, "select s.name,s.outlet_code from ucnvro_inspections m, stations s where m.station_id=s.id and m.ucnvro_inspection_id=$inspection_id");
$resStation = oci_execute($sqlStation);
$rowStation = oci_fetch_row($sqlStation);
$station = $rowStation[0];
$outlet_code = $rowStation[1];

/* $sqlVan = oci_parse($conn, "select v.van_reg_num from ucnvro_inspections m, vans v where m.van_id=v.van_id and m.ucnvro_inspection_id=$inspection_id");
$resVan = oci_execute($sqlVan);
$rowVan = oci_fetch_row($sqlVan);
$van_reg_num = $rowVan[0]; */

$sqlUser = oci_parse($conn, "select u.user_name,u.full_name from ucnvro_inspections m, users u where m.user_id=u.id and m.ucnvro_inspection_id=$inspection_id");
$resUser = oci_execute($sqlUser);
$rowUser = oci_fetch_row($sqlUser);
$inspected_by = $rowUser[0];

$sqlDateTime = oci_parse($conn, "select inspection_date,inspection_time from ucnvro_inspections where ucnvro_inspection_id=$inspection_id");
$resDateTime = oci_execute($sqlDateTime);
$rowDateTime = oci_fetch_row($sqlDateTime);
$date = $rowDateTime[0];
$time = $rowDateTime[1];

$main_date = date('d-m-Y', strtotime($date));

$sql_answer_pool = oci_parse($conn, "select * from answer_pool where inspection_id=$inspection_id and inspection_type_id=$inspection_type_id");
$res_answer_pool = oci_execute($sql_answer_pool);

$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=$inspection_type_id");
$result = oci_execute($query);

$station_details = oci_parse($conn, "select location from stations where outlet_code='$outlet_code' and is_deleted=0");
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
$spreadsheet->getActiveSheet()->setTitle('UCNVRO Inspections');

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

$spreadsheet->getActiveSheet()->mergeCells('A5:B5');
$spreadsheet->getActiveSheet()->getCell('A5')->setValue('Pakistan State Oil');
$spreadsheet->getActiveSheet()->getStyle('A5:B5')->applyFromArray($heading);
//$spreadsheet->getActiveSheet()->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$spreadsheet->getActiveSheet()->mergeCells('E3:F3');
$spreadsheet->getActiveSheet()->mergeCells('E4:F4');
$spreadsheet->getActiveSheet()->getCell('E3')->setValue('UCNVRO Inspection Checklist');
$spreadsheet->getActiveSheet()->getCell('E4')->setValue('for Retail Outlets');
$spreadsheet->getActiveSheet()->getStyle('E3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('E4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('E3:F4')->applyFromArray($heading);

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

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Site Name: ');
$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$station);
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Location/Address: ');
$spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount.':F'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row_station_details[0]);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Division: ');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Date: ');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$main_date);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount1.':D'.$rowcount1);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount1,'REQUIREMENTS');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->getFont()->setUnderline(true);
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount1,'Y/N N/A');
$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount1,'Risk Status');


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

	$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':D'.$rowcount);
	$spreadsheet->getActiveSheet()->getCell('A'.$rowcount)->setValue($row_subcategory[1]);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($heading);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($bgColor);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray1);
	
	$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value,q.risk_status from general_questions q, answers a 
	where q.general_question_id=a.general_question_id and a.answer_pool_id=$row_answer_pool[ANSWER_POOL_ID]");
	$res_answers = oci_execute($sql_answers);
	
	while($row_answers = oci_fetch_row($sql_answers)){
		$rowcount++;
		$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':D'.$rowcount);
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($smallFont);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$row_answers[0]);
		$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row_answers[1]);
		$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,$row_answers[2]);
		$count++;
	}
	$rowcount=$rowcount+1;
	$rowcount11=$rowcount;

	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount11,'Comments:');
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount11.':F'.$rowcount11);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount11,$row1['REMARKS']);

	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11)->applyFromArray($styleArray);
	$rowcount++;
}
$rowcount = $rowcount-1;
$spreadsheet->getActiveSheet()->getStyle('A'.$row_general.':F'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$row_general.':F'.$rowcount)->applyFromArray($BiStyle);	

///////////////////////////////////////////////////////////////////////////


/* $rowcount=$rowcount+2;
$rowcount_comments=$rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Attachments');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Comment');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['REMARKS']);
$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Attachment');

$offsetx=5;
$offsety=5;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount11.':B'.$rowcount)->applyFromArray($BiStyle); */

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':H'.$rowcount)->getAlignment()->setWrapText(true);

/////////////////////////////////////////////////////////////////////////

$rowcount = $rowcount+3;
$rowcount1 = $rowcount;
$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':E'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'The Risk Status is divided into "Critical", " Major", " Minor".');

$rowcount = $rowcount+2;
$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':E'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All Minor observations/findings in a inspection must be resolved before the next inspection date.');

$rowcount = $rowcount+2;
$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':E'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All Critical & Major observations must be resolved immediately and a follow-up inspection must be ');
$rowcount = $rowcount+1;
$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':E'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'carried out be regional UCNVRO team to verify that.');

$rowcount = $rowcount+2;
$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':E'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Any finding or observations not closed by the following inspection must be backed up by the sound ');
$rowcount = $rowcount+1;
$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':E'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'justification and proper documentation.');

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':E'.$rowcount)->applyFromArray($smallFont);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':E'.$rowcount)->applyFromArray($redFont);

//////////////////////////////////////////////////////
$rowcount = $rowcount+3;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Conclusion');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$rowcount = $rowcount+1;
$rowcount2 = $rowcount+4;
$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':F'.$rowcount2);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount2)->applyFromArray($BStyle);	

$rowcount = $rowcount2+2;
$rowcount1 = $rowcount;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'UCNVRO Auditor');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Divisional Engineer');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($heading);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->getFont()->setUnderline(true);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->getFont()->setUnderline(true);

$rowcount = $rowcount+2;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Signature:');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Signature:');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($heading);

$rowcount = $rowcount+1;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Name:');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Name:');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($heading);

$rowcount = $rowcount+1;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Designation:');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Designation:');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($heading);
/* 
$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount1.':B'.$rowcount)->getFont()->setUnderline(true);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount1.':D'.$rowcount)->getFont()->setUnderline(true); */

$rowcount = $rowcount+2;
$spreadsheet->getActiveSheet()->mergeCells('D'.$rowcount.':F'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Seal of Retail Outlet');
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($heading);

$rowcount = $rowcount+1;
$rowcount2 = $rowcount+2;
$spreadsheet->getActiveSheet()->mergeCells('D'.$rowcount.':F'.$rowcount2);
$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount.':F'.$rowcount2)->applyFromArray($BStyle);
///////////////////////////////////////////////////////////////////

$spreadsheet->getActiveSheet()->getHeaderFooter()->setOddFooter('UCNVRO/17/F-05                Rev-6                Page &P of &N');
$spreadsheet->getActiveSheet()->getHeaderFooter()->setEvenFooter('UCNVRO/17/F-0                Rev-6                Page &P of &N');
	
ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=".$station." (".$main_date.") UCNVRO Inspection.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
