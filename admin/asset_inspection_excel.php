<?php
//require_once(dirname(__FILE__).'/admin/header/header_session.php');
session_start();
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
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$inspection_id=$_SESSION['asset_inspection_id'];
$station=$_SESSION['asset_station'];
$outlet_code=$_SESSION['asset_outlet_code'];
$inspected_by=$_SESSION['asset_inspected_by'];
$date=$_SESSION['asset_date'];
$time=$_SESSION['asset_time'];

$main_date = date('d-m-Y', strtotime($date));

$sql1 = oci_parse($conn, "select * from asset_inspections where station_asset_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);

$sql_physical_asset = oci_parse($conn, "select * from asset_physical_verification where station_asset_inspection_id=$inspection_id");
$res_physical_asset = oci_execute($sql_physical_asset);
$row_physical_asset = oci_fetch_array($sql_physical_asset);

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
$spreadsheet->getActiveSheet()->setTitle('Asset Inspections');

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
$spreadsheet->getActiveSheet()->getCell('B3')->setValue('ASSET INSPECTION REPORT');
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
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date: '.$main_date);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Time: '.$time);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Asset Verification');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':H'.$rowcount1)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':H'.$rowcount1)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':H'.$rowcount)->applyFromArray($styleArray);

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Asset Name');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Asset Code');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Cap Date');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Aquisition Value');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Is Present');
$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Is Working');
$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'Master Data Updation');
$spreadsheet->getActiveSheet()->SetCellValue('H'.$rowcount,'Remarks');

//$rowcount++;

while($row1 = oci_fetch_array($sql1))
{
	$sql4 = oci_parse($conn, "select * from assets where asset_id = $row1[ASSET_ID] and is_deleted=0");
	$res4 = oci_execute($sql4);
	$row4 = oci_fetch_array($sql4);
	
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$row4['ASSET_NAME']);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row4['ASSET_CODE']);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row4['CAP_DATE']);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row4['AQUISITION_VALUE']);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row1['IS_PRESENT']);
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,$row1['IS_WORKING']);
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,$row1['MASTER_DATA_UPDATION']);
	$spreadsheet->getActiveSheet()->SetCellValue('H'.$rowcount,$row1['REMARKS']); 

}

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':H'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':H'.$rowcount)->applyFromArray($BiStyle);

///////////////////////////////////////////////////////////////////////////

if($row_physical_asset['ASSET_PHYSICAL_VERIFICATION_ID']!='' || $row_physical_asset['ASSET_PHYSICAL_VERIFICATION_ID']!=null){
$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Asset Physical Verification');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount1)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount1)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount)->applyFromArray($styleArray);

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Asset Name');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Asset Code');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Asset Type');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Quantity');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Asset Location');
$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Status');
$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'Use Status');

$sql_physical_asset = oci_parse($conn, "select * from asset_physical_verification where station_asset_inspection_id=$inspection_id");
$res_physical_asset = oci_execute($sql_physical_asset);
while($row_physical_asset = oci_fetch_array($sql_physical_asset))
{
	
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$row_physical_asset['ASSET_NAME']);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_physical_asset['ASSET_CODE']);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row_physical_asset['ASSET_TYPE']);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row_physical_asset['QUANTITY']);
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row_physical_asset['ASSET_LOC']);
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,$row_physical_asset['STATUS']);
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,$row_physical_asset['USE_STATUS']);

}

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':G'.$rowcount)->applyFromArray($BiStyle);

}
///////////////////////////////////////////////////////////////////////////

ob_end_clean();
ob_start();
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=asset_inspection_report.xls");
header("Pragma: no-cache");
header("Expires: 0");

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
$objWriter->save('php://output');
?>
