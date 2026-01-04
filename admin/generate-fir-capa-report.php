<?php
/*
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
*/

ini_set('max_execution_time', -1); //unlimit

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
$division_string = '';
$sales_area_string = '';
$station_string = '';
$retail_code_string = '';
$user_name_string = '';
$user_name_string_display = '';

if(isset($_REQUEST['division'])) {
    $division_string = implode(', ',$_REQUEST['division']);
}
if(isset($_REQUEST['sales_area'])) {
    $sales_area_string = implode(', ',$_REQUEST['sales_area']);
}
if(isset($_REQUEST['station'])) {
    $station_string = implode(', ',$_REQUEST['station']);
}
if(isset($_REQUEST['retail_code'])) {
    $retail_code_string = implode("','",$_REQUEST['retail_code']);
}
if(isset($_REQUEST['user_name'])) {
    $user_name_string = implode(', ',$_REQUEST['user_name']);
    $user_name_string_display = implode(', ',$_REQUEST['user_name']);
}


$division_string_final = '';
$user_name_string_final = '';
$station_string_final = '';
$retail_code_string_final = '';
$date_string_final = '';
$sales_area_string_final = '';


$filter = array();

if (isset($_REQUEST['from_date']) && $_REQUEST['from_date'] != null && isset($_REQUEST['to_date']) && $_REQUEST['to_date']  != null) {
    $newFromDate = date('d-M-Y', strtotime($_REQUEST['from_date']));
    $newToDate = date('d-M-Y', strtotime($_REQUEST['to_date']));

    $date_string_final = "and i.INSPECTION_DATE between '$newFromDate' and '$newToDate'";
}

if (isset($_REQUEST['station']) && $_REQUEST['station'] != '') {
    $sql = oci_parse($conn, "select name from stations WHERE ID in ( " . $station_string . ") ");
    oci_execute($sql);
    $station = oci_fetch_assoc($sql);

    $station_string_final = 'and s.ID in ('.$station_string.')';
}
//get station ids if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER') && $_REQUEST['filter_type'] == 'By Station') {

    $station_string_final = "and s.ID IN (SELECT distinct s.id FROM stations s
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

} else if ($role == 'DIVISIONAL ENGINEER' && $_REQUEST['filter_type'] == 'By Station') {
    $station_string_final = "and s.ID IN (select distinct s.id from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0 and s.is_deleted=0 and s.is_blocked=0)";
}



if (isset($_REQUEST['retail_code']) && $_REQUEST['retail_code'] != '') {
    $retail_code_string_final = "and s.OUTLET_CODE in ('".$retail_code_string."')";
}
//get outlet codes if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER') && $_REQUEST['filter_type'] == 'By Retail Outlet Code') {

$retail_code_string_final = "and s.OUTLET_CODE IN (SELECT distinct s.outlet_code FROM stations s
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

} else if ($role == 'DIVISIONAL ENGINEER' && $_REQUEST['filter_type'] == 'By Retail Outlet Code') {

    $retail_code_string_final = "and s.OUTLET_CODE IN (select distinct s.outlet_code from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0)";
}

if (isset($_REQUEST['division']) && $_REQUEST['division'] != '') {
    $sql = oci_parse($conn, "select name from divisions WHERE ID in ( " . $division_string . ") ");
    oci_execute($sql);
    $division = oci_fetch_assoc($sql);

    $division_string_final = 'and d.ID in ( ' . $division_string.')';

}
//filters data on divisions
else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER' || $role == 'DIVISIONAL ENGINEER') && $_REQUEST['filter_type'] == 'By Division') {
    $division_string_final = "and d.ID IN (select distinct d.id from user_division ud, divisions d where ud.division_id=d.id and ud.user_id=$user_id and ud.is_deleted=0 )";
}

if (isset($_REQUEST['sales_area']) && $_REQUEST['sales_area'] != '') {
    $sql = oci_parse($conn, "select name from SALES_AREAS WHERE ID in ( " . $sales_area_string . ") ");
    oci_execute($sql);
    $sales_area = oci_fetch_assoc($sql);

    $sales_area_string_final = 'and ss.SALESAREA_ID in ( ' . $sales_area_string. ')';
}
//filters data on sales areas
else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER' || $role == 'DIVISIONAL ENGINEER') && $_REQUEST['filter_type'] == 'By Sales Area') {
    $sales_area_string_final = "and ss.SALESAREA_ID IN (select distinct s.id from sales_areas s, salesarea_user su where su.salesarea_id=s.id and su.user_id= $user_id and su.is_deleted=0)";
}

if (isset($_REQUEST['user_name']) && $_REQUEST['user_name'] != '') {
    $sql = oci_parse($conn, "select USER_NAME from USERS WHERE ID in ( " . $user_name_string . ") ");
    oci_execute($sql);
    $user = oci_fetch_assoc($sql);
    if (empty($user)) {
        $sql = oci_parse($conn, "select USERS.USER_NAME from USERS join SALESAREA_USER on SALESAREA_USER.USER_ID=USERS.ID WHERE SALESAREA_USER.ID in (".$user_name_string.") ");
        oci_execute($sql);
        $user = oci_fetch_assoc($sql);
    }

    $user_name_string_final = 'and u.ID in (' . $user_name_string .')';
}
//filters data on users
else if (($role == 'GM/DGM' || $role == 'ZONAL MANAGER') && $_REQUEST['filter_type'] == 'By User') {
    $user_name_string_final = "and u.ID IN (select distinct u.id from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) and u.department_id=" . $department['DEPARTMENT_ID'] . ")";
} else if ($role == 'DIVISIONAL ENGINEER' && $_REQUEST['filter_type'] == 'By User') {
    $user_name_string_final = 'and u.ID = ' . $user_id;
}

/**************************************************Inspection QUERY****************************** */
$sql = "
        select 
            i.*, s.*, u.user_name                    
                   
            from  fir_inspections i  
                join stations s on s.id = i.station_id
                join users u on u.id = i.user_id 
                left join salesarea_station ss on (ss.station_id = i.station_id and ss.is_deleted = 0 )
                left join sales_areas sa on (sa.id = ss.salesarea_id and sa.is_deleted = 0)
                left join divisions d on d.id = sa.division_id
            where 
                s.is_deleted = 0 
                and s.is_blocked = 0
                and i.is_deleted = 0 
                and i.is_blocked = 0 
                and u.is_deleted = 0
                and u.deactivate_status=0 
                and u.role_id = 49 
                $division_string_final 
                $user_name_string_final
                $station_string_final 
                $retail_code_string_final 
                $date_string_final
                $sales_area_string_final 
            order by i.inspection_date desc  
";
$sql = oci_parse($conn, $sql);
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


$colors = array("bdd7ee", "dbdbdb", "b4c6e7", "f4b084", "aeaaaa", "9bc2e6", "c6e0b4", "8497b0", "c9c9c9", "ffe699");
foreach($colors as $value){
    $bgcolors_all[] = array(
        'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => $value)
        )
    );
}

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
$spreadsheet->getActiveSheet()->SetCellValue('C1', 'FIR CAPA Report');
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



// inspections table setup
$station_string_display = '';
if($station_string != '') {
    $sql = oci_parse($conn, "select name from stations WHERE id in ($station_string) order by name ");
    $res = oci_execute($sql);
    while($row = oci_fetch_array($sql)){	
       $station_string_display .= $row['NAME'].", ";
    }
    $station_string_display = substr($station_string_display, 0, -2);
}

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


$user_name_string_display = '';
if($user_name_string != '') {
    $sql = oci_parse($conn, "select full_name from users WHERE 1=1 and id in ($user_name_string) order by full_name ");
    $res = oci_execute($sql);
    while($row = oci_fetch_array($sql)){	
       $user_name_string_display .= $row['FULL_NAME'].", ";
    }
    $user_name_string_display = substr($user_name_string_display, 0, -2);
}


$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'DE Name:');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $user_name_string_display);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':B' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('C' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':B' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->applyFromArray($heading);
$rowcount++;

if(isset($_REQUEST['retail_code'])) {
    $retail_code_string_display = implode(",",$_REQUEST['retail_code']);
}

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Retail Outlet Code');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $retail_code_string_display);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':B' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('C' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':B' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Retail Outlet Name:');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $station_string_display);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':B' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('C' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':B' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$division_string_display = '';
if($division_string != '') {
    $sql = oci_parse($conn, "select name from divisions WHERE id in ($division_string) order by name ");
    $res = oci_execute($sql);
    while($row = oci_fetch_array($sql)){	
       $division_string_display .= $row['NAME'].", ";
    }
    $division_string_display = substr($division_string_display, 0, -2);
}

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Division:');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $division_string_display);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':B' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('C' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':B' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$sales_area_string_display = '';
if($sales_area_string != '') {
    $sql = oci_parse($conn, "select name from sales_areas WHERE 1=1 and id in ($sales_area_string) order by name ");
    $res = oci_execute($sql);
    while($row = oci_fetch_array($sql)){	
       $sales_area_string_display .= $row['NAME'].", ";
    }
    $sales_area_string_display = substr($sales_area_string_display, 0, -2);
}

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Sales Area:');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $sales_area_string_display);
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



$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'S.no');
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'Retail Outlet Name');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Date of Last Visit');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'Division');
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Divisional Engineer');
$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, 'Category');
$spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, 'Question');
$spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount, 'Sub Category');
$spreadsheet->getActiveSheet()->SetCellValue('I' . $rowcount, 'Observation');
$spreadsheet->getActiveSheet()->SetCellValue('J' . $rowcount, 'Responsibility');
$spreadsheet->getActiveSheet()->SetCellValue('K' . $rowcount, 'Status');

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(5);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(70);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(70);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(10);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':K' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':K' . "$rowcount")->applyFromArray($heading);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':K' . "$rowcount")->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':K' . "$rowcount")->applyFromArray($BiStyle);

$rowcount = $rowcount + 1;
$rowsStartCount = $rowcount;

$color_counter = 0;
$i = 1;
foreach ($inspections as $key => $inspection) {

    // get division name
    //$query = oci_parse($conn, "select d.name from user_division ud, divisions d where ud.division_id=d.id and ud.user_id=" . $inspection['USER_ID'] . " and ud.is_deleted=0 and d.is_deleted=0");
    $query = oci_parse($conn, "select c.name from 
                                salesarea_station a
                                    inner join sales_areas b on a.salesarea_id = b.id 
                                    inner join divisions c on c.id = b.division_id 
                                where 

                                 a.station_id=" . $inspection['STATION_ID'] . " and a.is_deleted=0 and b.is_deleted=0 and c.is_deleted = 0");
    $result = oci_execute($query);
    $row = oci_fetch_row($query);
    $division_name = $row[0];

    $inspection_id = $inspection['FIR_INSPECTION_ID'];
    $sqlStation = oci_parse($conn, "select s.name,s.outlet_code from fir_inspections m, stations s where m.station_id=s.id and m.fir_inspection_id=$inspection_id");
    $resStation = oci_execute($sqlStation);
    $rowStation = oci_fetch_row($sqlStation);
    $station = $rowStation[0];
    $outlet_code = $rowStation[1];

    $sqlUser = oci_parse($conn, "select u.user_name,u.full_name from fir_inspections m, users u where m.user_id=u.id and m.fir_inspection_id=$inspection_id");
    $resUser = oci_execute($sqlUser);
    $rowUser = oci_fetch_row($sqlUser);
    $inspected_by = $rowUser[1];

    $sqlDateTime = oci_parse($conn, "select inspection_date,inspection_time from fir_inspections where fir_inspection_id=$inspection_id");
    $resDateTime = oci_execute($sqlDateTime);
    $rowDateTime = oci_fetch_row($sqlDateTime);
    $date = $rowDateTime[0];
    $time = $rowDateTime[1];

    $main_date = date('d-m-Y', strtotime($date));



    $spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $i);
    $spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, $inspection['NAME']);
    $spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $inspection['INSPECTION_DATE']);
    $spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $division_name);
    $spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $inspected_by);
    $spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $inspection['OUTLET_CATEGORY']);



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


    if(isset($bgcolors_all[$color_counter])) {
        $bgcolor_here = $bgcolors_all[$color_counter];
        $color_counter++;
    }
    else{
        $color_counter = 0;
    }


    while ($row_answer_pool = oci_fetch_array($sql_answer_pool)) {
        $subcategory = oci_parse($conn, "select * from question_pool_subcategory where 
	    question_pool_subcategory_id=$row_answer_pool[QUESTION_POOL_SUBCATEGORY_ID] and is_deleted=0");
        $res_subcategory = oci_execute($subcategory);
        $row_subcategory = oci_fetch_row($subcategory);

        $subcategory_check = oci_parse($conn, "select count(*) from general_questions q, answers a where a.general_question_id=q.general_question_id and a.answer_pool_id = $row_answer_pool[ANSWER_POOL_ID] and q.question_pool_subcategory_id=$row_subcategory[0] and (a.answer_value = 'NO') ");
        $res_subcategory_check = oci_execute($subcategory_check);
        $row_subcategory_check = oci_fetch_row($subcategory_check);
        
        //echo "--------------- ".$row_subcategory_check[0].'<br>';
        
        if ($row_subcategory_check[0] > 0) {




            $spreadsheet->getActiveSheet()->getCell('H' . $rowcount)->setValue($row_subcategory[1]);

            $sql_answers = oci_parse($conn, "select q.question_name,a.answer_value, q.risk_status, a.pso_dealer_responsibility, a.is_complied from general_questions q, answers a 
	        where q.general_question_id=a.general_question_id and a.answer_pool_id=$row_answer_pool[ANSWER_POOL_ID]  and (a.answer_value = 'NO') " );
            
            $res_answers = oci_execute($sql_answers);
            $rowcountRemarks = $rowcount + 1;
            $count = 1;

            $numrows = oci_fetch_all($sql_answers, $res);
            $rowLast = $rowcount + $numrows;
            $rowfirst = $rowcount + 1;

            $res_answers1 = oci_execute($sql_answers);


            $subcategory_row_counter = 1;

            while ($row_answers = oci_fetch_row($sql_answers)) {



                if($subcategory_row_counter == 1) {
                    $subcategory_first_row = $rowcount;
                }
    
                if($numrows > 1 && $subcategory_row_counter == $numrows){
                    //echo "--------".$subcategory_row_counter."-----".$numrows."<br>";
                    $subcategory_last_row = $rowcount;
                }
    

                $spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, $row_answers[0]);
                $spreadsheet->getActiveSheet()->getCell('H' . $rowcount)->setValue($row_subcategory[1]);
                $spreadsheet->getActiveSheet()->SetCellValue('I' . $rowcount, trim($row_answer_pool['COMMENTS']));
                $spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':K' . $rowcount)->applyFromArray($bgcolor_here);

                $respoinsibility = $row_answers['3'];
                if ($respoinsibility == 'PSO RESPONSIBILITY') {
                    $respoinsibility = 'Company';
                } elseif ($respoinsibility == 'DEALER RESPONSIBILITY') {
                    $respoinsibility = 'Dealer';
                }

                $spreadsheet->getActiveSheet()->SetCellValue('J' . $rowcount, $respoinsibility);

                $is_complied = $row_answers['4'];
                if ($is_complied == 1) {
                    $is_complied = 'Done';
                } elseif ($is_complied == '0') {
                    $is_complied = 'Pending';
                }



                $spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, $inspection['NAME']);
                $spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $inspection['INSPECTION_DATE']);
                $spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $division_name);
                $spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $inspected_by);
                $spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $inspection['OUTLET_CATEGORY']);
                $spreadsheet->getActiveSheet()->SetCellValue('K' . $rowcount, $is_complied);

                $count++;
                $srNo++;

                $rowcount++;

                $subcategory_row_counter++;


                if($numrows > 1 && isset($subcategory_last_row)) {

                   if($subcategory_first_row < $subcategory_last_row) {
                    //echo "-----------".$subcategory_first_row."-----".$subcategory_last_row."<br>";
                    $spreadsheet->getActiveSheet()->mergeCells('I' . $subcategory_first_row . ':I' . $subcategory_last_row);
                    $spreadsheet->getActiveSheet()->getStyle('I' . $subcategory_first_row . ':I' . $subcategory_last_row)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                   }
                }
    
            }

        }
    }

    $i++;
}

//die;

$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':K' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':K' . $rowcount)->applyFromArray($BiStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':K' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':K' . $rowcount)->getAlignment()->setWrapText(true);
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



$spreadsheet->setActiveSheetIndex(0);

if (!isset($_GET['email'])) {
    header('Content-Type: application/octet-stream');
    header("Content-Disposition: attachment; filename=FIR CAPA Report.xls");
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
    $email->Host = "172.16.4.37";
    $email->Port = 25;
    $email->Username = "INSPECTION@psopk.com";
    $email->Password = "System123";

    $email->SetFrom('INSPECTION@psopk.com', 'FIR Inspection'); //Name is optional
    $email->Subject   = 'FIR Consolidated Report';
    $email->Body      = 'PFA';
    $email->AddAddress($to);

    $email->addStringAttachment($data, 'FIR Consolidated Report.xls');

    $email->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );


    if ($email->Send()) {
        echo "<script>alert('Mail Sent');</script>";
        echo "<script>window.close();</script>";
    } else {
        echo "Mail Failed";
    }
}
