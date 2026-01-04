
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
$issuperadmin = $_SESSION['issuperadmin'];
$isadmin = $_SESSION['isadmin'];

$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
    $user_id = $_SESSION['user_id'];
	$role = $_SESSION['role'];
	
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export UCNVRO Inspections',:user_id,CURRENT_TIMESTAMP,0,'UCNVRO Inspections')");			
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
$spreadsheet->getActiveSheet()->setTitle('UCNVRO Inspections');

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


$spreadsheet->getActiveSheet()->mergeCells('A2:E2');
$spreadsheet->getActiveSheet()->getCell('A2')->setValue('UCNVRO INSPECTIONS');
$spreadsheet->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('A2')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);

$spreadsheet->getActiveSheet()->getStyle('A6:E6')->applyFromArray($styleArray);

$from= $_SESSION['mqtu_from'];
$to= $_SESSION['mqtu_to'];
if(isset($_GET['searchWord']))
{
	//print_r(json_decode($_GET['searchWord']));
	$inspectionIds=explode(',',$_GET['searchWord']);
	//print_r($inspectionIds);
	//exit;
}
if(isset($from))
{
	//echo "hey";exit;
	$from = date('d-M-Y', strtotime($from));
	$to = date('d-M-Y', strtotime($to));
	if($issuperadmin==1 || $isadmin==1 || $role=='Guest'){
		if(isset($_GET['searchWord']))
		{
			//echo "select * from ucnvro_inspections where is_deleted=0 and is_blocked=0 and inspection_date between '$from' and '$to' and ucnvro_inspection_id IN ($ids) order by mqtu_inspection_id desc";exit;
			//echo $from."  ".$to;exit;
			array_walk($inspectionIds , 'intval');
			$ids = implode(',', $inspectionIds);
			//echo $ids;exit;
			$sql = oci_parse($conn, "select * from ucnvro_inspections where is_deleted=0 and is_blocked=0 and inspection_date between '$from' and '$to' and ucnvro_inspection_id IN ($ids) order by ucnvro_inspection_id desc");
			//echo "select * from ucnvro_inspections where is_deleted=0 and is_blocked=0 and inspection_date between '$from' and '$to' and ucnvro_inspection_id IN ($ids) order by mqtu_inspection_id desc";exit;
			//print_r($_GET['searchWord']);exit;
		}
		else
		{
			$sql = oci_parse($conn, "select * from ucnvro_inspections where is_deleted=0 and is_blocked=0 and inspection_date between '$from' and '$to' order by ucnvro_inspection_id desc");
		}
		$res = oci_execute($sql);
	}
	else{
		if(isset($_GET['searchWord']))
		{
			array_walk($inspectionIds , 'intval');
			$ids = implode(',', $inspectionIds);
			$sql = oci_parse($conn, "select * from ucnvro_inspections where user_id=$user_id and is_deleted=0 and is_blocked=0 and inspection_date between '$from' and '$to' and ucnvro_inspection_id IN ($ids) order by inspection_date desc");
		}
		else
		{
			$sql = oci_parse($conn, "select * from ucnvro_inspections where user_id=$user_id and is_deleted=0 and is_blocked=0 and inspection_date between '$from' and '$to'  order by inspection_date desc");
		}
		$res = oci_execute($sql);	
	}
}
else
{
	//echo "hey";exit;
	if($issuperadmin==1 || $isadmin==1 || $role=='Guest'){
		if(isset($_GET['searchWord']))
		{
			//echo "";
			//print_r($inspectionIds);exit;
			array_walk($inspectionIds , 'intval');
			$ids = implode(',', $inspectionIds);
			//print_r($ids);exit;
			
			$sql = oci_parse($conn, "select * from ucnvro_inspections where is_deleted=0 and is_blocked=0 and inspection_date >= add_months(sysdate, -6) and ucnvro_inspection_id IN ($ids)  order by inspection_date desc");
			
			//print_r($_GET['searchWord']);exit;
		}
		else
		{
				$sql = oci_parse($conn, "select * from ucnvro_inspections where is_deleted=0 and is_blocked=0 and inspection_date >= add_months(sysdate, -6)  order by inspection_date desc");
		}
		
		$res = oci_execute($sql);
	}else{
		if(isset($_GET['searchWord']))
		{
			array_walk($inspectionIds , 'intval');
			$ids = implode(',', $inspectionIds);
			$sql = oci_parse($conn, "select * from ucnvro_inspections where user_id=$user_id and is_deleted=0 and is_blocked=0 and inspection_date >= add_months(sysdate, -6) and ucnvro_inspection_id IN ($ids)  order by inspection_date desc");
		}
		else{
			$sql = oci_parse($conn, "select * from ucnvro_inspections where user_id=$user_id and is_deleted=0 and is_blocked=0 and inspection_date >= add_months(sysdate, -6)  order by inspection_date desc");
		}
		
	}
}
$res = oci_execute($sql);	

$rowcount = 6;
$rowcount1 = 7;
$new='';
$count=0;
$date='';
$temp='';
$j=0;
$k=1;
	
while($row = oci_fetch_array($sql)){ 
	$sql1 = oci_parse($conn, "select name,outlet_code from stations where id=$row[STATION_ID] ");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	$station = $row1[0];
	$outlet_code = $row1[1];
	
	$inspected_by="";
	$inspection_user = oci_parse($conn, "select user_name from users where id=$row[USER_ID]");
	$resuser = oci_execute($inspection_user);
	$rowuser = oci_fetch_row($inspection_user);
	$inspected_by = $rowuser[0];
	
	$inspection_date = date('Y-m-d', strtotime($row['INSPECTION_DATE']));
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Station Name');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Outlet Code');
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Inspected By');
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Date');
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Time');
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount1,$station);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount1,$outlet_code);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount1,$inspected_by);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount1,$inspection_date);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount1,$row['INSPECTION_TIME']);
	
	$rowcount1++;
}
$rowcount1 = $rowcount1-1;
$spreadsheet->getActiveSheet()->getStyle('A6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:E'.$rowcount1)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A6:E'.$rowcount1)->applyFromArray($BiStyle);	


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=UCNVRO Inspections.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
