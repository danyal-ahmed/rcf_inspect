<?php
set_time_limit(0);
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

	
	$_SESSION['username_option1_CIS'] = $_GET['username_option1']; //user id
	$_SESSION['station_option1_CIS'] = $_GET['station_option1'];   //station_id
	$_SESSION['retail_code_option1_CIS'] = $_GET['retail_code_option1']; //retail code
	$_SESSION['division_option1_CIS'] = $_GET['division_option1']; //division id
	$_SESSION['sales_area_option1_CIS'] = $_GET['sales_area_option1']; // sales_area id

	$_SESSION['username_option_CIS'] = $_GET['username_option']; //username
	$_SESSION['station_option_CIS'] = $_GET['station_option'];  // station name
	$_SESSION['division_option_CIS'] = $_GET['division_option']; //division name
	$_SESSION['sales_area_option_CIS'] = $_GET['sales_area_option']; //sales area name

	$_SESSION['fromDate_CIS'] = $_GET['fromDate'];
	$_SESSION['toDate_CIS'] = $_GET['toDate'];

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
		'color' => array('rgb' => '43B207')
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

$rowcount_tank_flush=8;
$rowcount_defected_nozzle=8;
$rowcount_reset_nozzle=8;
//$rowcount_hse=8;
//$rowcount_forecourt=8;
$nozzleMainPage = 0;
$tankMainPage = 0;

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

$rowCountMain=14;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowCountMain, 'Tank Flush');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowCountMain, 'Tank Flush: '.$tankflushcount);
$tempIndex = $rowCountMain+1;
$spreadsheet->getActiveSheet()->SetCellValue('B'.$tempIndex, 'Products:    '.$productcount); 

$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowCountMain, 'Defected:   '.$defectedcount);
$spreadsheet->getActiveSheet()->SetCellValue('C'.$tempIndex, 'Nozzle:    '.$nozzlecount);

//$spreadsheet->getActiveSheet()->getStyle('A'.$rowCountMain.':A'.$tempIndex)->applyFromArray($colors);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowCountMain.':C'.$tempIndex)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowCountMain.':C'.$tempIndex)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowCountMain.':C'.$tempIndex)->applyFromArray($BiStyle);

$rowCountMain = $rowCountMain+3;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowCountMain, 'No. of Nozzles:' );
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowCountMain, 'Reset:   ' .$resetcount);
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowCountMain, 'Nozzle:  ' .$nozzlecount);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowCountMain.':C'.$rowCountMain)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowCountMain.':C'.$rowCountMain)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowCountMain.':C'.$rowCountMain)->applyFromArray($BiStyle);



$rowCountMain++;
$query_PageDetail = $_SESSION['InspectionDetailsQuery'] ; //query that fetches inspection and other details.

$sqlInspectionDetails = oci_parse($connect, $query_PageDetail);
$res = oci_execute($sqlInspectionDetails);

/*while($row = oci_fetch_row($sqlInspectionDetails)){
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowCountMain, $row[0]);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowCountMain, $row[1]); 
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowCountMain, $row[2]); 
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowCountMain, $row[3]);
	$rowCountMain++;
}
*/
// styling table holding inspections details (Main Sheet)
$spreadsheet->getActiveSheet()->getStyle('A23:D'.$rowCountMain)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A23:D'.$rowCountMain)->applyFromArray($BiStyle);

$rowCountInspectionTableHeading = 22; //setting it back so that styling is applied to inspection details headings row


$rowcount = $rowCountMain+1;


//tank flush//
$tankflushSheetCount=1;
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

$spreadsheet->getActiveSheet()->mergeCells('C1:G1');
$spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
$spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->mergeCells('C3:G3');
$spreadsheet->getActiveSheet()->getCell('C3')->setValue('TANK FLUSH DETAIL REPORT');
$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);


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


	$spreadsheet->setActiveSheetIndex(0);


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
$email->Subject   = 'Tank Flush Report';
$email->Body      = 'PFA';
$email->AddAddress( $to );

$email->addStringAttachment($data, 'Tank_Flush_Report.xls' );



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

