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
	
	$safecount = $_SESSION["rowcount_safe"];
	$unsafecount = $_SESSION["rowcount_unsafe"];
	$goodcount = $_SESSION["rowcount_good"];
	$avgcount = $_SESSION["rowcount_average"];
	$belowavgcount = $_SESSION["rowcount_belowavg"];
	
	$gaincount = $_SESSION["rowcount_totalgain"];
	$losscount = $_SESSION["rowcount_totalloss"];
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
$rowcount_gain_loss=8;
$rowcount_gain=9;
$rowcount_loss=9;
$rowcount_safe=8;
$rowcount_unsafe=8;
$rowcount_good=8;
$rowcount_average=8;
$rowcount_belowavg=8;
$rowcount_tank_flush=8;
$rowcount_defected_nozzle=8;
$rowcount_reset_nozzle=8;
$rowcount_hse=8;
$rowcount_forecourt=8;
$nozzleMainPage = 0;
$tankMainPage = 0;
$rowcount_gain1=0;
$rowcount_loss1=0;
$rowcount_safe1=0;
$rowcount_unsafe1=0;
$rowcount_good1=0;
$rowcount_average1=0;
$rowcount_belowavg1=0;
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
$spreadsheet->getActiveSheet()->getCell('B3')->setValue('HSE & FORECOURT REPORT');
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

$rowCountMain=17;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowCountMain, 'Station Name');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowCountMain, 'Station Code'); 
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowCountMain, 'Division'); 
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowCountMain, 'Sales Area');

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
$rowCountMain = $rowCountMain-1;
// styling table holding inspections details (Main Sheet)
$spreadsheet->getActiveSheet()->getStyle('A18:D'.$rowCountMain)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A18:D'.$rowCountMain)->applyFromArray($BiStyle);

$rowCountInspectionTableHeading = 17; //setting it back so that styling is applied to inspection details headings row

/*
$i=1;
$hseSheetCount;
$forecourtSheetCount;
*/
$rowcount = $rowCountMain+1;


//////////////////////////////////////////////////////////////
/*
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

$spreadsheet->getActiveSheet()->mergeCells('C2:G2');
$spreadsheet->getActiveSheet()->getCell('C2')->setValue('INVENTORY GAIN');
$spreadsheet->getActiveSheet()->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($heading);

//////////////////////////////////////////////////////////////	

$lossSheetCount=$gainSheetCount+1;	
$spreadsheet->createSheet();
$spreadsheet->setActiveSheetIndex($lossSheetCount);
$spreadsheet->getActiveSheet()->setTitle('LOSS');
$spreadsheet->getActiveSheet()->getTabColor()->setRGB('FF0000'); // red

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

$spreadsheet->getActiveSheet()->mergeCells('C2:G2');
$spreadsheet->getActiveSheet()->getCell('C2')->setValue('INVENTORY LOSS');
$spreadsheet->getActiveSheet()->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($heading);
*/
//////////////////////////////////////////////////////////////	

$safeSheetCount=1;	
$spreadsheet->createSheet();
$spreadsheet->setActiveSheetIndex($safeSheetCount);
$spreadsheet->getActiveSheet()->setTitle('SAFE');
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
$spreadsheet->getActiveSheet()->getCell('C3')->setValue('HSE SURVEY SAFE RETAIL OUTLETS');
$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

//////////////////////////////////////////////////////////////	

$unsafeSheetCount=$safeSheetCount+1;	
$spreadsheet->createSheet();
$spreadsheet->setActiveSheetIndex($unsafeSheetCount);
$spreadsheet->getActiveSheet()->setTitle('UNSAFE');
$spreadsheet->getActiveSheet()->getTabColor()->setRGB('FF0000'); // red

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
$spreadsheet->getActiveSheet()->getCell('C3')->setValue('HSE SURVEY UNSAFE RETAIL OUTLETS');
$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

//////////////////////////////////////////////////

$goodSheetCount=$unsafeSheetCount+1;
$spreadsheet->createSheet();
$spreadsheet->setActiveSheetIndex($goodSheetCount);
$spreadsheet->getActiveSheet()->setTitle('GOOD');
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
$spreadsheet->getActiveSheet()->getCell('C3')->setValue('FORECOURT SURVEY GOOD RETAIL OUTLETS');
$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

/////////////////////////////////////////////////

$averageSheetCount=$goodSheetCount+1;
$spreadsheet->createSheet();
$spreadsheet->setActiveSheetIndex($averageSheetCount);
$spreadsheet->getActiveSheet()->setTitle('AVERAGE');
$spreadsheet->getActiveSheet()->getTabColor()->setRGB('e89e0b'); // Orange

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
$spreadsheet->getActiveSheet()->getCell('C3')->setValue('FORECOURT SURVEY AVERAGE RETAIL OUTLETS');
$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

//////////////////////////////////////////////////

$belowaverageSheetCount=$averageSheetCount+1;
$spreadsheet->createSheet();
$spreadsheet->setActiveSheetIndex($belowaverageSheetCount);
$spreadsheet->getActiveSheet()->setTitle('BELOW AVERAGE');
$spreadsheet->getActiveSheet()->getTabColor()->setRGB('FF0000'); // red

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
$spreadsheet->getActiveSheet()->getCell('C3')->setValue('FORECOURT SURVEY BELOW AVERAGE RETAIL OUTLETS');
$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

//////////////////////////////////////////////////
/*
$tankflushSheetCount=$belowaverageSheetCount+1;
$spreadsheet->createSheet();
$spreadsheet->setActiveSheetIndex($tankflushSheetCount);
$spreadsheet->getActiveSheet()->setTitle('TANK FLUSH');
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

$spreadsheet->getActiveSheet()->mergeCells('C2:G2');
$spreadsheet->getActiveSheet()->getCell('C2')->setValue('TANK FLUSH DETAIL REPORT');
$spreadsheet->getActiveSheet()->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($heading);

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

$spreadsheet->getActiveSheet()->mergeCells('C2:G2');
$spreadsheet->getActiveSheet()->getCell('C2')->setValue('DEFECTED NOZZLE DETAIL REPORT');
$spreadsheet->getActiveSheet()->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($heading);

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

$spreadsheet->getActiveSheet()->mergeCells('C2:G2');
$spreadsheet->getActiveSheet()->getCell('C2')->setValue('RESET NOZZLE DETAIL REPORT');
$spreadsheet->getActiveSheet()->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($heading);
*/
$hseCount=$belowaverageSheetCount+1;

		/////////////////////////////// GAIN START///////////////////////////////////
	    /*
		$spreadsheet->setActiveSheetIndex($gainSheetCount);
		
		$azRange = range('A', 'Z');
		foreach ($azRange as $letter)
		{
			$spreadsheet->getActiveSheet()->getColumnDimension($letter)->setWidth(14);
		}
		
		$spreadsheet->getActiveSheet()->mergeCells('B6:C6');
		$spreadsheet->getActiveSheet()->SetCellValue('A6', 'Date');
		$spreadsheet->getActiveSheet()->SetCellValue('B6', $report_date);
		$spreadsheet->getActiveSheet()->getStyle('A6')->applyFromArray($styleArray);
		
		$spreadsheet->getActiveSheet()->SetCellValue('A8', 'Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('B8', 'Station Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C8', 'Station Code');
		$spreadsheet->getActiveSheet()->SetCellValue('D8', 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('E8', 'Sales Area');
		
		$alphabets = array('F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
		$alphaIndex = 0;

		$inspec_qry = $_SESSION['inspection_query'];
		$from_date = $_SESSION['from_date'];
		$to_date = $_SESSION['to_date'];

		$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE col_result >= 0 and inspection_id IN(".$inspec_qry.")) order by id";
		$sql_prd = oci_parse($connect,$qry_prd);
		$res_prd = oci_execute($sql_prd);

		while($row_prd = oci_fetch_row($sql_prd)){
			$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex]."8",$row_prd[0]);
			$alphaIndex++;
		}

		if ($alphaIndex > 0) {
			$alphaIndex--;
		}
		$spreadsheet->getActiveSheet()->getStyle("A8:".$alphabets[$alphaIndex]."8")->applyFromArray($styleArray);		
		
		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);
				 
		while($row_inspection = oci_fetch_row($query1)){
			$qry_sql = "select distinct inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name ,inspections.inspection_id
			FROM inspections 
			inner join calculation ON inspections.inspection_id = calculation.inspection_id
			inner join stations ON inspections.stationid = stations.id
			inner join users ON inspections.inspectedby = users.id
			inner join salesarea_station ON stations.id = salesarea_station.station_id
			inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
			inner join divisions ON divisions.id = sales_areas.division_id
			WHERE calculation.col_result >= 0 and inspections.inspection_id = $row_inspection[0]";
				 	
			$sql = oci_parse($connect,$qry_sql);
			$res = oci_execute($sql);	
			while($row_gain = oci_fetch_row($sql)){
				$name = $row_gain[1];
				$station_name = $row_gain[2];
				$station_code = $row_gain[3];
				$division = $row_gain[4];
				$sales_area = $row_gain[5];

				$productCol = 0;
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_gain, $name);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_gain, $station_name);  
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_gain, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_gain, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_gain, $sales_area);
				
				// show product values here
				$sql_prd1 = oci_parse($connect,$qry_prd);
				$res_prd1 = oci_execute($sql_prd1);
					
				while($row_prd1 = oci_fetch_row($sql_prd1))
				{
					$qry_prd_val = "select col_result from calculation WHERE col_result >= 0 and product_id=". $row_prd1[1] ." and inspection_id = ".$row_gain[6] ;
					$sql_prd_val = oci_parse($connect,$qry_prd_val);
					$res_prd_val = oci_execute($sql_prd_val);
					$row_prd_val = oci_fetch_row($sql_prd_val);
					$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$productCol]."".$rowcount_gain,$row_prd_val[0]);
					$productCol++;
				}	
				
				$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount_gain.':'.$alphabets[$productCol]."".$rowcount_gain)->applyFromArray($successColor);

				$rowcount_gain++;
			}
		}
		$rowcount_gain1=$rowcount_gain-1;
		$spreadsheet->getActiveSheet()->getStyle('A6:C6')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A8:'.$alphabets[$alphaIndex]."".$rowcount_gain1)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A8:'.$alphabets[$alphaIndex]."".$rowcount_gain1)->applyFromArray($BiStyle);	
		

		/////////////////////////////// GAIN END ///////////////////////////////

		/////////////////////////////// LOSS START///////////////////////////////////
	
		$spreadsheet->setActiveSheetIndex($lossSheetCount);

		$azRange = range('A', 'Z');
		foreach ($azRange as $letter)
		{
			$spreadsheet->getActiveSheet()->getColumnDimension($letter)->setWidth(14);
		}
		
		$spreadsheet->getActiveSheet()->mergeCells('B6:C6');
		$spreadsheet->getActiveSheet()->SetCellValue('A6', 'Date');
		$spreadsheet->getActiveSheet()->SetCellValue('B6', $report_date);
		$spreadsheet->getActiveSheet()->getStyle('A6')->applyFromArray($styleArray);
		
		$spreadsheet->getActiveSheet()->SetCellValue('A8', 'Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('B8', 'Station Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C8', 'Station Code');
		$spreadsheet->getActiveSheet()->SetCellValue('D8', 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('E8', 'Sales Area');
		
		$alphabets = array('F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
		$alphaIndex = 0;

		$inspec_qry = $_SESSION['inspection_query'];
		$from_date = $_SESSION['from_date'];
		$to_date = $_SESSION['to_date'];

		$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE col_result < 0 and inspection_id IN(".$inspec_qry.")) order by id";
		$sql_prd = oci_parse($connect,$qry_prd);
		$res_prd = oci_execute($sql_prd);

		while($row_prd = oci_fetch_row($sql_prd)){
			$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex]."8",$row_prd[0]);
			$alphaIndex++;
		}

		if ($alphaIndex > 0) {
			$alphaIndex--;
		}
		$spreadsheet->getActiveSheet()->getStyle("A8:".$alphabets[$alphaIndex]."8")->applyFromArray($styleArray);		
		
		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);
				 
		while($row_inspection = oci_fetch_row($query1)){
			$qry_sql = "select distinct inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name ,inspections.inspection_id
			FROM inspections 
			inner join calculation ON inspections.inspection_id = calculation.inspection_id
			inner join stations ON inspections.stationid = stations.id
			inner join users ON inspections.inspectedby = users.id
			inner join salesarea_station ON stations.id = salesarea_station.station_id
			inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
			inner join divisions ON divisions.id = sales_areas.division_id
			WHERE calculation.col_result < 0 and inspections.inspection_id = $row_inspection[0]";
				 	
			$sql = oci_parse($connect,$qry_sql);
			$res = oci_execute($sql);	
			while($row_gain = oci_fetch_row($sql)){
				$name = $row_gain[1];
				$station_name = $row_gain[2];
				$station_code = $row_gain[3];
				$division = $row_gain[4];
				$sales_area = $row_gain[5];

				$productCol = 0;
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_loss, $name);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_loss, $station_name);  
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_loss, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_loss, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_loss, $sales_area);
				
				// show product values here
				$sql_prd1 = oci_parse($connect,$qry_prd);
				$res_prd1 = oci_execute($sql_prd1);
					
				while($row_prd1 = oci_fetch_row($sql_prd1))
				{
					$qry_prd_val = "select col_result from calculation WHERE col_result < 0 and product_id=". $row_prd1[1] ." and inspection_id = ".$row_gain[6] ;
					$sql_prd_val = oci_parse($connect,$qry_prd_val);
					$res_prd_val = oci_execute($sql_prd_val);
					$row_prd_val = oci_fetch_row($sql_prd_val);
					$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$productCol]."".$rowcount_loss,$row_prd_val[0]);
					$productCol++;
				}	
				
				$spreadsheet->getActiveSheet()->getStyle('F'.$rowcount_loss.':'.$alphabets[$productCol]."".$rowcount_loss)->applyFromArray($dangerColor);

				$rowcount_loss++;
			}
		}
		$rowcount_loss1=$rowcount_loss-1;
		$spreadsheet->getActiveSheet()->getStyle('A6:C6')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A8:'.$alphabets[$alphaIndex]."".$rowcount_loss1)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A8:'.$alphabets[$alphaIndex]."".$rowcount_loss1)->applyFromArray($BiStyle);	
		*/				
		/////////////////////////////// LOSS END ///////////////////////////////		
	
		/////////////////////////////// SAFE START///////////////////////////////////
		$spreadsheet->setActiveSheetIndex($safeSheetCount);
		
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
		
		$spreadsheet->getActiveSheet()->getStyle('A7:F7')->applyFromArray($styleArray);		

		$inspec_qry = $_SESSION['inspection_query'];
		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);

		while($row_inspection = oci_fetch_row($query1)){
			$qry_sql = "select inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name,inspections.inspection_id 
			FROM inspections inner join hsedata ON inspections.inspection_id = hsedata.inspection_id
			inner join stations ON inspections.stationid = stations.id
			inner join users ON inspections.inspectedby = users.id
			inner join salesarea_station ON stations.id = salesarea_station.station_id
			inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
			inner join divisions ON divisions.id = sales_areas.division_id
			WHERE hsedata.survey_result='SAFE' and inspections.inspection_id = $row_inspection[0]";
										
			$sql = oci_parse($connect,$qry_sql);
			$result_safe = oci_execute($sql);
		
			while($row_safe = oci_fetch_row($sql)){
				$date = $row_safe[0];
				$name = $row_safe[1];
				$station_name = $row_safe[2];
				$station_code = $row_safe[3];
				$division = $row_safe[4];
				$sales_area = $row_safe[5];
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_safe, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_safe, $name); 
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_safe, $station_name); 
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_safe, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_safe, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_safe, $sales_area);		

				$rowcount_safe++;
			}	
		}
		$rowcount_safe1=$rowcount_safe-1;
		$spreadsheet->getActiveSheet()->getStyle('A7:F'.$rowcount_safe1)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A7:F'.$rowcount_safe1)->applyFromArray($BiStyle);
	
		/////////////////////////////// SAFE END ///////////////////////////////


		/////////////////////////////// UNSAFE START///////////////////////////////////
		$spreadsheet->setActiveSheetIndex($unsafeSheetCount);
		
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
		
		$spreadsheet->getActiveSheet()->getStyle('A7:F7')->applyFromArray($styleArray);		
		
		$inspec_qry = $_SESSION['inspection_query'];
		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);

		while($row_inspection = oci_fetch_row($query1)){
			$qry_sql = "select inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name,inspections.inspection_id 
			FROM inspections inner join hsedata ON inspections.inspection_id = hsedata.inspection_id
			inner join stations ON inspections.stationid = stations.id
			inner join users ON inspections.inspectedby = users.id
			inner join salesarea_station ON stations.id = salesarea_station.station_id
			inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
			inner join divisions ON divisions.id = sales_areas.division_id
			WHERE hsedata.survey_result='UNSAFE' and inspections.inspection_id = $row_inspection[0]";
										
			$sql = oci_parse($connect,$qry_sql);
			$result_safe = oci_execute($sql);

			while($row_unsafe = oci_fetch_row($sql)){
			$date = $row_unsafe[0];
			$name = $row_unsafe[1];
			$station_name = $row_unsafe[2];
			$station_code = $row_unsafe[3];
			$division = $row_unsafe[4];
			$sales_area = $row_unsafe[5];
			
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_unsafe, $date);
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_unsafe, $name); 
			$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_unsafe, $station_name); 
			$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_unsafe, $station_code);
			$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_unsafe, $division);
			$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_unsafe, $sales_area);		

			$rowcount_unsafe++;
			}
		}
		$rowcount_unsafe1=$rowcount_unsafe-1;
		$spreadsheet->getActiveSheet()->getStyle('A7:F'.$rowcount_unsafe1)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A7:F'.$rowcount_unsafe1)->applyFromArray($BiStyle);
		
		/////////////////////////////// UNSAFE END ///////////////////////////////

		/////////////////////////////// GOOD START///////////////////////////////////
		$spreadsheet->setActiveSheetIndex($goodSheetCount);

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
		
		$spreadsheet->getActiveSheet()->getStyle('A7:F7')->applyFromArray($styleArray);	
		
		$inspec_qry = $_SESSION['inspection_query'];
		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);

		while($row_inspection = oci_fetch_row($query1)){

			$qry_sql = "select inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name,inspections.inspection_id 
				FROM inspections 
				inner join forecourtdata ON inspections.inspection_id = forecourtdata.inspection_id
				inner join stations ON inspections.stationid = stations.id
				inner join users ON inspections.inspectedby = users.id
				inner join salesarea_station ON stations.id = salesarea_station.station_id
				inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
				inner join divisions ON divisions.id = sales_areas.division_id
			    WHERE forecourtdata.survey_result='GOOD' and inspections.inspection_id = $row_inspection[0]";
													
			$sql = oci_parse($connect,$qry_sql);
			$res = oci_execute($sql);
		
			while($row_good = oci_fetch_row($sql)){
				$date = $row_good[0];
				$name = $row_good[1];
				$station_name = $row_good[2];
				$station_code = $row_good[3];
				$division = $row_good[4];
				$sales_area = $row_good[5];
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_good, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_good, $name); 
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_good, $station_name); 
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_good, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_good, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_good, $sales_area);		

				$rowcount_good++;
			}
		}
		$rowcount_good1=$rowcount_good-1;
		$spreadsheet->getActiveSheet()->getStyle('A7:F'.$rowcount_good1)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A7:F'.$rowcount_good1)->applyFromArray($BiStyle);
	
		/////////////////////////////// GOOD END ///////////////////////////////

		/////////////////////////////// AVERAGE START///////////////////////////////////
		$spreadsheet->setActiveSheetIndex($averageSheetCount);
		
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
		
		$spreadsheet->getActiveSheet()->getStyle('A7:F7')->applyFromArray($styleArray);		
		
		$inspec_qry = $_SESSION['inspection_query'];
		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);

		while($row_inspection = oci_fetch_row($query1)){

			$qry_sql = "select inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name,inspections.inspection_id 
				FROM inspections 
				inner join forecourtdata ON inspections.inspection_id = forecourtdata.inspection_id
				inner join stations ON inspections.stationid = stations.id
				inner join users ON inspections.inspectedby = users.id
				inner join salesarea_station ON stations.id = salesarea_station.station_id
				inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
				inner join divisions ON divisions.id = sales_areas.division_id
			    WHERE forecourtdata.survey_result='AVERAGE' and inspections.inspection_id = $row_inspection[0]";
													
			$sql = oci_parse($connect,$qry_sql);
			$res = oci_execute($sql);
		
			while($row_average = oci_fetch_row($sql)){
				$date = $row_average[0];
				$name = $row_average[1];
				$station_name = $row_average[2];
				$station_code = $row_average[3];
				$division = $row_average[4];
				$sales_area = $row_average[5];
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_average, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_average, $name); 
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_average, $station_name); 
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_average, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_average, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_average, $sales_area);		

				$rowcount_average++;
			}	
		}
		$rowcount_average1=$rowcount_average-1;
		$spreadsheet->getActiveSheet()->getStyle('A7:F'.$rowcount_average1)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A7:F'.$rowcount_average1)->applyFromArray($BiStyle);
		
		/////////////////////////////// AVERAGE END ///////////////////////////////
		
		/////////////////////////////// BELOW AVERAGE START///////////////////////////////////
		$spreadsheet->setActiveSheetIndex($belowaverageSheetCount);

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
		
		$spreadsheet->getActiveSheet()->getStyle('A7:F7')->applyFromArray($styleArray);		
		
		$inspec_qry = $_SESSION['inspection_query'];
		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);

		while($row_inspection = oci_fetch_row($query1)){

			$qry_sql = "select inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name,inspections.inspection_id 
				FROM inspections 
				inner join forecourtdata ON inspections.inspection_id = forecourtdata.inspection_id
				inner join stations ON inspections.stationid = stations.id
				inner join users ON inspections.inspectedby = users.id
				inner join salesarea_station ON stations.id = salesarea_station.station_id
				inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
				inner join divisions ON divisions.id = sales_areas.division_id
			    WHERE forecourtdata.survey_result='BELOW AVERAGE' and inspections.inspection_id = $row_inspection[0]";
													
			$sql = oci_parse($connect,$qry_sql);
			$res = oci_execute($sql);
		
			while($row_belowavg = oci_fetch_row($sql)){
				$date = $row_belowavg[0];
				$name = $row_belowavg[1];
				$station_name = $row_belowavg[2];
				$station_code = $row_belowavg[3];
				$division = $row_belowavg[4];
				$sales_area = $row_belowavg[5];
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_belowavg, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_belowavg, $name); 
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_belowavg, $station_name); 
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_belowavg, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_belowavg, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_belowavg, $sales_area);		

				$rowcount_belowavg++;
			}
		}
		$rowcount_belowavg1=$rowcount_belowavg-1;
		$spreadsheet->getActiveSheet()->getStyle('A7:F'.$rowcount_belowavg1)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A7:F'.$rowcount_belowavg1)->applyFromArray($BiStyle);
		/////////////////////////////// BELOW AVERAGE END ///////////////////////////////
		
		/////////////////////////////// TANK FLUSH START///////////////////////////////////
/*		$spreadsheet->setActiveSheetIndex($tankflushSheetCount);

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
*/
		/////////////////////////////// RESET NOZZLE END ///////////////////////////////


		/////////////////////////// Gain Loss for each Station  //////////////////////////////
		/*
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
			
			$spreadsheet->getActiveSheet()->mergeCells('B2:C2');
			$spreadsheet->getActiveSheet()->getCell('B2')->setValue('INVENTORY GAIN/LOSS');
			$spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($heading);
			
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
		*/
		////////////////////////// End Gain Loss for each Station /////////////////////////////////		
		
		

		/////////////////////////// HSE Sheets///////////////////////////////////	
		
		$hseCount=$hseCount;
		$sheetCount = 1;
		
		$inspec_qry = $_SESSION['inspection_query'];
		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);

		while($row_inspection = oci_fetch_row($query1)){
	
		$sql1 = oci_parse($connect, "select hse1 from hsedata where inspection_id=$row_inspection[0]");
		$res1 = oci_execute($sql1);
		$row1 = oci_fetch_row($sql1);

		$sql2 = oci_parse($connect, "select hse2 from hsedata where inspection_id=$row_inspection[0]");
		$res2 = oci_execute($sql2);
		$row2 = oci_fetch_row($sql2);

		$sql3 = oci_parse($connect, "select hse3 from hsedata where inspection_id=$row_inspection[0]");
		$res3 = oci_execute($sql3);
		$row3 = oci_fetch_row($sql3);

		$sql4 = oci_parse($connect, "select hse4 from hsedata where inspection_id=$row_inspection[0]");
		$res4 = oci_execute($sql4);
		$row4 = oci_fetch_row($sql4);

		$sql5 = oci_parse($connect, "select hse5 from hsedata where inspection_id=$row_inspection[0]");
		$res5 = oci_execute($sql5);
		$row5 = oci_fetch_row($sql5);

		$sql6 = oci_parse($connect, "select hse6 from hsedata where inspection_id=$row_inspection[0]");
		$res6 = oci_execute($sql6);
		$row6 = oci_fetch_row($sql6);

		$sql7 = oci_parse($connect, "select hse7 from hsedata where inspection_id=$row_inspection[0]");
		$res7 = oci_execute($sql7);
		$row7 = oci_fetch_row($sql7);

		$sql8 = oci_parse($connect, "select hse8 from hsedata where inspection_id=$row_inspection[0]");
		$res8 = oci_execute($sql8);
		$row8 = oci_fetch_row($sql8);

		$sql9 = oci_parse($connect, "select hse9 from hsedata where inspection_id=$row_inspection[0]");
		$res9 = oci_execute($sql9);
		$row9 = oci_fetch_row($sql9);

		$sql10 = oci_parse($connect, "select hse10 from hsedata where inspection_id=$row_inspection[0]");
		$res10 = oci_execute($sql10);
		$row10 = oci_fetch_row($sql10);

		$sql11 = oci_parse($connect, "select hse11 from hsedata where inspection_id=$row_inspection[0]");
		$res11 = oci_execute($sql11);
		$row11 = oci_fetch_row($sql11);

		$sql12 = oci_parse($connect, "select hse12 from hsedata where inspection_id=$row_inspection[0]");
		$res12 = oci_execute($sql12);
		$row12 = oci_fetch_row($sql12);

		$sql13 = oci_parse($connect, "select hse13 from hsedata where inspection_id=$row_inspection[0]");
		$res13 = oci_execute($sql13);
		$row13 = oci_fetch_row($sql13);

		$sqlcomment = oci_parse($connect, "select hse_comment from hsedata where inspection_id=$row_inspection[0]");
		$rescomment = oci_execute($sqlcomment);
		$rowcomment = oci_fetch_row($sqlcomment);

		if($row1[0]=='1'){ $result1='Yes';} else if($row1[0]=='0'){ $result1='No'; } else if($row1[0]=='2') { $result1='NA'; }

		if($row2[0]=='1'){ $result2='Yes';} else if($row2[0]=='0'){ $result2='No'; } else if($row2[0]=='2') { $result2='NA'; }

		if($row3[0]=='1'){ $result3='Yes';} else if($row3[0]=='0'){ $result3='No'; } else if($row3[0]=='2') { $result3='NA'; }

		if($row4[0]=='1'){ $result4='Yes';} else if($row4[0]=='0'){ $result4='No'; } else if($row4[0]=='2') { $result4='NA'; }

		if($row5[0]=='1'){ $result5='Yes';} else if($row5[0]=='0'){ $result5='No'; } else if($row5[0]=='2') { $result5='NA'; }

		if($row6[0]=='1'){ $result6='Yes';} else if($row6[0]=='0'){ $result6='No'; } else if($row6[0]=='2') { $result6='NA'; }

		if($row7[0]=='1'){ $result7='Yes';} else if($row7[0]=='0'){ $result7='No'; } else if($row7[0]=='2') { $result7='NA'; }

		if($row8[0]=='1'){ $result8='Yes';} else if($row8[0]=='0'){ $result8='No'; } else if($row8[0]=='2') { $result8='NA'; }

		if($row9[0]=='1'){ $result9='Yes';} else if($row9[0]=='0'){ $result9='No'; } else if($row9[0]=='2') { $result9='NA'; }

		if($row10[0]=='1'){ $result10='Yes';} else if($row10[0]=='0'){ $result10='No'; } else if($row10[0]=='2') { $result10='NA'; }

		if($row11[0]=='1'){ $result11='Yes';} else if($row11[0]=='0'){ $result11='No'; } else if($row11[0]=='2') { $result11='NA'; }

		if($row12[0]=='1'){ $result12='Yes';} else if($row12[0]=='0'){ $result12='No'; } else if($row12[0]=='2') { $result12='NA'; }

		if($row13[0]=='1'){ $result13='Yes';} else if($row13[0]=='0'){ $result13='No'; } else if($row13[0]=='2') { $result13='NA'; }

		
		$spreadsheet->createSheet();
		$spreadsheet->setActiveSheetIndex($hseCount);
		$spreadsheet->getActiveSheet()->setTitle('HSE '.$sheetCount);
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

		$spreadsheet->getActiveSheet()->mergeCells('B1:E1');
		$spreadsheet->getActiveSheet()->getCell('B1')->setValue('SAY NO TO CORRUPTION');
		$spreadsheet->getActiveSheet()->getStyle('B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->mergeCells('B3:E3');
		$spreadsheet->getActiveSheet()->getCell('B3')->setValue('HSE SURVEY REPORT');
		$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($heading);	
	
		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(60);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(30);
	
		
		// fetch station name
		$sql_station_name = oci_parse($connect, "select s.name,s.outlet_code,s.id from stations s, inspections i where s.id=i.stationid and i.inspection_id = $row_inspection[0]");
		$res_station_name = oci_execute($sql_station_name);
		$row_station_name = oci_fetch_row($sql_station_name);
		
		$sql_salesarea = oci_parse($connect, "select salesarea_id from salesarea_station where station_id = $row_station_name[2]");
		$res_salesarea = oci_execute($sql_salesarea);
		$row_salesarea = oci_fetch_row($sql_salesarea);
		
		$sql_salesarea_division = oci_parse($connect, "select s.name, d.name from sales_areas s, divisions d where s.division_id=d.id and s.id=$row_salesarea[0]");
		$res_salesarea_division = oci_execute($sql_salesarea_division);
		$row_salesarea_division = oci_fetch_row($sql_salesarea_division);
		
		$date_from_to = '';
		if($_SESSION['fromDate_CIS']==null){
		$date_from_to = ''; } else{
		$date_from_to = ' From '.$_SESSION['fromDate_CIS'].' To '.$_SESSION['toDate_CIS'];
		}
		
		$rowcount0=6;
		$rowcount=6;
		
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Outlet Code: '.$row_station_name[1]);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Station Name: '.$row_station_name[0]);
		$rowcount++;
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Division: '.$row_salesarea_division[1]);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Sales Area: '.$row_salesarea_division[0]);
		$rowcount++;
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date: '.$date_from_to);

		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

		$rowcount = $rowcount+2;
		//$rowcount=6;
		$rowcount_hse=$rowcount;

		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':B'.$rowcount)->applyFromArray($styleArray1);
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':B'.$rowcount)->applyFromArray($bgColor);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'HSE Survey');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Result');

		$rowcount++;

		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'3kg CO2. fire extinguisher with valid expiry is available for electrical room/ Diesel Generator Set');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result1);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'50kg DCP trolley with valid expiry is properly placed in tank area');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result2);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'6kg DCP fire extinguisher with valid expiry is available and properly pressurized');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result3);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Earthing is properly done to all necessary equipments');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result4);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All wiring is properly covered and there are no loose or open wires');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result5);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Gas leakage detection system at CNG section is available and working');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result6);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'The following signs are clearly visible and properly placed at island or canopy columns, No smoking, Swith- Off Engine, Switch- Off Mobile');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result7);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Compressors duly covered with protective guards');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result8);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Bonding cable is properly intact and working');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result9);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Sufficient sand buckets are available filled with clean and dry sand');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result10);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Toilets are clean and properly maintained');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result11);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'The Shop Stop sell any explosive items like lighters, match box');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result12);

		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'The CNG compressor room is free of any hazardous or unnecessary materials');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result13);

		$rowcount++;
		$rowcount++;
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'HSE Comment');
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$rowcomment[0]);


		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse.':B'.$rowcount)->applyFromArray($BStyle);	
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse.':B'.$rowcount)->applyFromArray($BiStyle);

		
		$hseCount++;
		$sheetCount++;
		
		}
		

		/////////////////////////// Forecourt Sheets///////////////////////////////////	

		$fcCount=$hseCount;
		$sheetCount = 1;
		
		$inspec_qry = $_SESSION['inspection_query'];
		$query1 = oci_parse($connect, $inspec_qry);
		$res_inspection = oci_execute($query1);

		while($row_inspection = oci_fetch_row($query1)){
	
		$sqlf1 = oci_parse($connect, "select fc1 from forecourtdata where inspection_id=$row_inspection[0]");
		$res1 = oci_execute($sqlf1);
		$row1 = oci_fetch_row($sqlf1);

		$sqlf2 = oci_parse($connect, "select fc2 from forecourtdata where inspection_id=$row_inspection[0]");
		$res2 = oci_execute($sqlf2);
		$row2 = oci_fetch_row($sqlf2);

		$sqlf3 = oci_parse($connect, "select fc3 from forecourtdata where inspection_id=$row_inspection[0]");
		$res3 = oci_execute($sqlf3);
		$row3 = oci_fetch_row($sqlf3);

		$sqlf4 = oci_parse($connect, "select fc4 from forecourtdata where inspection_id=$row_inspection[0]");
		$res4 = oci_execute($sqlf4);
		$row4 = oci_fetch_row($sqlf4);

		$sqlf5 = oci_parse($connect, "select fc5 from forecourtdata where inspection_id=$row_inspection[0]");
		$res5 = oci_execute($sqlf5);
		$row5 = oci_fetch_row($sqlf5);

		$sqlf6 = oci_parse($connect, "select fc6 from forecourtdata where inspection_id=$row_inspection[0]");
		$res6 = oci_execute($sqlf6);
		$row6 = oci_fetch_row($sqlf6);

		$sqlf7 = oci_parse($connect, "select fc7 from forecourtdata where inspection_id=$row_inspection[0]");
		$res7 = oci_execute($sqlf7);
		$row7 = oci_fetch_row($sqlf7);

		$sqlf8 = oci_parse($connect, "select fc8 from forecourtdata where inspection_id=$row_inspection[0]");
		$res8 = oci_execute($sqlf8);
		$row8 = oci_fetch_row($sqlf8);

		$sqlf9 = oci_parse($connect, "select fc9 from forecourtdata where inspection_id=$row_inspection[0]");
		$res9 = oci_execute($sqlf9);
		$row9 = oci_fetch_row($sqlf9);

		$sqlf10 = oci_parse($connect, "select fc10 from forecourtdata where inspection_id=$row_inspection[0]");
		$res10 = oci_execute($sqlf10);
		$row10 = oci_fetch_row($sqlf10);

		$sqlf11 = oci_parse($connect, "select fc11 from forecourtdata where inspection_id=$row_inspection[0]");
		$res11 = oci_execute($sqlf11);
		$row11 = oci_fetch_row($sqlf11);

		$sqlf12 = oci_parse($connect, "select fc12 from forecourtdata where inspection_id=$row_inspection[0]");
		$res12 = oci_execute($sqlf12);
		$row12 = oci_fetch_row($sqlf12);

		$sqlf13 = oci_parse($connect, "select fc13 from forecourtdata where inspection_id=$row_inspection[0]");
		$res13 = oci_execute($sqlf13);
		$row13 = oci_fetch_row($sqlf13);

		$sqlf14 = oci_parse($connect, "select fc14 from forecourtdata where inspection_id=$row_inspection[0]");
		$res14 = oci_execute($sqlf14);
		$row14 = oci_fetch_row($sqlf14);

		$sqlcomment = oci_parse($connect, "select fc_comment from forecourtdata where inspection_id=$row_inspection[0]");
		$rescomment = oci_execute($sqlcomment);
		$rowcomment = oci_fetch_row($sqlcomment);

		if($row1[0]=='1'){ $result1='Yes';} else if($row1[0]=='0'){ $result1='No'; } else if($row1[0]=='2') { $result1='NA'; }

		if($row2[0]=='1'){ $result2='Yes';} else if($row2[0]=='0'){ $result2='No'; } else if($row2[0]=='2') { $result2='NA'; }

		if($row3[0]=='1'){ $result3='Yes';} else if($row3[0]=='0'){ $result3='No'; } else if($row3[0]=='2') { $result3='NA'; }

		if($row4[0]=='1'){ $result4='Yes';} else if($row4[0]=='0'){ $result4='No'; } else if($row4[0]=='2') { $result4='NA'; }

		if($row5[0]=='1'){ $result5='Yes';} else if($row5[0]=='0'){ $result5='No'; } else if($row5[0]=='2') { $result5='NA'; }

		if($row6[0]=='1'){ $result6='Yes';} else if($row6[0]=='0'){ $result6='No'; } else if($row6[0]=='2') { $result6='NA'; }

		if($row7[0]=='1'){ $result7='Yes';} else if($row7[0]=='0'){ $result7='No'; } else if($row7[0]=='2') { $result7='NA'; }

		if($row8[0]=='1'){ $result8='Yes';} else if($row8[0]=='0'){ $result8='No'; } else if($row8[0]=='2') { $result8='NA'; }

		if($row9[0]=='1'){ $result9='Yes';} else if($row9[0]=='0'){ $result9='No'; } else if($row9[0]=='2') { $result9='NA'; }

		if($row10[0]=='1'){ $result10='Yes';} else if($row10[0]=='0'){ $result10='No'; } else if($row10[0]=='2') { $result10='NA'; }

		if($row11[0]=='1'){ $result11='Yes';} else if($row11[0]=='0'){ $result11='No'; } else if($row11[0]=='2') { $result11='NA'; }

		if($row12[0]=='1'){ $result12='Yes';} else if($row12[0]=='0'){ $result12='No'; } else if($row12[0]=='2') { $result12='NA'; }

		if($row13[0]=='1'){ $result13='Yes';} else if($row13[0]=='0'){ $result13='No'; } else if($row13[0]=='2') { $result13='NA'; }

		if($row14[0]=='1'){ $result14='Yes';} else if($row14[0]=='0'){ $result14='No'; } else if($row14[0]=='2') { $result14='NA'; }

		
		$spreadsheet->createSheet();
		$spreadsheet->setActiveSheetIndex($fcCount);
		$spreadsheet->getActiveSheet()->setTitle('Forecourt '.$sheetCount);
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

		$spreadsheet->getActiveSheet()->mergeCells('B1:E1');
		$spreadsheet->getActiveSheet()->getCell('B1')->setValue('SAY NO TO CORRUPTION');
		$spreadsheet->getActiveSheet()->getStyle('B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->mergeCells('B3:E3');
		$spreadsheet->getActiveSheet()->getCell('B3')->setValue('FORECOURT SURVEY REPORT');
		$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($heading);	
	
		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(60);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(30);
		
		
		// fetch station name
		$sql_station_name = oci_parse($connect, "select s.name,s.outlet_code,s.id from stations s, inspections i where s.id=i.stationid and i.inspection_id = $row_inspection[0]");
		$res_station_name = oci_execute($sql_station_name);
		$row_station_name = oci_fetch_row($sql_station_name);
		
		$sql_salesarea = oci_parse($connect, "select salesarea_id from salesarea_station where station_id = $row_station_name[2]");
		$res_salesarea = oci_execute($sql_salesarea);
		$row_salesarea = oci_fetch_row($sql_salesarea);
		
		$sql_salesarea_division = oci_parse($connect, "select s.name, d.name from sales_areas s, divisions d where s.division_id=d.id and s.id=$row_salesarea[0]");
		$res_salesarea_division = oci_execute($sql_salesarea_division);
		$row_salesarea_division = oci_fetch_row($sql_salesarea_division);
		
		$date_from_to = '';
		if($_SESSION['fromDate_CIS']==null){
		$date_from_to = ''; } else{
		$date_from_to = ' From '.$_SESSION['fromDate_CIS'].' To '.$_SESSION['toDate_CIS'];
		}
		
		$rowcount0=6;
		$rowcount=6;
		
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Outlet Code: '.$row_station_name[1]);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Station Name: '.$row_station_name[0]);
		$rowcount++;
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Division: '.$row_salesarea_division[1]);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Sales Area: '.$row_salesarea_division[0]);
		$rowcount++;
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date: '.$date_from_to);

		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
		$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

		$rowcount = $rowcount+2;
			//$rowcount=6;
			$rowcount_hse=$rowcount;			
			
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':B'.$rowcount)->applyFromArray($styleArray1);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':B'.$rowcount)->applyFromArray($bgColor);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Forecourt Survey');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Result');

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Forecourt area is clean in all aspects');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result1);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All the dispensing units are functioning properly');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result2);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All signage and lighting are in proper order');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result3);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Lubricants are available and properly displayed on clean lubricant racks');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result4);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Meter reading is shown to the customers before and after fuel dispensing');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result5);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Wind screen cleaning service is provided to the customers at all times');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result6);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Quick oil change canopy is operative');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result7);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Only PSO lubricant is sold and changed at the station');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result8);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All the fuel prices on the dispensing units and price signage on monolith are updated and clearly visible to the customers');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result9);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Dust bins are available and in proper condition');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result10);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All the attendants and staff members are in clean and proper uniform');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result11);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Slogans wall is in presentable condition');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result12);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Clean drinking water is available at the outlet');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result13);

			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Copy of explosive license or valid copy of paid challan is available and displayed in the sales room');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result14);

			$rowcount++;
			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Forecourt Comment');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$rowcomment[0]);


			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse)->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse.':B'.$rowcount)->applyFromArray($BStyle);	
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse.':B'.$rowcount)->applyFromArray($BiStyle);

		
		$fcCount++;
		$sheetCount++;
		
		}

	
	$spreadsheet->setActiveSheetIndex(0);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowCountInspectionTableHeading.':D'.$rowCountInspectionTableHeading)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowCountInspectionTableHeading.':D'.$rowCountInspectionTableHeading)->applyFromArray($BiStyle);

	$spreadsheet->getActiveSheet()->mergeCells('A'.$ii.':A'.$kk);
	$spreadsheet->getActiveSheet()->mergeCells('C'.$ii.':C'.$kk);
	$spreadsheet->getActiveSheet()->mergeCells('B'.$ii.':B'.$jj);
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('C'.$ii)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('C'.$ii)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$ii, 'HSE SURVEY');
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$ii, 'SAFE: '.$safecount); 
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$kk, 'UNSAFE: '.$unsafecount);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$ii, 'FORECOURT SURVEY');
	$spreadsheet->getActiveSheet()->getStyle('C'.$ii)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$ii, 'GOOD: '.$goodcount); 
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$jj, 'AVERAGE: '.$avgcount);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$kk, 'BELOW AVERAGE: '.$belowavgcount);
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii.':D'.$kk)->applyFromArray($BStyle); 
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii.':D'.$kk)->applyFromArray($BiStyle);
	
	$spreadsheet->getActiveSheet()->getStyle('B'.$ii)->applyFromArray($successColor); 	
	$spreadsheet->getActiveSheet()->getStyle('B'.$kk)->applyFromArray($dangerColor); 	
	$spreadsheet->getActiveSheet()->getStyle('D'.$ii)->applyFromArray($successColor); 	
	$spreadsheet->getActiveSheet()->getStyle('D'.$jj)->applyFromArray($warningColor); 	
	$spreadsheet->getActiveSheet()->getStyle('D'.$kk)->applyFromArray($dangerColor); 	
	/*
	$ii=$kk+2;
	$jj=$ii+1;
	
	$spreadsheet->getActiveSheet()->mergeCells('A'.$ii.':A'.$jj);
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$ii, 'STOCK VARIATION');
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii)->applyFromArray($styleArray);
	
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$ii, 'GAIN: '.$gaincount); 
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$jj, 'LOSS: '.$losscount);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$ii, 'TANK FLUSH: '.$tankflushcount);
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$jj, 'PRODUCT: '.$productcount);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$ii, 'DEFECTED: '.$defectedcount); 
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$jj, 'NOZZLE: '.$nozzlecount);
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii.':D'.$jj)->applyFromArray($BStyle); 
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii.':D'.$jj)->applyFromArray($BiStyle); 

	$spreadsheet->getActiveSheet()->getStyle('B'.$ii.':D'.$ii)->applyFromArray($successColor);
	$spreadsheet->getActiveSheet()->getStyle('C'.$jj.':D'.$jj)->applyFromArray($successColor);
	$spreadsheet->getActiveSheet()->getStyle('B'.$jj)->applyFromArray($dangerColor);
		
	$ii=$jj+2;
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$ii, 'No. of Inspections');
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$ii, $inspectionscount); 
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$ii, 'RESET: '.$resetcount);
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$ii, 'NOZZLE: '.$nozzlecount);
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii.':D'.$ii)->applyFromArray($BStyle); 
	$spreadsheet->getActiveSheet()->getStyle('A'.$ii.':D'.$ii)->applyFromArray($BiStyle); 	
	$spreadsheet->getActiveSheet()->getStyle('B'.$ii.':D'.$ii)->applyFromArray($successColor);
	
	$rowcount=$rowCountMain+2;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount, 'Comments:');
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount.':D'.$rowcount);	
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount, $comments); 
	*/
	$spreadsheet->setActiveSheetIndex(0);
	
	header('Content-Type: application/octet-stream');
	header("Content-Disposition: attachment; filename=HSE Forecourt Report.xls");
	header("Pragma: no-cache");
	header("Expires: 0");

	$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
	$objWriter->save('php://output');

}
?>