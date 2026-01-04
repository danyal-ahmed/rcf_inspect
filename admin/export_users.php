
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
	$role = $_SESSION['role'];
	$issuperadmin = $_SESSION['issuperadmin'];
	$isadmin = $_SESSION['isadmin'];

	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export Users',:user_id,CURRENT_TIMESTAMP,0,'Users')");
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
$spreadsheet->getActiveSheet()->setTitle('Users');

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
$spreadsheet->getActiveSheet()->getCell('B2')->setValue('USERS');
$spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);
/*
$spreadsheet->getActiveSheet()->SetCellValue('A6', 'A');
$spreadsheet->getActiveSheet()->SetCellValue('B6', 'B'); 
$spreadsheet->getActiveSheet()->SetCellValue('C6', 'C'); 
$spreadsheet->getActiveSheet()->SetCellValue('D6', 'D');
$spreadsheet->getActiveSheet()->SetCellValue('E6', 'E');*/

$spreadsheet->getActiveSheet()->getStyle('A6:F6')->applyFromArray($styleArray);

if ($issuperadmin == 1) {

	if (isset($_GET['searchWord'])) {
		$arrayIds = explode(',', $_GET['searchWord']);
		array_walk($arrayIds, 'intval');
		$ids = implode(',', $arrayIds);
		$sql = oci_parse($conn, "select * from users where is_deleted=0 and deactivate_status=0 and id IN ($ids) order by id desc");
	} else {

		$sql = oci_parse($conn, "select * from users where is_deleted=0 and deactivate_status=0 order by id desc");
	}
	$res = oci_execute($sql);
} else if ($isadmin == 1) {


	if (isset($_GET['searchWord'])) {
		$arrayIds = explode(',', $_GET['searchWord']);
		array_walk($arrayIds, 'intval');
		$ids = implode(',', $arrayIds);
		$sql = oci_parse($conn, "select u.* from users u,departments d where u.department_id=d.department_id and 
		d.department_name='RCF' and u.is_deleted=0 and u.deactivate_status=0 and u.id IN ($ids) order by u.id desc");
	} else {

		$sql = oci_parse($conn, "select u.* from users u,departments d where u.department_id=d.department_id and 
		d.department_name='RCF' and u.is_deleted=0 and u.deactivate_status=0 order by u.id desc");
	}

	$res = oci_execute($sql);
} else {

	if (isset($_GET['searchWord'])) {
		$arrayIds = explode(',', $_GET['searchWord']);
		array_walk($arrayIds, 'intval');
		$ids = implode(',', $arrayIds);
		$sql = oci_parse($conn, "select distinct u.* from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) and u.id IN ($ids) order by u.id desc");
	} else {

		$sql = oci_parse($conn, "select distinct u.* from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 and u.deactivate_status=0 and u.department_id=61 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) order by u.id desc");
	}

	$res = oci_execute($sql);
}

$rowcount = 6;
$rowcount1 = 7;
$new = '';
$count = 0;
$date = '';
$temp = '';
$j = 0;
$k = 1;

while ($row = oci_fetch_array($sql)) {
	if ($row['ROLE_ID'] != '') {
		$sql1 = oci_parse($conn, "select role from roles where id=$row[ROLE_ID] and is_deleted=0");
		$res1 = oci_execute($sql1);
		$row1 = oci_fetch_row($sql1);
		$roleid = $row1[0];
	} else {
		$roleid = '';
	}
	$sql_logs = oci_parse($conn, "select date_time from mobile_logs where user_id=$row[ID] and is_deleted=0");
	$res_logs = oci_execute($sql_logs);
	$row_logs = oci_fetch_row($sql_logs);
	$login_time = $row_logs[0];

	$sql1 = oci_parse($conn, "Select address from userlocation where id=$row[ID]");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);

	$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'User Name');
	$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'User ID');
	$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Last Login Timestamp');
	$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'Location');
	$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Contact');
	$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, 'Role');

	$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount1, $row['FULL_NAME']);
	$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount1, $row['USER_NAME']);
	$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount1, $login_time);
	$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount1, $row1[0]);
	$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount1, $row['CONTACT']);
	$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount1, $roleid);

	$rowcount1++;
}
$rowcount1 = $rowcount1 - 1;
$spreadsheet->getActiveSheet()->getStyle('A6:F6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:F' . $rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:F' . $rowcount1)->applyFromArray($BiStyle);


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=users.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
$objWriter->save('php://output');
?>
