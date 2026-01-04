<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once '../rcfinspections/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';


function generateExcelandEmail($inspection_id, $user_id)
{

	$spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
	$email 		 = new PHPMailer\PHPMailer\PHPMailer(true);


	$db = "//172.16.28.29:1521/ORA11G";

	if (!$conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
		$err = oci_error();
		echo "Connection failed" . $err['text'];
	}

	if ($inspection_id) {
		$sqlStation = oci_parse($conn, "select s.name,s.outlet_code,m.inspection_date from ucnvro_inspections m, stations s where m.station_id=s.id and m.ucnvro_inspection_id=$inspection_id");
		$resStation = oci_execute($sqlStation);
		$rowStation = oci_fetch_row($sqlStation);
		$station = $rowStation[0];
		$outlet_code = $rowStation[1];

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
	}

	$query = oci_parse($conn, "select INSPECTION_TYPE_ID from INSPECTION_TYPE where INSPECTION_TYPE_NAME = 'Under Construction'");
	$result = oci_execute($query);
	$row = oci_fetch_row($query);
	$inspection_type_id = $row[0];

	$sql1 = oci_parse($conn, "select * from ucnvro_inspections where ucnvro_inspection_id=$inspection_id");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_array($sql1);

	$startDate = new DateTime($row1['CW_START_DATE']);
	$startDate->modify('+180 days');

	// $sql_answer_pool = oci_parse($conn, "select * from answer_pool a, question_pool_subcategory q where a.inspection_id=$inspection_id and a.inspection_type_id=$inspection_type_id and q.question_pool_subcategory_id = a.question_pool_subcategory_id order by q.subcategory_name asc");
	$sql_answer_pool = oci_parse($conn, "select * from answer_pool a, question_pool_subcategory q, question_pool_category c where a.inspection_id=$inspection_id and a.inspection_type_id=$inspection_type_id and q.question_pool_subcategory_id = a.question_pool_subcategory_id and q.question_pool_category_id = c.question_pool_category_id order by c.order_id asc, q.order_id asc ");
	$res_answer_pool = oci_execute($sql_answer_pool);

	$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=$inspection_type_id");
	$result = oci_execute($query);

	$station_details = oci_parse($conn, "select location,outlet_category,station_type from stations where outlet_code='$outlet_code' and is_deleted=0");
	$res_station_details = oci_execute($station_details);
	$row_station_details = oci_fetch_row($station_details);

	$division = oci_parse($conn, "select d.name from salesarea_station ss, stations s, sales_areas sa, divisions d 
		where s.id=ss.station_id and ss.salesarea_id=sa.id and sa.division_id=d.id and s.outlet_code='$outlet_code'");
	$res_division = oci_execute($division);
	$row_division = oci_fetch_row($division);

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

	$heading = array(
		'font'  => array(
			'bold'  => true,
			//'color' => array('rgb' => 'FF0000'),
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
	$objDrawing->setPath('../rcfinspections/admin/logo_pso.jpg');
	$objDrawing->setCoordinates('A1');
	//setOffsetX works properly
	$objDrawing->setOffsetX(5);
	$objDrawing->setOffsetY(5);
	//set width, height
	$objDrawing->setWidth(150);
	$objDrawing->setHeight(70);
	$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

	$spreadsheet->getActiveSheet()->mergeCells('D3:F3');
	$spreadsheet->getActiveSheet()->mergeCells('D4:G4');
	$spreadsheet->getActiveSheet()->getCell('D3')->setValue('UNDER CONSTRUCTION INSPECTION REPORT');
	$spreadsheet->getActiveSheet()->getStyle('D3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('D4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('D3:D4')->applyFromArray($heading);

	$spreadsheet->getActiveSheet()->getCell('F2')->setValue('');
	$spreadsheet->getActiveSheet()->getStyle('F2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

	$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(14);
	$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(14);
	$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(14);
	$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(14);
	$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(17);
	$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(17);
	$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(14);
	$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(14);


	$spreadsheet->getActiveSheet()->getStyle('A5:F5')->getBorders()->getTop()->setBorderStyle(Border::BORDER_THICK);


	$rowcount = 7;
	$rowcount0 = 7;
	$new = '';
	$count = 0;
	$temp = '';
	$j = 0;
	$k = 1;
	$division = '';

	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Name of NVRO:');
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$station);
	// $spreadsheet->getActiveSheet()->getStyle('B'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($mediumFont);

	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Category');
	$spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount.':F'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row_station_details[1]);
	// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($mediumFont);
	$rowcount++;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Location:');
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_station_details[0]);
	// $spreadsheet->getActiveSheet()->getStyle('B'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);

	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Division:');
	$spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount.':F'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row_division[0]);
	// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($mediumFont);
	$rowcount++;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Visit Date:');
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$main_date );
	$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
	// $spreadsheet->getActiveSheet()->getStyle('B'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Visit Time:');
	// $spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount.':F'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$time);
	$spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount.':F'.$rowcount);
	$spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
	// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray); 
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($mediumFont);
	$rowcount++;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Type:');
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['STATION_TYPE']);
	// $spreadsheet->getActiveSheet()->getStyle('B'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
	//$rowcount++;
	// $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'AR #:');
	// $spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
	// $spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['AR_NUMBER']);
	// // $spreadsheet->getActiveSheet()->getStyle('B'.$rowcount)->getFont()->setUnderline(true);
	// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
	// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);

	// $spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'AR #:');
	// $spreadsheet->getActiveSheet()->mergeCells('E'.$rowcount.':F'.$rowcount);
	// $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row1['AR_NUMBER']);
	// // $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getFont()->setUnderline(true);
	// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
	// $spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);


	// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($mediumFont);


	// $rowcount++;

	// $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'AR Status:');
	// $spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['AR_STATUS']);
	// // $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getFont()->setUnderline(true);
	// $spreadsheet->getActiveSheet()->getStyle('B'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
	// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);

	$spreadsheet->getActiveSheet()->mergeCells('D'.$rowcount.':E'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'C/W Start Date:');
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,$row1['CW_START_DATE']);
	// $spreadsheet->getActiveSheet()->getStyle('B'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
	$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($mediumFont);
	//////////////////


	$rowcount++;

	$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':B'.$rowcount);
	$spreadsheet->getActiveSheet()->getStyle('C'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'C/W Expected Comp Date:');
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row1['CW_EXPECTED_COMP_DATE']);
	// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('C'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);

	$spreadsheet->getActiveSheet()->mergeCells('D'.$rowcount.':E'.$rowcount);
	$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
	$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Provisional Completion Date:');
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,$row1['CW_DEADLINE']);
	// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
	$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($mediumFont);
	//////////////////



	$rowcount++;
	$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':B'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Status of Civil Work:');
	// $spreadsheet->getActiveSheet()->mergeCells('C'.$rowcount.':D'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,number_format($row1['OVERALL_CIVIL_WORK'],2).'%');
	// $spreadsheet->getActiveSheet()->getStyle('C'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('C'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
	// $spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'%');
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
	// $spreadsheet->getActiveSheet()->getStyle('C'.$rowcount)->applyFromArray($styleArray);


	$spreadsheet->getActiveSheet()->mergeCells('D'.$rowcount.':E'.$rowcount);
	$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
	$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Final Completion Date:');
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,$row1['OVERALL_COMP_DATE']);
	// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
	$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($mediumFont);

	$rowcount++;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Status of Site:');
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1['OVERALL_SITE_STATUS']);
	// $spreadsheet->getActiveSheet()->getStyle('C'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);


	// $spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);



	$spreadsheet->getActiveSheet()->mergeCells('D'.$rowcount.':E'.$rowcount);
	$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
	$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);


	$spreadsheet->getActiveSheet()->mergeCells('D'.$rowcount.':E'.$rowcount);
	$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
	$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Planned Completion Date:');
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount, strtoupper($startDate->format('d-M-y')) );
	// $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
	$spreadsheet->getActiveSheet()->getStyle('D'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($mediumFont);


	// $spreadsheet->getActiveSheet()->mergeCells('D' . $rowcount . ':E' . $rowcount);
	// $spreadsheet->getActiveSheet()->getStyle('F' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
	// $spreadsheet->getActiveSheet()->getStyle('D' . $rowcount)->applyFromArray($styleArray);
	// $spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'Submission of Completion Docs along with HSE Checklist & Photographs:');
	// $spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $row1['SUBMISSION_DOC']);
	// $spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(45);
	// // $spreadsheet->getActiveSheet()->getStyle('E'.$rowcount)->getFont()->setUnderline(true);
	// $spreadsheet->getActiveSheet()->getStyle('F' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
	// $spreadsheet->getActiveSheet()->getStyle('D' . $rowcount)->applyFromArray($styleArray);

	$rowcount++;
	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->getFont()->setUnderline(true);

	$rowcount = $rowcount + 2;
	$rowcount1 = $rowcount;

	$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount1 . ':D' . $rowcount1);
	$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount1, 'GENERAL');
	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

	$spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount1 . ':F' . $rowcount1);
	$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount1, 'STATUS');

	$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':F' . $rowcount1)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':F' . $rowcount1)->applyFromArray($BiStyle);
	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount1)->applyFromArray($heading);
	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':F' . $rowcount1)->applyFromArray($styleArray);
	$rowcount++;

	$count = 1;
	$row_general = $rowcount;
	while ($row_answer_pool = oci_fetch_array($sql_answer_pool)) {
		$subcategory = oci_parse($conn, "select * from question_pool_subcategory where 
		question_pool_subcategory_id=$row_answer_pool[QUESTION_POOL_SUBCATEGORY_ID] and is_deleted=0 order by order_id asc");
		$res_subcategory = oci_execute($subcategory);
		$row_subcategory = oci_fetch_row($subcategory);
		$dates_string = '';
		if ($row_subcategory[2] == 43) {
			$start_date = trim($row_answer_pool['PSS_START_DATE']);
			$finish_date = trim($row_answer_pool['PSS_FINISH_DATE']);

			// Only add the string if at least one date is present
			if ($start_date !== '' || $finish_date !== '') {
				$dates_string = " (Start Date: $start_date, Finish Date: $finish_date)";
			}
		}
		$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':F' . $rowcount);
		$spreadsheet->getActiveSheet()->getCell('A' . $rowcount)->setValue($row_subcategory[1].$dates_string);
		$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($heading);
		$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($bgColor);
		$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->applyFromArray($styleArray1);

		if ($row_subcategory[1] == "APPROVALS & NOC'S") {

			$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value,q.risk_status,a.fixed_value from general_questions q, answers a 
			where q.general_question_id=a.general_question_id and a.answer_pool_id=$row_answer_pool[ANSWER_POOL_ID] order by q.sequence_order asc");
			$res_answers = oci_execute($sql_answers);
		}
		 else {

			$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value,q.risk_status,a.fixed_value from general_questions q, answers a 
			where q.general_question_id=a.general_question_id and a.answer_pool_id=$row_answer_pool[ANSWER_POOL_ID]");
			$res_answers = oci_execute($sql_answers);
		}

		$rowcountRemarks = $rowcount + 1;

		// if ($row_subcategory[1] == 'CIVIL WORKS') {
			if ($row_subcategory[2] == 43)
			{
			$rowcount++;

			$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':D' . $rowcount);
			$spreadsheet->getActiveSheet()->getCell('A' . $rowcount)->setValue('Items');
			$spreadsheet->getActiveSheet()->getCell('E' . $rowcount)->setValue('Fixed Weightage');
			$spreadsheet->getActiveSheet()->getCell('F' . $rowcount)->setValue('Actual Weightage');
			$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($mediumFont);
			$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($bgColor);
			$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($styleArray1);
			$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('F' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			// $spreadsheet->getActiveSheet()->getStyle('A'.$row_general.':D'.$rowcount)->applyFromArray($BStyle);	
			// $spreadsheet->getActiveSheet()->getStyle('E'.$row_general.':F'.$rowcount)->applyFromArray($BStyle);	
			$spreadsheet->getActiveSheet()->getStyle('E' . $row_general . ':F' . $rowcount)->applyFromArray($BiStyle);
			$spreadsheet->getActiveSheet()->getStyle('A' . $row_general . ':D' . $rowcount)->applyFromArray($BiStyle);

			while ($row_answers = oci_fetch_row($sql_answers)) {
				$rowcount++;
				$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':D' . $rowcount);
				$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $row_answers[0]);
				$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $row_answers[3] . '%');
				$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $row_answers[1] . '%');
				$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($smallFont);

				$spreadsheet->getActiveSheet()->getStyle('A' . $row_general . ':D' . $rowcount)->applyFromArray($BStyle);
				$spreadsheet->getActiveSheet()->getStyle('E' . $row_general . ':F' . $rowcount)->applyFromArray($BStyle);
				$spreadsheet->getActiveSheet()->getStyle('E' . $row_general . ':F' . $rowcount)->applyFromArray($BiStyle);
				$spreadsheet->getActiveSheet()->getStyle('A' . $row_general . ':D' . $rowcount)->applyFromArray($BiStyle);
				$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
				$spreadsheet->getActiveSheet()->getStyle('F' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
				$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
				$count++;
			}
		} else {
			while ($row_answers = oci_fetch_row($sql_answers)) {
				$rowcount++;
				$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':D' . $rowcount);
				$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $row_answers[0]);
				$spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':F' . $rowcount);
				$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $row_answers[1]);
				$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($smallFont);
				$spreadsheet->getActiveSheet()->getStyle('A' . $row_general . ':D' . $rowcount)->applyFromArray($BStyle);
				$spreadsheet->getActiveSheet()->getStyle('E' . $row_general . ':F' . $rowcount)->applyFromArray($BStyle);
				$spreadsheet->getActiveSheet()->getStyle('E' . $row_general . ':F' . $rowcount)->applyFromArray($BStyle);
				$spreadsheet->getActiveSheet()->getStyle('A' . $row_general . ':D' . $rowcount)->applyFromArray($BiStyle);
				$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
				$count++;
			}
		}

		$rowcount = $rowcount + 1;
		$rowcount11 = $rowcount;

		$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount11, 'Comments:');
		$spreadsheet->getActiveSheet()->mergeCells('B' . $rowcount11 . ':F' . $rowcount11);
		$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount11, $row_answer_pool['COMMENTS']);

		$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount . ':F' . $rowcount)->applyFromArray($smallFont);
		$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount11)->applyFromArray($styleArray);
		$rowcount++;
	}
	$rowcount = $rowcount - 1;
	$spreadsheet->getActiveSheet()->getStyle('A' . $row_general . ':D' . $rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('E' . $row_general . ':F' . $rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('E' . $row_general . ':F' . $rowcount)->applyFromArray($BiStyle);
	$spreadsheet->getActiveSheet()->getStyle('A' . $row_general . ':D' . $rowcount)->applyFromArray($BiStyle);

	///////////////////////////////////////////////////////////////////////////

	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':H' . $rowcount)->getAlignment()->setWrapText(true);

	/////////////////////////////////////////////////////////////////////////	
	$rowcount = $rowcount+2;
	$rowcount1 = $rowcount;

	$spreadsheet->getActiveSheet()->mergeCells('A'.$rowcount.':D'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Submission of HSE Inspection Checklist for Retail Outlets:');
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($heading);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row1['SUBMISSION_DOC']);

	$rowcount = $rowcount + 2;
	$rowcount1 = $rowcount;

	$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Remarks');
	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->applyFromArray($heading);
	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getFont()->setUnderline(true);
	$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, '(Status/Issues)');
	$rowcount++;
	$rowcountRemarksEnd = $rowcount + 2;
	$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':F' . $rowcountRemarksEnd);
	$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $row1['REMARKS']);
	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcountRemarksEnd)->applyFromArray($BStyle);
	/////////////////////////////////////////////////////////////////////////

	$rowcount = $rowcount + 4;
	$rowcount1 = $rowcount;

	$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Inspected By');
	$spreadsheet->getActiveSheet()->mergeCells('B' . $rowcount . ':C' . $rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, $inspected_by);
	$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(30);
	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':C' . $rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':A' . $rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount . ':C' . $rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('B' . $rowcount . ':C' . $rowcount)->applyFromArray($BiStyle);

	///////////////////////////////////////////
	$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'BM');
	// $spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':C'.$rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, '');
	$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(30);
	$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

	$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount . ':F' . $rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount . ':F' . $rowcount)->applyFromArray($BiStyle);


	$rowcount = $rowcount + 2;
	$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':C' . $rowcount);
	$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Note: This report is digitally signed');



	$spreadsheet->getActiveSheet()->getHeaderFooter()->setOddFooter('__________________________________________________________________________________________' . chr(
		13
	) . 'Under Construction Inspection Report                                                                                                            Page &P of &N');

	$station = str_replace(",", "", $station);
	$station = str_replace("/", "", $station);
	$station = str_replace(":", "", $station);
	$station = str_replace("*", "", $station);
	$station = str_replace(">", "", $station);
	$station = str_replace("<", "", $station);
	$station = str_replace("|", "", $station);




	ob_end_clean();
	ob_start();

	$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
	$objWriter->save('php://output');

	$data = ob_get_contents();
	ob_end_clean();

	//SEND EMAIL ACCORDING TO REQUIREMENT OF WORKFLOW 
	//SEND EMAIL TO RETAIL CONSTRUCTION ADMINS 

	//get user data divisonal engineer
	$sql = oci_parse($conn, "select * from users where id=" . $user_id . "");
	oci_execute($sql);
	oci_fetch_all($sql, $user, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
	$user = $user[0];

	//RETAIL CONSTRUCTION ADMINS emails
	$sql = oci_parse($conn, "select u.email,u.id,u.ROLE_ID,r.ROLE from users u join roles r on r.ID=u.ROLE_ID where r.role='Retail Construction Admin' and u.email is not null");
	oci_execute($sql);
	oci_fetch_all($sql, $retail_construction_admins, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
	//for email
	$emails = array();
	foreach ($retail_construction_admins as $retail_construction_admin) {
		array_push($emails, $retail_construction_admin['EMAIL']);
	}

	$emails = array_unique($emails);
	$emails = array_values($emails);


	unset($emails);
	$emails[] = 'sadia.asghar@psopk.com';
	//$emails[] = 'Tests10@psopk.com';
	

	foreach ($emails as $email_address) {
		$email->Mailer = "mail";
		$email->IsSMTP();
		$email->Timeout = 30;
		$email->SMTPAuth = false;
		//$email->Host = "172.16.4.37";
		$email->Host = "172.16.4.58";
		$email->Port = 25;
		$email->Username = "INSPECTION@psopk.com";
		$email->Password = "System123";
	
		$email->SetFrom('INSPECTION@psopk.com', 'RC&F Administrator'); //Name is optional
		$email->Subject   = 'UCNVRO Inspection:: ' . $station . ' (' . $outlet_code . ') (' . $main_date . ' ' . $time . ')';
		$email->Body      = 'PFA UCNVRO Inspection Report submitted by ' . $user['USER_NAME'] . '';
		$email->AddAddress($email_address);

		$name = $station . ' (' . $outlet_code . ') (' . $main_date . ') UCNVRO Inspection.xls';

		$email->addStringAttachment($data, '' . $name);


		$email->SMTPOptions = array(
			'ssl' => array(
				'verify_peer' => false,
				'verify_peer_name' => false,
				'allow_self_signed' => true
			)
		);
	

		$res = $email->Send();

		$email->ClearAllRecipients();
		$email->ClearAddresses();
	}
}
