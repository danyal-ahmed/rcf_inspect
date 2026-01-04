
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

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export Question Choices',:user_id,CURRENT_TIMESTAMP,0,'General Questions')");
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
$spreadsheet->getActiveSheet()->setTitle('Question Choices');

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


$spreadsheet->getActiveSheet()->mergeCells('A2:C2');
$spreadsheet->getActiveSheet()->getCell('A2')->setValue('Question Choices');
$spreadsheet->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A2')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);

$spreadsheet->getActiveSheet()->getStyle('A6:D6')->applyFromArray($styleArray);


if (isset($_GET['searchWord'])) {
	$arrayIds = explode(',', $_GET['searchWord']);
	array_walk($arrayIds, 'intval');
	$ids = implode(',', $arrayIds);
	$sql = oci_parse($conn, "select q.general_question_choice_id,q.general_question_id,g.question_name,q.choice_name, qc.inspection_type_id 
	from general_question_choices q, general_questions g, question_pool_subcategory qs, question_pool_category qc 
	where q.general_question_id=g.general_question_id and g.question_pool_subcategory_id=qs.question_pool_subcategory_id and 
	qs.question_pool_category_id = qc.question_pool_category_id and qc.inspection_type_id in (33,34) and q.is_deleted=0 and q.general_question_choice_id IN ($ids) order by q.general_question_choice_id desc");
	//echo  "select id from stations where is_deleted=0 and is_blocked=0 and id IN ($ids) order by id desc";exit;
} else {

	$sql = oci_parse($conn, "select q.general_question_choice_id,q.general_question_id,g.question_name,q.choice_name, qc.inspection_type_id 
from general_question_choices q, general_questions g, question_pool_subcategory qs, question_pool_category qc 
where q.general_question_id=g.general_question_id and g.question_pool_subcategory_id=qs.question_pool_subcategory_id and 
qs.question_pool_category_id = qc.question_pool_category_id and qc.inspection_type_id in (33,34) and q.is_deleted=0 
order by q.general_question_choice_id desc");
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

while ($row = oci_fetch_row($sql)) {
	$inspection_type = oci_parse($conn, "select inspection_type_name from inspection_type where inspection_type_id=$row[4] and is_deleted=0");
	$res_inspection_type = oci_execute($inspection_type);
	$row_inspection_type = oci_fetch_row($inspection_type);

	$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Question Name');
	$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'Choice Name');
	$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Inspection Type');

	$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount1, $row[2]);
	$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount1, $row[3]);
	$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount1, $row_inspection_type[0]);

	$rowcount1++;
}
$rowcount1 = $rowcount1 - 1;
$spreadsheet->getActiveSheet()->getStyle('A6:C6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:C' . $rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:C' . $rowcount1)->applyFromArray($BiStyle);


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=Question Choices.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
$objWriter->save('php://output');
?>
