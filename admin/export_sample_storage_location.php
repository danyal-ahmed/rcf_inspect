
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
    //echo "Successfully connected to Oracle<br>";
	$userid = $_SESSION['user_id'];	
		
	$sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export Sample Storage Location',:user_id,CURRENT_TIMESTAMP,0,'Storage Locations')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $userid);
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
$spreadsheet->getActiveSheet()->setTitle('Storage Locations');

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(30);

$spreadsheet->getActiveSheet()->getStyle('A6:E6')->applyFromArray($styleArray);

$rowcount = 1;
$rowcount1 = 2;
	
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Location Name');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Location Code');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Latitude');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Longitude');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Address');

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount1,'Test Location');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount1,'1111');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount1,'24.818515');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount1,'66.984795');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount1,'PSO Test Location');
	
$spreadsheet->getActiveSheet()->getStyle('A1:E1')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A1:E2')->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A1:E2')->applyFromArray($BiStyle);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount1)->getAlignment()->setWrapText(true);	


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=Sample Storage Location.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
