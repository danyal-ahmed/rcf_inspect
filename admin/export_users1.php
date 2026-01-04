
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
	
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Export Users',:user_id,CURRENT_TIMESTAMP,0,'Users')");			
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
$spreadsheet->getActiveSheet()->setTitle('Users');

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
$spreadsheet->getActiveSheet()->getCell('B2')->setValue('USERS');
$spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);
/*
$spreadsheet->getActiveSheet()->SetCellValue('A6', 'A');
$spreadsheet->getActiveSheet()->SetCellValue('B6', 'B'); 
$spreadsheet->getActiveSheet()->SetCellValue('C6', 'C'); 
$spreadsheet->getActiveSheet()->SetCellValue('D6', 'D');
$spreadsheet->getActiveSheet()->SetCellValue('E6', 'E');*/

$spreadsheet->getActiveSheet()->getStyle('A6:F6')->applyFromArray($styleArray);

$query = oci_parse($conn, "Select * from users where is_deleted=0 and deactivate_status=0 order by id desc");
$export = oci_execute($query);

$rowcount = 6;
$rowcount1 = 7;
$new='';
$count=0;
$date='';
$temp='';
$j=0;
$k=1;
	
while($row=oci_fetch_row($query))
{
	$a=$row[5];
	$b=$row[1];
	$c=$row[9];
	$d=$row[3];
	$e=$row[6];
	$f=$row[2];
	
	$query1 = oci_parse($conn, "Select role from roles where id=$e and is_deleted=0");
	$export1 = oci_execute($query1);
	$role = oci_fetch_row($query1);

	$query2 = oci_parse($conn, "Select address from userlocation where user_id=$row[0]");
	$export2 = oci_execute($query2);
	$row2 = oci_fetch_row($query2);
	$address = $row2[0];
	
	if($address==''){
		$address='';	
	}
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Username');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'User ID');
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Last Login');
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Location');
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Contact');
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Role');
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'User Mode');
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount1,$a);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount1,$b);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount1,$c);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount1,$address);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount1,$d);
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount1,$role[0]);
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount1,$f);
	
	$rowcount1++;
}
$rowcount1 = $rowcount1-1;
$spreadsheet->getActiveSheet()->getStyle('A6:G6')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:G'.$rowcount1)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A6:G'.$rowcount1)->applyFromArray($BiStyle);	


ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=users.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
