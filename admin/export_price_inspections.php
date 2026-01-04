
<?php
require_once(dirname(__FILE__).'/header/header_session.php');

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


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
    $user_id = $_SESSION['user_id'];
	$role = $_SESSION['role'];
	
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export Price Monitoring Inspections',:user_id,CURRENT_TIMESTAMP,0,'Inspections')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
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
$spreadsheet->getActiveSheet()->setTitle('Inspections');

$objDrawing = new Drawing();
$objDrawing->setName('pso');
$objDrawing->setDescription('pso_logo');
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
$spreadsheet->getActiveSheet()->getCell('B2')->setValue('PRICE MONITORING INSPECTIONS');
$spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);

$spreadsheet->getActiveSheet()->getStyle('A6:G6')->applyFromArray($styleArray);

if($role == 'Admin'){
$query = oci_parse($conn, "select * from price_monitoring where p_date >= add_months(sysdate, -6) and station_id in (select distinct station_id from user_station where is_deleted=0) order by p_date desc");
$export = oci_execute($query); } else{
$query = oci_parse($conn, "select * from price_monitoring where p_date >= add_months(sysdate, -6) and station_id in (select distinct station_id from user_station where user_id=$user_id and is_deleted=0) order by p_date desc");
$export = oci_execute($query); }

$rowcount = 6;
$rowcount1 = 7;
$new='';
$count=0;
$date='';
$temp='';
$j=0;
$k=1;
	
while($row=oci_fetch_array($query))
{
	$sql1 = oci_parse($conn, "select name,outlet_code from stations where id=$row[STATION_ID] and is_deleted=0");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	$station = $row1[0];
	$outlet_code = $row1[1];
	
	$sql2 = oci_parse($conn, "select ss.salesarea_id, s.name from salesarea_station ss, sales_areas s where ss.salesarea_id=s.id and ss.station_id=$row[STATION_ID] and ss.is_deleted=0");
	$res2 = oci_execute($sql2);
	$row2 = oci_fetch_row($sql2);
	$salesarea_id = $row2[0]; 
	$salesarea = $row2[1]; 
	
	if($salesarea_id!=''){
		$sql3 = oci_parse($conn, "select d.name from divisions d, sales_areas s where s.division_id=d.id and s.id=$salesarea_id and s.is_deleted=0 and d.is_deleted=0");
		$res3 = oci_execute($sql3);
		$row3 = oci_fetch_row($sql3);						
		$division = $row3[0];
	}
	else{
		$division='';
	}
	
	$sqlhsesurvey = oci_parse($conn, "select survey_result from hsedata where inspection_id=$row[INSPECTION_ID]");
	$reshsesurvey = oci_execute($sqlhsesurvey);
	$rowhsesurvey = oci_fetch_row($sqlhsesurvey);
	
	$sqlfcsurvey = oci_parse($conn, "select survey_result from forecourtdata where inspection_id=$row[INSPECTION_ID]");
	$resfcsurvey = oci_execute($sqlfcsurvey);
	$rowfcsurvey = oci_fetch_row($sqlfcsurvey);

	$inspection_user = oci_parse($conn, "select user_name from users where id=$row[CREATED_BY]");
	$resuser = oci_execute($inspection_user);
	$rowuser = oci_fetch_row($inspection_user);
	$inspected_by = $rowuser[0];
	
	$inspection_date = date('Y-m-d', strtotime($row['P_DATE']));
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Station Name');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Retail Outlet Code');
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Division');
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Sales Area');
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'User ID');
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Date');
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'Time');
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount1,$station);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount1,$outlet_code);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount1,$division);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount1,$salesarea);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount1,$inspected_by);
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount1,$inspection_date);
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount1,$row['P_TIME']);
	
	$rowcount1++;
}
$rowcount1 = $rowcount1-1;
$spreadsheet->getActiveSheet()->getStyle('A6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:G'.$rowcount1)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A6:G'.$rowcount1)->applyFromArray($BiStyle);	


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=price_monitoring_inspections.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
