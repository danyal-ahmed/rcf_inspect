<?php
session_start();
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
$query = oci_parse($conn, "select INSPECTION_TYPE_ID from INSPECTION_TYPE where INSPECTION_TYPE_NAME = 'Under Construction'");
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
        $filter[] = "UCNVRO_REPORT.INSPECTION_DATE between '$newFromDate' and '$newToDate'";
    }

    if ($_POST['station'] != '') {
        $sql = oci_parse($conn, "select name from stations WHERE ID = " . $_POST['station'] . "");
        oci_execute($sql);
        $station = oci_fetch_assoc($sql);
        $filter[] = 'STATION_ID = ' . $_POST['station'];
    }
    //get station ids if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_POST['filter_type'] == 'By Station') {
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
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_POST['filter_type'] == 'By Retail Outlet Code') {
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
        $filter[] = "OUTLET_CODE IN (select distinct s.outlet_code from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0)";
    }

    if ($_POST['division'] != '') {
        $sql = oci_parse($conn, "select name from divisions WHERE ID = " . $_POST['division'] . "");
        oci_execute($sql);
        $division = oci_fetch_assoc($sql);
        $filter[] = 'DIVISION_ID = ' . $_POST['division'];
    }
    //filters data on divisions
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'DIVISIONAL ENGINEER') && $_POST['filter_type'] == 'By Division') {
        $filter[] = "DIVISION_ID IN (select distinct d.id from user_division ud, divisions d where ud.division_id=d.id and ud.user_id=$user_id and ud.is_deleted=0 )";
    }

    if ($_POST['sales_area'] != '') {
        $sql = oci_parse($conn, "select name from SALES_AREAS WHERE ID = " . $_POST['sales_area'] . "");
        oci_execute($sql);
        $sales_area = oci_fetch_assoc($sql);
        $filter[] = 'SALESAREA_ID = ' . $_POST['sales_area'];
    }
    //filters data on sales areas
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'DIVISIONAL ENGINEER') && $_POST['filter_type'] == 'By Sales Area') {
        $filter[] = "SALESAREA_ID IN (select distinct s.id from sales_areas s, salesarea_user su where su.salesarea_id=s.id and su.user_id= $user_id and su.is_deleted=0)";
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
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_POST['filter_type'] == 'By User') {
        $filter[] = "USER_ID IN (select distinct u.id from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) and u.department_id=" . $department['DEPARTMENT_ID'] . ")";
    } else if ($role == 'DIVISIONAL ENGINEER' && $_POST['filter_type'] == 'By User') {
        $filter[] = 'USER_ID = ' . $user_id;
    }
} else {
    if (isset($_GET['from_date']) && $_GET['from_date'] != null && isset($_GET['to_date']) && $_GET['to_date']  != null) {
        $newFromDate = date('d-M-Y', strtotime($_GET['from_date']));
        $newToDate = date('d-M-Y', strtotime($_GET['to_date']));
        $filter[] = "UCNVRO_REPORT.INSPECTION_DATE between '$newFromDate' and '$newToDate'";
    }
    if ($_GET['station'] != '') {
        $sql = oci_parse($conn, "select name from stations WHERE ID = " . $_GET['station'] . "");
        oci_execute($sql);
        $station = oci_fetch_assoc($sql);
        $filter[] = 'STATION_ID = ' . $_GET['station'];
    }

    //get station ids if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_GET['filter_type'] == 'By Station') {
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
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_GET['filter_type'] == 'By Retail Outlet Code') {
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
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'DIVISIONAL ENGINEER') && $_GET['filter_type'] == 'By Division') {
        $filter[] = "DIVISION_ID IN (select distinct d.id from user_division ud, divisions d where ud.division_id=d.id and ud.user_id=$user_id and ud.is_deleted=0 )";
    }

    if ($_GET['sales_area'] != '') {
        $sql = oci_parse($conn, "select name from SALES_AREAS WHERE ID = " . $_GET['sales_area'] . "");
        oci_execute($sql);
        $sales_area = oci_fetch_assoc($sql);
        $filter[] = 'SALESAREA_ID = ' . $_GET['sales_area'];
    }
    //filters data on sales areas
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'DIVISIONAL ENGINEER') && $_GET['filter_type'] == 'By Sales Area') {
        $filter[] = "SALESAREA_ID IN (select distinct s.id from sales_areas s, salesarea_user su where su.salesarea_id=s.id and su.user_id= $user_id and su.is_deleted=0)";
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
    //filters data on sales areas
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_GET['filter_type'] == 'By User') {
        $filter[] = "USER_ID IN (select distinct u.id from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) and u.department_id=" . $department['DEPARTMENT_ID'] . ")";
    } else if ($role == 'DIVISIONAL ENGINEER' && $_GET['filter_type'] == 'By User') {
        $filter[] = 'USER_ID = ' . $user_id;
    }
}
/**************************************************Inspection QUERY****************************** */

/*if (empty($filter))
    $sql = oci_parse($conn, "select * from UCNVRO_REPORT");
else
    $sql = oci_parse($conn, "select * from UCNVRO_REPORT WHERE " . implode(' AND ', $filter) . "");*/
if (empty($filter))
    $sql = oci_parse($conn, "select * from UCNVRO_REPORT order by inspection_date desc");
else
    $sql = oci_parse($conn, "select * from UCNVRO_REPORT WHERE " . implode(' AND ', $filter) . " order by inspection_date desc");

//echo "select * from UCNVRO_REPORT WHERE " . implode(' AND ', $filter) . " order by inspection_date desc";die;
$res = oci_execute($sql);
oci_fetch_all($sql, $inspections, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    $response = array();
    $response['inspections'] = count($inspections);
    foreach ($inspections as $key => $inspection) {
        $response['rows'] .= "<tr><td>" . $inspection['NAME'] . "</td><td>" . $inspection['OUTLET_CODE'] . "</td><td>" . $inspection['USER_NAME'] . "<td>" . date("d-m-Y", strtotime($inspection['INSPECTION_DATE'])) . " " . $inspection['INSPECTION_TIME'] . "</td><td><a class='btn btn-primary' href='ucnvro_inspection.php?inspection_id=$inspection[UCNVRO_INSPECTION_ID]&station=$inspection[NAME]&outlet_code=$inspection[OUTLET_CODE]&inspected_by=$inspection[USER_NAME]&date=$inspection[INSPECTION_DATE]&time=$inspection[INSPECTION_TIME]' target='_blank'> View Inspection</a></td></tr>";
    }
    echo json_encode($response);
    die;
}

$inspection_ids = array();
foreach ($inspections as $key => $inspection) {
    array_push($inspection_ids, $inspection['UCNVRO_INSPECTION_ID']);
}
/*******************************************CATEGORIES PROCESSING***************************************** */

$sql = oci_parse($conn, "select qpc.QUESTION_POOL_CATEGORY_ID from QUESTION_POOL_CATEGORY qpc WHERE qpc.INSPECTION_TYPE_ID = " . $inspection_type_id . " and qpc.IS_DELETED=0 order by qpc.CATEGORY_NAME");
$res = oci_execute($sql);
oci_fetch_all($sql, $parentCatsids, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

$parentCats = array();
foreach ($parentCatsids as $key => $parentCatsid) {
    array_push($parentCats, $parentCatsid['QUESTION_POOL_CATEGORY_ID']);
}

$sql = oci_parse($conn, "select qps.SUBCATEGORY_NAME,qps.QUESTION_POOL_SUBCATEGORY_ID from QUESTION_POOL_SUBCATEGORY qps WHERE qps.QUESTION_POOL_CATEGORY_ID IN (" . implode(',', $parentCats) . ") and qps.IS_DELETED=0 order by qps.SUBCATEGORY_NAME");
$res = oci_execute($sql);
oci_fetch_all($sql, $cats, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

$subCatids = array();
foreach ($cats as $key => $cat) {
    array_push($subCatids, $cat['QUESTION_POOL_SUBCATEGORY_ID']);
}

$sql = oci_parse($conn, "select gq.GENERAL_QUESTION_ID,gq.QUESTION_NAME,qps.SUBCATEGORY_NAME from GENERAL_QUESTIONS gq,QUESTION_POOL_SUBCATEGORY qps WHERE gq.QUESTION_POOL_SUBCATEGORY_ID=qps.QUESTION_POOL_SUBCATEGORY_ID and gq.QUESTION_POOL_SUBCATEGORY_ID IN (" . implode(',', $subCatids) . ") and gq.IS_DISABLED=0");
$res = oci_execute($sql);
oci_fetch_all($sql, $questions, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

$questionIds = array();
foreach ($questions as $key => $question) {
    array_push($questionIds, $question['GENERAL_QUESTION_ID']);
}
$sql = oci_parse($conn, "select ap.INSPECTION_ID,q.question_name,a.*,qps.SUBCATEGORY_NAME,qpc.CATEGORY_NAME from ANSWER_POOL ap,general_questions q, answers a,QUESTION_POOL_SUBCATEGORY qps,QUESTION_POOL_CATEGORY qpc where q.general_question_id=a.general_question_id and a.answer_pool_id=ap.answer_pool_id and qps.QUESTION_POOL_SUBCATEGORY_ID=ap.QUESTION_POOL_SUBCATEGORY_ID and qps.QUESTION_POOL_CATEGORY_ID=qpc.QUESTION_POOL_CATEGORY_ID and ap.INSPECTION_TYPE_ID=" . $inspection_type_id . " and ap.INSPECTION_ID IN (" . implode(',', $inspection_ids) . ") and q.GENERAL_QUESTION_ID IN (" . implode(',', $questionIds) . ")");
$res = oci_execute($sql);
oci_fetch_all($sql, $answers, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

/************************************************************EXCEL*************************************** */
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet;
$spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;



///////////////////// Styling ///////////////////////

$font9 = array(
    'font'  => array(
        'size'  => 9
    ),
);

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
        'name'  => 'Calibri',
        'size' => 10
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
$spreadsheet->getActiveSheet()->setTitle('UCNVRO Business Report');


$objDrawing = new Drawing();
$objDrawing->setName('pso');
$objDrawing->setDescription('pso_logo');
$objDrawing->setPath('logo_pso.jpg');
$objDrawing->setCoordinates('A1');
$spreadsheet->getActiveSheet()->mergeCells('A1:D1');
$spreadsheet->getActiveSheet()->getStyle('A1:D1')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A1:D1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A1:D1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);


//setOffsetX works properly
//setOffsetX works properly
$objDrawing->setOffsetX(100);
$objDrawing->setOffsetY(15);
//set width, height
$objDrawing->setWidth(50);
$objDrawing->setHeight(80);
$objDrawing->setWorksheet($spreadsheet->getActiveSheet());


$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(8);
$spreadsheet->getActiveSheet()->getRowDimension('1')->setRowHeight(80);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(17);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(10);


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


$rowcount = 3;
$rowcount0 = 3;
$new = '';
$count = 0;
$temp = '';
$j = 0;
$k = 1;


// inspections table setup
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Name of NVRO:');
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $station['NAME']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('E' . "$rowcount" . ':G' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':G' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Outlet Code');
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $_GET['retail_code']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('E' . "$rowcount" . ':G' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':G' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Division:');
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $division['NAME']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('E' . "$rowcount" . ':G' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':G' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Sales Area:');
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $sales_area['NAME']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('E' . "$rowcount" . ':G' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':G' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Divisional Engineer:');
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $user['USER_NAME']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('E' . "$rowcount" . ':G' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':G' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Date:');
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'From '.$_GET['from_date'] . ' To ' . $_GET['to_date']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('E' . "$rowcount" . ':G' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':G' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$inspecCell = $rowcount;
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'No. of Inspections');
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':D' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('E' . "$rowcount" . ':G' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':D' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':G' . "$rowcount")->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':D' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('E' . $rowcount0 . ':G' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':G' . $rowcount)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':G' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

$spreadsheet->getActiveSheet()->SetCellValue('E' . $inspecCell, count($inspections));

$rowcount = $rowcount + 2;

$spreadsheet->getActiveSheet()->getRowDimension(11)->setRowHeight(40);
$spreadsheet->getActiveSheet()->getRowDimension(12)->setRowHeight(60);
$spreadsheet->getActiveSheet()->getRowDimension(13)->setRowHeight(60);

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'S.No');
$spreadsheet->getActiveSheet()->mergeCells('A' . $rowcount . ':A13');

// $spreadsheet->getActiveSheet()->getRowDimension(12)->setRowHeight(55);
// $spreadsheet->getActiveSheet()->getRowDimension(13)->setRowHeight(55);

$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'DE');
$spreadsheet->getActiveSheet()->mergeCells('B' . $rowcount . ':B13');

$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Visit Date');
$spreadsheet->getActiveSheet()->mergeCells('C' . $rowcount . ':C13');

$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'Visit Time');
$spreadsheet->getActiveSheet()->mergeCells('D' . $rowcount . ':D13');

$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Name of Retail Outlet');
$spreadsheet->getActiveSheet()->mergeCells('E' . $rowcount . ':E13');

$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, 'Location');
$spreadsheet->getActiveSheet()->mergeCells('F' . $rowcount . ':F13');

$spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, 'Category');
$spreadsheet->getActiveSheet()->mergeCells('G' . $rowcount . ':G13');

$spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount, 'Type');
$spreadsheet->getActiveSheet()->mergeCells('H' . $rowcount . ':H13');

$spreadsheet->getActiveSheet()->SetCellValue('I' . $rowcount, 'AR Status');
$spreadsheet->getActiveSheet()->mergeCells('I' . $rowcount . ':I13');

$spreadsheet->getActiveSheet()->SetCellValue('J' . $rowcount, 'AR #');
$spreadsheet->getActiveSheet()->mergeCells('J' . $rowcount . ':J13');

$spreadsheet->getActiveSheet()->SetCellValue('K' . $rowcount, 'C/W Start Date');
$spreadsheet->getActiveSheet()->mergeCells('K' . $rowcount . ':K13');

$spreadsheet->getActiveSheet()->SetCellValue('L' . $rowcount, 'C/W Expected Comp. Date');
$spreadsheet->getActiveSheet()->mergeCells('L' . $rowcount . ':L13');

$spreadsheet->getActiveSheet()->SetCellValue('L' . $rowcount, 'C/W Expected Comp. Date');
$spreadsheet->getActiveSheet()->mergeCells('L' . $rowcount . ':L13');

$lastColumn = 'L';
$lastColumn++;

foreach ($cats as $key => $cat) {
    $oldlastColumn = $lastColumn;
    $spreadsheet->getActiveSheet()->SetCellValue('' . $lastColumn . '' . $rowcount, $cat['SUBCATEGORY_NAME']);
    // $spreadsheet->getActiveSheet()->mergeCells('' . $lastColumn . '' . $rowcount . ':' . $lastColumn . '11');
    foreach ($questions as $key => $question) {
        if ($cat['SUBCATEGORY_NAME'] == $question['SUBCATEGORY_NAME']) {
            $spreadsheet->getActiveSheet()->SetCellValue('' . $lastColumn . '12', $question['QUESTION_NAME']);
            $spreadsheet->getActiveSheet()->mergeCells('' . $lastColumn . '12:' . $lastColumn . '13');
            $spreadsheet->getActiveSheet()->getStyle('' . $lastColumn . '12:' . $lastColumn . '13')->getAlignment()->setWrapText(true);
            $spreadsheet->getActiveSheet()->getStyle('' . $lastColumn . '12:' . $lastColumn . '13')->applyFromArray($bgColor);
            $spreadsheet->getActiveSheet()->getStyle('' . $lastColumn . '12:' . $lastColumn . '13')->applyFromArray($styleArray1);
            $lastColumn++;
        }
    }
    $civilWork = strtolower($cat['SUBCATEGORY_NAME']);
    if ($civilWork == 'civil works') {
        $spreadsheet->getActiveSheet()->SetCellValue('' . $lastColumn . '12', 'Overall CW (%)');
        $spreadsheet->getActiveSheet()->mergeCells('' . $lastColumn . '12:' . $lastColumn . '13');
        $spreadsheet->getActiveSheet()->getStyle('' . $lastColumn . '12:' . $lastColumn . '13')->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle('' . $lastColumn . '12:' . $lastColumn . '13')->applyFromArray($bgColor);
        $spreadsheet->getActiveSheet()->getStyle('' . $lastColumn . '12:' . $lastColumn . '13')->applyFromArray($styleArray1);
        $lastColumn++;
    }

    $col = $lastColumn;
    $colIndex = Coordinate::columnIndexFromString($col);
    $colIndex--;
    //$colIndex--;
    $col = Coordinate::stringFromColumnIndex($colIndex);


    $spreadsheet->getActiveSheet()->mergeCells($oldlastColumn . '11:' . $col . '11');
}



$spreadsheet->getActiveSheet()->SetCellValue('' . $lastColumn . '' . $rowcount, 'Over All Comp. Date');
$spreadsheet->getActiveSheet()->mergeCells('' . $lastColumn . '' . $rowcount . ':' . $lastColumn . '13');

$lastColumn++;
$spreadsheet->getActiveSheet()->SetCellValue('' . $lastColumn . '' . $rowcount, 'Overall Status of Site');
$spreadsheet->getActiveSheet()->mergeCells('' . $lastColumn . '' . $rowcount . ':' . $lastColumn . '13');

$lastColumn++;
$spreadsheet->getActiveSheet()->SetCellValue('' . $lastColumn . '' . $rowcount, 'Submission of Completion Docs along with HSE Checklist & Photographs');
$spreadsheet->getActiveSheet()->mergeCells('' . $lastColumn . '' . $rowcount . ':' . $lastColumn . '13');

$lastColumn++;
$spreadsheet->getActiveSheet()->SetCellValue('' . $lastColumn . '' . $rowcount, 'Remarks ');
$spreadsheet->getActiveSheet()->mergeCells('' . $lastColumn . '' . $rowcount . ':' . $lastColumn . '13');


$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':' . $lastColumn . '' . $rowcount)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':' . $lastColumn . '' . $rowcount)->applyFromArray($bgColor);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':' . $lastColumn . '' . $rowcount)->getAlignment()->setWrapText(true);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':' . $lastColumn . '13')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':' . $lastColumn . '13')->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':' . $lastColumn . '13')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount . ':' . $lastColumn . '13')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);



$rowcount = $rowcount + 3;
$rowsStartCount = $rowcount;

$i = 1;
foreach ($inspections as $key => $inspection) {
    $id = $inspection['UCNVRO_INSPECTION_ID'];

    $singleInspectionanswer = array_filter($answers, function ($v) use ($id) {
        return $v['INSPECTION_ID'] == $id;
    });


    $spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $i);
    $spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, $inspection['USER_NAME']);
    $spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $inspection['INSPECTION_DATE']);
    $spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $inspection['INSPECTION_TIME']);
    $spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $inspection['NAME']);
    $spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $inspection['LOCATION']);
    $spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, $inspection['OUTLET_CATEGORY']);
    $spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount, $inspection['STATION_TYPE']);
    $spreadsheet->getActiveSheet()->SetCellValue('I' . $rowcount, $inspection['AR_STATUS']);
    //color coding
    if ($inspection['AR_STATUS'] == 'Approved') {
        $spreadsheet->getActiveSheet()->getStyle('I' . $rowcount)->applyFromArray(array(
            // 'fill' => array(
            //     'fillType' => Fill::FILL_SOLID,
            //     'startColor' => array('rgb' => '8b8c79')
            // ),
            'font'  => array(
                'color' => array('rgb' => '63ba7a')
            )
        ));
    }
    $spreadsheet->getActiveSheet()->SetCellValue('J' . $rowcount, $inspection['AR_NUMBER']);
    $spreadsheet->getActiveSheet()->SetCellValue('K' . $rowcount, $inspection['CW_START_DATE']);
    $spreadsheet->getActiveSheet()->SetCellValue('L' . $rowcount, $inspection['CW_EXPECTED_COMP_DATE']);

    $dataColumn = 'L';
    $dataColumn++;
    foreach ($singleInspectionanswer as $key => $ans) {
        $questionName = $spreadsheet->getActiveSheet()->getCell($dataColumn . '12')->getValue();
        foreach ($singleInspectionanswer as $key1 => $ans1) {
            if ($ans1['QUESTION_NAME'] == $questionName)
                $ansArray = $ans1;
        }
        if ($questionName == 'Overall CW (%)') {
            $spreadsheet->getActiveSheet()->SetCellValue($dataColumn . $rowcount, number_format($inspection['OVERALL_CIVIL_WORK'], 2) . '%');
            $dataColumn++;
            $questionName = $spreadsheet->getActiveSheet()->getCell($dataColumn . '12')->getValue();
            foreach ($singleInspectionanswer as $key1 => $ans1) {
                if ($ans1['QUESTION_NAME'] == $questionName)
                    $ansArray = $ans1;
            }
            if ($ansArray['SUBCATEGORY_NAME'] == 'CIVIL WORKS') {
                $percentgae = '%';
                $ansVal = number_format($ansArray['ANSWER_VALUE'], 2);
            } else {
                $percentgae = '';
                $ansVal = $ansArray['ANSWER_VALUE'];
            }
            $spreadsheet->getActiveSheet()->SetCellValue($dataColumn . $rowcount, $ansVal . $percentgae);
        } else {
            if ($ansArray['SUBCATEGORY_NAME'] == 'CIVIL WORKS') {
                $percentgae = '%';
                $ansVal = number_format($ansArray['ANSWER_VALUE'], 2);
            } else {
                $percentgae = '';
                $ansVal = $ansArray['ANSWER_VALUE'];
            }
            $spreadsheet->getActiveSheet()->SetCellValue($dataColumn . $rowcount, $ansVal . $percentgae);
        }
        
        $questionName = removeSpecialChar($questionName);
        $cleanAns = removeSpecialChar($ansArray['ANSWER_VALUE']);
        // echo $questionName."<br>";
        //color codings
        if ($questionName == 'signage' && $cleanAns == 'done') {
            $spreadsheet->getActiveSheet()->getStyle($dataColumn . $rowcount)->applyFromArray(array(
                // 'fill' => array(
                //     'fillType' => Fill::FILL_SOLID,
                //     'startColor' => array('rgb' => 'C6EFCE')
                // ),
                'font'  => array(
                    'color' => array('rgb' => 'f50202')
                )
            ));
        }

        if (($questionName == 'monolithtower' || $questionName == 'monolith_tower') && $cleanAns == 'done') {
            $spreadsheet->getActiveSheet()->getStyle($dataColumn . $rowcount)->applyFromArray(array(
                // 'fill' => array(
                //     'fillType' => Fill::FILL_SOLID,
                //     'startColor' => array('rgb' => 'f2e06d')
                // ),
                'font'  => array(
                    'color' => array('rgb' => '097be6')
                )
            ));
        }

        if ($questionName == 'dus' && $cleanAns == 'done') {
            $spreadsheet->getActiveSheet()->getStyle($dataColumn . $rowcount)->applyFromArray(array(
                // 'fill' => array(
                //     'fillType' => Fill::FILL_SOLID,
                //     'startColor' => array('rgb' => 'f5e3dc')
                // ),
                'font'  => array(
                    'color' => array('rgb' => '2b05ff')
                )
            ));
        }

        if ($questionName == 'equips' && $cleanAns == 'done') {
            $spreadsheet->getActiveSheet()->getStyle($dataColumn . $rowcount)->applyFromArray(array(
                // 'fill' => array(
                //     'fillType' => Fill::FILL_SOLID,
                //     'startColor' => array('rgb' => 'dfdce6')
                // ),
                'font'  => array(
                    'color' => array('rgb' => 'a63305')
                )
            ));
        }

        if ($questionName == 'lease' && $cleanAns == 'registered') {
            $spreadsheet->getActiveSheet()->getStyle($dataColumn . $rowcount)->applyFromArray(array(
                // 'fill' => array(
                //     'fillType' => Fill::FILL_SOLID,
                //     'startColor' => array('rgb' => '1a282b')
                // ),
                'font'  => array(
                    'color' => array('rgb' => '026b25')
                )
            ));
        }

        if ($questionName == 'constsecurity' && $cleanAns == 'provided') {
            $spreadsheet->getActiveSheet()->getStyle($dataColumn . $rowcount)->applyFromArray(array(
                // 'fill' => array(
                //     'fillType' => Fill::FILL_SOLID,
                //     'startColor' => array('rgb' => 'e1eced')
                // ),
                'font'  => array(
                    'color' => array('rgb' => '7405f5')
                )
            ));
        }

        if ($questionName == 'dealershare' && $cleanAns == 'provided') {
            $spreadsheet->getActiveSheet()->getStyle($dataColumn . $rowcount)->applyFromArray(array(
                // 'fill' => array(
                //     'fillType' => Fill::FILL_SOLID,
                //     'startColor' => array('rgb' => '09e3dc')
                // ),
                'font'  => array(
                    'color' => array('rgb' => '03a1fc')
                )
            ));
        }

        if ($questionName == 'nocfromdco' && $cleanAns == 'available') {
            $spreadsheet->getActiveSheet()->getStyle($dataColumn . $rowcount)->applyFromArray(array(
                // 'fill' => array(
                //     'fillType' => Fill::FILL_SOLID,
                //     'startColor' => array('rgb' => '6ef067')
                // ),
                'font'  => array(
                    'color' => array('rgb' => 'ff5f03')
                )
            ));
        }

        if ($questionName == 'explosivelicense' && $cleanAns == 'tentativelyapproved') {
            $spreadsheet->getActiveSheet()->getStyle($dataColumn . $rowcount)->applyFromArray(array(
                // 'fill' => array(
                //     'fillType' => Fill::FILL_SOLID,
                //     'startColor' => array('rgb' => 'C6EFCE')
                // ),
                'font'  => array(
                    'color' => array('rgb' => 'd509e8')
                )
            ));
        }
        $dataColumn++;
    }

    $spreadsheet->getActiveSheet()->SetCellValue($dataColumn . $rowcount, $inspection['OVERALL_COMP_DATE']);
    $dataColumn++;
    $spreadsheet->getActiveSheet()->SetCellValue($dataColumn . $rowcount, $inspection['OVERALL_SITE_STATUS']);
    //color coding
    if ($inspection['OVERALL_SITE_STATUS'] == 'Completed and Completion Documents Submitted') {
        $spreadsheet->getActiveSheet()->getStyle($dataColumn . $rowcount)->applyFromArray(array(
            // 'fill' => array(
            //     'fillType' => Fill::FILL_SOLID,
            //     'startColor' => array('rgb' => 'f5f1eb')
            // ),
            'font'  => array(
                'color' => array('rgb' => 'f29202')
            )
        ));
    }
    $dataColumn++;
    $spreadsheet->getActiveSheet()->SetCellValue($dataColumn . $rowcount, $inspection['SUBMISSION_DOC']);
    $dataColumn++;
    $spreadsheet->getActiveSheet()->SetCellValue($dataColumn . $rowcount, $inspection['REMARKS']);

    $i++;
    $rowcount++;
}
//title 
$spreadsheet->getActiveSheet()->SetCellValue('E1', 'Progress Report of Under Construction New Vision Retail Outlets');
$spreadsheet->getActiveSheet()->mergeCells('E1' . ':' . $dataColumn . '1');
$spreadsheet->getActiveSheet()->getStyle('E1' . ':' . $dataColumn . '1')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('E1' . ':' . $dataColumn . '1')->applyFromArray($heading1);
$spreadsheet->getActiveSheet()->getStyle('E1' . ':' . $dataColumn . '1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('E1' . ':' . $dataColumn . '1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':' . $dataColumn . '' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':' . $dataColumn . '' . $rowcount)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':' . $dataColumn . '' . $rowcount)->applyFromArray($font9);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':' . $dataColumn . '' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowsStartCount . ':' . $dataColumn . '' . $rowcount)->getAlignment()->setWrapText(true);


if (!isset($_GET['email'])) {
    header('Content-Type: application/octet-stream');
    header("Content-Disposition: attachment; filename=UCNVRO Business Report.xls");
    header("Pragma: no-cache");
    header("Expires: 0");
}

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
ob_start();
$objWriter->save('php://output');

require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

$email = new PHPMailer\PHPMailer\PHPMailer(true);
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

    $email->SetFrom('INSPECTION@psopk.com', 'UCNVRO Inspection'); //Name is optional
    $email->Subject   = 'UCNVRO Business Report';
    $email->Body      = 'PFA';
    $email->AddAddress($to);

    $email->addStringAttachment($data, 'UCNVRO Business Report.xls');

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
function removeSpecialChar($string)
{
    $string = strtolower($string);
    $string = preg_replace('/[^\da-z ]/i', '', $string); // Removes special chars.
    $string = str_replace(' ', '', $string); // Replaces all spaces with underscore.
    return strtolower($string);
}

