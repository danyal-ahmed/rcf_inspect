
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
	$user_id = $_SESSION['user_id'];

	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export Sales Areas',:user_id,CURRENT_TIMESTAMP,0,'Sales Areas')");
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
$spreadsheet->getActiveSheet()->setTitle('Sales Areas');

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
$spreadsheet->getActiveSheet()->getCell('B2')->setValue('SALES AREAS');
$spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);

$spreadsheet->getActiveSheet()->getStyle('A6:B6')->applyFromArray($styleArray);



if (isset($_GET['searchWord'])) {
	$arrayIds = explode(',', $_GET['searchWord']);
	array_walk($arrayIds, 'intval');
	$ids = implode(',', $arrayIds);
	$query = oci_parse($conn, "select * from sales_areas where is_deleted=0 and deactivate_status=0 and id IN ($ids) order by id asc");
} else {

	$query = oci_parse($conn, "Select * from sales_areas where is_deleted=0 and deactivate_status=0 order by id asc");
}

$export = oci_execute($query);

$rowcount = 6;
$rowcount1 = 7;
$new = '';
$count = 0;
$date = '';
$temp = '';
$j = 0;
$k = 1;

while ($row = oci_fetch_row($query)) {
	$a = $row[1];
	$b = $row[2];

	$query1 = oci_parse($conn, "Select name from divisions where id=$b and is_deleted=0");
	$export1 = oci_execute($query1);
	$division = oci_fetch_row($query1);

	if ($division[0] != '') {
		$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Sales Area');
		$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'Division');

		$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount1, $a);
		$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount1, $division[0]);

		$rowcount1++;
	}
}
$rowcount1 = $rowcount1 - 1;
$spreadsheet->getActiveSheet()->getStyle('A6:B6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:B' . $rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:B' . $rowcount1)->applyFromArray($BiStyle);


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=sales_areas.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
$objWriter->save('php://output');
?>
