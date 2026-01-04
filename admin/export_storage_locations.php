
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

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
	$userid = $_SESSION['user_id'];

	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export Storage Locations',:user_id,CURRENT_TIMESTAMP,0,'Storage Locations')");
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $userid);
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
$spreadsheet->getActiveSheet()->setTitle('Storage Locations');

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


$spreadsheet->getActiveSheet()->mergeCells('B2:D2');
$spreadsheet->getActiveSheet()->getCell('B2')->setValue('STORAGE LOCATIONS');
$spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(30);

$spreadsheet->getActiveSheet()->getStyle('A6:E6')->applyFromArray($styleArray);


if (isset($_GET['searchWord'])) {
	$arrayIds = explode(',', $_GET['searchWord']);
	array_walk($arrayIds, 'intval');
	$ids = implode(',', $arrayIds);
	$sql = oci_parse($conn, "select * from storage_locations where is_deleted=0 and storage_location_id IN ($ids) order by storage_location_id asc");
} else {

	$sql = oci_parse($conn, "select * from storage_locations where is_deleted=0 order by storage_location_id asc");
}

$res = oci_execute($sql);

$rowcount0 = 6;
$rowcount = 6;
$rowcount1 = 7;
$new = '';
$count = 0;
$date = '';
$temp = '';
$j = 0;
$k = 1;
$question_type = '';

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Location Name');
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'Location Code');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Latitude');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'Longitude');
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Address');

while ($row = oci_fetch_row($sql)) {
	$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount1, $row[1]);
	$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount1, $row[2]);
	$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount1, $row[3]);
	$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount1, $row[4]);
	$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount1, $row[5]);

	$rowcount1++;
}
$rowcount1 = $rowcount1 - 1;
$spreadsheet->getActiveSheet()->getStyle('A6:E6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:E' . $rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:E' . $rowcount1)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':E' . $rowcount1)->getAlignment()->setWrapText(true);


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=Storage Locations.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
$objWriter->save('php://output');
?>
