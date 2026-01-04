
<?php
require_once(dirname(__FILE__) . '/header/header_session.php');

require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet;
$spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

$role_id = $_SESSION['role_id'];

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
	$user_id = $_SESSION['user_id'];
	$role = $_SESSION['role'];
	$issuperadmin = $_SESSION['issuperadmin'];
	$isadmin = $_SESSION['isadmin'];

	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export Stations',:user_id,CURRENT_TIMESTAMP,0,'Stations')");
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
} else {
	$err = oci_error();
	echo "Connection failed" . $err['text'];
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
        'fillType' => Fill::FILL_SOLID,
        'startColor' => array('rgb' => 'E94848')
	)
);

$bgColor1 = array(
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
$spreadsheet->getActiveSheet()->setTitle('Stations');

$objDrawing = new Drawing();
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
$objDrawing->setWorksheet($spreadsheet->getActiveSheet());


$spreadsheet->getActiveSheet()->mergeCells('B2:E2');
$spreadsheet->getActiveSheet()->getCell('B2')->setValue('STATIONS');
$spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(40);

$spreadsheet->getActiveSheet()->getStyle('A6:I6')->applyFromArray($styleArray);

if ($issuperadmin == 1) {

	if (isset($_GET['searchWord'])) {
		$inspectionIds = explode(',', $_GET['searchWord']);
		array_walk($inspectionIds, 'intval');
		$ids = implode(',', $inspectionIds);
		$sql_userstation = oci_parse($conn, "select id from stations where is_deleted=0 and is_blocked=0 and id IN ($ids) order by id desc");
		//echo  "select id from stations where is_deleted=0 and is_blocked=0 and id IN ($ids) order by id desc";exit;
	} 
	
	else {

		$sql_userstation = oci_parse($conn, "select id from stations where is_deleted=0 and is_blocked=0 order by id desc");
	}

	$res_userstation = oci_execute($sql_userstation);
} 
else {

	if (isset($_GET['searchWord'])) {
		$inspectionIds = explode(',', $_GET['searchWord']);
		array_walk($inspectionIds, 'intval');
		$ids = implode(',', $inspectionIds);
		$sql_userstation = oci_parse($conn, "select distinct station_id from (select distinct station_id from user_station where user_id=$user_id and id IN ($ids) and is_deleted=0 order by id desc)");
	} else {

		$sql_userstation = oci_parse($conn, "select distinct station_id from (select distinct station_id from user_station where user_id=$user_id and is_deleted=0 order by id desc)");
	}

	$res_userstation = oci_execute($sql_userstation);
}


$rowcount = 6;
$rowcount1 = 7;
$new = '';
$count = 0;
$date = '';
$temp = '';
$j = 0;
$k = 1;

while ($row_userstation = oci_fetch_array($sql_userstation)) {

		//////////////////////////////////////////////////////
		// get latest inspection progress report 
		//////////////////////////////////////////////////////
		$sql2 = oci_parse($conn, "SELECT OVERALL_CIVIL_WORK FROM ucnvro_inspections WHERE station_id = $row_userstation[0] ORDER BY ucnvro_inspection_id DESC FETCH FIRST 1 ROW ONLY");
		$res2 = oci_execute($sql2);
		$overall_progress_percentage = oci_fetch_row($sql2);
		$overall_progress_percentage = $overall_progress_percentage[0];
												
		if(!empty($overall_progress_percentage)) {
			$overall_progress_percentage = number_format($overall_progress_percentage,2) . '%';
		}
												//////////////////////////////////////////////////////
	if($role=='Retail Construction Admin'){
		$sql = oci_parse($conn, "select * from stations where is_deleted=0 and id=$row_userstation[0] and status='UC' order by id desc");
		$res = oci_execute($sql);
	}
	// else if ($role=='Facilities Admin'){
	// 	$sql = oci_parse($conn, "select * from stations where is_deleted=0 and id=$row_userstation[0] and status is null order by id desc");
	// 	$res = oci_execute($sql);
	// }
	else{
		$sql = oci_parse($conn, "select * from stations where is_deleted=0 and id=$row_userstation[0] order by id desc");
		$res = oci_execute($sql);
	}
	
	while ($row = oci_fetch_array($sql)) {

		$sql1 = oci_parse($conn, "select salesarea_id from salesarea_station where station_id=$row[0] and is_deleted=0");
		$res1 = oci_execute($sql1);
		$salesarea_id = oci_fetch_row($sql1);

		if ($salesarea_id != '') {
			$sql2 = oci_parse($conn, "select name,division_id from sales_areas where id=$salesarea_id[0] and is_deleted=0");
			$res2 = oci_execute($sql2);
			$row2 = oci_fetch_row($sql2);
			$salesarea = $row2[0];
			$division_id = $row2[1];

			if ($division_id != '') {
				$sql3 = oci_parse($conn, "select name from divisions where id=$division_id and is_deleted=0");
				$res3 = oci_execute($sql3);
				$row3 = oci_fetch_row($sql3);
				if ($row3[0] != '') {
					$division = $row3[0];
				}
			} else {
				$division = '';
			}
		} else {
			$salesarea = '';
			$division = '';
		}

		$a = $row[1];
		$b = $row[2];

		$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Station');
		$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'Retail Outlet Code');
		$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Station Type');
		$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Sales Area');
		$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, 'Latitude');
		$spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, 'Longitude');
		$spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount, 'Address');
		if($role='Retail Construction Admin' || $role='Super Admin'){
		$spreadsheet->getActiveSheet()->SetCellValue('I' . $rowcount, 'Overall Progress (Latest Report)');
		}

		$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount1, $row[1]);
		$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount1, $row[2]);
		$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount1, $row[5]);
		$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount1, $division);
		$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount1, $salesarea);
		$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount1, $row[3]);
		$spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount1, $row[4]);
		$spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount1, $row[9]);
		if($role='Retail Construction Admin'|| $role='Super Admin'){
		$spreadsheet->getActiveSheet()->SetCellValue('I' . $rowcount1, $overall_progress_percentage);
		}

		$rowcount1++;
	}
}
$rowcount1 = $rowcount1 - 1;
if($role='Retail Construction Admin'|| $role='Super Admin'){
$spreadsheet->getActiveSheet()->getStyle('A6:I6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:I' . $rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:I' . $rowcount1)->applyFromArray($BiStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:I' . $rowcount1)->getAlignment()->setWrapText(true);
}
else{
$spreadsheet->getActiveSheet()->getStyle('A6:H6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:H' . $rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:H' . $rowcount1)->applyFromArray($BiStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:H' . $rowcount1)->getAlignment()->setWrapText(true);
}


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=stations.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
$objWriter->save('php://output');
?>
