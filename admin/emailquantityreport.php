<!DOCTYPE html>
<?php
//require_once(dirname(__FILE__).'/header/header_session.php');

session_start();
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet;
$spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

$email = new PHPMailer\PHPMailer\PHPMailer(true);

$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
    $user_id = $_SESSION['user_id'];
	/*
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Inspection Report',:user_id,CURRENT_TIMESTAMP,0,'Inspection')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs); */
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$id=$_SESSION['id'];
$station=$_SESSION['station'];
$outlet_code=$_SESSION['outlet_code'];
$division=$_SESSION['division'];
$sales_area=$_SESSION['sales_area'];
$date=$_SESSION['date'];
$time=$_SESSION['time'];
$station_type=$_SESSION['station_type'];
$outlet_category=$_SESSION['outlet_category'];
$inspected_by = $_SESSION['inspected_by'];

$main_date = date('d-m-Y', strtotime($date));

$sql_comments = oci_parse($conn, "select purpose,comments from quantity_monitoring where id=$id");
$res_comments = oci_execute($sql_comments);
$row_comments = oci_fetch_row($sql_comments);

$query = oci_parse($conn, "select distinct image_name from inspectionimages where inspection_id = '$id' and inspection_type=3");
$result = oci_execute($query);

$query1 = oci_parse($conn, "select nozzle_id, observed_quantity, actual_quantity, deviation from quantity_monitoring_details where quantity_monitoring_id = '$id'");
$result1 = oci_execute($query1);

if(is_numeric($inspected_by)){
$fullname = oci_parse($conn, "select full_name from users where id='$inspected_by' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);
}
else{
$fullname = oci_parse($conn, "select full_name from users where user_name='$inspected_by' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);
}

function getColumnLetter( $number ){
    $prefix = '';
    $suffix = '';
    $prefNum = intval( $number/26 );
    if( $number > 25 ){
        $prefix = getColumnLetter( $prefNum - 1 );
    }
    $suffix = chr( fmod( $number, 26 )+65 );
    return $prefix.$suffix;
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
  
$styleArray1 = array(
	'font'  => array(
		'bold'  => true,
		'color' => array('rgb' => 'FFFFFF')
	)
  );  
   
$bgColor = array(
	'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => '2296BF')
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



///////////////////////// Main Sheet ////////////////////////
$spreadsheet->setActiveSheetIndex(0);
$spreadsheet->getActiveSheet()->setTitle('Quantity Monitoring');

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

$spreadsheet->getActiveSheet()->mergeCells('B1:E1');
$spreadsheet->getActiveSheet()->getCell('B1')->setValue('SAY NO TO CORRUPTION');
$spreadsheet->getActiveSheet()->getStyle('B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->mergeCells('B3:E3');
$spreadsheet->getActiveSheet()->getCell('B3')->setValue('QUANTITY MONITORING REPORT');
$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(25);

$rowcount = 6;
$rowcount0 = 6;
$new='';
$count=0;
$temp='';
$j=0;
$k=1;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Outlet Code: '.$outlet_code);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Station Name: '.$station);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date: '.$main_date.' '.$time);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Sales Officer: '.$rowfullname[0]);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Division: '.$division);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Sales Area: '.$sales_area);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Station Type: '.$station_type);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Outlet Category: '.$outlet_category);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

$rowcount=$rowcount+2;
$rowcount_comments=$rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'COMMENTS');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Purpose');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_comments[0]);
$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Comment');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_comments[1]);
$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Attachment');

$offsetx=5;
$offsety=5;
while($row = oci_fetch_array($query))
{

	$objDrawing1 = new Drawing();
	$objDrawing1->setName('pso');
	$objDrawing1->setPath($row[0]);
	if($objDrawing1->setPath($row[0])!=''){
	$objDrawing1->setCoordinates('B'.$rowcount);                      
	
	$objDrawing1->setOffsetX($offsetx); 
	$objDrawing1->setOffsetY($offsety);                
	
	$offsetx=$offsetx+20;
	$objDrawing1->setWidth(60); 
	$objDrawing1->setHeight(15); 
	$objDrawing1->setWorksheet($spreadsheet->getActiveSheet());
	
	}	
}


$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($BiStyle);	

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($bgColor);

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Nozzle Name');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Quantity Dispensed Out (ML)');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Observed Quantity (ML)');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Deviation (%)');

while($row1 = oci_fetch_row($query1)){

$nozzlenum = oci_parse($conn, "select name from nozzles where id='$row1[0]' and is_deleted=0");
$resnozzlenum = oci_execute($nozzlenum);
$rownozzlenum = oci_fetch_row($nozzlenum);

$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$rownozzlenum[0]);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1[2]);
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row1[1]);
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row1[3]);
}

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':D'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':D'.$rowcount)->applyFromArray($BiStyle);


ob_end_clean();

/*
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=inspection_report.xls");
header("Pragma: no-cache");
header("Expires: 0");*/

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
ob_start(); 
$objWriter->save('php://output');

$data = ob_get_contents();
ob_end_clean();

$to = $_GET['email'];
$email->IsSMTP();
$email->Timeout = 30;
$email->SMTPAuth = false;
$email->Host =  "172.16.4.58";
$email->Port = 25;
$email->Username = "INSPECTION@psopk.com";
$email->Password = "System123";
 
$email->SetFrom('INSPECTION@psopk.com', 'Inspection'); //Name is optional
$email->Subject   = 'Quantity Monitoring Report';
$email->Body      = 'PFA';
$email->AddAddress( $to );

$email->addStringAttachment($data, 'Quantity_Monitoring_Report.xls' );



if($email->Send()){
	echo "<script>alert('Mail Sent');</script>";
	echo "<script>window.close();</script>";
} else{ 
	echo "Mail Failed";
}


?>  
<script>
//window.close();
</script>

</body>
</html>
