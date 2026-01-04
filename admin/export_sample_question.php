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

	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export Sample Question',:user_id,CURRENT_TIMESTAMP,0,'General Questions')");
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
$spreadsheet->getActiveSheet()->setTitle('Sample General Questions');

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(45);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(18);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(18);

$spreadsheet->getActiveSheet()->getStyle('A6:D6')->applyFromArray($styleArray);

$rowcount = 1;
$rowcount1 = 2;
$rowcount2 = 3;
$rowcount3 = 4;
$rowcount4 = 5;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'SubCategory Name');
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount1, 'GENERAL');
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount2, 'GENERAL');
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount3, 'GENERAL');
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount4, 'GENERAL');

$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'Question Name');
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount1, 'Is outlet free from tripping hazards or slippery substances?');
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount2, 'Is outlet free from tripping hazards or slippery substances?');
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount3, 'Is outlet free from tripping hazards or slippery substances?');
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount4, 'Is outlet free from tripping hazards or slippery substances?');

$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Question type');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount1, 'multiple_choice');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount2, 'text');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount3, 'numeric');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount4, 'calendar');

$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'Risk');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount1, 'Minor');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount2, 'Minor');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount3, 'Minor');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount4, 'Minor');

$spreadsheet->getActiveSheet()->getStyle('A1:D1')->applyFromArray($heading);

$rowcount1 = $rowcount1;
$spreadsheet->getActiveSheet()->getStyle('A1:D1')->applyFromArray($BStyle);

$spreadsheet->getActiveSheet()->getStyle('A1:D' . $rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A1:D' . $rowcount1)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A1:D' . $rowcount2)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A1:D' . $rowcount2)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A1:D' . $rowcount3)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A1:D' . $rowcount3)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A1:D' . $rowcount4)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A1:D' . $rowcount4)->applyFromArray($BiStyle);

ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=Sample General Question.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
$objWriter->save('php://output');
