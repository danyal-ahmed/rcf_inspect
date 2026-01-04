<?php


ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);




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
$division_string = '';
$sales_area_string = '';
$station_string = '';
$retail_code_string = '';
$user_name_string = '';
$cost_element_string = '';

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
}
if(isset($_REQUEST['cost_element'])) {
    $cost_element_string = implode(', ',$_REQUEST['cost_element']);
}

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


$get_distinct_stations_ids = "
    select distinct us.station_id from stations st
        inner join user_station us on st.id = us.station_id 
        left join salesarea_station ss on ss.station_id = st.id and ss.is_deleted = 0 
        left join sales_areas sa on sa.id = ss.salesarea_id and sa.is_deleted = 0         
    where st.is_deleted = 0 and us.is_deleted = 0 and st.status is NULL 
    $station_string_here  
    $retail_code_string_here 
    $sales_area_string_here
    $division_string_here  
";

//echo $get_distinct_stations_ids;die;

/*
$res = oci_execute($sql);
while($row = oci_fetch_array($sql)){	
   $station_ids[] = $row['STATION_ID'];

}

$stations_ids_string = '';
if(isset($station_ids)) {
    $stations_ids_string = implode(', ',$station_ids);
    $stations_ids_string = 'and s.id in ('.$stations_ids_string.')';
}
*/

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

$cost_element_string_here = '';
if($cost_element_string != '') {
    $cost_element_string_here = '  and sn.element_code in ('.$cost_element_string.') ';
}

$all_station_ids = "
        select 
            distinct s.id as station_id 
                   
            from stations s 
                    inner join user_station us on us.station_id= s.id and us.is_deleted = 0
                    inner join users u on u.id =  us.user_id and u.role_id = 49 
                    inner join user_division ud ON ud.user_id = u.id and ud.is_deleted = 0 
                    inner join divisions d on d.id = ud.division_id and d.is_deleted = 0 
                    left join salesarea_station ss on ss.station_id = s.id and ss.is_deleted = 0  
                    left join sales_areas sa on sa.id = ss.salesarea_id and sa.is_deleted = 0 
            where 
                    s.is_deleted = 0
                and s.is_blocked = 0

                $division_string_here 
                 
                and s.id in ($get_distinct_stations_ids)
                $retail_code_string_here 
            group by s.id

";
//echo $all_station_ids;die;
/*
//echo $query;die;
$query = oci_parse($conn, $query);

unset($station_ids);
$res = oci_execute($query);
while($row = oci_fetch_array($query)){	
   $station_ids[] = $row['ID'];
}


$stations_ids_string = '';
if(isset($station_ids)) {
    $stations_ids_string = implode(', ',$station_ids);
    $stations_ids_string = ' and s.id in ('.$stations_ids_string.')';
}
*/

$newFromDate = date('d-M-Y', strtotime($_REQUEST['from_date']));
$newToDate = date('d-M-Y', strtotime($_REQUEST['to_date']));
$date_string = " and se.cost_date between '$newFromDate' and '$newToDate'";

/*
$query = "select b.name, a.* from historicalsapcode a, stations b where a.station_id = b.id where $stations_ids_string $date_string ";
$query = "SELECT *
            FROM stations s
            INNER JOIN historicalsapcode hs ON s.id = hs.station_id
            INNER JOIN sap_cost_elements se ON s.cost_center_id = se.cost_center_id
          where $stations_ids_string $date_string 
        ";
*/
/*
$query = "

  WITH latest_historicalsapcode AS (
            SELECT station_id, update_date, old_sap_code,
                ROW_NUMBER() OVER (PARTITION BY station_id ORDER BY update_date DESC) AS rn
            FROM historicalsapcode
        )
        SELECT distinct s.name, hs.old_sap_code, s.cost_center, se.cost_center_name, se.element_code, sn.element_name, se.cost_date, se.amount
        FROM stations s
        INNER JOIN sap_cost_elements se ON TO_NUMBER(s.cost_center) = se.cost_center_code
        INNER JOIN latest_historicalsapcode hs ON s.id = hs.station_id
       INNER JOIN sap_cost_elements_name sn ON se.element_code = sn.element_code
        WHERE hs.rn = 1  
        $stations_ids_string $date_string 
        $cost_element_string_here 

        AND REGEXP_LIKE(s.cost_center, '^[0-9]+$')
";
*/
$query = "
    SELECT distinct s.name, s.outlet_code, s.cost_center, se.cost_center_name, se.element_code, sn.element_name, se.cost_date, se.amount
    from stations s 
        inner join sap_cost_elements se on TO_NUMBER(s.cost_center) = se.cost_center_code
        INNER JOIN sap_cost_elements_name sn ON se.element_code = sn.element_code
    where 1=1

        and s.id in ($all_station_ids)
        $date_string 
        $cost_element_string_here 
    and REGEXP_LIKE(s.cost_center, '^[0-9]+$') 
    order by se.cost_date desc
";

//echo $query;die;
$query = oci_parse($conn, $query);
$res = oci_execute($query);
oci_fetch_all($query, $inspections, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    $response = array();
    $response['rows'] = '';
    $response['inspections'] = count($inspections);
    
    foreach ($inspections as $key => $inspection) {
        $response['rows'] .= "<tr><td>" . $inspection['OUTLET_CODE'] . "</td><td>" . $inspection['COST_CENTER'] . "</td><td>" . $inspection['COST_CENTER_NAME'] . "</td><td>" . $inspection['ELEMENT_CODE'] . "</td><td>" . $inspection['ELEMENT_NAME'] . "</td><td>" . $inspection['COST_DATE'] . "</td><td>" . $inspection['AMOUNT'] . "</td></tr>";
        $all_expenses[] = $inspection['OUTLET_CODE'];
    }
   // $response['inspections'] = count(array_unique($all_expenses));
    //echo $response['inspections'];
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
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);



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


$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Name of FIR:');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $station_string_display);
$spreadsheet->getActiveSheet()->mergeCells('A' . "$rowcount" . ':C' . "$rowcount");
$spreadsheet->getActiveSheet()->mergeCells('D' . "$rowcount" . ':H' . "$rowcount");
$spreadsheet->getActiveSheet()->getRowDimension($rowcount)->setRowHeight(20);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':C' . "$rowcount")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':H' . "$rowcount")->applyFromArray($heading);
$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Outlet Code');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $retail_code_string);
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

$spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, 'Divisional Engineer:');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $user_name_string);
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
$spreadsheet->getActiveSheet()->getStyle('A' . $rowcount0 . ':D' . $rowcount)->applyFromArray($BStyle);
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
$spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, 'SAP Code');
$spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, 'Cost Center');
$spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, 'Cost Center Name');
$spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, 'Cost Element');
$spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, 'Cost Element Name');
$spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, 'Datee');
$spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount, 'Amount');
$spreadsheet->getActiveSheet()->getStyle('A' . "$rowcount" . ':H' . "$rowcount")->applyFromArray($heading);


$rowcount = $rowcount + 1;
$rowsStartCount = $rowcount;

$i = 1;
foreach ($inspections as $key => $inspection) {

    $spreadsheet->getActiveSheet()->SetCellValue('A' . $rowcount, $i);
    $spreadsheet->getActiveSheet()->SetCellValue('B' . $rowcount, $inspection['OUTLET_CODE']);
    $spreadsheet->getActiveSheet()->SetCellValue('C' . $rowcount, $inspection['COST_CENTER']);
    $spreadsheet->getActiveSheet()->SetCellValue('D' . $rowcount, $inspection['COST_CENTER_NAME']);
    $spreadsheet->getActiveSheet()->SetCellValue('E' . $rowcount, $inspection['ELEMENT_CODE']);
    $spreadsheet->getActiveSheet()->SetCellValue('F' . $rowcount, $inspection['ELEMENT_NAME']);
    $spreadsheet->getActiveSheet()->SetCellValue('G' . $rowcount, $inspection['COST_DATE']);
    $spreadsheet->getActiveSheet()->SetCellValue('H' . $rowcount, $inspection['AMOUNT']);
    $i++;
    $rowcount++;
}
//title 

$spreadsheet->getActiveSheet()->SetCellValue('D1', 'SAP Expense Report');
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
    header("Content-Disposition: attachment; filename=SAP Expense Report.xls");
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
    //$email->Host = "172.16.4.37";
    $email->Host = "172.16.4.58";
    $email->Port = 25;
    $email->Username = "INSPECTION@psopk.com";
    $email->Password = "System123";

    $email->SetFrom('INSPECTION@psopk.com', 'FIR Inspection'); //Name is optional
    $email->Subject   = 'SAP Expense Report';
    $email->Body      = 'PFA';
    $email->AddAddress($to);

    $email->addStringAttachment($data, 'SAP Expense Report.xls');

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
