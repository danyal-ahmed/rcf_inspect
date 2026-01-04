<?php
/*
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
*/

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


$filter = array();
//if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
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
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_REQUEST['filter_type'] == 'By Station') {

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
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_REQUEST['filter_type'] == 'By Retail Outlet Code') {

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
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'DIVISIONAL ENGINEER') && $_REQUEST['filter_type'] == 'By Division') {
        $division_string_final = "and d.ID IN (select distinct d.id from user_division ud, divisions d where ud.division_id=d.id and ud.user_id=$user_id and ud.is_deleted=0 )";
    }

    if (isset($_REQUEST['sales_area']) && $_REQUEST['sales_area'] != '') {
        $sql = oci_parse($conn, "select name from SALES_AREAS WHERE ID in ( " . $sales_area_string . ") ");
        oci_execute($sql);
        $sales_area = oci_fetch_assoc($sql);
        $sales_area_string_final = 'and ss.SALESAREA_ID in ( ' . $sales_area_string. ')';
    }
    //filters data on sales areas
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'DIVISIONAL ENGINEER') && $_REQUEST['filter_type'] == 'By Sales Area') {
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
    else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_REQUEST['filter_type'] == 'By User') {
        $user_name_string_final = "and u.ID IN (select distinct u.id from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) and u.department_id=" . $department['DEPARTMENT_ID'] . ")";
    } else if ($role == 'DIVISIONAL ENGINEER' && $_REQUEST['filter_type'] == 'By User') {
        $user_name_string_final = 'and u.ID = ' . $user_id;
    }
//}
/**************************************************Inspection QUERY****************************** */


$all_visited_stations = "
        select 
            distinct s.id as station_id
                   
            from  ucnvro_inspections i  
                join stations s on s.id = i.station_id
                join users u on u.id = i.user_id 
                join salesarea_station ss on ss.station_id = i.station_id 
                join sales_areas sa on sa.id = ss.salesarea_id 
                join divisions d on d.id = sa.division_id
            where 
                s.is_deleted = 0 
                and s.is_blocked = 0
                and ss.is_deleted = 0 
                and sa.is_deleted = 0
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
            group by s.id 
";

//echo $all_visited_stations;die;

$sales_area_string_here = '';
if($sales_area_string != '') {
    $sales_area_string_here = '  and sa.id in ('.$sales_area_string.') ';
}

$station_string_here = '';
if($station_string != '') {
    $station_string_here = '  and st.id in ('.$station_string.') ';
}

$retail_code_string_here = '';
if($retail_code_string != '') {
    $retail_code_string_here = "  and st.outlet_code in ('".$retail_code_string."') ";
}


$division_string_here = '';
if($division_string != '') {
    $division_string_here = '  and sa.division_id in ('.$division_string.') ';
}

$user_name_string_here = '';
if($user_name_string != '') {
    $user_name_string_here = '  and us.user_id in ('.$user_name_string.') ';
}

$get_distinct_stations_ids = "
    select distinct us.station_id from stations st
        inner join user_station us on st.id = us.station_id 
        left join salesarea_station ss on ss.station_id = st.id and ss.is_deleted = 0 
        left join sales_areas sa on sa.id = ss.salesarea_id and sa.is_deleted = 0         
    where st.is_deleted = 0 and us.is_deleted = 0 and st.status = 'UC' 
    $station_string_here  
    $retail_code_string_here 
    $sales_area_string_here
    $division_string_here  
    $user_name_string_here 
";

//echo $get_distinct_stations_ids;die;

if($retail_code_string != '') {
    $retail_code_string_here = "  and s.outlet_code in ('".$retail_code_string."') ";
}

if($division_string != '') {
    $division_string_here = '  and d.id in ('.$division_string.') ';
}

if($user_name_string != '') {
    $user_name_string = '  and u.id in ('.$user_name_string.') ';
}

if($sales_area_string != '') {
    $sales_area_string_here = '  and sa.id in ('.$sales_area_string.') ';
}

/*
$query = "
        select 
            distinct s.outlet_code, s.name as station_name, u.user_name, u.full_name as divisional_engineer, d.name as division_name, sa.name as sales_area_name, s.outlet_category
                   
            from stations s 
                    inner join salesarea_station ss on ss.station_id = s.id 
                    inner join sales_areas sa on sa.id = ss.salesarea_id
                    inner join divisions d on d.id = sa.division_id
                    inner join user_division ud ON ud.division_id = d.id
                    inner join user_station us on us.user_id= ud.user_id
                    inner join users u on u.id =  us.user_id and u.role_id = 49 
            where 
                    d.is_deleted = 0 
                and ud.is_deleted = 0 
                and us.is_deleted = 0
                and s.is_deleted = 0
                and s.is_blocked = 0
                and ss.is_deleted = 0  
                and sa.is_deleted = 0 
                and u.deactivate_status=0 

                $division_string_here 
                $user_name_string 

                and s.id in ( $get_distinct_stations_ids )

                $retail_code_string_here 
                $sales_area_string_here 
                and s.id not in ($all_visited_stations) 
            group by s.outlet_code, s.name, u.user_name, u.full_name, d.name, sa.name, s.outlet_category
            order by s.outlet_code, s.name, u.user_name, u.full_name, d.name, sa.name, s.outlet_category

";

*/
// $query = "
//         select 
//             distinct s.outlet_code, s.name as station_name, u.user_name, u.full_name as divisional_engineer, d.name as division_name, sa.name as sales_area_name, s.outlet_category
                   
//             from stations s 
//                     inner join user_station us on us.station_id= s.id and us.is_deleted = 0
//                     inner join users u on u.id =  us.user_id and u.role_id = 49 
//                     inner join user_division ud ON ud.user_id = u.id and ud.is_deleted = 0 
//                     inner join divisions d on d.id = ud.division_id and d.is_deleted = 0 
//                     left join salesarea_station ss on ss.station_id = s.id and ss.is_deleted = 0  
//                     left join sales_areas sa on sa.id = ss.salesarea_id and sa.is_deleted = 0 
//             where 
//                 s.is_deleted = 0
//                 and s.is_blocked = 0

//                 $division_string_here 
//                 $user_name_string 

//                 and s.id in ( $get_distinct_stations_ids )

//                 $retail_code_string_here 
//                 $sales_area_string_here 

//                 and s.id not in ($all_visited_stations) 
//             group by s.outlet_code, s.name, u.user_name, u.full_name, d.name, sa.name, s.outlet_category
//             order by s.outlet_code, s.name, u.user_name, u.full_name, d.name, sa.name, s.outlet_category

// ";
$query = "
        select 
            distinct s.id, s.outlet_code, s.name as station_name, u.user_name, u.full_name as divisional_engineer, d.name as division_name, sa.name as sales_area_name, s.outlet_category
                   
            from stations s 
                           inner join user_station us on us.station_id= s.id and us.is_deleted = 0
                           left join users u on u.id =  us.user_id and u.role_id = 49 

                            left join salesarea_station ss on ss.station_id = s.id and ss.is_deleted = 0  
                            left join sales_areas sa on sa.id = ss.salesarea_id and sa.is_deleted = 0 
                            left join divisions d on d.id = sa.division_id and d.is_deleted = 0 

            where 
                s.is_deleted = 0
                and s.is_blocked = 0

                $division_string_here 
                $user_name_string 

                and s.id in ( $get_distinct_stations_ids )

                $retail_code_string_here 
                $sales_area_string_here 
                and u.user_name is not null
                and s.id not in ($all_visited_stations)  

            group by s.id, s.outlet_code, s.name, u.user_name, u.full_name, d.name, sa.name, s.outlet_category
            order by s.outlet_code, s.name, u.user_name, u.full_name, d.name, sa.name, s.outlet_category

";
//// and d.name is not null 
//echo "and s.id in ( $get_distinct_stations_ids )";die;
//echo "and s.id not in ($all_visited_stations)   ";die;
// echo $query;die;

$sql = oci_parse($conn, $query);
$res = oci_execute($sql);
oci_fetch_all($sql, $inspections, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    $response = array();
    $response['rows'] = '';
    //$response['inspections'] = count($inspections);
    foreach ($inspections as $key => $inspection) {

       // $last_visit_date = '';
        // $sql5 = "SELECT *
        //             FROM (
        //                 SELECT *
        //                 FROM UCNVRO_REPORT
        //                 WHERE station_id = ".$inspection['ID']."
        //                 ORDER BY inspection_date DESC
        //             )
        //             WHERE ROWNUM = 1";
        // $sql5 = oci_parse($conn, $sql5);
        // $res5 = oci_execute($sql5);
        // while($res5 = oci_fetch_array($sql5)){	
        //     $last_visit_date = $res5['INSPECTION_DATE'];
        // }
        

        $response['rows'] .= "<tr><td>" . $inspection['USER_NAME'] . "</td><td>" . $inspection['DIVISION_NAME'] . "</td><td>" . $inspection['SALES_AREA_NAME'] . "</td><td>" . $inspection['STATION_NAME'] . "</td><td>" . $inspection['OUTLET_CODE'] . "</td><td>" . $inspection['OUTLET_CATEGORY'] . "</td></tr>";
        //<td>" . $last_visit_date . "</td>
        $all_outlet_codes[] = $inspection['OUTLET_CODE'];
    }
    if(isset($all_outlet_codes)){
        $response['inspections'] = count(array_unique($all_outlet_codes));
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
$spreadsheet->getActiveSheet()->setTitle('Zero Inspection Report UC');


$objDrawing = new Drawing();
$objDrawing->setName('pso');
$objDrawing->setDescription('pso_logo');
$objDrawing->setPath('logo_pso.jpg');
$objDrawing->setCoordinates('A1');
$spreadsheet->getActiveSheet()->mergeCells('A1:C5');
$spreadsheet->getActiveSheet()->getStyle('A1:C5')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A1:C5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A1:C5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$spreadsheet->getActiveSheet()->mergeCells('A13:H13');


//setOffsetX works properly
//setOffsetX works properly
$objDrawing->setOffsetX(100);
$objDrawing->setOffsetY(15);
//set width, height
$objDrawing->setWidth(50);
$objDrawing->setHeight(80);
$objDrawing->setWorksheet($spreadsheet->getActiveSheet());


$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(8);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(20);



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


$rowcount = 6;
$rowcount0 = 3;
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

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Name of NVRO:');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $station_string_display);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':C' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('D' . "$rowcount" . ':H' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':C' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':H' . "$rowcount")->applyFromArray($heading);
$rowcount++;

if(isset($_REQUEST['retail_code'])) {
    $retail_code_string_display = implode(",",$_REQUEST['retail_code']);
}

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Outlet Code');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $retail_code_string_display);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':C' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('D' . "$rowcount" . ':H' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':C' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':H' . "$rowcount")->applyFromArray($heading);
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
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $division_string_display);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':C' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('D' . "$rowcount" . ':H' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':C' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':H' . "$rowcount")->applyFromArray($heading);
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
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $sales_area_string_display);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':C' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('D' . "$rowcount" . ':H' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':C' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':H' . "$rowcount")->applyFromArray($heading);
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

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Divisional Engineer:');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $user_name_string_display);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':C' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('D' . "$rowcount" . ':H' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':C' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':H' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Date:');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'From '.$_GET['from_date'] . ' To ' . $_GET['to_date']);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':C' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('D' . "$rowcount" . ':H' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':C' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':H' . "$rowcount")->applyFromArray($heading);
$rowcount++;


foreach ($inspections as $key => $inspection) {
    $all_outlet_codes[] = $inspection['OUTLET_CODE'];
}
$no_of_inpsections = count(array_unique($all_outlet_codes));

$inspecCell = $rowcount;
$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'No. of Stations');
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':C' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('D' . "$rowcount" . ':H' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':C' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':H' . "$rowcount")->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':C' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('D' . $rowcount0 . ':H' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':H' . $rowcount)->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':H' . $rowcount)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

$spreadsheet->getActiveSheet()->SetCellValue('D' . $inspecCell, $no_of_inpsections);

$rowcount = $rowcount + 2;

/*
$spreadsheet->getActiveSheet()->getRowDimension(11)->setRowHeight(40);
$spreadsheet->getActiveSheet()->getRowDimension(12)->setRowHeight(60);
*/
$spreadsheet->getActiveSheet()->getRowDimension(13)->setRowHeight(60);

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'S.No');
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'DE');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Division');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'Sales Area');
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Station');
$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, 'Outlet Code');
$spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, 'Outlet Category');
$spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount, 'Last Visit Date');
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':H' . "$rowcount")->applyFromArray($heading);


$rowcount = $rowcount + 1;
$rowsStartCount = $rowcount;

$i = 1;
foreach ($inspections as $key => $inspection) {

    $last_visit_date = '';
    // $sql5 = "SELECT *
    //             FROM (
    //                 SELECT *
    //                 FROM UCNVRO_REPORT
    //                 WHERE station_id = ".$inspection['ID']."
    //                 ORDER BY inspection_date DESC
    //             )
    //             WHERE ROWNUM = 1";

    $sql5 =  "SELECT  inspection_date
                FROM (
                    SELECT *
                    FROM ucnvro_inspections
                    WHERE station_id = ".$inspection['ID']."
                     and inspection_date<'$newFromDate'
                    ORDER BY inspection_date DESC
                )
                WHERE ROWNUM = 1";
                
    $sql5 = oci_parse($conn, $sql5);
    $res5 = oci_execute($sql5);
    while($res5 = oci_fetch_array($sql5)){	
        $last_visit_date = $res5['INSPECTION_DATE'];
    }


    $spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $i);
    $spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, $inspection['USER_NAME']);
    $spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $inspection['DIVISION_NAME']);
    $spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $inspection['SALES_AREA_NAME']);
    $spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $inspection['STATION_NAME']);
    $spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $inspection['OUTLET_CODE']);
    $spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, $inspection['OUTLET_CATEGORY']);
    $spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount, $last_visit_date);
    $i++;
    $rowcount++;
}
//title 

$spreadsheet->getActiveSheet()->SetCellValue('D1', 'Zero Inspection Report - Under Construction');
$spreadsheet->getActiveSheet()->mergeCells('D1' . ':H5');
$spreadsheet->getActiveSheet()->getStyle('D1' . ':H5')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('D1' . ':H5')->applyFromArray($heading1);
$spreadsheet->getActiveSheet()->getStyle('D1' . ':H5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('D1' . ':H5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);


$rowcount = $rowcount - 1;

$spreadsheet->getActiveSheet()->getStyle('A6:H' . $rowcount)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:H' . $rowcount)->applyFromArray($BiStyle);



if (!isset($_GET['email'])) {
    header('Content-Type: application/octet-stream');
    header("Content-Disposition: attachment; filename=Zero Inspection Report - Under Construction.xls");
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
    //$email->Host = "172.16.4.37";
    $email->Host = "172.16.4.58";
    $email->Port = 25;
    $email->Username = "INSPECTION@psopk.com";
    $email->Password = "System123";

    $email->SetFrom('INSPECTION@psopk.com', 'UCNVRO Inspection'); //Name is optional
    $email->Subject   = 'Zero Inspection Report - Under Construction';
    $email->Body      = 'PFA';
    $email->AddAddress($to);

    $email->addStringAttachment($data, 'Zero Inspection Report - Under Construction.xls');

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

