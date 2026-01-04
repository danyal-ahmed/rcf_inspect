<?php
ini_set( 'max_execution_time', -1); //unlimit

session_start();

require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

$email = new PHPMailer\PHPMailer\PHPMailer(true);


$user_id = $_SESSION['user_id'];
$role = strtoupper($_SESSION['role']);

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
    //echo "Successfully connected to Oracle<br>";exit;
} else {
    $err = oci_error();
    echo "Connection failed" . $err['text'];
    die;
}
//get inspection type 
$query = oci_parse($conn, "select INSPECTION_TYPE_ID from INSPECTION_TYPE where INSPECTION_TYPE_NAME = 'FIR'");
$result = oci_execute($query);
$row = oci_fetch_row($query);
$inspection_type_id = $row[0];

//get department id
$sql = oci_parse($conn, "select DEPARTMENT_ID from DEPARTMENTS where DEPARTMENT_NAME='RCF'");
$res = oci_execute($sql);
$department = oci_fetch_assoc($sql);

/*******************************************Filters*************************************************** */

$filter = array();
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    if (isset($_POST['from_date']) && $_POST['from_date'] != null && isset($_POST['to_date']) && $_POST['to_date']  != null) {
        $newFromDate = date('d-M-Y', strtotime($_POST['from_date']));
        $newToDate = date('d-M-Y', strtotime($_POST['to_date']));
        $filter[] = "FIR_REPORT.INSPECTION_DATE between '$newFromDate' and '$newToDate'";
    }

    if ($_POST['station'] != '') {
        $sql = oci_parse($conn, "select name from stations WHERE ID = " . $_POST['station'] . "");
        oci_execute($sql);
        $station = oci_fetch_assoc($sql);
        $filter[] = 'STATION_ID = ' . $_POST['station'];
    }
    //get station ids if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
    else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER') && $_POST['filter_type'] == 'By Station') {
        $filter[] = "STATION_ID IN (SELECT distinct s.id FROM stations s
        JOIN salesarea_station st ON s.id = st.station_id
        JOIN sales_areas       sa ON st.salesarea_id = sa.id
        JOIN user_division     ud ON sa.division_id = ud.division_id
    WHERE
            ud.user_id = " . $_SESSION['user_id'] . "
        AND s.is_deleted = 0
        AND s.is_blocked = 0
        AND sa.is_deleted = 0
        AND sa.deactivate_status = 0
        AND ud.is_deleted = 0
        AND st.is_deleted = 0)";
    } else if ($role == 'DIVISIONAL ENGINEER' && $_POST['filter_type'] == 'By Station') {
        $filter[] = "STATION_ID IN (select distinct s.id from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0 and s.is_deleted=0 and s.is_blocked=0)";
    }

    if ($_POST['retail_code'] != '') {
        $filter[] = 'OUTLET_CODE = ' . $_POST['retail_code'];
    }
    //get outlet codes if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
    else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER') && $_POST['filter_type'] == 'By Retail Outlet Code') {
        $filter[] = "OUTLET_CODE IN (SELECT distinct s.outlet_code FROM stations s
    JOIN salesarea_station st ON s.id = st.station_id
    JOIN sales_areas       sa ON st.salesarea_id = sa.id
    JOIN user_division     ud ON sa.division_id = ud.division_id
WHERE
        ud.user_id = " . $_SESSION['user_id'] . "
    AND s.is_deleted = 0
    AND s.is_blocked = 0
    AND sa.is_deleted = 0
    AND sa.deactivate_status = 0
    AND ud.is_deleted = 0
    AND st.is_deleted = 0)";
    } else if ($role == 'DIVISIONAL ENGINEER' && $_POST['filter_type'] == 'By Retail Outlet Code') {
        $filter[] = "OUTLET_CODE IN (select distinct s.outlet_code from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0 and s.is_deleted=0)";
    }

    if ($_POST['division'] != '') {
        $sql = oci_parse($conn, "select name from divisions WHERE ID = " . $_POST['division'] . "");
        oci_execute($sql);
        $division = oci_fetch_assoc($sql);
        $filter[] = 'DIVISION_ID = ' . $_POST['division'];
    }
    //filters data on divisions
    else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER' || $role == 'DIVISIONAL ENGINEER') && $_POST['filter_type'] == 'By Division') {
        $filter[] = "DIVISION_ID IN (select distinct d.id from user_division ud, divisions d where ud.division_id=d.id and ud.user_id=$user_id and ud.is_deleted=0 and d.is_deleted=0)";
    }

    if ($_POST['sales_area'] != '') {
        $sql = oci_parse($conn, "select name from SALES_AREAS WHERE ID = " . $_POST['sales_area'] . "");
        oci_execute($sql);
        $sales_area = oci_fetch_assoc($sql);
        $filter[] = 'SALESAREA_ID = ' . $_POST['sales_area'];
    }
    //filters data on sales areas
    else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER' || $role == 'DIVISIONAL ENGINEER') && $_POST['filter_type'] == 'By Sales Area') {
        $filter[] = "SALESAREA_ID IN (select distinct s.id from sales_areas s, salesarea_user su where su.salesarea_id=s.id and su.user_id= $user_id and su.is_deleted=0 and s.is_deleted=0)";
    }

    if ($_POST['user_name'] != '') {
        $sql = oci_parse($conn, "select USER_NAME from USERS WHERE ID = " . $_POST['user_name'] . "");
        oci_execute($sql);
        $user = oci_fetch_assoc($sql);
        if (empty($user)) {
            $sql = oci_parse($conn, "select USERS.USER_NAME from USERS join SALESAREA_USER on SALESAREA_USER.USER_ID=USERS.ID WHERE SALESAREA_USER.ID = " . $_POST['user_name'] . "");
            oci_execute($sql);
            $user = oci_fetch_assoc($sql);
        }
        $filter[] = 'USER_ID = ' . $_POST['user_name'];
    }
    //filters data on users
    else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER') && $_POST['filter_type'] == 'By User') {
        $filter[] = "USER_ID IN (select distinct u.id from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) and u.department_id=" . $department['DEPARTMENT_ID'] . ")";
    } else if ($role == 'DIVISIONAL ENGINEER' && $_POST['filter_type'] == 'By User') {
        $filter[] = 'USER_ID = ' . $user_id;
    }
} else {
    if (isset($_GET['from_date']) && $_GET['from_date'] != null && isset($_GET['to_date']) && $_GET['to_date']  != null) {
        $newFromDate = date('d-M-Y', strtotime($_GET['from_date']));
        $newToDate = date('d-M-Y', strtotime($_GET['to_date']));
        $filter[] = "FIR_REPORT.INSPECTION_DATE between '$newFromDate' and '$newToDate'";
    }

    if ($_GET['station'] != '') {
        $sql = oci_parse($conn, "select name from stations WHERE ID = " . $_GET['station'] . "");
        oci_execute($sql);
        $station = oci_fetch_assoc($sql);
        $filter[] = 'STATION_ID = ' . $_GET['station'];
    }
    //get station ids if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
    else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER') && $_GET['filter_type'] == 'By Station') {
        $filter[] = "STATION_ID IN (SELECT distinct s.id FROM stations s
        JOIN salesarea_station st ON s.id = st.station_id
        JOIN sales_areas       sa ON st.salesarea_id = sa.id
        JOIN user_division     ud ON sa.division_id = ud.division_id
    WHERE
            ud.user_id = " . $_SESSION['user_id'] . "
        AND s.is_deleted = 0
        AND s.is_blocked = 0
        AND sa.is_deleted = 0
        AND sa.deactivate_status = 0
        AND ud.is_deleted = 0
        AND st.is_deleted = 0)";
    } else if ($role == 'DIVISIONAL ENGINEER' && $_GET['filter_type'] == 'By Station') {
        $filter[] = "STATION_ID IN (select distinct s.id from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0 and s.is_deleted=0 and s.is_blocked=0)";
    }

    if ($_GET['retail_code'] != '') {
        $filter[] = 'OUTLET_CODE = ' . $_GET['retail_code'];
    }
    //get outlet codes if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
    else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER') && $_GET['filter_type'] == 'By Retail Outlet Code') {
        $filter[] = "OUTLET_CODE IN (SELECT distinct s.outlet_code FROM stations s
        JOIN salesarea_station st ON s.id = st.station_id
        JOIN sales_areas       sa ON st.salesarea_id = sa.id
        JOIN user_division     ud ON sa.division_id = ud.division_id
    WHERE
            ud.user_id = " . $_SESSION['user_id'] . "
        AND s.is_deleted = 0
        AND s.is_blocked = 0
        AND sa.is_deleted = 0
        AND sa.deactivate_status = 0
        AND ud.is_deleted = 0
        AND st.is_deleted = 0)";
    } else if ($role == 'DIVISIONAL ENGINEER' && $_GET['filter_type'] == 'By Retail Outlet Code') {
        $filter[] = "OUTLET_CODE IN (select distinct s.outlet_code from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0)";
    }

    if ($_GET['division'] != '') {
        $sql = oci_parse($conn, "select name from divisions WHERE ID = " . $_GET['division'] . "");
        oci_execute($sql);
        $division = oci_fetch_assoc($sql);
        $filter[] = 'DIVISION_ID = ' . $_GET['division'];
    }
    //filters data on divisions
    else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER' || $role == 'DIVISIONAL ENGINEER') && $_GET['filter_type'] == 'By Division') {
        $filter[] = "DIVISION_ID IN (select distinct d.id from user_division ud, divisions d where ud.division_id=d.id and ud.user_id=$user_id and ud.is_deleted=0 )";
    }

    if ($_GET['sales_area'] != '') {
        $sql = oci_parse($conn, "select name from SALES_AREAS WHERE ID = " . $_GET['sales_area'] . "");
        oci_execute($sql);
        $sales_area = oci_fetch_assoc($sql);
        $filter[] = 'SALESAREA_ID = ' . $_GET['sales_area'];
    }
    //filters data on sales areas
    else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER' || $role == 'DIVISIONAL ENGINEER') && $_GET['filter_type'] == 'By Sales Area') {
        $filter[] = "SALESAREA_ID IN (select distinct s.id from sales_areas s, salesarea_user su where su.salesarea_id=s.id and su.user_id= $user_id and su.is_deleted=0 and s.is_deleted=0)";
    }

    if ($_GET['user_name'] != '') {
        $sql = oci_parse($conn, "select USER_NAME from USERS WHERE ID = " . $_GET['user_name'] . "");
        oci_execute($sql);
        $user = oci_fetch_assoc($sql);
        if (empty($user)) {
            $sql = oci_parse($conn, "select USERS.USER_NAME from USERS join SALESAREA_USER on SALESAREA_USER.USER_ID=USERS.ID WHERE SALESAREA_USER.ID = " . $_GET['user_name'] . "");
            
            oci_execute($sql);
            $user = oci_fetch_assoc($sql);
        }
        $filter[] = 'USER_ID = ' . $_GET['user_name'];
    }
    //filters data on users
    else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER') && $_GET['filter_type'] == 'By User') {
        $filter[] = "USER_ID IN (select distinct u.id from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) and u.department_id=" . $department['DEPARTMENT_ID'] . ")";
    } else if ($role == 'DIVISIONAL ENGINEER' && $_GET['filter_type'] == 'By User') {
        $filter[] = 'USER_ID = ' . $user_id;
    }
}
/**************************************************Inspection QUERY****************************** */
/*if (empty($filter))
    $sql = oci_parse($conn, "select * from FIR_REPORT");
else
    $sql = oci_parse($conn, "select * from FIR_REPORT WHERE " . implode(' AND ', $filter) . "");*/

if (empty($filter))
    $sql = oci_parse($conn, "select * from FIR_REPORT order by inspection_date desc");
else
    $sql = oci_parse($conn, "select * from FIR_REPORT WHERE " . implode(' AND ', $filter) . " order by inspection_date desc");


$res = oci_execute($sql);
oci_fetch_all($sql, $inspections, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

/******************************RESPOSIBILITY PROCESSING*********************************************** */
$inspection_ids = array();
foreach ($inspections as $key => $inspection) {
    array_push($inspection_ids, $inspection['FIR_INSPECTION_ID']);
}

$sql = oci_parse($conn, "select ap.INSPECTION_ID,a.PSO_DEALER_RESPONSIBILITY,a.ANSWER_ID from ANSWER_POOL ap,answers a where a.answer_pool_id=ap.answer_pool_id and ap.INSPECTION_TYPE_ID=" . $inspection_type_id . " and ap.INSPECTION_ID IN (" . implode(',', $inspection_ids) . ") and a.PSO_DEALER_RESPONSIBILITY is not null order by ap.INSPECTION_ID");
$res = oci_execute($sql);
oci_fetch_all($sql, $answers, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    $response = array();
    $response['inspections'] = count($inspections);
    foreach ($inspections as $key => $inspection) {
        $response['rows'] .= "<tr><td>" . $inspection['NAME'] . "</td><td>" . $inspection['OUTLET_CODE'] . "</td><td>" . $inspection['USER_NAME'] . "<td>" . date("d-m-Y", strtotime($inspection['INSPECTION_DATE'])) . " " . $inspection['INSPECTION_TIME'] . "</td><td><a class='btn btn-primary' href='fir_inspection.php?inspection_id=$inspection[FIR_INSPECTION_ID]&station=$inspection[NAME]&outlet_code=$inspection[OUTLET_CODE]&inspected_by=$inspection[USER_NAME]&date=$inspection[INSPECTION_DATE]&time=$inspection[INSPECTION_TIME]' target='_blank'> View Inspection</a></td></tr>";
    }
    echo json_encode($response);
    die;
}
/************************************************************EXCEL*************************************** */
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet;
$spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
///////////////////// Styling ///////////////////////

$heading = array(
    'font'  => array(
        'bold'  => true,
        //'color' => array('rgb' => 'FF0000'),
        'size'  => 10,
        'name'  => 'Arial'
    ),
);

$heading1 = array(
    'font'  => array(
        'bold'  => true,
        //'color' => array('rgb' => 'FF0000'),
        'size'  => 18,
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
        'size' => 7
    )
);

$styleArray2 = array(
    'font'  => array(
        'size' => 7
    )
);

$bgColor = array(
    'fill' => array(
        'fillType' => Fill::FILL_SOLID,
        'startColor' => array('rgb' => 'ffcc99')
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


$doneColor = array(
    'fill' => array(
        'fillType' => Fill::FILL_SOLID,
        'startColor' => array('rgb' => 'C6EFCE')
    ),
    'font'  => array(
        'color' => array('rgb' => '006100')
    )
);

$requiredColor = array(
    'fill' => array(
        'fillType' => Fill::FILL_SOLID,
        'startColor' => array('rgb' => 'FFC7CE')
    ),
    'font'  => array(
        'color' => array('rgb' => '9C0006')
    )
);

//======================= end of styling ===========================//

//========================= Main Sheet ==============================//

$spreadsheet->setActiveSheetIndex(0);
$spreadsheet->getActiveSheet()->setTitle('Summary');


$objDrawing = new Drawing();
$objDrawing->setName('pso');
$objDrawing->setDescription('pso_logo');
$objDrawing->setPath('logo_pso.jpg');
$spreadsheet->getActiveSheet()->mergeCells('A1:B4');
$spreadsheet->getActiveSheet()->getStyle('A1:B4')->applyFromArray($BStyle);
//set width, height
$objDrawing->setWidth(50);
$objDrawing->setHeight(80);
$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(25);

//title 
$spreadsheet->getActiveSheet()->SetCellValue('C1', 'FIR Consolidated Report');
$spreadsheet->getActiveSheet()->getStyle('C1:F1')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('C1:F1')->applyFromArray($heading1);
$spreadsheet->getActiveSheet()->getStyle('C1:F1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C1:F1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->mergeCells('C1:F4');
$spreadsheet->getActiveSheet()->getStyle('C1:F4')->applyFromArray($BStyle);

function ColumnDecrement($str)
{
    $index = strlen($str) - 1;
    $ord = ord($str[$index]);
    if ($ord > 65) {
        // The final character is still greater than A, decrement
        return substr($str, 0, $index) . chr($ord - 1);
    }
    if ($index > 0) {
        // Strip the final 2 characters and append a Z 
        return substr($str, 0, $index - 1) . 'Z';
    }
    // Can't be decremented
    return false;
}


$rowcount = 7;
$rowcount0 = 7;
$new = '';
$count = 0;
$temp = '';
$j = 0;
$k = 1;

//inspections table setup
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Period/Date:');

if ($_GET['from_date'] <> '' && $_GET['to_date'] <> '')
    $spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'From ' . $_GET['from_date'] . ' To ' . $_GET['to_date']);
else
    $spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, '');

$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':B' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('C' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':B' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'DE Name:');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $user['USER_NAME']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':B' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('C' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':B' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Retail Outlet Code');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $_GET['retail_code']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':B' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('C' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':B' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Retail Outlet Name:');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $station['NAME']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':B' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('C' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':B' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Division:');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $division['NAME']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':B' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('C' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':B' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Sales Area:');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $sales_area['NAME']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':B' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('C' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':B' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$inspecCell = $rowcount;
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'No. of Sites Visited');
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':B' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('C' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':B' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':B' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('C' . $rowcount0 . ':D' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':D' . $rowcount)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':D' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

$spreadsheet->getActiveSheet()->SetCellValue('C' . $inspecCell, count($inspections));

$rowcount = $rowcount + 3;

$spreadsheet->getActiveSheet()->SetCellValue('A15', 'Details of Site');
$spreadsheet->getActiveSheet()->mergeCells('A15:J15');

$spreadsheet->getActiveSheet()->getStyle('A15:J15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A15:J15')->applyFromArray($heading);
$spreadsheet->getActiveSheet()->getStyle('A15:J15')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A15:J15')->applyFromArray($BiStyle);

// $spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'S.#');
// $spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':A16');

// $spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'Site Name');
// $spreadsheet->getActiveSheet()->mergeCells('B' . $rowcount . ':B16');

// $spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Site Category');
// $spreadsheet->getActiveSheet()->mergeCells('C' . $rowcount . ':C16');

// $spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'Inspection Date');
// $spreadsheet->getActiveSheet()->mergeCells('D' . $rowcount . ':D16');

// $spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Issues related to PSO');
// $spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':E16');

// $spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, 'Issues related to Dealer');
// $spreadsheet->getActiveSheet()->mergeCells('F' . $rowcount . ':F16');
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'S.#');
$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':A16');

// Insert the new column 'DE' at the second position
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'DE');
$spreadsheet->getActiveSheet()->mergeCells('B' . $rowcount . ':B16');

$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Site Name');
$spreadsheet->getActiveSheet()->mergeCells('C' . $rowcount . ':C16');

$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'Site Category');
$spreadsheet->getActiveSheet()->mergeCells('D' . $rowcount . ':D16');


$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Outlet Code');
$spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':E16');

$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, 'Sales Area');
$spreadsheet->getActiveSheet()->mergeCells('F' . $rowcount . ':F16');

$spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, 'Division');
$spreadsheet->getActiveSheet()->mergeCells('G' . $rowcount . ':G16');

$spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount, 'Inspection Date');
$spreadsheet->getActiveSheet()->mergeCells('H' . $rowcount . ':H16');

// Column I: Issues related to PSO
$spreadsheet->getActiveSheet()->SetCellValue('I' . $rowcount, 'Issues related to PSO');
$spreadsheet->getActiveSheet()->mergeCells('I' . $rowcount . ':I16');

// Column J: Issues related to Dealer
$spreadsheet->getActiveSheet()->SetCellValue('J' . $rowcount, 'Issues related to Dealer');
$spreadsheet->getActiveSheet()->mergeCells('J' . $rowcount . ':J16');


$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(22);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(22);
$spreadsheet->getActiveSheet()->getRowDimension('16')->setRowHeight(25);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':J' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':J' . "$rowcount")->applyFromArray($heading);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':J' . "$rowcount")->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':J' . "$rowcount")->applyFromArray($BiStyle);

$rowcount = $rowcount + 1;
$rowsStartCount = $rowcount;

$i = 1;
    // $sqlDivision = oci_parse($conn, "SELECT
    //                 sa.name AS salesarea,
    //                 d.name  AS division
    //             FROM
    //                 sales_areas       sa,
    //                 salesarea_station ss,
    //                 divisions         d
    //             WHERE
    //                     sa.id = ss.salesarea_id
    //                 AND sa.division_id = d.id
    //                 AND sa.is_deleted = 0
    //                 AND ss.is_deleted = 0
    //                 AND d.is_deleted = 0
    //                 AND station_id IN (
    //                     SELECT
    //                         id
    //                     FROM
    //                         stations
    //                     WHERE
    //                         outlet_code = $inspection['OUTLET_CODE']
    //                 )");

    //             $resDivision = oci_execute($sqlDivision );
    //             $rowDivision = oci_fetch_row($sqlDivision );
    //             $division= $rowDivision[1];
    //             $salesarea=$rowDivision[0];

    $sqlDivision = oci_parse($conn, "
    SELECT
        sa.name AS salesarea,
        d.name AS division
    FROM
        sales_areas sa,
        salesarea_station ss,
        divisions d
    WHERE
        sa.id = ss.salesarea_id
        AND sa.division_id = d.id
        AND sa.is_deleted = 0
        AND ss.is_deleted = 0
        AND d.is_deleted = 0
        AND station_id IN (
            SELECT id
            FROM stations
            WHERE outlet_code = :outlet_code
        )
");

oci_bind_by_name($sqlDivision, ":outlet_code", $inspection['OUTLET_CODE']);

$resDivision = oci_execute($sqlDivision);
$rowDivision = oci_fetch_row($sqlDivision);

$division = $rowDivision[1] ?? null;
$salesarea = $rowDivision[0] ?? null;

foreach ($inspections as $key => $inspection) {
    $pso = 0;
    $dealer = 0;
    foreach ($answers as $key => $answer) {
        if ($inspection['FIR_INSPECTION_ID'] == $answer['INSPECTION_ID'] && strtolower($answer['PSO_DEALER_RESPONSIBILITY']) == 'pso responsibility')
            $pso++;
        else if ($inspection['FIR_INSPECTION_ID'] == $answer['INSPECTION_ID'] && strtolower($answer['PSO_DEALER_RESPONSIBILITY']) == 'dealer responsibility')
            $dealer++;
    }
    // $division= 0;
    // $salesarea=0;
    $spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $i);
    $spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, $inspection['USER_NAME']); // New DE column
    $spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $inspection['NAME']);
    $spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $inspection['OUTLET_CATEGORY']);
        // Insert new columns
    $spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $inspection['OUTLET_CODE']);
    $spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $salesarea);
    $spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, $division);

    $spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount, $inspection['INSPECTION_DATE']);
    $spreadsheet->getActiveSheet()->SetCellValue('I' . $rowcount, $pso);
    $spreadsheet->getActiveSheet()->SetCellValue('J' . $rowcount, $dealer);
    // $spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $inspection['INSPECTION_DATE']);
    // $spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $pso);
    // $spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, $dealer);

    //    //adding new code for outlet code, sales area and division
    //    $spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount, $inspection['OUTLET_CODE']);
    //    $spreadsheet->getActiveSheet()->SetCellValue('I' . $rowcount, $salesarea);
    //    $spreadsheet->getActiveSheet()->SetCellValue('J' . $rowcount, $division);


    $i++;
    $rowcount++;
}

$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':J' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':J' . $rowcount)->applyFromArray($BiStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':J' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':J' . $rowcount)->getAlignment()->setWrapText(true);
/********************************************Single inspection sheet********************************* */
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

foreach ($inspections as $key => $inspection) {
    $inspection_id = $inspection['FIR_INSPECTION_ID'];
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
    $heading = array(
        'font'  => array(
            'bold'  => true,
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
    $spreadsheet->createSheet($key + 1);
    $spreadsheet->setActiveSheetIndex($key + 1);
    $spreadsheet->getActiveSheet()->setTitle(preg_replace('/[^A-Za-z0-9\-]/', '', $inspection['NAME']));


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

    $spreadsheet->getActiveSheet()->mergeCells('D3:F3');
    $spreadsheet->getActiveSheet()->mergeCells('D4:F4');
    $spreadsheet->getActiveSheet()->getCell('D3')->setValue('FACILITIES INSPECTION REPORT');
    $spreadsheet->getActiveSheet()->getStyle('D3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $spreadsheet->getActiveSheet()->getStyle('D4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $spreadsheet->getActiveSheet()->getStyle('D3:D4')->applyFromArray($heading);

    $spreadsheet->getActiveSheet()->getCell('F2')->setValue('OPS-13A');
    $spreadsheet->getActiveSheet()->getStyle('F2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(8);
    $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(17);
    $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(16);
    $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(16);
    $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(16);
    $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(17);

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
    $spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $row_station_details[1]);
    $spreadsheet->getActiveSheet()->getStyle('F' . $rowcount)->applyFromArray($mediumFont);
    $spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->applyFromArray($styleArray);
    $spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->applyFromArray($mediumFont);

    $rowcount++;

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

    $spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'Outlet Type:');
    $spreadsheet->getActiveSheet()->mergeCells('C' . $rowcount . ':D' . $rowcount);
    $spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $row_station_details[2]);
    $spreadsheet->getActiveSheet()->getStyle('C' . $rowcount)->applyFromArray($mediumFont);
    $spreadsheet->getActiveSheet()->getStyle('B' . $rowcount)->applyFromArray($styleArray);
    $spreadsheet->getActiveSheet()->getStyle('B' . $rowcount)->applyFromArray($mediumFont);

    $rowcount++;
    $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcount)->applyFromArray($smallFont);

    $rowcount = $rowcount + 1;
    $rowcount1 = $rowcount;

    $spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount1, 'SR NO');
    $spreadsheet->getActiveSheet()->mergeCells('B' . $rowcount1 . ':C' . $rowcount1);
    $spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount1, 'GENERAL');
    $spreadsheet->getActiveSheet()->getStyle('B' . $rowcount1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    $spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount1, 'Y/N/NA');
    $spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount1, 'REMARKS');

    $spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount1, 'PSO RESPONSIBILITY/DEALER RESPONSIBILITY');
    $spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(42);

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
                // } else {
                //     $spreadsheet->getActiveSheet()->mergeCells('E' . $rowfirst . ':E' . $rowLast);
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

            $spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount11, 'Comments:');
            $spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount11 . ':F' . $rowcount11);


            $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount11)->applyFromArray($styleArray);
            $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount11)->applyFromArray($heading);

            $rowcount++;
        }
    }
    $rowcount = $rowcount - 1;

    $spreadsheet->getActiveSheet()->getStyle('A' . $row_general . ':F' . $rowcount)->applyFromArray($BStyle);
    $spreadsheet->getActiveSheet()->getStyle('A' . $row_general . ':F' . $rowcount)->applyFromArray($BiStyle);
    ///////////////////////////////////////////////////////////////////////////

    $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':F' . $rowcount)->getAlignment()->setWrapText(true);

    /////////////////////////////////////////////////////////////////////////	


    $rowcount = $rowcount + 3;
    $rowcount1 = $rowcount;


    $sql_nozzles2 = oci_parse($conn, "select n.name from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id where fdr.inspection_id=$inspection_id");
    $res_nozzles2 = oci_execute($sql_nozzles2);

    $sql_nozzles = oci_parse($conn, "select n.name,t.name from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id join tanks t on t.id = n.tank_id where fdr.inspection_id=$inspection_id");
    $res_nozzles = oci_execute($sql_nozzles);


    $sql_nozzles1 = oci_parse($conn, "select fdr.reading from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id where fdr.inspection_id=$inspection_id");
    $res_nozzles1 = oci_execute($sql_nozzles1);

    // $lettersArray = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');

    $col = 'A';

    $arraycount0 = 0;
    $headingarray = array();

    while ($row_nozzles2 = oci_fetch_row($sql_nozzles2)) {

        $headingarray[$arraycount0] = $col;

        $arraycount0++;
        $col++;
    }
     
    // echo "<pre>";
    // echo $arraycount0."<br>";
    // echo $headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount."<br>";
    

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
        $col = 'A';

        $rowheight = $rowcount + 1;


        $spreadsheet->getActiveSheet()->getStyle('A' . $rowheight . ':N' . $rowheight)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getRowDimension($rowheight)->setRowHeight(30);


        while ($row_nozzles = oci_fetch_row($sql_nozzles)) {
            $rowcount = $rowcount + 1;

            $row_nozzle_title = $row_nozzles[1] . ' - ' . $row_nozzles[0];

            $spreadsheet->getActiveSheet()->SetCellValue($col . $rowcount, $row_nozzle_title);
            $spreadsheet->getActiveSheet()->getStyle($lettersArray[$arraycount] . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);


            $rowcount2++;
            $arraycount++;
            $col++;
            $rowcount = $rowcount - 1;
        }

        $rowcount = $rowcount + 1;

        $spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount)->applyFromArray($BStyle);
        $spreadsheet->getActiveSheet()->getStyle($headingarray[0] . $rowcount . ':' . $headingarray[$headingarraylength] . $rowcount)->applyFromArray($BiStyle);


        $rowcount3 = 1;
        $arraycount2 = 0;
        $col = 'A';

        while ($row_nozzles1 = oci_fetch_row($sql_nozzles1)) {

            $rowcount = $rowcount + 1;

            $spreadsheet->getActiveSheet()->SetCellValue($col . $rowcount, $row_nozzles1[0]);
            $spreadsheet->getActiveSheet()->getStyle($lettersArray[$arraycount2] . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $rowcount3++;
            $arraycount2++;
            $col++;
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


    $spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':F' . $rowcountRemarksEnd);
    $spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $row1['REMARKS']);
    $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':F' . $rowcountRemarksEnd)->applyFromArray($BStyle);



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

    $spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    $rowcount++;

    $rowcountNew = $rowcount + 1;
    $spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':C' . $rowcountNew);
    $spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':F' . $rowcountNew);

    $rowcount++;

    $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BStyle);

    $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BStyle);
    $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BiStyle);

    $spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BStyle);

    $spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BStyle);
    $spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BiStyle);

    $rowcount++;

    $spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Sign/Stamp');
    $spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':C' . $rowcount);

    $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    $spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Outlet Sign/Stamp');
    $spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':F' . $rowcount);

    $spreadsheet->getActiveSheet()->getStyle('E' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);


    $rowcount++;
    $rowcountNew = $rowcount + 1;
    $spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':C' . $rowcountNew);
    $spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':F' . $rowcountNew);

    $rowcount++;

    $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BStyle);

    $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BStyle);
    $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount1 . ':C' . $rowcount)->applyFromArray($BiStyle);

    $spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BStyle);

    $spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BStyle);
    $spreadsheet->getActiveSheet()->getStyle('E' . $rowcount1 . ':F' . $rowcount)->applyFromArray($BiStyle);


    $spreadsheet->getActiveSheet()->getHeaderFooter()->setOddFooter('__________________________________________________________________________________________' . chr(
        13
    ) . 'Facilities Inspection Report                                                                                                                                Page &P of &N');
}

$spreadsheet->setActiveSheetIndex(0);

if (!isset($_GET['email'])) {
    header('Content-Type: application/octet-stream');
    header("Content-Disposition: attachment; filename=FIR Consolidated Report.xls");
    header("Pragma: no-cache");
    header("Expires: 0");
}

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
ob_start();
$objWriter->save('php://output');


if (isset($_GET['email'])) {

    $data = ob_get_contents();
    ob_end_clean();

    $to = $_GET['email'];

    $email->IsSMTP();
    $email->Timeout = 30;
    $email->SMTPAuth = false;
    $email->Host =  "172.16.4.58";
    $email->Port = 25;
    $email->Username = "INSPECTION@psopk.com";
    $email->Password = "System123";

    $email->SetFrom('INSPECTION@psopk.com', 'FIR Inspection'); //Name is optional
    $email->Subject   = 'FIR Consolidated Report';
    $email->Body      = 'PFA';
    $email->AddAddress($to);

    $email->addStringAttachment($data, 'FIR Consolidated Report.xls');



    if ($email->Send()) {
        echo "<script>alert('Mail Sent');</script>";
        echo "<script>window.close();</script>";
    } else {
        echo "Mail Failed";
    }
}
