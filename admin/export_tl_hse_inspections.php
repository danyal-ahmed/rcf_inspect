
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
	$issuperadmin = $_SESSION['issuperadmin'];
	$isadmin = $_SESSION['isadmin'];
	
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export TL HSE Inspections',:user_id,CURRENT_TIMESTAMP,0,'Inspections')");			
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
$spreadsheet->getActiveSheet()->getCell('B2')->setValue('TL HSE INSPECTIONS');
$spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);

$spreadsheet->getActiveSheet()->getStyle('A6:F6')->applyFromArray($styleArray);

$sql = oci_parse($conn, "select * from tl_hse where is_deleted=0 and is_blocked=0 and inspection_date >= add_months(sysdate, -6)  order by TL_HSE_ID desc");
$res = oci_execute($sql);

$rowcount = 6;
$rowcount1 = 7;
$new='';
$count=0;
$date='';
$temp='';
$j=0;
$k=1;
	
$station_name = '';
$station_code = '';
$loc_name = '';
$loc_code = '';
$code = '';
while($row = oci_fetch_array($sql)){ 
					
	if($row['STATION_ID']!='' || $row['STATION_ID']!=0 || $row['STATION_ID']!=null){
		$sql1 = oci_parse($conn, "select name,outlet_code from stations where id=$row[STATION_ID] and is_deleted=0");
		$res1 = oci_execute($sql1);
		$row1 = oci_fetch_row($sql1);
		$station_name = $row1[0];
		$station_code = $row1[1];
	}else{
		$station_name = '';
		$station_code = '';
	}
	
	if($row['LOC_ID']!='' || $row['LOC_ID']!=0 || $row['LOC_ID']!=null){
		$sql1 = oci_parse($conn, "select storage_location_name,storage_location_code from storage_locations where storage_location_id=$row[LOC_ID] and is_deleted=0");
		$res1 = oci_execute($sql1);
		$row1 = oci_fetch_row($sql1);
		$loc_name = $row1[0];
		$loc_code = $row1[1];
	}else{
		$loc_name = '';
		$loc_code = '';
	}
	
	if($station_name!=null){
		$code = $station_code;
	}else if($loc_name!=null){
		$code = $loc_code;
	}else{
		$code='';
	}
	
	$inspected_by="";
	$inspection_user = oci_parse($conn, "select user_name from users where id=$row[USER_ID]");
	$resuser = oci_execute($inspection_user);
	$rowuser = oci_fetch_row($inspection_user);
	$inspected_by = $rowuser[0];
	
	$inspection_date = date('Y-m-d', strtotime($row['INSPECTION_DATE']));
	
	if($row[0]!=null){
	
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Station');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Location');
		$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Code');
		$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Inspected By');
		$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Date');
		$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Time');
		
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount1,$station_name);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount1,$loc_name);
		$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount1,$code);
		$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount1,$inspected_by);
		$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount1,$inspection_date);
		$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount1,$row['INSPECTION_TIME']);
		
		$rowcount1++;
	
	}
}
$rowcount1 = $rowcount1-1;
$spreadsheet->getActiveSheet()->getStyle('A6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:F'.$rowcount1)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A6:F'.$rowcount1)->applyFromArray($BiStyle);	


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=tl_hse.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
