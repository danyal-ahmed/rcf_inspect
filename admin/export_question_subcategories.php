`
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
	session_start();
	$userid = $_SESSION['user_id'];

	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export Question Subcategories',:user_id,CURRENT_TIMESTAMP,0,'General Questions')");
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
$spreadsheet->getActiveSheet()->setTitle('Question Subcategories');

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


$spreadsheet->getActiveSheet()->mergeCells('A2:B2');
$spreadsheet->getActiveSheet()->getCell('A2')->setValue('QUESTION SUBCATEGORIES');
$spreadsheet->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A2')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(50);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(50);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(50);

$spreadsheet->getActiveSheet()->getStyle('A6:D6')->applyFromArray($styleArray);


if (isset($_GET['searchWord'])) {
	$arrayIds = explode(',', $_GET['searchWord']);
	array_walk($arrayIds, 'intval');
	$ids = implode(',', $arrayIds);
	$sql = oci_parse($conn, "select * from question_pool_subcategory where is_deleted=0 and question_pool_subcategory_id IN ($ids) order by question_pool_subcategory_id desc");
} else {

	$sql = oci_parse($conn, "select * from question_pool_subcategory where is_deleted=0 order by question_pool_subcategory_id desc");
}

$res = oci_execute($sql);

$rowcount = 6;
$rowcount1 = 7;
$new = '';
$count = 0;
$date = '';
$temp = '';
$j = 0;
$k = 1;
$question_type = '';

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Category Name');
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'SubCategory Name');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Start and Finish Date Allowed');

while ($row = oci_fetch_row($sql)) {
	$sql1 = oci_parse($conn, "select * from question_pool_category where inspection_type_id in (33,34) and is_deleted=0 and question_pool_category_id=$row[2]");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	if ($row1[0] != '') {

		$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount1, $row1[1]);
		$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount1, $row[1]);
		if($row[9] == 0){
			$date_range_status = 'No';
		}
		elseif($row[9] == 1) {
			echo $date_range_status = 'Yes';
		}
		$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount1, $date_range_status);

		$rowcount1++;
	}
}
$rowcount1 = $rowcount1 - 1;
$spreadsheet->getActiveSheet()->getStyle('A6:C6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:C' . $rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:C' . $rowcount1)->applyFromArray($BiStyle);


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=question_subcategories.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
$objWriter->save('php://output');
?>
