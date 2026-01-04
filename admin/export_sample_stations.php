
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

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	$user_id = $_SESSION['user_id'];
	
	$sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$l_id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export Sample Station',:user_id,CURRENT_TIMESTAMP,0,'Stations')");			
	oci_bind_by_name($sql_logs, ':id', $l_id);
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
$spreadsheet->getActiveSheet()->setTitle('Stations');
/*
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
$spreadsheet->getActiveSheet()->getCell('B2')->setValue('STATIONS');
$spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($heading);
*/
$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);
/*
$spreadsheet->getActiveSheet()->getStyle('A6:G6')->applyFromArray($styleArray);

$query = oci_parse($conn, "select * from stations where is_deleted=0 order by id asc";
$export = oci_execute($query);
*/
$rowcount = 1;
$rowcount1 = 2;
/*$new='';
$count=0;
$date='';
$temp='';
$j=0;
$k=1;
	
while($row=oci_fetch_row($query))
{
	$sql1 = oci_parse($conn, "select salesarea_id from salesarea_station where station_id=$row[0] and is_deleted=0";
	$res1 = oci_execute($sql1);
	$salesarea_id = oci_fetch_row($sql1);
	
	if($salesarea_id!=''){
		$sql2 = oci_parse($conn, "select name,division_id from sales_areas where id=$salesarea_id[0] and is_deleted=0";
		$res2 = oci_execute($sql2);
		$row2 = oci_fetch_row($sql2);
		$salesarea = $row2[0];
		$division_id = $row2[1];
		
		$sql3 = oci_parse($conn, "select name from divisions where id=$division_id and is_deleted=0";
		$res3 = oci_execute($sql3);
		$row3 = oci_fetch_row($sql3);
		if($row3[0]!=''){
			$division = $row3[0];
		}
	}
	else{
		$salesarea = '';
		$division = '';
	}
	$a=$row[1];
	$b=$row[2];
	*/
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Station');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Retail Outlet Code');
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Station Type');
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Latitude');
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Longitude');
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Address');
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'Outlet Category');
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount1,'Test Station 1');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount1,'4561100');
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount1,'NVRO');
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount1,'34.12345');
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount1,'56.25688');
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount1,'Defence, D Block, Phase 2, Karachi');
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount1,'DFA');
	/*
	$rowcount1++;
	
}
$rowcount1 = $rowcount1-1;
$spreadsheet->getActiveSheet()->getStyle('A6:G6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:G'.$rowcount1)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A6:G'.$rowcount1)->applyFromArray($BiStyle);	
*/

ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=sampleStationFile.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
