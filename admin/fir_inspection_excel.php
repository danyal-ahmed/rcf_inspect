<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
//require_once(dirname(__FILE__).'/admin/header/header_session.php');
session_start();
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet;
$spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';
$email = new PHPMailer\PHPMailer\PHPMailer(true);

$db = "//172.16.28.29:1521/ORA11G";


if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
	$user_id = $_SESSION['user_id'];

	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export FIR Report',:user_id,CURRENT_TIMESTAMP,0,'FIR Inspections')");
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
} else {
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

if ($_GET['inspection_id']) {
	$inspection_id = $_GET['inspection_id'];
	$sqlStation = oci_parse($conn, "select s.name,s.outlet_code from fir_inspections m, stations s where m.station_id=s.id and m.fir_inspection_id=$inspection_id");
	$resStation = oci_execute($sqlStation);
	$rowStation = oci_fetch_row($sqlStation);
	$station = $rowStation[0];
	$outlet_code = $rowStation[1];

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
} else {
	$inspection_id = $_SESSION['fir_inspection_id'];
	$station = $_SESSION['fir_station'];
	$outlet_code = $_SESSION['fir_outlet_code'];
	$inspected_by = $_SESSION['fir_inspected_by'];
	$date = $_SESSION['fir_date'];
	$time = $_SESSION['fir_time'];

	$main_date = date('d-m-Y', strtotime($date));
}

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

$count = 0;

function getColumnLetter($number)
{
	$prefix = '';
	$suffix = '';
	$prefNum = intval($number / 26);
	if ($number > 25) {
		$prefix = getColumnLetter($prefNum - 1);
	}
	$suffix = chr(fmod($number, 26) + 65);
	return $prefix . $suffix;
}
///////////////////// Styling ///////////////////////

// $mainHeading = array(
// 	'font'  => array(
// 		'bold'  => true,
// 		//'color' => array('rgb' => 'FF0000'),
// 		'size'  => 12,
// 		'name'  => 'Arial' 
// 	),
//   );

$heading = array(
	'font'  => array(
		'bold'  => true,
		//'color' => array('rgb' => 'FF0000'),
		'size'  => 10,
		'name'  => 'helvetica'
	),
);
$largeFont = array(
	'font'  => array(
		'size'  => 10,
		'name'  => 'helvetica'
	),
);

$smallFont = array(
	'font'  => array(
		'size'  => 8,
		'name'  => 'helvetica'
	),
);

$xsmallFont = array(
	'font'  => array(
		'size'  => 7,
		'name'  => 'helvetica'
	),
);

$mediumFont = array(
	'font'  => array(
		'size'  => 9,
		'name'  => 'helvetica'
	),
);

$styleArray = array(
	'font'  => array(
		'bold'  => true,
		'name' => 'helvetica'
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
// $spreadsheet->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
// $spreadsheet->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
// $spreadsheet->getActiveSheet()->getPageSetup()->setFitToPage(true);
// $spreadsheet->getActiveSheet()->getPageSetup()->setFitToWidth(1);
// $spreadsheet->getActiveSheet()->getPageSetup()->setFitToHeight(0);

$objDrawing = new Drawing();
$objDrawing->setName('pso');
$objDrawing->setDescription('pso_logo');
$objDrawing->setPath('logo_pso.jpg');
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

$spreadsheet->getActiveSheet()->mergeCells('D3:F3');
$spreadsheet->getActiveSheet()->mergeCells('D4:F4');
$spreadsheet->getActiveSheet()->getCell('D3')->setValue('FACILITIES INSPECTION REPORT');
$spreadsheet->getActiveSheet()->getStyle('D3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('D4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('D3:D4')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getCell('F2')->setValue('OPS-13A');
$spreadsheet->getActiveSheet()->getStyle('F2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('F2')->applyFromArray($smallFont);


$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(8);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(17);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(16);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(16);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(16);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(17);
// $spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(14);
// $spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(14);
// $spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(14);
// $spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(14);
// $spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(14);
// $spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(14);
// $spreadsheet->getActiveSheet()->getColumnDimension('M')->setWidth(14);
// $spreadsheet->getActiveSheet()->getColumnDimension('N')->setWidth(14);


$spreadsheet->getActiveSheet()->getStyle('A5:F5')->getBorders()->getTop()->setBorderStyle(Border::BORDER_THICK);

$rowcount = 7;
$rowcount0 = 7;
$new = '';
$count = 0;
$temp = '';
$j = 0;
$k = 1;

$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'Name of Outlet:');
$spreadsheet->getActiveSheet()->mergeCells('C' . $rowcount . ':D' . $rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $station);
$spreadsheet->getActiveSheet()->getStyle('C' . $rowcount)->applyFromArray($mediumFont);
$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount)->applyFromArray($mediumFont);
// $spreadsheet->getActiveSheet()->getStyle('D'.$rowcount.':F'.$rowcount)->applyFromArray($styleArray);

$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'Location:');
$spreadsheet->getActiveSheet()->mergeCells('C' . $rowcount . ':D' . $rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $row_station_details[0]);
$spreadsheet->getActiveSheet()->getStyle('C' . $rowcount)->applyFromArray($mediumFont);
$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount)->applyFromArray($mediumFont);
$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
$spreadsheet->getActiveSheet()->getStyle('C' . $rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);

$rowcount--;
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Outlet Category:');
// $spreadsheet->getActiveSheet()->mergeCells('F'.$rowcount.':G'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $row_station_details[1]);
$spreadsheet->getActiveSheet()->getStyle('F' . $rowcount)->applyFromArray($mediumFont);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->applyFromArray($mediumFont);


// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
// $spreadsheet->getActiveSheet()->getStyle('D'.$rowcount.':F'.$rowcount)->applyFromArray($styleArray);
$rowcount++;
/* $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Note:');
$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Tick where applicable'); */

// $spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount.':F'.$rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Category(Service By Sales):');
$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, 'A / B / C');
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(30);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->applyFromArray($mediumFont);
$spreadsheet->getActiveSheet()->getStyle('F' . $rowcount)->applyFromArray($mediumFont);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
$spreadsheet->getActiveSheet()->getStyle('F' . $rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);

$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Date:');
$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $main_date);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->applyFromArray($mediumFont);
$spreadsheet->getActiveSheet()->getStyle('F' . $rowcount)->applyFromArray($mediumFont);

// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':C'.$rowcount)->applyFromArray($styleArray);
// $spreadsheet->getActiveSheet()->getStyle('D'.$rowcount.':F'.$rowcount)->applyFromArray($styleArray);
// $rowcount--;

$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'Outlet Type:');
$spreadsheet->getActiveSheet()->mergeCells('C' . $rowcount . ':D' . $rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $row_station_details[2]);
$spreadsheet->getActiveSheet()->getStyle('C' . $rowcount)->applyFromArray($mediumFont);
$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount)->applyFromArray($mediumFont);

// $spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row_station_details[2]);
// $spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);

// $spreadsheet->getActiveSheet()->SetCellValue('E7','NO.');
// $spreadsheet->getActiveSheet()->SetCellValue('F7','');
// $spreadsheet->getActiveSheet()->SetCellValue('E8','DATE');
// $spreadsheet->getActiveSheet()->SetCellValue('F8',$main_date);
// $spreadsheet->getActiveSheet()->getStyle('E7:F8')->applyFromArray($BStyle);	
// $spreadsheet->getActiveSheet()->getStyle('E7:F8')->applyFromArray($BiStyle);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($smallFont);

$rowcount = $rowcount + 1;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount1, 'SR NO');
$spreadsheet->getActiveSheet()->mergeCells('B' . $rowcount1 . ':C' . $rowcount1);
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount1, 'GENERAL');
$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->getFont()->setUnderline(true);
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount1, 'Y/N/NA');
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount1, 'REMARKS');
// $spreadsheet->getActiveSheet()->mergeCells('G'.$rowcount1.':H'.$rowcount1);
$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount1, 'PSO RESPONSIBILITY/DEALER RESPONSIBILITY');
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(42);
// $spreadsheet->getActiveSheet()->getStyle('F'.$rowcount1)->applyFromArray($smallFont);
// $spreadsheet->getActiveSheet()->getStyle('D'.$rowcount1.':F'.$rowcount1)->getFont()->setUnderline(true);


$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':F' . $rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':F' . $rowcount1)->applyFromArray($BiStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':F' . $rowcount1)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':F' . $rowcount1)->applyFromArray($heading);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':F' . $rowcount1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$rowcount++;

$srNo = 1;
$row_general = $rowcount;
while ($row_answer_pool = oci_fetch_array($sql_answer_pool)) {
	$subcategory = oci_parse($conn, "select * from question_pool_subcategory where 
	question_pool_subcategory_id=$row_answer_pool[QUESTION_POOL_SUBCATEGORY_ID] and is_deleted=0");
	$res_subcategory = oci_execute($subcategory);
	$row_subcategory = oci_fetch_row($subcategory);

	$subcategory_check = oci_parse($conn, "select count(*) from general_questions q, answers a where a.general_question_id=q.general_question_id and a.answer_pool_id = $row_answer_pool[ANSWER_POOL_ID] and q.question_pool_subcategory_id=$row_subcategory[0]");
	$res_subcategory_check = oci_execute($subcategory_check);
	$row_subcategory_check = oci_fetch_row($subcategory_check);

	if ($row_subcategory_check[0] > 0) {

		$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':F' . $rowcount);
		$spreadsheet->getActiveSheet()->getCell('A' . $rowcount)->setValue($row_subcategory[1]);
		$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($heading);
		$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($bgColor);
		$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->applyFromArray($styleArray1);
		// $spreadsheet->getActiveSheet()->mergeCells('F'.$rowcount.':F'.$rowcount);

		$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value, q.risk_status, a.pso_dealer_responsibility from general_questions q, answers a 
	where q.general_question_id=a.general_question_id and a.answer_pool_id=$row_answer_pool[ANSWER_POOL_ID]");
		$res_answers = oci_execute($sql_answers);
		$rowcountRemarks = $rowcount + 1;
		$count = 1;

		$numrows = oci_fetch_all($sql_answers, $res);
		$rowLast = $rowcount + $numrows;
		$rowfirst = $rowcount + 1;

		$res_answers1 = oci_execute($sql_answers);

		while ($row_answers = oci_fetch_row($sql_answers)) {
			$rowcount = $rowcount + 1;
			$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $srNo);
			$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(25);
			$spreadsheet->getActiveSheet()->mergeCells('B' . $rowcount . ':C' . $rowcount);
			$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, $row_answers[0]);
			$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $row_answers[1]);
			//if ($count == 1) {
				$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $row_answer_pool['COMMENTS']);
			//} else {
			// 	$spreadsheet->getActiveSheet()->mergeCells('E' . $rowfirst . ':E' . $rowLast);
			// }


			$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $row_answers[3]);
			$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($smallFont);
			$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setVertical(Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('D' . $rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
			$spreadsheet->getActiveSheet()->getStyle('F' . $rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

			$count++;
			$srNo++;
		}


		$rowcount = $rowcount + 1;
		$rowcount11 = $rowcount;
		// $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcountRemarks,$row_answer_pool['COMMENTS']);

		$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount11, 'Comments:');
		$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount11 . ':F' . $rowcount11);


		$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount11)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount11)->applyFromArray($heading);

		$rowcount++;
	}
}
$rowcount = $rowcount - 1;
// $spreadsheet->getActiveSheet()->getStyle('A'.$row_general.':D'.$rowcount)->applyFromArray($BStyle);	
// $spreadsheet->getActiveSheet()->getStyle('E'.$row_general.':E'.$rowcount)->applyFromArray($BStyle);	
// $spreadsheet->getActiveSheet()->getStyle('G'.$row_general.':F'.$rowcount)->applyFromArray($BStyle);	
// $spreadsheet->getActiveSheet()->getStyle('A'.$row_general.':D'.$rowcount)->applyFromArray($BiStyle);		

$spreadsheet->getActiveSheet()->getStyle('A' . $row_general . ':F' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $row_general . ':F' . $rowcount)->applyFromArray($BiStyle);
///////////////////////////////////////////////////////////////////////////

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':F' . $rowcount)->getAlignment()->setWrapText(true);

/////////////////////////////////////////////////////////////////////////	


$rowcount = $rowcount + 3;
$rowcount1 = $rowcount;


$sql_nozzles2 = oci_parse($conn, "select n.name from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id where fdr.inspection_id=$inspection_id and n.is_deleted=0");
$res_nozzles2 = oci_execute($sql_nozzles2);

// $nozzle_count = 0;

// while ($row_nozzles2 = oci_fetch_row($sql_nozzles2)) {
// 	$nozzle_count++;
// }



$sql_nozzles = oci_parse($conn, "select n.name,t.name from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id join tanks t on t.id = n.tank_id where fdr.inspection_id=$inspection_id and n.is_deleted=0");
$res_nozzles = oci_execute($sql_nozzles);


$sql_nozzles1 = oci_parse($conn, "select fdr.reading from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id where fdr.inspection_id=$inspection_id and n.is_deleted=0 ");
$res_nozzles1 = oci_execute($sql_nozzles1);
// $check_row_nozzles1 = oci_fetch_row($sql_nozzles1);



// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':F'.$rowcount1)->applyFromArray($BStyle);	
// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':F'.$rowcount1)->applyFromArray($BiStyle);
// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':F'.$rowcount1)->applyFromArray($styleArray);

$lettersArray = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');


$arraycount0 = 0;
$headingarray = array();

while ($row_nozzles2 = oci_fetch_row($sql_nozzles2)) {

	$headingarray[$arraycount0] = $lettersArray[$arraycount0];

	$arraycount0++;
}

if ($arraycount0 > 0) {


	$headingarraylength = count($headingarray) - 1;

	$spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount)->applyFromArray($BiStyle);


	$spreadsheet->getActiveSheet()->mergeCells($headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue($headingarray[0] . $rowcount, 'Meter Reading of D/U Units');
	$spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount)->applyFromArray($heading);
	$spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount)->applyFromArray($bgColor);
	$spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount)->applyFromArray($styleArray1);



	$rowcount2 = 1;
	$arraycount = 0;

	$rowheight = $rowcount + 1;


	$spreadsheet->getActiveSheet()->getStyle('A' . $rowheight . ':N' . $rowheight)->getAlignment()->setWrapText(true);
	$spreadsheet->getActiveSheet()->getRowDimension($rowheight)->setRowHeight(30);
	// $spreadsheet->getActiveSheet()->getStyle('A'.$rowheight.':N'.$rowheight)->getAlignment()->setHorizontal(Alignment::VERTICAL_TOP);

	while ($row_nozzles = oci_fetch_row($sql_nozzles)) {
		$rowcount = $rowcount + 1;

		$row_nozzle_title = $row_nozzles[1] . ' - ' . $row_nozzles[0];

		$spreadsheet->getActiveSheet()->SetCellValue($lettersArray[$arraycount] . $rowcount, $row_nozzle_title);
		$spreadsheet->getActiveSheet()->getStyle($lettersArray[$arraycount] . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle($lettersArray[$arraycount] . $rowcount)->applyFromArray($heading);
		// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
		// $spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(30);

		$rowcount2++;
		$arraycount++;
		$rowcount = $rowcount - 1;
	}

	$rowcount = $rowcount + 1;

	$spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount)->applyFromArray($BiStyle);


	$rowcount3 = 1;
	$arraycount2 = 0;

	while ($row_nozzles1 = oci_fetch_row($sql_nozzles1)) {

		$rowcount = $rowcount + 1;

		$spreadsheet->getActiveSheet()->SetCellValue($lettersArray[$arraycount2] . $rowcount, $row_nozzles1[0]);
		$spreadsheet->getActiveSheet()->getStyle($lettersArray[$arraycount2] . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle($lettersArray[$arraycount2] . $rowcount)->applyFromArray($largeFont);
		$rowcount3++;
		$arraycount2++;
		$rowcount = $rowcount - 1;
	}

	$rowcount = $rowcount + 1;

	$spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount)->applyFromArray($BiStyle);



	$rowcount = $rowcount + 3;
	$rowcount1 = $rowcount;
}

$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':B' . $rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'GENERAL REMARKS');
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->applyFromArray($heading);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->applyFromArray($heading);
$spreadsheet->getActiveSheet()->mergeCells('C' . $rowcount . ':E' . $rowcount);
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, '(use reverse for additional remarks if necessary)');
$spreadsheet->getActiveSheet()->getStyle('C' . $rowcount)->applyFromArray($smallFont);
$rowcount++;


$rowcountRemarksEnd = $rowcount + 1;


// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':H'.$rowcount1)->applyFromArray($BStyle);	
// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':H'.$rowcount1)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':F' . $rowcountRemarksEnd);
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $row1['REMARKS']);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcountRemarksEnd)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcountRemarksEnd)->applyFromArray($largeFont);
// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':H'.$rowcount1)->applyFromArray($BStyle);	
// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':H'.$rowcount1)->applyFromArray($BiStyle);

/////////////////////////////////////////////////////////////////////////


$rowcount = $rowcount + 4;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Divisional Engineer Name');
$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':C' . $rowcount);

$rowcount++;
$rowcountNew0 = $rowcount + 2;
$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':C' . $rowcountNew0);

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $inspected_by);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

$rowcount--;

$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Dealer/Manager Name');
$spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':F' . $rowcount);

$rowcount++;
$spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':F' . $rowcountNew0);

// $spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$inspected_by);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

$rowcount++;

$rowcountNew = $rowcount + 1;
$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':C' . $rowcountNew);
$spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':F' . $rowcountNew);
// $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Name');
$rowcount++;
// $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'with Sig.');
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BStyle);
// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':A'.$rowcount1)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BStyle);
// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':A'.$rowcount1)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BiStyle);

$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Sign/Stamp');
$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':C' . $rowcount);
// $spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$inspected_by);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Outlet Sign/Stamp');
$spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':F' . $rowcount);
// $spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$inspected_by);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);


$rowcount++;
$rowcountNew = $rowcount + 1;
$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':C' . $rowcountNew);
$spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':F' . $rowcountNew);
// $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Name');
$rowcount++;
// $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'with Sig.');
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BStyle);
// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':A'.$rowcount1)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BiStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($largeFont);

$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BStyle);
// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':A'.$rowcount1)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BiStyle);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($largeFont);

$spreadsheet->getActiveSheet()->getHeaderFooter()->setOddFooter('__________________________________________________________________________________________' . chr(
	13
) . 'Facilities Inspection Report                                                                                                                                Page &P of &N');




// $rowcountFooter1 = $rowcount;
// $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'ORIGINAL (WHITE): DM');
// $rowcount++;
// $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'TRIPLICATE (BLUE): Action File, Inspection Personnel');
// $rowcount++;
// $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Revised 17-01-09 PL');
// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcountFooter1.':A'.$rowcount)->applyFromArray($xsmallFont);

///////////////////////////////////////////













// $spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount.':F'.$rowcount1);
// $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount1,'Dealer Manager Name');
// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $rowcount3 = $rowcount1+1;
// $rowcount4 = $rowcount3+1;
// $spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount3.':F'.$rowcount4);
// $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount3,'');
// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount1.':F'.$rowcount4)->applyFromArray($BStyle);	
// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount1.':F'.$rowcount4)->applyFromArray($BiStyle);	
// $rowcount4++;

// $spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount1.':F'.$rowcount1);
// $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount1,'Outlet Sign/Stamp');
// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $rowcount3 = $rowcount1+1;
// $rowcount4 = $rowcount3+1;
// $spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount3.':F'.$rowcount4);
// $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount3,'');
// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount1.':F'.$rowcount4)->applyFromArray($BStyle);	
// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount1.':F'.$rowcount4)->applyFromArray($BiStyle);	
// $rowcount4++;




// $rowcountFooter2 = $rowcount4;
// $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount4,'DUPLICATE (GREEN): ATTACHMENT,');
// $rowcount4++;
// $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount4,'T.E STATEMENT');
// $rowcount4++;
// $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount4,'QUADRUPLICATE (PINK): AT RETAIL OUTLET');
// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcountFooter2.':E'.$rowcount4)->applyFromArray($xsmallFont);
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

$to = $_GET['email'];

if ($to) {
	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;
	$user_id = $_SESSION['user_id'];
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,
		'Send FIR Inspection email',:user_id,CURRENT_TIMESTAMP,0,'FIR Inspections')");
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);

	ob_end_clean();
	ob_start();
	$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
	$objWriter->save('php://output');

	$data = ob_get_contents();
	ob_end_clean();


	$email->Mailer = "mail";
	$email->SMTPDebug  = 1;
	$email->IsSMTP();
	$email->Timeout = 30;
	$email->SMTPAuth = false;
	$email->Host =  "172.16.4.58";
	$email->Port = 25;
	$email->Username = "INSPECTION@psopk.com";
	$email->Password = "System123";

	$email->SetFrom('INSPECTION@psopk.com', 'RC&F Administrator'); //Name is optional
	$email->Subject   = 'FIR Inspection: ' . $station . ' (' . $outlet_code . ') (' . $main_date . ')';
	$email->Body      = 'PFA';
	$email->AddAddress($to);

	$name = $station . ' (' . $outlet_code . ') (' . $main_date . ') FIR Inspection.xls';

	$email->addStringAttachment($data, '' . $name);
	
	if ($email->Send()) {
		echo "<script>alert('Mail Sent');</script>";
		echo "<script>window.close();</script>";
	}
} else {
	ob_end_clean();
	ob_start();
	header('Content-Type: application/octet-stream');
	header("Content-Disposition: attachment; filename=" . $station . " (" . $main_date . ") FIR Inspection.xls");
	header("Pragma: no-cache");
	header("Expires: 0");

	$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
	$objWriter->save('php://output');
}
