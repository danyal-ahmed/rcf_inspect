<?php
set_time_limit(0);
ob_end_clean();
session_start();

	
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet;
$spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

if(isset($_POST['setSession'])){
	if($_POST['setSession'] == "yes"){
		$_SESSION['username_option1_CIS'] = $_POST['username_option1']; //user id
		$_SESSION['station_option1_CIS'] = $_POST['station_option1'];   //station_id
		$_SESSION['retail_code_option1_CIS'] = $_POST['retail_code_option1']; //retail code
		$_SESSION['division_option1_CIS'] = $_POST['division_option1']; //division id
		$_SESSION['sales_area_option1_CIS'] = $_POST['sales_area_option1']; // sales_area id

		$_SESSION['username_option_CIS'] = $_POST['username_option']; //username
		$_SESSION['station_option_CIS'] = $_POST['station_option'];  // station name
		$_SESSION['division_option_CIS'] = $_POST['division_option']; //division name
		$_SESSION['sales_area_option_CIS'] = $_POST['sales_area_option']; //sales area name

		$_SESSION['fromDate_CIS'] = $_POST['fromDate'];
		$_SESSION['toDate_CIS'] = $_POST['toDate'];
		
	}	
}
else
{
	//$user_id1 = $_SESSION['user_id'];

	$db = "//172.16.28.29:1521/ORA11G";
	if($connect = oci_connect('Inspection', 'DBadmin54321', $db)){
	
	}else{
		$err = oci_error();
		echo "Connection failed" . $err['text'];
	}

	$report_date;
	$retail_code_option;
	$station_option;
	$retailOutletId;
	$division_option;
	$sales_area_option;
	$username_option;
	$user_id;
	$inspections;
	$fromDate;
	$toDate; 	
	
	/*
	$category = $_SESSION["category"];		
	$inspections = $_SESSION["inspections"];
	*/
	if(isset($_SESSION["comments"])){
		$comments = $_SESSION["comments"];
	}
	else{
		$comments="no comments";
	}
	
	//$safecount = $_SESSION["rowcount_safe"];
	//$unsafecount = $_SESSION["rowcount_unsafe"];
	//$goodcount = $_SESSION["rowcount_good"];
	//$avgcount = $_SESSION["rowcount_average"];
	//$belowavgcount = $_SESSION["rowcount_belowavg"];
	
	//$gaincount = $_SESSION["rowcount_totalgain"];
	//$losscount = $_SESSION["rowcount_totalloss"];
	$tankflushcount = $_SESSION["rowcount_tank_flush"];
	$defectedcount = $_SESSION["rowcount_defected_nozzle"];	
	$resetcount = $_SESSION["rowcount_reset_nozzle"];	
	$productcount = $_SESSION["rowcount_product"];
	$nozzlecount = $_SESSION["rowcount_nozzle"];
	$inspectionscount = $_SESSION["inspections_count"];	
	
	
	$report_date = $_SESSION["fromDate_CIS"]." to ".$_SESSION["toDate_CIS"];
	$retail_code_option = $_SESSION["retail_code_option1_CIS"];
	$station_option = $_SESSION["station_option_CIS"];
	$retailOutletId = $_SESSION["station_option1_CIS"];
	$division_option = $_SESSION["division_option_CIS"]; //division name
	$sales_area_option = $_SESSION["sales_area_option_CIS"]; //sales area name
	$username_option = $_SESSION["username_option_CIS"]; //uaer name
	$username_option1 = $_SESSION["username_option1_CIS"];
	//$inspections = $_SESSION["inspections_CIS"];
	$fromDate = $_SESSION["fromDate_CIS"];	
	$toDate = $_SESSION["toDate_CIS"];	
	
	if($fromDate=="" || $toDate==""){
		$report_date="";
	}
	if($station_option=='Select'){
		$station_option="";
	}
	if($retail_code_option=='Select'){
		$retail_code_option="";
	}
	if($division_option=='Select'){
		$division_option="";
	}
	if($sales_area_option=='Select'){
		$sales_area_option="";
	}
	if($username_option=='Select'){
		$username_option="";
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
        'bold'  => true//,
        //'color' => array('rgb' => '43B207'),
        //'size'  => 15,
        //'name'  => 'Verdana'
    )
  );
  
$styleArray1 = array(
	'font'  => array(
		'bold'  => true,
		'color' => array('rgb' => 'FFFFFF')
	)
  );  
  
$inspectionsColor = array(
    'font'  => array(
        'color' => array('rgb' => '43B207')
    )
  );  

$successColor = array(
    'font'  => array(
        'color' => array('rgb' => '0AAD39')
    )
);
  
$warningColor = array(
    'font'  => array(
        'color' => array('rgb' => 'F9C610')
    )
);

$dangerColor = array(
    'font'  => array(
        'color' => array('rgb' => 'D10303')
    )
);
  
$fontColor = array(
    'font'  => array(
        'color' => array('rgb' => 'FFFFFF')
    ),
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

$sr=1;
// $rowcount_gain_loss=8;
// $rowcount_gain=9;
// $rowcount_loss=9;
// $rowcount_safe=8;
// $rowcount_unsafe=8;
// $rowcount_good=8;
// $rowcount_average=8;
// $rowcount_belowavg=8;
$rowcount_tank_flush=8;
$rowcount_defected_nozzle=8;
$rowcount_reset_nozzle=8;
$rowcount_hse=8;
$rowcount_forecourt=8;
$nozzleMainPage = 0;
$tankMainPage = 0;
// $rowcount_gain1=0;
// $rowcount_loss1=0;
// $rowcount_safe1=0;
// $rowcount_unsafe1=0;
// $rowcount_good1=0;
// $rowcount_average1=0;
// $rowcount_belowavg1=0;
$export;

///////////////////////// Main Sheet ////////////////////////
$spreadsheet->setActiveSheetIndex(0);
$spreadsheet->getActiveSheet()->setTitle('Main Page');
$spreadsheet->getActiveSheet()->getTabColor()->setRGB('fcf805'); //Yellow

$objDrawing = new Drawing();
$objDrawing->setName('pso');
$objDrawing->setDescription('pso_logo');
$objDrawing->setPath('logo_pso.jpg');
$objDrawing->setCoordinates('A1');                      
//setOffsetX works properly
$objDrawing->setOffsetX(5); 
$objDrawing->setOffsetY(5);                
//set width, height
$objDrawing->setWidth(150); 
$objDrawing->setHeight(70); 
$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

$spreadsheet->getActiveSheet()->mergeCells('B1:C1');
$spreadsheet->getActiveSheet()->getCell('B1')->setValue('SAY NO TO CORRUPTION');
$spreadsheet->getActiveSheet()->getStyle('B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->mergeCells('B3:C3');
$spreadsheet->getActiveSheet()->getCell('B3')->setValue('Tank Flush Report');
$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(45);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(45);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(45);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(45);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);

$spreadsheet->getActiveSheet()->SetCellValue('A6', 'Date');
$spreadsheet->getActiveSheet()->SetCellValue('A7', 'Retail Outlet Code'); 
$spreadsheet->getActiveSheet()->SetCellValue('A8', 'Retail Outlet Name'); 
$spreadsheet->getActiveSheet()->SetCellValue('A9', 'Sales Area'); 
$spreadsheet->getActiveSheet()->SetCellValue('A10', 'Division'); 
$spreadsheet->getActiveSheet()->SetCellValue('A11', 'User'); 

$spreadsheet->getActiveSheet()->SetCellValue('B6', $report_date);
$spreadsheet->getActiveSheet()->SetCellValue('B7', $retail_code_option); 
$spreadsheet->getActiveSheet()->SetCellValue('B8', $station_option);
$spreadsheet->getActiveSheet()->SetCellValue('B9', $sales_area_option);
$spreadsheet->getActiveSheet()->SetCellValue('B10', $division_option);
$spreadsheet->getActiveSheet()->SetCellValue('B11', $username_option);

$spreadsheet->getActiveSheet()->getStyle('A6')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A7')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A8')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A9')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A10')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A11')->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A6:B11')->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A6:B11')->applyFromArray($BiStyle);

$ii=13;
$jj=$ii+1;
$kk=$ii+2;

$rowCountMain=22;

$spreadsheet->getActiveSheet()->SetCellValue('A13:A15'.$rowCountMain, 'Tank Flush');
$spreadsheet->getActiveSheet()->SetCellValue('B9'.$rowCountMain, 'Tank Flush'); 
$spreadsheet->getActiveSheet()->SetCellValue('B10'.$rowCountMain, 'Products'); 
$spreadsheet->getActiveSheet()->SetCellValue('C9'.$rowCountMain, 'Defected');
$spreadsheet->getActiveSheet()->SetCellValue('C10'.$rowCountMain, 'Nozzle');
$spreadsheet->getActiveSheet()->SetCellValue('A12'.$rowCountMain, 'No of Nozzles');
$spreadsheet->getActiveSheet()->SetCellValue('B12'.$rowCountMain, 'Reset');
$spreadsheet->getActiveSheet()->SetCellValue('C12'.$rowCountMain, 'Nozzle');




//$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowCountMain, 'Station Name');
//$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowCountMain, 'Station Code'); 
//$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowCountMain, 'Division'); 
//$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowCountMain, 'Sales Area');


$spreadsheet->getActiveSheet()->getStyle('A'.$rowCountMain.':D'.$rowCountMain)->applyFromArray($styleArray);

$rowCountMain++;
$query_PageDetail = $_SESSION['InspectionDetailsQuery'] ; //query that fetches inspection and other details.

$sqlInspectionDetails = oci_parse($connect, $query_PageDetail);
$res = oci_execute($sqlInspectionDetails);

while($row = oci_fetch_row($sqlInspectionDetails)){
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowCountMain, $row[0]);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowCountMain, $row[1]); 
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowCountMain, $row[2]); 
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowCountMain, $row[3]);
	$rowCountMain++;
}

// styling table holding inspections details (Main Sheet)
$spreadsheet->getActiveSheet()->getStyle('A23:D'.$rowCountMain)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A23:D'.$rowCountMain)->applyFromArray($BiStyle);

$rowCountInspectionTableHeading = 22; //setting it back so that styling is applied to inspection details headings row

/*
$i=1;
$hseSheetCount;
$forecourtSheetCount;
*/
$rowcount = $rowCountMain+1;


//////////////////////////////////////////////////////////////

$gainSheetCount=1; //$gainLossCount;	
$spreadsheet->createSheet();
$spreadsheet->setActiveSheetIndex($gainSheetCount);
$spreadsheet->getActiveSheet()->setTitle('GAIN');
$spreadsheet->getActiveSheet()->getTabColor()->setRGB('12911f'); // Green

$objDrawing = new Drawing();
$objDrawing->setName('pso');
$objDrawing->setDescription('pso_logo');
$objDrawing->setPath('logo_pso.jpg');
$objDrawing->setCoordinates('A1');                      
//setOffsetX works properly
$objDrawing->setOffsetX(5); 
$objDrawing->setOffsetY(5);                
//set width, height
$objDrawing->setWidth(150); 
$objDrawing->setHeight(70); 
$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

$spreadsheet->getActiveSheet()->mergeCells('C1:G1');
$spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
$spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->mergeCells('C3:G3');
$spreadsheet->getActiveSheet()->getCell('C3')->setValue('INVENTORY GAIN');
$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

//////////////////////////////////////////////////////////////	

// $lossSheetCount=$gainSheetCount+1;	
// $spreadsheet->createSheet();
// $spreadsheet->setActiveSheetIndex($lossSheetCount);
// $spreadsheet->getActiveSheet()->setTitle('LOSS');
// $spreadsheet->getActiveSheet()->getTabColor()->setRGB('FF0000'); // red

// $objDrawing = new Drawing();
// $objDrawing->setName('pso');
// $objDrawing->setDescription('pso_logo');
// $objDrawing->setPath('logo_pso.jpg');
// $objDrawing->setCoordinates('A1');                      
// //setOffsetX works properly
// $objDrawing->setOffsetX(5); 
// $objDrawing->setOffsetY(5);                
// //set width, height
// $objDrawing->setWidth(150); 
// $objDrawing->setHeight(70); 
// $objDrawing->setWorksheet($spreadsheet->getActiveSheet());

// $spreadsheet->getActiveSheet()->mergeCells('C1:G1');
// $spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
// $spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->mergeCells('C3:G3');
// $spreadsheet->getActiveSheet()->getCell('C3')->setValue('INVENTORY LOSS');
// $spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

//////////////////////////////////////////////////////////////	

// $safeSheetCount=$lossSheetCount+1;	
// $spreadsheet->createSheet();
// $spreadsheet->setActiveSheetIndex($safeSheetCount);
// $spreadsheet->getActiveSheet()->setTitle('SAFE');
// $spreadsheet->getActiveSheet()->getTabColor()->setRGB('12911f'); // Green

// $objDrawing = new Drawing();
// $objDrawing->setName('pso');
// $objDrawing->setDescription('pso_logo');
// $objDrawing->setPath('logo_pso.jpg');
// $objDrawing->setCoordinates('A1');                      
// //setOffsetX works properly
// $objDrawing->setOffsetX(5); 
// $objDrawing->setOffsetY(5);                
// //set width, height
// $objDrawing->setWidth(150); 
// $objDrawing->setHeight(70); 
// $objDrawing->setWorksheet($spreadsheet->getActiveSheet());

// $spreadsheet->getActiveSheet()->mergeCells('C1:G1');
// $spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
// $spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->mergeCells('C3:G3');
// $spreadsheet->getActiveSheet()->getCell('C3')->setValue('HSE SURVEY SAFE RETAIL OUTLETS');
// $spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

// //////////////////////////////////////////////////////////////	

// $unsafeSheetCount=$safeSheetCount+1;	
// $spreadsheet->createSheet();
// $spreadsheet->setActiveSheetIndex($unsafeSheetCount);
// $spreadsheet->getActiveSheet()->setTitle('UNSAFE');
// $spreadsheet->getActiveSheet()->getTabColor()->setRGB('FF0000'); // red

// $objDrawing = new Drawing();
// $objDrawing->setName('pso');
// $objDrawing->setDescription('pso_logo');
// $objDrawing->setPath('logo_pso.jpg');
// $objDrawing->setCoordinates('A1');                      
// //setOffsetX works properly
// $objDrawing->setOffsetX(5); 
// $objDrawing->setOffsetY(5);                
// //set width, height
// $objDrawing->setWidth(150); 
// $objDrawing->setHeight(70); 
// $objDrawing->setWorksheet($spreadsheet->getActiveSheet());

// $spreadsheet->getActiveSheet()->mergeCells('C1:G1');
// $spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
// $spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->mergeCells('C3:G3');
// $spreadsheet->getActiveSheet()->getCell('C3')->setValue('HSE SURVEY UNSAFE RETAIL OUTLETS');
// $spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

// //////////////////////////////////////////////////

// $goodSheetCount=$unsafeSheetCount+1;
// $spreadsheet->createSheet();
// $spreadsheet->setActiveSheetIndex($goodSheetCount);
// $spreadsheet->getActiveSheet()->setTitle('GOOD');
// $spreadsheet->getActiveSheet()->getTabColor()->setRGB('12911f'); // Green

// $objDrawing = new Drawing();
// $objDrawing->setName('pso');
// $objDrawing->setDescription('pso_logo');
// $objDrawing->setPath('logo_pso.jpg');
// $objDrawing->setCoordinates('A1');                      
// //setOffsetX works properly
// $objDrawing->setOffsetX(5); 
// $objDrawing->setOffsetY(5);                
// //set width, height
// $objDrawing->setWidth(150); 
// $objDrawing->setHeight(70); 
// $objDrawing->setWorksheet($spreadsheet->getActiveSheet());

// $spreadsheet->getActiveSheet()->mergeCells('C1:G1');
// $spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
// $spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->mergeCells('C3:G3');
// $spreadsheet->getActiveSheet()->getCell('C3')->setValue('FORECOURT SURVEY GOOD RETAIL OUTLETS');
// $spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

// /////////////////////////////////////////////////

// $averageSheetCount=$goodSheetCount+1;
// $spreadsheet->createSheet();
// $spreadsheet->setActiveSheetIndex($averageSheetCount);
// $spreadsheet->getActiveSheet()->setTitle('AVERAGE');
// $spreadsheet->getActiveSheet()->getTabColor()->setRGB('e89e0b'); // Orange

// $objDrawing = new Drawing();
// $objDrawing->setName('pso');
// $objDrawing->setDescription('pso_logo');
// $objDrawing->setPath('logo_pso.jpg');
// $objDrawing->setCoordinates('A1');                      
// //setOffsetX works properly
// $objDrawing->setOffsetX(5); 
// $objDrawing->setOffsetY(5);                
// //set width, height
// $objDrawing->setWidth(150); 
// $objDrawing->setHeight(70); 
// $objDrawing->setWorksheet($spreadsheet->getActiveSheet());

// $spreadsheet->getActiveSheet()->mergeCells('C1:G1');
// $spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
// $spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->mergeCells('C3:G3');
// $spreadsheet->getActiveSheet()->getCell('C3')->setValue('FORECOURT SURVEY AVERAGE RETAIL OUTLETS');
// $spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

// //////////////////////////////////////////////////

// $belowaverageSheetCount=$averageSheetCount+1;
// $spreadsheet->createSheet();
// $spreadsheet->setActiveSheetIndex($belowaverageSheetCount);
// $spreadsheet->getActiveSheet()->setTitle('BELOW AVERAGE');
// $spreadsheet->getActiveSheet()->getTabColor()->setRGB('FF0000'); // red

// $objDrawing = new Drawing();
// $objDrawing->setName('pso');
// $objDrawing->setDescription('pso_logo');
// $objDrawing->setPath('logo_pso.jpg');
// $objDrawing->setCoordinates('A1');                      
// //setOffsetX works properly
// $objDrawing->setOffsetX(5); 
// $objDrawing->setOffsetY(5);                
// //set width, height
// $objDrawing->setWidth(150); 
// $objDrawing->setHeight(70); 
// $objDrawing->setWorksheet($spreadsheet->getActiveSheet());

// $spreadsheet->getActiveSheet()->mergeCells('C1:G1');
// $spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
// $spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->mergeCells('C3:G3');
// $spreadsheet->getActiveSheet()->getCell('C3')->setValue('FORECOURT SURVEY BELOW AVERAGE RETAIL OUTLETS');
// $spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

// //////////////////////////////////////////////////

// $tankflushSheetCount=$belowaverageSheetCount+1;
// $spreadsheet->createSheet();
// $spreadsheet->setActiveSheetIndex($tankflushSheetCount);
// $spreadsheet->getActiveSheet()->setTitle('TANK FLUSH');
// $spreadsheet->getActiveSheet()->getTabColor()->setRGB('9fd66d'); // light green

// $objDrawing = new Drawing();
// $objDrawing->setName('pso');
// $objDrawing->setDescription('pso_logo');
// $objDrawing->setPath('logo_pso.jpg');
// $objDrawing->setCoordinates('A1');                      
// //setOffsetX works properly
// $objDrawing->setOffsetX(5); 
// $objDrawing->setOffsetY(5);                
// //set width, height
// $objDrawing->setWidth(150); 
// $objDrawing->setHeight(70); 
// $objDrawing->setWorksheet($spreadsheet->getActiveSheet());

// $spreadsheet->getActiveSheet()->mergeCells('C1:G1');
// $spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
// $spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->mergeCells('C3:G3');
// $spreadsheet->getActiveSheet()->getCell('C3')->setValue('TANK FLUSH DETAIL REPORT');
// $spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// $spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

//////////////////////////////////////////////////

$defectedSheetCount=$tankflushSheetCount+1;
$spreadsheet->createSheet();
$spreadsheet->setActiveSheetIndex($defectedSheetCount);
$spreadsheet->getActiveSheet()->setTitle('DEFECTED NOZZLE');
$spreadsheet->getActiveSheet()->getTabColor()->setRGB('9fd66d'); // light green

$objDrawing = new Drawing();
$objDrawing->setName('pso');
$objDrawing->setDescription('pso_logo');
$objDrawing->setPath('logo_pso.jpg');
$objDrawing->setCoordinates('A1');                      
//setOffsetX works properly
$objDrawing->setOffsetX(5); 
$objDrawing->setOffsetY(5);                
//set width, height
$objDrawing->setWidth(150); 
$objDrawing->setHeight(70); 
$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

$spreadsheet->getActiveSheet()->mergeCells('C1:G1');
$spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
$spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->mergeCells('C3:G3');
$spreadsheet->getActiveSheet()->getCell('C3')->setValue('DEFECTED NOZZLE DETAIL REPORT');
$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

//////////////////////////////////////////////////

$resetSheetCount=$defectedSheetCount+1;
$spreadsheet->createSheet();
$spreadsheet->setActiveSheetIndex($resetSheetCount);
$spreadsheet->getActiveSheet()->setTitle('RESET NOZZLE');
$spreadsheet->getActiveSheet()->getTabColor()->setRGB('9fd66d'); // light green

$objDrawing = new Drawing();
$objDrawing->setName('pso');
$objDrawing->setDescription('pso_logo');
$objDrawing->setPath('logo_pso.jpg');
$objDrawing->setCoordinates('A1');                      
//setOffsetX works properly
$objDrawing->setOffsetX(5); 
$objDrawing->setOffsetY(5);                
//set width, height
$objDrawing->setWidth(150); 
$objDrawing->setHeight(70); 
$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

$spreadsheet->getActiveSheet()->mergeCells('C1:G1');
$spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
$spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->mergeCells('C3:G3');
$spreadsheet->getActiveSheet()->getCell('C3')->setValue('RESET NOZZLE DETAIL REPORT');
$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

$hseCount=$resetSheetCount+1;

/*

$forecourtCount;
//$hseSheetCount = $resetSheetCount+1;

$spreadsheet->setActiveSheetIndex(0);

		*/
		/////////////////////////////// GAIN START///////////////////////////////////
	
		
		/////////////////////////////// TANK FLUSH START///////////////////////////////////
		$spreadsheet->setActiveSheetIndex($tankflushSheetCount);

		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(14);	

		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'Date');
		$spreadsheet->getActiveSheet()->SetCellValue('B7', 'Name (TM/BM)'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C7', 'Station Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('D7', 'Station Code');
		$spreadsheet->getActiveSheet()->SetCellValue('E7', 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('F7', 'Sales Area');
		$spreadsheet->getActiveSheet()->SetCellValue('G7', 'Product');
		
		$spreadsheet->getActiveSheet()->getStyle('A7:G7')->applyFromArray($styleArray);		
		
		$inspec_qry = $_SESSION['inspection_query'];

		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);

		while($row_inspection = oci_fetch_row($query1)){
			
			$qry_sql = "select inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name, products.id, products.name ,inspections.inspection_id 
			FROM inspections 
			inner join tanksreadings ON tanksreadings.inspection_id = inspections.inspection_id 
			inner join products ON tanksreadings.product_id = products.id  
			inner join users ON inspections.inspectedby = users.id 
			inner join stations ON stations.id = inspections.stationid 
			inner join salesarea_station ON stations.id = salesarea_station.station_id 
			inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id 
			inner join divisions ON divisions.id = sales_areas.division_id 
			WHERE tanksreadings.flush = 1 and inspections.inspection_id = $row_inspection[0]";							
								
			$sql = oci_parse($connect,$qry_sql);
			$res = oci_execute($sql);

			while($row_tank_flush = oci_fetch_row($sql)){
				$date = $row_tank_flush[0];
				$name = $row_tank_flush[1];
				$station_name = $row_tank_flush[2];
				$station_code = $row_tank_flush[3];
				$division = $row_tank_flush[4];
				$sales_area = $row_tank_flush[5];
				$product = $row_tank_flush[7]; // contains product name
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_tank_flush, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_tank_flush, $name); 
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_tank_flush, $station_name); 
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_tank_flush, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_tank_flush, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_tank_flush, $sales_area);		
				$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_tank_flush, $product);		

				$rowcount_tank_flush++;
			}		
		}
		$rowcount_tank_flush1=$rowcount_tank_flush-1;
		$spreadsheet->getActiveSheet()->getStyle('A7:G'.$rowcount_tank_flush1)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A7:G'.$rowcount_tank_flush1)->applyFromArray($BiStyle);
		
		/////////////////////////////// TANK FLUSH END ///////////////////////////////

		/////////////////////////////// DEFECTED NOZZLE START///////////////////////////////////
		$spreadsheet->setActiveSheetIndex($defectedSheetCount);
		
		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(14);			
		
		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'Date');
		$spreadsheet->getActiveSheet()->SetCellValue('B7', 'Name (TM/BM)'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C7', 'Station Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('D7', 'Station Code');
		$spreadsheet->getActiveSheet()->SetCellValue('E7', 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('F7', 'Sales Area');
		$spreadsheet->getActiveSheet()->SetCellValue('G7', 'Product');
		$spreadsheet->getActiveSheet()->SetCellValue('H7', 'Nozzle Reading');
		
		$spreadsheet->getActiveSheet()->getStyle('A7:H7')->applyFromArray($styleArray);		
		
		$inspec_qry = $_SESSION['inspection_query'];
		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);

		while($row_inspection = oci_fetch_row($query1)){

			$qry_sql = "select inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name, products.id, products.name, nozzlesreadings.nozzle_reading ,inspections.inspection_id 
				FROM inspections 
				inner join nozzlesreadings ON nozzlesreadings.inspection_id = inspections.inspection_id 
				inner join products ON nozzlesreadings.product_id = products.id  
				inner join users ON inspections.inspectedby = users.id 
				inner join stations ON stations.id = inspections.stationid 
				inner join salesarea_station ON stations.id = salesarea_station.station_id 
				inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id 
				inner join divisions ON divisions.id = sales_areas.division_id 
				WHERE nozzlesreadings.defected = 1 and inspections.inspection_id = $row_inspection[0]";
													
			$sql = oci_parse($connect,$qry_sql);
			$res = oci_execute($sql);
		
			while($row_defected_nozzle = oci_fetch_row($sql)){
				$date = $row_defected_nozzle[0];
				$name = $row_defected_nozzle[1];
				$station_name = $row_defected_nozzle[2];
				$station_code = $row_defected_nozzle[3];
				$division = $row_defected_nozzle[4];
				$sales_area = $row_defected_nozzle[5];
				$product = $row_defected_nozzle[7];
				$reading = $row_defected_nozzle[8];
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_defected_nozzle, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_defected_nozzle, $name); 
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_defected_nozzle, $station_name); 
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_defected_nozzle, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_defected_nozzle, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_defected_nozzle, $sales_area);		
				$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_defected_nozzle, $product);		
				$spreadsheet->getActiveSheet()->SetCellValue('H'.$rowcount_defected_nozzle, $reading);		

				$rowcount_defected_nozzle++;
			}
		}
		$rowcount_defected_nozzle1=$rowcount_defected_nozzle-1;
		$spreadsheet->getActiveSheet()->getStyle('A7:H'.$rowcount_defected_nozzle1)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A7:H'.$rowcount_defected_nozzle1)->applyFromArray($BiStyle);
		
		/////////////////////////////// DEFECTED NOZZLE END ///////////////////////////////		

		/////////////////////////////// RESET NOZZLE START///////////////////////////////////
		$spreadsheet->setActiveSheetIndex($resetSheetCount);
		
		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(14);			

		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'Date');
		$spreadsheet->getActiveSheet()->SetCellValue('B7', 'Name (TM/BM)'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C7', 'Station Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('D7', 'Station Code');
		$spreadsheet->getActiveSheet()->SetCellValue('E7', 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('F7', 'Sales Area');
		$spreadsheet->getActiveSheet()->SetCellValue('G7', 'Product');
		$spreadsheet->getActiveSheet()->SetCellValue('H7', 'Nozzle Reading');
		
		$spreadsheet->getActiveSheet()->getStyle('A7:H7')->applyFromArray($styleArray);		
	
		$inspec_qry = $_SESSION['inspection_query'];
		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);

		while($row_inspection = oci_fetch_row($query1)){

			$qry_sql = "select inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name, products.id, products.name, nozzlesreadings.nozzle_reading ,inspections.inspection_id 
				FROM inspections 
				inner join nozzlesreadings ON nozzlesreadings.inspection_id = inspections.inspection_id 
				inner join products ON nozzlesreadings.product_id = products.id  
				inner join users ON inspections.inspectedby = users.id 
				inner join stations ON stations.id = inspections.stationid 
				inner join salesarea_station ON stations.id = salesarea_station.station_id 
				inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id 
				inner join divisions ON divisions.id = sales_areas.division_id 
				WHERE nozzlesreadings.reset = 1 and inspections.inspection_id = $row_inspection[0]";
													
			$sql = oci_parse($connect,$qry_sql);
			$res = oci_execute($sql);
		
			while($row_reset_nozzle = oci_fetch_row($sql)){
				$date = $row_reset_nozzle[0];
				$name = $row_reset_nozzle[1];
				$station_name = $row_reset_nozzle[2];
				$station_code = $row_reset_nozzle[3];
				$division = $row_reset_nozzle[4];
				$sales_area = $row_reset_nozzle[5];
				$product = $row_reset_nozzle[7];
				$reading = $row_reset_nozzle[8];
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_reset_nozzle, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_reset_nozzle, $name); 
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_reset_nozzle, $station_name); 
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_reset_nozzle, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_reset_nozzle, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_reset_nozzle, $sales_area);		
				$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_reset_nozzle, $product);		
				$spreadsheet->getActiveSheet()->SetCellValue('H'.$rowcount_reset_nozzle, $reading);		

				$rowcount_reset_nozzle++;
			}
		}
		$rowcount_reset_nozzle1=$rowcount_reset_nozzle-1;
		$spreadsheet->getActiveSheet()->getStyle('A7:H'.$rowcount_reset_nozzle1)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A7:H'.$rowcount_reset_nozzle1)->applyFromArray($BiStyle);

		/////////////////////////////// RESET NOZZLE END ///////////////////////////////


		/////////////////////////// Gain Loss for each Station  //////////////////////////////

		$gainLossStationCount = $hseCount; // set according to your sheet count
		$tempCount =1;
		$all_inspections = $_SESSION['inspection_query'];

		$sql_stations_ids = "select distinct station_id from calculation where inspection_id IN (".$all_inspections.") order by station_id";
		$stations_ids = oci_parse($connect,$sql_stations_ids);
		$res_stations_ids = oci_execute($stations_ids);

		while($row = oci_fetch_row($stations_ids)){

			// fetch first inspection ids ordered by date
			$sql_first_insp = $all_inspections." and i.stationid = $row[0] order by i.inspection_id asc";
			$inspections_query_first = oci_parse($connect,$sql_first_insp);
			$res_first_insp = oci_execute($inspections_query_first);
			$row_first = oci_fetch_row($inspections_query_first);
			$first_insp_id = $row_first[0];

			// first inspection date
			$first_date = oci_parse($connect,"select inspection_date from inspections where inspection_id=$first_insp_id");
			$res_first_date = oci_execute($first_date);
			$row_first_date = oci_fetch_row($first_date);
			$first_insp_date = $row_first_date[0];

			// fetch last inspection ids ordered by date
			$sql_last_insp = $all_inspections." and i.stationid = $row[0] order by i.inspection_id desc";
			$inspections_query_last = oci_parse($connect,$sql_last_insp);
			$res_last_insp = oci_execute($inspections_query_last);
			$row_last = oci_fetch_row($inspections_query_last);
			$last_insp_id = $row_last[0];

			// last inspection date
			$last_date = oci_parse($connect,"select inspection_date from inspections where inspection_id=$last_insp_id");
			$res_last_date = oci_execute($last_date);
			$row_last_date = oci_fetch_row($last_date);
			$last_insp_date = $row_last_date[0];

			$spreadsheet->createSheet();
			$spreadsheet->setActiveSheetIndex($gainLossStationCount);
			$spreadsheet->getActiveSheet()->setTitle('GAIN LOSS '.$tempCount);
			//$spreadsheet->getActiveSheet()->getTabColor()->setRGB('fcf805'); //Yellow
			
			$objDrawing = new Drawing();
			$objDrawing->setName('pso');
			$objDrawing->setDescription('pso_logo');
			$objDrawing->setPath('logo_pso.jpg');
			$objDrawing->setCoordinates('A1');                      
			//setOffsetX works properly
			$objDrawing->setOffsetX(5); 
			$objDrawing->setOffsetY(5);                
			//set width, height
			$objDrawing->setWidth(150); 
			$objDrawing->setHeight(70); 
			$objDrawing->setWorksheet($spreadsheet->getActiveSheet());
			
			
			$spreadsheet->getActiveSheet()->mergeCells('B1:C1');
			$spreadsheet->getActiveSheet()->getCell('B1')->setValue('SAY NO TO CORRUPTION');
			$spreadsheet->getActiveSheet()->getStyle('B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->mergeCells('B3:C3');
			$spreadsheet->getActiveSheet()->getCell('B3')->setValue('INVENTORY GAIN/LOSS');
			$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($heading);
			
			$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(20);
			$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(65);
			$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
			$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
			$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(15);
			$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);
			$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(15);

			$spreadsheet->getActiveSheet()->SetCellValue('A8', 'STOCK VARIATION'); 
			$spreadsheet->getActiveSheet()->SetCellValue('B8', 'Item Description'); 
			
			$alphabets = array('C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');	

			$qry_prd = "select name, id from products where id IN (select distinct product_id from calculation WHERE station_id = ".$row[0]." and inspection_id IN (".$all_inspections."))";
			$sql_prd = oci_parse($connect,$qry_prd);
			$res_prd = oci_execute($sql_prd);

			$alphaIndex = 0;
			while($row_prd = oci_fetch_row($sql_prd)){
				$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex]."8",$row_prd[0]);
				$alphaIndex++;
			}
			if ($alphaIndex > 0) {
				$alphaIndex--;
			}
			$spreadsheet->getActiveSheet()->getStyle('A8:'.$alphabets[$alphaIndex]."8")->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->getStyle('A8:'.$alphabets[$alphaIndex]."8")->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle('A8:'.$alphabets[$alphaIndex]."8")->applyFromArray($BiStyle);
											//============= Col A ============//
			$rowcount= 9;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'A');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Previous Physical Stock (Total of all tanks)');

			$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
			$result_products = oci_execute($sql_products);
			$alphaIndex=0;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_a = oci_parse($connect, "select col_a from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id = $first_insp_id ");
				$res_col_a = oci_execute($col_a);
				$row_col_a = oci_fetch_row($col_a);   
				$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex].$rowcount,$row_col_a[0]); 
				$alphaIndex++;
			}
										// ============ END Col A ==========//

										//============= Col B ============//
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'B');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Purchase as per PSO Invoice (SAP) between two inspections');

			$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
			$result_products = oci_execute($sql_products);
			$alphaIndex=0;

			$sql_outlet_code = oci_parse($connect, "SELECT outlet_code from stations where id=$row[0]");
			$res_outlet_code = oci_execute($sql_outlet_code);
			$row_outlet_code = oci_fetch_row($sql_outlet_code);

			while($rowproducts = oci_fetch_row($sql_products)){
				$sql_product_name = oci_parse($connect, "SELECT * FROM products WHERE id=$rowproducts[0]");
				$res_product_name = oci_execute($sql_product_name);
				$rowproduct_name = oci_fetch_row($sql_product_name);
				
				$col_b = oci_parse($connect, "SELECT sum(quantity) FROM purchase_F WHERE dealer_code='$row_outlet_code[0]' AND created_date BETWEEN '$first_insp_date' AND '$last_insp_date' AND product='$rowproduct_name[1]' AND is_used=1");
				$res_col_b = oci_execute($col_b);
				$row_col_b = oci_fetch_row($col_b);   
				$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex].$rowcount,$row_col_b[0]); 
				$alphaIndex++;
			}
										// ============ END Col B ==========//

										//============= Col C ============//
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'C=A+B');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'A+B Available for Sale');

			$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
			$result_products = oci_execute($sql_products);
			$alphaIndex=0;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_c = oci_parse($connect, "select sum(col_c) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
				$res_col_c = oci_execute($col_c);
				$row_col_c = oci_fetch_row($col_c);   
				$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex].$rowcount,$row_col_c[0]); 
				$alphaIndex++;
			}
										// ============ END Col C ==========//

										//============= Col D ============//
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'D');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Sales as per meter reading (Nozzle sales)');

			$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
			$result_products = oci_execute($sql_products);
			$alphaIndex=0;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_d = oci_parse($connect, "select sum(col_d) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
				$res_col_d = oci_execute($col_d);
				$row_col_d = oci_fetch_row($col_d);   
				$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex].$rowcount,$row_col_d[0]); 
				$alphaIndex++;
			}
										// ============ END Col D ==========//
										
										//============= Col E ============//
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'E=C-D');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'C-D Book Stock');

			$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
			$result_products = oci_execute($sql_products);
			$alphaIndex=0;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_e = oci_parse($connect, "select sum(col_e) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
				$res_col_e = oci_execute($col_e);
				$row_col_e = oci_fetch_row($col_e);   
				$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex].$rowcount,$row_col_e[0]); 
				$alphaIndex++;
			}
										// ============ END Col E ==========//

										//============= Col F ============//
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'F');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Current Physical Stock (Total of all tanks)');

			$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
			$result_products = oci_execute($sql_products);
			$alphaIndex=0;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_f = oci_parse($connect, "select col_f from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id = $last_insp_id ");
				$res_col_f = oci_execute($col_f);
				$row_col_f = oci_fetch_row($col_f);   
				$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex].$rowcount,$row_col_f[0]); 
				$alphaIndex++;
			}
										// ============ END Col F ==========//

										//============= Col F-E ============//
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'F-E');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'F-E Gain / Loss');

			$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
			$result_products = oci_execute($sql_products);
			$alphaIndex=0;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_result = oci_parse($connect, "select sum(col_result) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
				$res_col_result = oci_execute($col_result);
				$row_col_result = oci_fetch_row($col_result);   
				$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex].$rowcount,$row_col_result[0]); 
				$alphaIndex++;
			}
			if ($alphaIndex > 0) {
				$alphaIndex--;
			}
			$spreadsheet->getActiveSheet()->getStyle("A9:".$alphabets[$alphaIndex]."".$rowcount."")->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle("A9:".$alphabets[$alphaIndex]."".$rowcount."")->applyFromArray($BiStyle);	
										// ============ END Col F-E ==========//
			$gainLossStationCount++;
			$tempCount++;

		}

		////////////////////////// End Gain Loss for each Station /////////////////////////////////		
		
		

		/////////////////////////// HSE Sheets///////////////////////////////////	
		
		
	
	//$spreadsheet->setActiveSheetIndex(0);
	
	header('Content-Type: application/octet-stream');
	header("Content-Disposition: attachment; filename=Consolidated Inspection Summary.xls");
	header("Pragma: no-cache");
	header("Expires: 0");

	$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
	$objWriter->save('php://output');

}
?>