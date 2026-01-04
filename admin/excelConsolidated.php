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
$spreadsheet->getActiveSheet()->getCell('B3')->setValue('CONSOLIDATED INSPECTIONS SUMMARY');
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

/*
$gainLossCount=1;

if($category=='no'){

	$report_date="";
	$retail_code_option="";
	$station_option="";
	$division_option="";
	$sales_area_option="";
	$username_option="";

	$query = "SELECT distinct s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area FROM inspections i, master_station_info s, 
	master_division d, master_sales_area sa WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id";
	$export1 = mysqli_query($connect,$query);
		
}

if($category=='anyDivision'){

	$division_option = $_SESSION["reportDivision"];
	
	$report_date="";
	$retail_code_option="";
	$station_option="";
	$sales_area_option="";
	$username_option="";
	
	$sql_division = "select id from master_division where division_name='$division_option'";
	$result_division = mysqli_query($connect, $sql_division);
	$row_division = mysqli_fetch_row($result_division);
	$division_id = $row_division[0];

	$query = "SELECT distinct s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area FROM inspections i, 
	master_station_info s, master_division d, master_sales_area sa WHERE i.station_id=s.station_id
	and s.division=d.id and i.dealer_code=s.sap_code and s.sales_area=sa.id and s.division=$division_id";
	$export1 = mysqli_query($connect,$query);
		
}

else if($category=='any' || $category=='all'){

	$report_date = $_SESSION["reportDate"];
	$retail_code_option = $_SESSION["retailOutletCode"];
	$station_option = $_SESSION["retailOutletName"];
	$retailOutletId = $_SESSION["retailOutletId"];
	$division_option = $_SESSION["reportDivision"];
	$sales_area_option = $_SESSION["salesArea"];
	$username_option = $_SESSION["userName"];
	$username_option1 = $_SESSION["userId"];
	$inspections = $_SESSION["inspections"];
	$fromDate = $_SESSION["fromDate"];	
	$toDate = $_SESSION["toDate"];	
	$category = $_SESSION["category"];

		if($station_option!='Select'){
			$sql[] = " s.station_id='$retailOutletId' ";
		}
		else{
		$station_option="";
		}
		if($retail_code_option!='Select'){
			$sql[] = " i.dealer_code=$retail_code_option ";
		}
		else{
		$retail_code_option="";
		}		
		if($division_option!='Select'){
			$sql_division = "select id from master_division where division_name='$division_option'";
			$result_division = mysqli_query($connect, $sql_division);
			$row_division = mysqli_fetch_row($result_division);
			$division_id = $row_division[0];
		
			$sql[] = " s.division='$division_id' ";
		}
		else{
		$division_option="";
		}		
		if($sales_area_option!='Select'){
			$sql_sales = "select id from master_sales_area where sales_group_area='$sales_area_option'";
			$result_sales = mysqli_query($connect, $sql_sales);
			$row_sales = mysqli_fetch_row($result_sales);
			$sales_id = $row_sales[0];
		
			$sql[] = " s.sales_area='$sales_id' ";
		}
		else{
		$sales_area_option="";
		}
		if($username_option!='Select'){
			$sql[] = " i.user_id='$username_option1' ";
		}
		else{
			$username_option="";
		}		
		if($fromDate!='' && $toDate!=''){
			$sql[] = " i.date between '$fromDate' and '$toDate' ";
		}	
		else{
		$report_date="";
		}		
		$query = "SELECT distinct s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area FROM inspections i, master_station_info s, master_division d, master_sales_area sa";
		$query .= ' WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id and ' . implode(' AND ', $sql);
	
		$export1 = mysqli_query($connect,$query);

}


	while($row = mysqli_fetch_array($export1))  
	{
		$spreadsheet->setActiveSheetIndex(0);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount, $row['station_name']);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount, $row['dealer_code']);
		$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount, $row['division_name']);
		$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount, $row['sales_group_area']);


		/////////////////////////////// GAIN_LOSS START///////////////////////////////////
		$spreadsheet->createSheet();
		$spreadsheet->setActiveSheetIndex($gainLossCount);
		$spreadsheet->getActiveSheet()->setTitle('GAIN_LOSS');

		$objDrawing = new Drawing();
		$objDrawing->setName('pso');
		$objDrawing->setDescription('pso_logo');
		$objDrawing->setPath('pso.jpg');
		$objDrawing->setCoordinates('A1');                      
		//setOffsetX works properly
		$objDrawing->setOffsetX(5); 
		$objDrawing->setOffsetY(5);                
		//set width, height
		$objDrawing->setWidth(150); 
		$objDrawing->setHeight(70); 
		$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

		$spreadsheet->getActiveSheet()->mergeCells('C2:G2');
		$spreadsheet->getActiveSheet()->getCell('C2')->setValue('STOCK VARIATION REPORT');
		$spreadsheet->getActiveSheet()->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($heading);
		//////////////////////////////////////////////////////////////	
		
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

		$station_id=$row[1];
		
		$query_inspection = "SELECT id from inspections where station_id=$station_id order by id asc limit 1";
		$result_inspection = mysqli_query($connect, $query_inspection);
		$row_inspection = mysqli_fetch_row($result_inspection);
		$inspection_id=$row_inspection[0];

		$fromDate = $_SESSION["fromDate"];	
		$toDate = $_SESSION["toDate"];
		
		$query_gain_loss = "SELECT dealer_code FROM master_calculation WHERE inspection_id=$inspection_id";
		$result_gain_loss = mysqli_query ($connect,$query_gain_loss);
		$row_gain_loss = mysqli_fetch_array($result_gain_loss);
		$sap_code = $row_gain_loss[0];
	
		$query_division = "SELECT distinct d.division_name FROM master_calculation c, master_station_info s, master_division d WHERE c.station_id=s.station_id and s.division=d.id and c.dealer_code=$sap_code";
		$result_division = mysqli_query ($connect,$query_division);
		$row_division = mysqli_fetch_array($result_division);
		$divisionName = $row_division[0];
		
		$query_sales = "SELECT distinct sa.sales_group_area FROM master_calculation c, master_station_info s, master_sales_area sa WHERE c.station_id=s.station_id and s.sales_area=sa.id and c.dealer_code=$sap_code";
		$result_sales = mysqli_query ($connect,$query_sales);
		$row_sales = mysqli_fetch_array($result_sales);
		$salesName = $row_sales[0];
		
		if($fromDate=='' || $toDate==''){
		$query_gain_loss1 = "SELECT a_pmg,a_hobc,a_hsd,date FROM master_calculation where dealer_code ='$sap_code' order by inspection_id asc limit 1";
		$result_gain_loss1 = mysqli_query ($connect,$query_gain_loss1);
		$row_gain_loss1 = mysqli_fetch_array($result_gain_loss1);
		$pmg1 = $row_gain_loss1[0];
		$hobc1 = $row_gain_loss1[1];
		$hsd1 = $row_gain_loss1[2];
		$a_date = $row_gain_loss1[3];
		
		$query_gain_loss2 = "SELECT f_pmg,f_hobc,f_hsd,date FROM master_calculation where dealer_code ='$sap_code' order by inspection_id desc limit 1";
		$result_gain_loss2 = mysqli_query ($connect,$query_gain_loss2);
		$row_gain_loss2 = mysqli_fetch_array($result_gain_loss2);
		$pmg2 = $row_gain_loss2[0];
		$hobc2 = $row_gain_loss2[1];
		$hsd2 = $row_gain_loss2[2];
		$f_date = $row_gain_loss2[3];		
		
		$query_gain_loss3 = "SELECT sum(d_pmg),sum(d_hobc),sum(d_hsd) FROM master_calculation where dealer_code ='$sap_code'";
		$result_gain_loss3 = mysqli_query ($connect,$query_gain_loss3);
		$row_gain_loss3 = mysqli_fetch_array($result_gain_loss3);
		$pmg3 = $row_gain_loss3[0];
		$hobc3 = $row_gain_loss3[1];
		$hsd3 = $row_gain_loss3[2];			
		
		$query_gain_loss4 = "SELECT SUM(quantity) FROM purchase WHERE product='PMG' and dealer_code='$sap_code' and date between '$a_date' and '$f_date'";
		$result_gain_loss4 = mysqli_query ($connect,$query_gain_loss4);
		$row_gain_loss4 = mysqli_fetch_array($result_gain_loss4);
		$pmg4 = $row_gain_loss4[0];
		
		$query_gain_loss5 = "SELECT SUM(quantity) FROM purchase WHERE product='HOBC' and dealer_code='$sap_code' and date between '$a_date' and '$f_date'";
		$result_gain_loss5 = mysqli_query ($connect,$query_gain_loss5);
		$row_gain_loss5 = mysqli_fetch_array($result_gain_loss5);
		$hobc5 = $row_gain_loss5[0];

		$query_gain_loss6 = "SELECT SUM(quantity) FROM purchase WHERE product='HSD' and dealer_code='$sap_code' and date between '$a_date' and '$f_date'";
		$result_gain_loss6 = mysqli_query ($connect,$query_gain_loss6);
		$row_gain_loss6 = mysqli_fetch_array($result_gain_loss6);
		$hsd6 = $row_gain_loss6[0];	
		
		$c_pmg = $pmg1+$pmg4;
		$c_hobc = $hobc1+$hobc5;
		$c_hsd = $hsd1+$hsd6;

		$e_pmg = $c_pmg-$pmg3;
		$e_hobc = $c_hobc-$hobc3;
		$e_hsd = $c_hsd-$hsd3;

		$result_pmg = $pmg2-$e_pmg;
		$result_hobc = $hobc2-$e_hobc;
		$result_hsd = $hsd2-$e_hsd;
		
		$spreadsheet->getActiveSheet()->mergeCells('B9:D9');
		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'Date (From): '.$fromDate);
		$spreadsheet->getActiveSheet()->SetCellValue('B7', 'Date (To): '.$toDate);
		$spreadsheet->getActiveSheet()->SetCellValue('A8', 'Div: '.$divisionName); 
		$spreadsheet->getActiveSheet()->SetCellValue('B8', 'Sales Area: '.$salesName); 
		$spreadsheet->getActiveSheet()->SetCellValue('A9', 'RO Code: '.$sap_code);
		$spreadsheet->getActiveSheet()->SetCellValue('B9', 'Description');
		$spreadsheet->getActiveSheet()->SetCellValue('E9', 'ALTRON-Premium');
		$spreadsheet->getActiveSheet()->SetCellValue('F9', 'ALTRON-X');
		$spreadsheet->getActiveSheet()->SetCellValue('G9', 'ACTION+DIESEL');
		$spreadsheet->getActiveSheet()->SetCellValue('A10', 'A');
		$spreadsheet->getActiveSheet()->SetCellValue('A11', 'B');
		$spreadsheet->getActiveSheet()->SetCellValue('A12', 'C=A+B');
		$spreadsheet->getActiveSheet()->SetCellValue('A13', 'D');
		$spreadsheet->getActiveSheet()->SetCellValue('A14', 'E=C-D');
		$spreadsheet->getActiveSheet()->SetCellValue('A15', 'F');
		$spreadsheet->getActiveSheet()->SetCellValue('A16', 'F-E');
		$spreadsheet->getActiveSheet()->SetCellValue('B10', 'Previous Physical Stock (Total of all tanks)');
		$spreadsheet->getActiveSheet()->SetCellValue('B11', 'Purchase as per PSO Invoice (SAP) between two inspections');
		$spreadsheet->getActiveSheet()->SetCellValue('B12', 'Available for Sale');
		$spreadsheet->getActiveSheet()->SetCellValue('B13', 'Sales as per meter reading (Nozzle sales)');
		$spreadsheet->getActiveSheet()->SetCellValue('B14', 'Book Stock');
		$spreadsheet->getActiveSheet()->SetCellValue('B15', 'Current Physical Stock (Total of all tanks)');
		$spreadsheet->getActiveSheet()->SetCellValue('B16', 'Gain / Loss');
		
		$spreadsheet->getActiveSheet()->SetCellValue('E10', $pmg1);
		$spreadsheet->getActiveSheet()->SetCellValue('F10', $hobc1);
		$spreadsheet->getActiveSheet()->SetCellValue('G10', $hsd1);
		
		$spreadsheet->getActiveSheet()->SetCellValue('E11', $pmg4);
		$spreadsheet->getActiveSheet()->SetCellValue('F11', $hobc5);
		$spreadsheet->getActiveSheet()->SetCellValue('G11', $hsd6);	
		
		$spreadsheet->getActiveSheet()->SetCellValue('E12', $c_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F12', $c_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G12', $c_hsd);

		$spreadsheet->getActiveSheet()->SetCellValue('E13', $pmg3);
		$spreadsheet->getActiveSheet()->SetCellValue('F13', $hobc3);
		$spreadsheet->getActiveSheet()->SetCellValue('G13', $hsd3);	
		
		$spreadsheet->getActiveSheet()->SetCellValue('E14', $e_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F14', $e_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G14', $e_hsd);

		$spreadsheet->getActiveSheet()->SetCellValue('E15', $pmg2);
		$spreadsheet->getActiveSheet()->SetCellValue('F15', $hobc2);
		$spreadsheet->getActiveSheet()->SetCellValue('G15', $hsd2);	

		$spreadsheet->getActiveSheet()->SetCellValue('E16', $result_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F16', $result_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G16', $result_hsd);			
		
		
		$spreadsheet->getActiveSheet()->getStyle('A7:B7')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A8:B8')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A9:G9')->applyFromArray($styleArray);
	
		$spreadsheet->getActiveSheet()->getStyle('A7:B9')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A9:G16')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A9:G16')->applyFromArray($BiStyle);
		
		$spreadsheet->getActiveSheet()->SetCellValue('A19', 'Comments:');
		$spreadsheet->getActiveSheet()->getStyle('A19')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A19:E19')->applyFromArray($BStyle);		
		$spreadsheet->getActiveSheet()->mergeCells('B19:E19');	
		$spreadsheet->getActiveSheet()->SetCellValue('B19', $comments);			
	}	
		
	else{
		$query_gain_loss1 = "SELECT a_pmg,a_hobc,a_hsd,date FROM master_calculation WHERE date between '$fromDate' and '$toDate' and dealer_code ='$sap_code' order by inspection_id asc limit 1";
		$result_gain_loss1 = mysqli_query ($connect,$query_gain_loss1);
		$row_gain_loss1 = mysqli_fetch_array($result_gain_loss1);
		$pmg1 = $row_gain_loss1[0];
		$hobc1 = $row_gain_loss1[1];
		$hsd1 = $row_gain_loss1[2];
		$a_date = $row_gain_loss1[3];
		
		$query_gain_loss2 = "SELECT f_pmg,f_hobc,f_hsd,date FROM master_calculation WHERE date between '$fromDate' and '$toDate' and dealer_code ='$sap_code' order by inspection_id desc limit 1";
		$result_gain_loss2 = mysqli_query ($connect,$query_gain_loss2);
		$row_gain_loss2 = mysqli_fetch_array($result_gain_loss2);
		$pmg2 = $row_gain_loss2[0];
		$hobc2 = $row_gain_loss2[1];
		$hsd2 = $row_gain_loss2[2];	
		$f_date = $row_gain_loss2[3];	
		
		$query_gain_loss3 = "SELECT sum(d_pmg),sum(d_hobc),sum(d_hsd) FROM master_calculation WHERE date between '$fromDate' and '$toDate' and dealer_code ='$sap_code'";
		$result_gain_loss3 = mysqli_query ($connect,$query_gain_loss3);
		$row_gain_loss3 = mysqli_fetch_array($result_gain_loss3);
		$pmg3 = $row_gain_loss3[0];
		$hobc3 = $row_gain_loss3[1];
		$hsd3 = $row_gain_loss3[2];			
		
		$query_gain_loss4 = "SELECT SUM(quantity) FROM purchase WHERE product='PMG' and dealer_code='$sap_code' and date between '$a_date' and '$f_date'";
		$result_gain_loss4 = mysqli_query ($connect,$query_gain_loss4);
		$row_gain_loss4 = mysqli_fetch_array($result_gain_loss4);
		$pmg4 = $row_gain_loss4[0];
		
		$query_gain_loss5 = "SELECT SUM(quantity) FROM purchase WHERE product='HOBC' and dealer_code='$sap_code' and date between '$a_date' and '$f_date'";
		$result_gain_loss5 = mysqli_query ($connect,$query_gain_loss5);
		$row_gain_loss5 = mysqli_fetch_array($result_gain_loss5);
		$hobc5 = $row_gain_loss5[0];

		$query_gain_loss6 = "SELECT SUM(quantity) FROM purchase WHERE product='HSD' and dealer_code='$sap_code' and date between '$a_date' and '$f_date'";
		$result_gain_loss6 = mysqli_query ($connect,$query_gain_loss6);
		$row_gain_loss6 = mysqli_fetch_array($result_gain_loss6);
		$hsd6 = $row_gain_loss6[0];	
		
		$c_pmg = $pmg1+$pmg4;
		$c_hobc = $hobc1+$hobc5;
		$c_hsd = $hsd1+$hsd6;

		$e_pmg = $c_pmg-$pmg3;
		$e_hobc = $c_hobc-$hobc3;
		$e_hsd = $c_hsd-$hsd3;

		$result_pmg = $pmg2-$e_pmg;
		$result_hobc = $hobc2-$e_hobc;
		$result_hsd = $hsd2-$e_hsd;
		
		$spreadsheet->getActiveSheet()->mergeCells('B9:D9');
		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'Date (From): '.$fromDate);
		$spreadsheet->getActiveSheet()->SetCellValue('B7', 'Date (To): '.$toDate);
		$spreadsheet->getActiveSheet()->SetCellValue('A8', 'Div: '.$divisionName); 
		$spreadsheet->getActiveSheet()->SetCellValue('B8', 'Sales Area: '.$salesName); 
		$spreadsheet->getActiveSheet()->SetCellValue('A9', 'RO Code: '.$sap_code);
		$spreadsheet->getActiveSheet()->SetCellValue('B9', 'Description');
		$spreadsheet->getActiveSheet()->SetCellValue('E9', 'ALTRON-Premium');
		$spreadsheet->getActiveSheet()->SetCellValue('F9', 'ALTRON-X');
		$spreadsheet->getActiveSheet()->SetCellValue('G9', 'ACTION+DIESEL');
		$spreadsheet->getActiveSheet()->SetCellValue('A10', 'A');
		$spreadsheet->getActiveSheet()->SetCellValue('A11', 'B');
		$spreadsheet->getActiveSheet()->SetCellValue('A12', 'C=A+B');
		$spreadsheet->getActiveSheet()->SetCellValue('A13', 'D');
		$spreadsheet->getActiveSheet()->SetCellValue('A14', 'E=C-D');
		$spreadsheet->getActiveSheet()->SetCellValue('A15', 'F');
		$spreadsheet->getActiveSheet()->SetCellValue('A16', 'F-E');
		$spreadsheet->getActiveSheet()->SetCellValue('B10', 'Previous Physical Stock (Total of all tanks)');
		$spreadsheet->getActiveSheet()->SetCellValue('B11', 'Purchase as per PSO Invoice (SAP) between two inspections');
		$spreadsheet->getActiveSheet()->SetCellValue('B12', 'Available for Sale');
		$spreadsheet->getActiveSheet()->SetCellValue('B13', 'Sales as per meter reading (Nozzle sales)');
		$spreadsheet->getActiveSheet()->SetCellValue('B14', 'Book Stock');
		$spreadsheet->getActiveSheet()->SetCellValue('B15', 'Current Physical Stock (Total of all tanks)');
		$spreadsheet->getActiveSheet()->SetCellValue('B16', 'Gain / Loss');
		
		$spreadsheet->getActiveSheet()->SetCellValue('E10', $pmg1);
		$spreadsheet->getActiveSheet()->SetCellValue('F10', $hobc1);
		$spreadsheet->getActiveSheet()->SetCellValue('G10', $hsd1);
		
		$spreadsheet->getActiveSheet()->SetCellValue('E11', $pmg4);
		$spreadsheet->getActiveSheet()->SetCellValue('F11', $hobc5);
		$spreadsheet->getActiveSheet()->SetCellValue('G11', $hsd6);	
		
		$spreadsheet->getActiveSheet()->SetCellValue('E12', $c_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F12', $c_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G12', $c_hsd);

		$spreadsheet->getActiveSheet()->SetCellValue('E13', $pmg3);
		$spreadsheet->getActiveSheet()->SetCellValue('F13', $hobc3);
		$spreadsheet->getActiveSheet()->SetCellValue('G13', $hsd3);	
		
		$spreadsheet->getActiveSheet()->SetCellValue('E14', $e_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F14', $e_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G14', $e_hsd);

		$spreadsheet->getActiveSheet()->SetCellValue('E15', $pmg2);
		$spreadsheet->getActiveSheet()->SetCellValue('F15', $hobc2);
		$spreadsheet->getActiveSheet()->SetCellValue('G15', $hsd2);	

		$spreadsheet->getActiveSheet()->SetCellValue('E16', $result_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F16', $result_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G16', $result_hsd);			
		
		
		$spreadsheet->getActiveSheet()->getStyle('A7:B7')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A8:B8')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A9:G9')->applyFromArray($styleArray);
	
		$spreadsheet->getActiveSheet()->getStyle('A7:B9')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A9:G16')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A9:G16')->applyFromArray($BiStyle);
		
		$spreadsheet->getActiveSheet()->SetCellValue('A19', 'Comments:');
		$spreadsheet->getActiveSheet()->getStyle('A19')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A19:E19')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->mergeCells('B19:E19');	
		$spreadsheet->getActiveSheet()->SetCellValue('B19', $comments);		
	}
		/////////////////////////////// GAIN_LOSS END ///////////////////////////////
	$gainLossCount++;
	$rowcount++;	
	}
*/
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

$spreadsheet->getActiveSheet()->mergeCells('C1:G1');
$spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
$spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->mergeCells('C3:G3');
$spreadsheet->getActiveSheet()->getCell('C3')->setValue('INVENTORY LOSS');
$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);

//////////////////////////////////////////////////////////////	

$safeSheetCount=$lossSheetCount+1;	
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

$hseCount=$resetSheetCount+1;

/*

$forecourtCount;
//$hseSheetCount = $resetSheetCount+1;

$spreadsheet->setActiveSheetIndex(0);


if($category=='no'){

	$report_date="";
	$retail_code_option="";
	$station_option="";
	$division_option="";
	$sales_area_option="";
	$username_option="";

	$query = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, 
	master_division d, master_sales_area sa WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id";
	$export = mysqli_query($connect,$query);
		
}

if($category=='anyDivision'){

	$division_option = $_SESSION["reportDivision"];
	
	$report_date="";
	$retail_code_option="";
	$station_option="";
	$sales_area_option="";
	$username_option="";
	
	$sql_division = "select id from master_division where division_name='$division_option'";
	$result_division = mysqli_query($connect, $sql_division);
	$row_division = mysqli_fetch_row($result_division);
	$division_id = $row_division[0];

	$query = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, 
	master_station_info s, master_division d, master_sales_area sa WHERE i.station_id=s.station_id
	and s.division=d.id and i.dealer_code=s.sap_code and s.sales_area=sa.id and s.division=$division_id";
	$export = mysqli_query($connect,$query);
		
}

else if($category=='any' || $category=='all'){

	$report_date = $_SESSION["reportDate"];
	$retail_code_option = $_SESSION["retailOutletCode"];
	$station_option = $_SESSION["retailOutletName"];
	$retailOutletId = $_SESSION["retailOutletId"];
	$division_option = $_SESSION["reportDivision"];
	$sales_area_option = $_SESSION["salesArea"];
	$username_option = $_SESSION["userName"];
	$username_option1 = $_SESSION["userId"];
	$inspections = $_SESSION["inspections"];
	$fromDate = $_SESSION["fromDate"];	
	$toDate = $_SESSION["toDate"];	
	$category = $_SESSION["category"];

		if($station_option!='Select'){
			$sql[] = " s.station_id='$retailOutletId' ";
		}
		else{
		$station_option="";
		}
		if($retail_code_option!='Select'){
			$sql[] = " i.dealer_code=$retail_code_option ";
		}
		else{
		$retail_code_option="";
		}		
		if($division_option!='Select'){
			$sql_division = "select id from master_division where division_name='$division_option'";
			$result_division = mysqli_query($connect, $sql_division);
			$row_division = mysqli_fetch_row($result_division);
			$division_id = $row_division[0];
		
			$sql[] = " s.division='$division_id' ";
		}
		else{
		$division_option="";
		}		
		if($sales_area_option!='Select'){
			$sql_sales = "select id from master_sales_area where sales_group_area='$sales_area_option'";
			$result_sales = mysqli_query($connect, $sql_sales);
			$row_sales = mysqli_fetch_row($result_sales);
			$sales_id = $row_sales[0];
		
			$sql[] = " s.sales_area='$sales_id' ";
		}
		else{
		$sales_area_option="";
		}		
		if($fromDate!='' && $toDate!=''){
			$sql[] = " i.date between '$fromDate' and '$toDate' ";
		}	
		else{
		$report_date="";
		}		
		$query = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, master_division d, master_sales_area sa";
		$query .= ' WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id and ' . implode(' AND ', $sql);
	
		$export = mysqli_query($connect,$query);

}
			
	
	$spreadsheet->setActiveSheetIndex(0);
	while( $row = mysqli_fetch_array($export))
	{		  

		$station_name = $row[0];
		$station_id = $row[1];
		$sap_code = $row[2];
		$division = $row[3];
		$sales_area = $row[4];
		$inspection_id = $row[5];

		*/
		/////////////////////////////// GAIN START///////////////////////////////////
	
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
		
		$spreadsheet->getActiveSheet()->SetCellValue('A8', 'Date'); 
		$spreadsheet->getActiveSheet()->SetCellValue('B8', 'Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C8', 'Station Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('D8', 'Station Code');
		$spreadsheet->getActiveSheet()->SetCellValue('E8', 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('F8', 'Sales Area');
		
		$alphabets = array('G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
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
				$date = date('d-m-Y', strtotime($row_gain[0]));
				$name = $row_gain[1];
				$station_name = $row_gain[2];
				$station_code = $row_gain[3];
				$division = $row_gain[4];
				$sales_area = $row_gain[5];

				$productCol = 0;
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_gain, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_gain, $name);
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_gain, $station_name);  
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_gain, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_gain, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_gain, $sales_area);
				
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
				
				$spreadsheet->getActiveSheet()->getStyle('G'.$rowcount_gain.':'.$alphabets[$productCol]."".$rowcount_gain)->applyFromArray($successColor);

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
		
		$spreadsheet->getActiveSheet()->SetCellValue('A8', 'Date'); 
		$spreadsheet->getActiveSheet()->SetCellValue('B8', 'Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C8', 'Station Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('D8', 'Station Code');
		$spreadsheet->getActiveSheet()->SetCellValue('E8', 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('F8', 'Sales Area');
		
		$alphabets = array('G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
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
				$date = date('d-m-Y', strtotime($row_gain[0]));
				$name = $row_gain[1];
				$station_name = $row_gain[2];
				$station_code = $row_gain[3];
				$division = $row_gain[4];
				$sales_area = $row_gain[5];

				$productCol = 0;
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_loss, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_loss, $name);
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_loss, $station_name);  
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_loss, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_loss, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_loss, $sales_area);
				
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
				
				$spreadsheet->getActiveSheet()->getStyle('G'.$rowcount_loss.':'.$alphabets[$productCol]."".$rowcount_loss)->applyFromArray($dangerColor);

				$rowcount_loss++;
			}
		}
		$rowcount_loss1=$rowcount_loss-1;
		$spreadsheet->getActiveSheet()->getStyle('A6:C6')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A8:'.$alphabets[$alphaIndex]."".$rowcount_loss1)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A8:'.$alphabets[$alphaIndex]."".$rowcount_loss1)->applyFromArray($BiStyle);	
						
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

			// fetch station name
			$sql_station_name = oci_parse($connect, "select name,outlet_code from stations where id = $row[0]");
			$res_station_name = oci_execute($sql_station_name);
			$row_station_name = oci_fetch_row($sql_station_name);
			
			$sql_salesarea = oci_parse($connect, "select salesarea_id from salesarea_station where station_id = $row[0]");
			$res_salesarea = oci_execute($sql_salesarea);
			$row_salesarea = oci_fetch_row($sql_salesarea);
			
			$sql_salesarea_division = oci_parse($connect, "select s.name, d.name from sales_areas s, divisions d where s.division_id=d.id and s.id=$row_salesarea[0]");
			$res_salesarea_division = oci_execute($sql_salesarea_division);
			$row_salesarea_division = oci_fetch_row($sql_salesarea_division);
			
			$date_from_to = '';
			if($_SESSION['fromDate_CIS']==null){
			$date_from_to = ''; } else{
			$date_from_to = 'From '.$_SESSION['fromDate_CIS'].' To '.$_SESSION['toDate_CIS'];
			}
			
			$rowcount0 = 6;
			$rowcount = 6;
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

			$spreadsheet->getActiveSheet()->SetCellValue('A10', 'STOCK VARIATION'); 
			$spreadsheet->getActiveSheet()->SetCellValue('B10', 'Item Description'); 
			
			$alphabets = array('C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');	

			$qry_prd = "select name, id from products where id IN (select distinct product_id from calculation WHERE station_id = ".$row[0]." and inspection_id IN (".$all_inspections."))";
			$sql_prd = oci_parse($connect,$qry_prd);
			$res_prd = oci_execute($sql_prd);

			$alphaIndex = 0;
			while($row_prd = oci_fetch_row($sql_prd)){
				$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex]."10",$row_prd[0]);
				$alphaIndex++;
			}
			if ($alphaIndex > 0) {
				$alphaIndex--;
			}
			$spreadsheet->getActiveSheet()->getStyle('A10:'.$alphabets[$alphaIndex]."10")->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->getStyle('A10:'.$alphabets[$alphaIndex]."10")->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle('A10:'.$alphabets[$alphaIndex]."10")->applyFromArray($BiStyle);
											//============= Col A ============//
			$rowcount= 11;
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
			$spreadsheet->getActiveSheet()->getStyle("A11:".$alphabets[$alphaIndex]."".$rowcount."")->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle("A11:".$alphabets[$alphaIndex]."".$rowcount."")->applyFromArray($BiStyle);	
										// ============ END Col F-E ==========//
			$gainLossStationCount++;
			$tempCount++;

		}

		////////////////////////// End Gain Loss for each Station /////////////////////////////////		
		
		

		/////////////////////////// HSE Sheets///////////////////////////////////	
		
		$hseCount=$gainLossStationCount;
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

		
			
		
		/*

		///////////////////////////// HSE SURVEY ////////////////////////////
		$spreadsheet->createSheet();
		$spreadsheet->setActiveSheetIndex($hseCount);
		$spreadsheet->getActiveSheet()->setTitle('HSE');

		$objDrawing = new Drawing();
		$objDrawing->setName('pso');
		$objDrawing->setDescription('pso_logo');
		$objDrawing->setPath('pso.jpg');
		$objDrawing->setCoordinates('A1');                      
		$objDrawing->setOffsetX(5); 
		$objDrawing->setOffsetY(5);                
		$objDrawing->setWidth(150); 
		$objDrawing->setHeight(70); 
		$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

		$spreadsheet->getActiveSheet()->mergeCells('C2:G2');
		$spreadsheet->getActiveSheet()->getCell('C2')->setValue('HSE SURVEY REPORT');
		$spreadsheet->getActiveSheet()->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($heading);		
		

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
		
		$query_hse = "SELECT hse_3kg_co_extinguisher,hse_50kg_dcp_trolley,
		hse_6kg_dcp_extinguisher,hse_earthing,hse_all_wiring,hse_gas_leakage,
		hse_visible_sign,hse_compressors_covered_guards,hse_bonding_cable_working,
		sufficent_buckets_available,hse_toilets_cleans,hse_shop_stop,
		hse_cng_compressor_free FROM master_hse_survey_info WHERE inspection_id=$inspection_id";
		$result_hse = mysqli_query ($connect,$query_hse);
		$row_hse = mysqli_fetch_array($result_hse);

		$hse_3kg_co_extinguisher = $row_hse[0];
		$hse_50kg_dcp_trolley = $row_hse[1];
		$hse_6kg_dcp_extinguisher = $row_hse[2];
		$hse_earthing = $row_hse[3];
		$hse_all_wiring = $row_hse[4];
		$hse_gas_leakage = $row_hse[5];
		$hse_visible_sign = $row_hse[6];
		$hse_compressors_covered_guards = $row_hse[7];
		$hse_bonding_cable_working = $row_hse[8];
		$sufficent_buckets_available = $row_hse[9];
		$hse_toilets_cleans = $row_hse[10];
		$hse_shop_stop = $row_hse[11];
		$hse_cng_compressor_free = $row_hse[12];
		
		if($hse_3kg_co_extinguisher==1){
			$hse_3kg_co_extinguisher='Yes';
		}
		else if($hse_3kg_co_extinguisher==0){
			$hse_3kg_co_extinguisher='No';
		}
		else{
			$hse_3kg_co_extinguisher='Yes/No/Maybe';
		}
		
		if($hse_50kg_dcp_trolley==1){
			$hse_50kg_dcp_trolley='Yes';
		}
		else if($hse_50kg_dcp_trolley==0){
			$hse_50kg_dcp_trolley='No';
		}
		else{
			$hse_50kg_dcp_trolley='Yes/No/Maybe';
		}

		if($hse_6kg_dcp_extinguisher==1){
			$hse_6kg_dcp_extinguisher='Yes';
		}
		else if($hse_6kg_dcp_extinguisher==0){
			$hse_6kg_dcp_extinguisher='No';
		}
		else{
			$hse_6kg_dcp_extinguisher='Yes/No/Maybe';
		}

		if($hse_earthing==1){
			$hse_earthing='Yes';
		}
		else if($hse_earthing==0){
			$hse_earthing='No';
		}
		else{
			$hse_earthing='Yes/No/Maybe';
		}

		if($hse_all_wiring==1){
			$hse_all_wiring='Yes';
		}
		else if($hse_all_wiring==0){
			$hse_all_wiring='No';
		}
		else{
			$hse_all_wiring='Yes/No/Maybe';
		}

		if($hse_gas_leakage==1){
			$hse_gas_leakage='Yes';
		}
		else if($hse_gas_leakage==0){
			$hse_gas_leakage='No';
		}
		else{
			$hse_gas_leakage='Yes/No/Maybe';
		}

		if($hse_visible_sign==1){
			$hse_visible_sign='Yes';
		}
		else if($hse_visible_sign==0){
			$hse_visible_sign='No';
		}
		else{
			$hse_visible_sign='Yes/No/Maybe';
		}

		if($hse_compressors_covered_guards==1){
			$hse_compressors_covered_guards='Yes';
		}
		else if($hse_compressors_covered_guards==0){
			$hse_compressors_covered_guards='No';
		}
		else{
			$hse_compressors_covered_guards='Yes/No/Maybe';
		}

		if($hse_bonding_cable_working==1){
			$hse_bonding_cable_working='Yes';
		}
		else if($hse_bonding_cable_working==0){
			$hse_bonding_cable_working='No';
		}
		else{
			$hse_bonding_cable_working='Yes/No/Maybe';
		}

		if($sufficent_buckets_available==1){
			$sufficent_buckets_available='Yes';
		}
		else if($sufficent_buckets_available==0){
			$sufficent_buckets_available='No';
		}
		else{
			$sufficent_buckets_available='Yes/No/Maybe';
		}

		if($hse_toilets_cleans==1){
			$hse_toilets_cleans='Yes';
		}
		else if($hse_toilets_cleans==0){
			$hse_toilets_cleans='No';
		}
		else{
			$hse_toilets_cleans='Yes/No/Maybe';
		}

		if($hse_shop_stop==1){
			$hse_shop_stop='Yes';
		}
		else if($hse_shop_stop==0){
			$hse_shop_stop='No';
		}
		else{
			$hse_shop_stop='Yes/No/Maybe';
		}

		if($hse_cng_compressor_free==1){
			$hse_cng_compressor_free='Yes';
		}
		else if($hse_cng_compressor_free==0){
			$hse_cng_compressor_free='No';
		}
		else{
			$hse_cng_compressor_free='Yes/No/Maybe';
		}		
		
		$spreadsheet->getActiveSheet()->mergeCells('B7:F7');
		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'S.No');
		$spreadsheet->getActiveSheet()->SetCellValue('B7', 'Description'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G7', 'Points');
		
		$spreadsheet->getActiveSheet()->getStyle('A7:G7')->applyFromArray($styleArray);
		
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, '3Kg CO2. fire extinguisher with valid expiry is available for Electrical DB Room / Diesel Generator Set'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_3kg_co_extinguisher); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, '50kg DCP trolley with valid expiry is properly placed in tank area'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_50kg_dcp_trolley); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, '6kg DCP fire extinguisher with valid expiry is available and properly pressurized'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_6kg_dcp_extinguisher); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Earthing is properly done to all necessary equipments'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_earthing); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'All wiring is properly covered and there are no loose or open wires'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_all_wiring); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Gas leakage detection system at CNG section is available and working'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_gas_leakage); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'The following signs are clearly visible and properly placed at island or canopy columns, No smoking, Swith- Off Engine, Switch- Off Mobile'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_visible_sign); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Compressors duly covered with protective guards'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_compressors_covered_guards); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Bonding cable is properly intact and working'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_bonding_cable_working); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Sufficient sand buckets are available filled with clean and dry sand'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $sufficent_buckets_available); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Toilets are clean and properly maintained'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_toilets_cleans); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'The Shop Stop DOES NOT sell any explosive items like lighters, match box'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_shop_stop); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'The CNG compressor room is free of any hazardous or unnecessary materials'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_cng_compressor_free); 	
		//$rowcount_hse++;
		//$sr++;
		
		
		//$rowcount_unsafe=$rowcount_unsafe-1;
		$spreadsheet->getActiveSheet()->getStyle('A7:G'.$rowcount_hse)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A7:G'.$rowcount_hse)->applyFromArray($BiStyle);
		
		$rowcount_hse=$rowcount_hse+2;
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'HSE COMMENT:');
		$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount_hse)->applyFromArray($styleArray);
		
		$rowcount_hse = 8;
		$sr = 1;		
		
		$spreadsheet->setActiveSheetIndex(0);
		//$rowcount++;
		$hseCount++;

	}
	$forecourtCount=$hseCount;
	//////////////////////////// HSE SURVEY START ///////////////////////////////
/*
	while( $row = mysqli_fetch_array($export))
	{		  
		$inspection_id = $row[5];

		$spreadsheet->createSheet();
		$spreadsheet->setActiveSheetIndex($hseSheetCount);
		$spreadsheet->getActiveSheet()->setTitle('HSE');

		$objDrawing = new Drawing();
		$objDrawing->setName('pso');
		$objDrawing->setDescription('pso_logo');
		$objDrawing->setPath('pso.jpg');
		$objDrawing->setCoordinates('A1');                      
		$objDrawing->setOffsetX(5); 
		$objDrawing->setOffsetY(5);                
		$objDrawing->setWidth(150); 
		$objDrawing->setHeight(70); 
		$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

		$spreadsheet->getActiveSheet()->mergeCells('C2:G2');
		$spreadsheet->getActiveSheet()->getCell('C2')->setValue('HSE SURVEY REPORT');
		$spreadsheet->getActiveSheet()->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($heading);		
		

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
		
		$query_hse = "SELECT hse_3kg_co_extinguisher,hse_50kg_dcp_trolley,
		hse_6kg_dcp_extinguisher,hse_earthing,hse_all_wiring,hse_gas_leakage,
		hse_visible_sign,hse_compressors_covered_guards,hse_bonding_cable_working,
		sufficent_buckets_available,hse_toilets_cleans,hse_shop_stop,
		hse_cng_compressor_free FROM master_hse_survey_info WHERE inspection_id=$inspection_id";
		$result_hse = mysqli_query ($connect,$query_hse);
		$row_hse = mysqli_fetch_array($result_hse);

		$hse_3kg_co_extinguisher = $row_hse[0];
		$hse_50kg_dcp_trolley = $row_hse[1];
		$hse_6kg_dcp_extinguisher = $row_hse[2];
		$hse_earthing = $row_hse[3];
		$hse_all_wiring = $row_hse[4];
		$hse_gas_leakage = $row_hse[5];
		$hse_visible_sign = $row_hse[6];
		$hse_compressors_covered_guards = $row_hse[7];
		$hse_bonding_cable_working = $row_hse[8];
		$sufficent_buckets_available = $row_hse[9];
		$hse_toilets_cleans = $row_hse[10];
		$hse_shop_stop = $row_hse[11];
		$hse_cng_compressor_free = $row_hse[12];
		
		if($hse_3kg_co_extinguisher==1){
			$hse_3kg_co_extinguisher='Yes';
		}
		else if($hse_3kg_co_extinguisher==0){
			$hse_3kg_co_extinguisher='No';
		}
		else{
			$hse_3kg_co_extinguisher='Yes/No/Maybe';
		}
		
		if($hse_50kg_dcp_trolley==1){
			$hse_50kg_dcp_trolley='Yes';
		}
		else if($hse_50kg_dcp_trolley==0){
			$hse_50kg_dcp_trolley='No';
		}
		else{
			$hse_50kg_dcp_trolley='Yes/No/Maybe';
		}

		if($hse_6kg_dcp_extinguisher==1){
			$hse_6kg_dcp_extinguisher='Yes';
		}
		else if($hse_6kg_dcp_extinguisher==0){
			$hse_6kg_dcp_extinguisher='No';
		}
		else{
			$hse_6kg_dcp_extinguisher='Yes/No/Maybe';
		}

		if($hse_earthing==1){
			$hse_earthing='Yes';
		}
		else if($hse_earthing==0){
			$hse_earthing='No';
		}
		else{
			$hse_earthing='Yes/No/Maybe';
		}

		if($hse_all_wiring==1){
			$hse_all_wiring='Yes';
		}
		else if($hse_all_wiring==0){
			$hse_all_wiring='No';
		}
		else{
			$hse_all_wiring='Yes/No/Maybe';
		}

		if($hse_gas_leakage==1){
			$hse_gas_leakage='Yes';
		}
		else if($hse_gas_leakage==0){
			$hse_gas_leakage='No';
		}
		else{
			$hse_gas_leakage='Yes/No/Maybe';
		}

		if($hse_visible_sign==1){
			$hse_visible_sign='Yes';
		}
		else if($hse_visible_sign==0){
			$hse_visible_sign='No';
		}
		else{
			$hse_visible_sign='Yes/No/Maybe';
		}

		if($hse_compressors_covered_guards==1){
			$hse_compressors_covered_guards='Yes';
		}
		else if($hse_compressors_covered_guards==0){
			$hse_compressors_covered_guards='No';
		}
		else{
			$hse_compressors_covered_guards='Yes/No/Maybe';
		}

		if($hse_bonding_cable_working==1){
			$hse_bonding_cable_working='Yes';
		}
		else if($hse_bonding_cable_working==0){
			$hse_bonding_cable_working='No';
		}
		else{
			$hse_bonding_cable_working='Yes/No/Maybe';
		}

		if($sufficent_buckets_available==1){
			$sufficent_buckets_available='Yes';
		}
		else if($sufficent_buckets_available==0){
			$sufficent_buckets_available='No';
		}
		else{
			$sufficent_buckets_available='Yes/No/Maybe';
		}

		if($hse_toilets_cleans==1){
			$hse_toilets_cleans='Yes';
		}
		else if($hse_toilets_cleans==0){
			$hse_toilets_cleans='No';
		}
		else{
			$hse_toilets_cleans='Yes/No/Maybe';
		}

		if($hse_shop_stop==1){
			$hse_shop_stop='Yes';
		}
		else if($hse_shop_stop==0){
			$hse_shop_stop='No';
		}
		else{
			$hse_shop_stop='Yes/No/Maybe';
		}

		if($hse_cng_compressor_free==1){
			$hse_cng_compressor_free='Yes';
		}
		else if($hse_cng_compressor_free==0){
			$hse_cng_compressor_free='No';
		}
		else{
			$hse_cng_compressor_free='Yes/No/Maybe';
		}		
		
		$spreadsheet->getActiveSheet()->mergeCells('B7:F7');
		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'S.No');
		$spreadsheet->getActiveSheet()->SetCellValue('B7', 'Description'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G7', 'Points');
		
		$spreadsheet->getActiveSheet()->getStyle('A7:G7')->applyFromArray($styleArray);
		
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, '3Kg CO2. fire extinguisher with valid expiry is available for Electrical DB Room / Diesel Generator Set'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_3kg_co_extinguisher); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, '50kg DCP trolley with valid expiry is properly placed in tank area'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_50kg_dcp_trolley); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, '6kg DCP fire extinguisher with valid expiry is available and properly pressurized'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_6kg_dcp_extinguisher); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Earthing is properly done to all necessary equipments'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_earthing); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'All wiring is properly covered and there are no loose or open wires'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_all_wiring); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Gas leakage detection system at CNG section is available and working'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_gas_leakage); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'The following signs are clearly visible and properly placed at island or canopy columns, No smoking, Swith- Off Engine, Switch- Off Mobile'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_visible_sign); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Compressors duly covered with protective guards'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_compressors_covered_guards); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Bonding cable is properly intact and working'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_bonding_cable_working); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Sufficient sand buckets are available filled with clean and dry sand'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $sufficent_buckets_available); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'Toilets are clean and properly maintained'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_toilets_cleans); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'The Shop Stop DOES NOT sell any explosive items like lighters, match box'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_shop_stop); 	
		$rowcount_hse++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_hse.':F'.$rowcount_hse);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_hse, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'The CNG compressor room is free of any hazardous or unnecessary materials'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_hse, $hse_cng_compressor_free); 	
		//$rowcount_hse++;
		//$sr++;
		
		
		//$rowcount_unsafe=$rowcount_unsafe-1;
		$spreadsheet->getActiveSheet()->getStyle('A7:G'.$rowcount_hse)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A7:G'.$rowcount_hse)->applyFromArray($BiStyle);
		
		$rowcount_hse=$rowcount_hse+2;
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_hse, 'HSE COMMENT:');
		$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount_hse)->applyFromArray($styleArray);
		
		$rowcount_hse = 8;
		$hseSheetCount = $hseSheetCount+1;
		//$forecourtSheetCount = $hseSheetCount+1;
		$sr = 1;

	}
	
	$forecourtSheetCount = $hseSheetCount;
	/////////////////////////////// HSE SURVEY END ///////////////////////////////
	
	
	///////////////////////// FORECOURT SURVEY START//////////////////////////////
*/
/*


if($category=='no'){

	$report_date="";
	$retail_code_option="";
	$station_option="";
	$division_option="";
	$sales_area_option="";
	$username_option="";

	$query = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, 
	master_division d, master_sales_area sa WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id";
	$export1 = mysqli_query($connect,$query);
		
}

if($category=='anyDivision'){

	$division_option = $_SESSION["reportDivision"];
	
	$report_date="";
	$retail_code_option="";
	$station_option="";
	$sales_area_option="";
	$username_option="";
	
	$sql_division = "select id from master_division where division_name='$division_option'";
	$result_division = mysqli_query($connect, $sql_division);
	$row_division = mysqli_fetch_row($result_division);
	$division_id = $row_division[0];

	$query = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, 
	master_station_info s, master_division d, master_sales_area sa WHERE i.station_id=s.station_id
	and s.division=d.id and i.dealer_code=s.sap_code and s.sales_area=sa.id and s.division=$division_id";
	$export1 = mysqli_query($connect,$query);
		
}

else if($category=='any' || $category=='all'){

	$report_date = $_SESSION["reportDate"];
	$retail_code_option = $_SESSION["retailOutletCode"];
	$station_option = $_SESSION["retailOutletName"];
	$retailOutletId = $_SESSION["retailOutletId"];
	$division_option = $_SESSION["reportDivision"];
	$sales_area_option = $_SESSION["salesArea"];
	$username_option = $_SESSION["userName"];
	$username_option1 = $_SESSION["userId"];
	$inspections = $_SESSION["inspections"];
	$fromDate = $_SESSION["fromDate"];	
	$toDate = $_SESSION["toDate"];	
	$category = $_SESSION["category"];

		if($station_option!='Select'){
			$sql[] = " s.station_id='$retailOutletId' ";
		}
		else{
		$station_option="";
		}
		if($retail_code_option!='Select'){
			$sql[] = " i.dealer_code=$retail_code_option ";
		}
		else{
		$retail_code_option="";
		}		
		if($division_option!='Select'){
			$sql_division = "select id from master_division where division_name='$division_option'";
			$result_division = mysqli_query($connect, $sql_division);
			$row_division = mysqli_fetch_row($result_division);
			$division_id = $row_division[0];
		
			$sql[] = " s.division='$division_id' ";
		}
		else{
		$division_option="";
		}		
		if($sales_area_option!='Select'){
			$sql_sales = "select id from master_sales_area where sales_group_area='$sales_area_option'";
			$result_sales = mysqli_query($connect, $sql_sales);
			$row_sales = mysqli_fetch_row($result_sales);
			$sales_id = $row_sales[0];
		
			$sql[] = " s.sales_area='$sales_id' ";
		}
		else{
		$sales_area_option="";
		}		
		if($fromDate!='' && $toDate!=''){
			$sql[] = " i.date between '$fromDate' and '$toDate' ";
		}	
		else{
		$report_date="";
		}		
		$query = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, master_division d, master_sales_area sa";
		$query .= ' WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id and ' . implode(' AND ', $sql);
	
		$export1 = mysqli_query($connect,$query);

}
		
	$sr = 1;

	while( $row1 = mysqli_fetch_array($export1))
	{		  
		$inspection_id = $row1[5];
		
		$spreadsheet->createSheet();
		
		$spreadsheet->setActiveSheetIndex($forecourtCount);
		$spreadsheet->getActiveSheet()->setTitle('FORECOURT');

		$objDrawing = new Drawing();
		$objDrawing->setName('pso');
		$objDrawing->setDescription('pso_logo');
		$objDrawing->setPath('pso.jpg');
		$objDrawing->setCoordinates('A1');                      
		$objDrawing->setOffsetX(5); 
		$objDrawing->setOffsetY(5);                
		$objDrawing->setWidth(150); 
		$objDrawing->setHeight(70); 
		$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

		$spreadsheet->getActiveSheet()->mergeCells('C2:G2');
		$spreadsheet->getActiveSheet()->getCell('C2')->setValue('FORECOURT SURVEY REPORT');
		$spreadsheet->getActiveSheet()->getStyle('C2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($heading);

		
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
		
		$query_forecourt = "SELECT forecourtarea_clearity,dispensers_functionality_properly,signage_lighting_proper_order,lubricants_proper_available,
		meter_reading_custmer,wind_screen_cleaning,quick_oil_change,only_pso_lubricant_sold,all_the_fuel_prices_update_visible,dustbins_available,
		staff_members_clean_proper,solgan_wall_presentable,clean_drinking_water_avaialble,explosive_license_valid_paid_challan FROM master_custmer_service_survey_info 
		WHERE inspection_id=$inspection_id";
		$result_forecourt = mysqli_query ($connect,$query_forecourt);
		$row_forecourt = mysqli_fetch_array($result_forecourt);

		$a = $row_forecourt[0];
		$b = $row_forecourt[1];
		$c = $row_forecourt[2];
		$d = $row_forecourt[3];
		$e = $row_forecourt[4];
		$f = $row_forecourt[5];
		$g = $row_forecourt[6];
		$h = $row_forecourt[7];
		$i = $row_forecourt[8];
		$j = $row_forecourt[9];
		$k = $row_forecourt[10];
		$l = $row_forecourt[11];
		$m = $row_forecourt[12];
		$n = $row_forecourt[12];
		
		if($a==1){
			$a='Yes';
		}
		else if($a==0){
			$a='No';
		}
		else{
			$a='Yes/No/Maybe';
		}
		
		if($b==1){
			$b='Yes';
		}
		else if($b==0){
			$b='No';
		}
		else{
			$b='Yes/No/Maybe';
		}

		if($c==1){
			$c='Yes';
		}
		else if($c==0){
			$c='No';
		}
		else{
			$c='Yes/No/Maybe';
		}

		if($d==1){
			$d='Yes';
		}
		else if($d==0){
			$d='No';
		}
		else{
			$d='Yes/No/Maybe';
		}

		if($e==1){
			$e='Yes';
		}
		else if($e==0){
			$e='No';
		}
		else{
			$e='Yes/No/Maybe';
		}

		if($f==1){
			$f='Yes';
		}
		else if($f==0){
			$f='No';
		}
		else{
			$f='Yes/No/Maybe';
		}

		if($g==1){
			$g='Yes';
		}
		else if($g==0){
			$g='No';
		}
		else{
			$g='Yes/No/Maybe';
		}

		if($h==1){
			$h='Yes';
		}
		else if($h==0){
			$h='No';
		}
		else{
			$h='Yes/No/Maybe';
		}

		if($i==1){
			$i='Yes';
		}
		else if($i==0){
			$i='No';
		}
		else{
			$i='Yes/No/Maybe';
		}

		if($j==1){
			$j='Yes';
		}
		else if($j==0){
			$j='No';
		}
		else{
			$j='Yes/No/Maybe';
		}

		if($k==1){
			$k='Yes';
		}
		else if($k==0){
			$k='No';
		}
		else{
			$k='Yes/No/Maybe';
		}

		if($l==1){
			$l='Yes';
		}
		else if($l==0){
			$l='No';
		}
		else{
			$l='Yes/No/Maybe';
		}

		if($m==1){
			$m='Yes';
		}
		else if($m==0){
			$m='No';
		}
		else{
			$m='Yes/No/Maybe';
		}

		if($n==1){
			$n='Yes';
		}
		else if($n==0){
			$n='No';
		}
		else{
			$n='Yes/No/Maybe';
		}		
		
		
		$spreadsheet->getActiveSheet()->mergeCells('B7:F7');
		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'S.No');
		$spreadsheet->getActiveSheet()->SetCellValue('B7', 'Description'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G7', 'Points');
		
		$spreadsheet->getActiveSheet()->getStyle('A7:G7')->applyFromArray($styleArray);
		
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'Forecourt area is clean in all aspects'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $a); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'All the dispensing units are functioning properly'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $b); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'All signage and lighting are in proper order'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $c); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'Lubricants are available and properly displayed on clean lubricant racks'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $d); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'Meter reading is shown to the customers before and after fuel dispensing'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $e); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'Wind screen cleaning service is provided to the customers at all times'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $f); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'Quick oil change is operative'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $g); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'Only PSO lubricant is sold and changed at the station'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $h); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'All the fuel prices on the dispensing units and price signage on monolith are updated and clearly visible to the customers'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $i); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'Dust bins are available and in proper condition'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $j); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'All the attendants and staff members are in clean and proper uniform'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $k); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'Slogans wall is in presentable condition'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $l); 	
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'Clean drinking water is available at the outlet'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $m); 
		$rowcount_forecourt++;
		$sr++;
		$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_forecourt.':F'.$rowcount_forecourt);
		$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_forecourt, $sr);
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'Copy of explosive license or valid copy of paid challan is available and displayed in the sales room'); 
		$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_forecourt, $n); 		
		//$rowcount_forecourt++;
		//$sr++;
		
		
		//$rowcount_unsafe=$rowcount_unsafe-1;
		$spreadsheet->getActiveSheet()->getStyle('A7:G'.$rowcount_forecourt)->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A7:G'.$rowcount_forecourt)->applyFromArray($BiStyle);
		
		$rowcount_forecourt=$rowcount_forecourt+2;
		$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_forecourt, 'FORECOURT COMMENT:');
		$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount_forecourt)->applyFromArray($styleArray);
		
		$rowcount_forecourt = 8;
		$forecourtCount++;
		$sr = 1;
	}
		/////////////////////////////// FORECOURT SURVEY END ///////////////////////////////			

	/*
	if($category=='all'){

	$report_date = $_SESSION["reportDate"];
	$retail_code_option = $_SESSION["retailOutletCode"];
	$station_option = $_SESSION["retailOutletName"];
	$retailOutletId = $_SESSION["retailOutletId"];
	$division_option = $_SESSION["reportDivision"];
	$sales_area_option = $_SESSION["salesArea"];
	$username_option = $_SESSION["userName"];
	$user_id = $_SESSION["userId"];
	$inspections = $_SESSION["inspections"];
	$fromDate = $_SESSION["fromDate"];	
	$toDate = $_SESSION["toDate"];	
	
	$sql_division = "select id from master_division where division_name='$division_option'";
	$result_division = mysqli_query($connect, $sql_division);
	$row_division = mysqli_fetch_row($result_division);
	$division_id = $row_division[0];
	
	$sql_sales = "select id from master_sales_area where sales_group_area='$sales_area_option'";
	$result_sales = mysqli_query($connect, $sql_sales);
	$row_sales = mysqli_fetch_row($result_sales);
	$sales_id = $row_sales[0];
	
	
	$sql = "SELECT distinct s.station_name, i.dealer_code, d.division_name, sa.sales_group_area, s.station_id FROM inspections i, master_station_info s, master_division d, master_sales_area sa, master_user_info u WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id and i.user_id=u.user_id and s.station_id=$retailOutletId and i.dealer_code=$retail_code_option and s.division=$division_id and s.sales_area=$sales_id and i.user_id=$user_id and i.date between '$fromDate' and '$toDate'";	
	$result1 = mysqli_query($connect, $sql); 

	}
	
	else if($category=='any'){
	
	$report_date = $_SESSION["reportDate"];
	$retail_code_option = $_SESSION["retailOutletCode"];
	$station_option = $_SESSION["retailOutletName"];
	$retailOutletId = $_SESSION["retailOutletId"];
	$division_option = $_SESSION["reportDivision"];
	$sales_area_option = $_SESSION["salesArea"];
	$username_option = $_SESSION["userName"];
	$user_id = $_SESSION["userId"];
	$inspections = $_SESSION["inspections"];
	$fromDate = $_SESSION["fromDate"];	
	$toDate = $_SESSION["toDate"];	
	
	if($station_option!='Select'){
		$sql[] = " s.station_id=$retailOutletId ";
	}
	else{
		$station_option="";
	}
	if($retail_code_option!='Select'){
		$sql[] = " i.dealer_code=$retail_code_option ";
	}
	else{
		$retail_code_option="";
	}	
	if($division_option!='Select'){
		$sql_division = "select id from master_division where division_name='$division_option'";
		$result_division = mysqli_query($connect, $sql_division);
		$row_division = mysqli_fetch_row($result_division);
		$division_id = $row_division[0];
	
		$sql[] = " s.division=$division_id ";
	}
	else{
		$division_option="";
	}	
	if($sales_area_option!='Select'){
		$sql_sales = "select id from master_sales_area where sales_group_area='$sales_area_option'";
		$result_sales = mysqli_query($connect, $sql_sales);
		$row_sales = mysqli_fetch_row($result_sales);
		$sales_id = $row_sales[0];
	
		$sql[] = " s.sales_area=$sales_id ";
	}
	else{
		$sales_area_option="";
	}	
	if($username_option!='Select'){
		
		$sql[] = " i.user_id=$user_id ";
	}
	else{
		$username_option="";
	}	
	if($fromDate!='' && $toDate!=''){
		$sql[] = " i.date between '$fromDate' and '$toDate' ";
	}
	else{
		$report_date="";
	}	
	
	$query = "SELECT distinct s.station_name, i.dealer_code, d.division_name, sa.sales_group_area, s.station_id FROM inspections i, master_station_info s, master_division d, master_sales_area sa, master_user_info u";
	$query .= ' WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id and i.user_id=u.user_id and ' . implode(' AND ', $sql);	
	$result1 = mysqli_query($connect, $query);
 
	}

	if($category=='anyDivision'){

	$division_option = $_SESSION["reportDivision"];
	
	$report_date="";
	$retail_code_option="";
	$station_option="";
	$sales_area_option="";
	$username_option="";
	
	$sql_division = "select id from master_division where division_name='$division_option'";
	$result_division = mysqli_query($connect, $sql_division);
	$row_division = mysqli_fetch_row($result_division);
	$division_id = $row_division[0];
	
	$sql = "SELECT distinct s.station_name, i.dealer_code, d.division_name, sa.sales_group_area, s.station_id FROM inspections i, master_station_info s, master_division d, master_sales_area sa WHERE i.station_id=s.station_id and s.division=d.id and i.dealer_code=s.sap_code and s.sales_area=sa.id and s.division=$division_id";	
	$result1 = mysqli_query($connect, $sql);

	}	
	
	else if($category=='no'){

	$report_date="";
	$retail_code_option="";
	$station_option="";
	$division_option="";
	$sales_area_option="";
	$username_option="";
	
	$sql = "SELECT distinct s.station_name, i.dealer_code, d.division_name, sa.sales_group_area, s.station_id FROM inspections i, master_station_info s, 
	master_division d, master_sales_area sa WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id"; 	
	$result1 = mysqli_query($connect, $sql);

	}
	while($row = mysqli_fetch_array($result1))  
	{	
		/////////////////////////////// GAIN_LOSS START///////////////////////////////////
		
		$spreadsheet->setActiveSheetIndex(1);
		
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

		if($fromDate=='' || $toDate==''){
		$query_gain_loss1 = "SELECT a_pmg,a_hobc,a_hsd,date FROM master_calculation where dealer_code ='$retail_code_option' order by inspection_id asc limit 1";
		$result_gain_loss1 = mysqli_query ($connect,$query_gain_loss1);
		$row_gain_loss1 = mysqli_fetch_array($result_gain_loss1);
		$pmg1 = $row_gain_loss1[0];
		$hobc1 = $row_gain_loss1[1];
		$hsd1 = $row_gain_loss1[2];
		$a_date = $row_gain_loss1[3];
		
		$query_gain_loss2 = "SELECT f_pmg,f_hobc,f_hsd,date FROM master_calculation where dealer_code ='$retail_code_option' order by inspection_id desc limit 1";
		$result_gain_loss2 = mysqli_query ($connect,$query_gain_loss2);
		$row_gain_loss2 = mysqli_fetch_array($result_gain_loss2);
		$pmg2 = $row_gain_loss2[0];
		$hobc2 = $row_gain_loss2[1];
		$hsd2 = $row_gain_loss2[2];				
		$f_date = $row_gain_loss2[3];
		
		$query_gain_loss3 = "SELECT sum(d_pmg),sum(d_hobc),sum(d_hsd) FROM master_calculation where dealer_code ='$retail_code_option'";
		$result_gain_loss3 = mysqli_query ($connect,$query_gain_loss3);
		$row_gain_loss3 = mysqli_fetch_array($result_gain_loss3);
		$pmg3 = $row_gain_loss3[0];
		$hobc3 = $row_gain_loss3[1];
		$hsd3 = $row_gain_loss3[2];			
		
		$query_gain_loss4 = "SELECT SUM(quantity) FROM purchase WHERE product='PMG' and dealer_code='$retail_code_option' and date between '$a_date' and '$f_date'";
		$result_gain_loss4 = mysqli_query ($connect,$query_gain_loss4);
		$row_gain_loss4 = mysqli_fetch_array($result_gain_loss4);
		$pmg4 = $row_gain_loss4[0];
		
		$query_gain_loss5 = "SELECT SUM(quantity) FROM purchase WHERE product='HOBC' and dealer_code='$retail_code_option' and date between '$a_date' and '$f_date'";
		$result_gain_loss5 = mysqli_query ($connect,$query_gain_loss5);
		$row_gain_loss5 = mysqli_fetch_array($result_gain_loss5);
		$hobc5 = $row_gain_loss5[0];

		$query_gain_loss6 = "SELECT SUM(quantity) FROM purchase WHERE product='HSD' and dealer_code='$retail_code_option' and date between '$a_date' and '$f_date'";
		$result_gain_loss6 = mysqli_query ($connect,$query_gain_loss6);
		$row_gain_loss6 = mysqli_fetch_array($result_gain_loss6);
		$hsd6 = $row_gain_loss6[0];		
		
		$c_pmg = $pmg1+$pmg4;
		$c_hobc = $hobc1+$hobc5;
		$c_hsd = $hsd1+$hsd6;

		$e_pmg = $c_pmg-$pmg3;
		$e_hobc = $c_hobc-$hobc3;
		$e_hsd = $c_hsd-$hsd3;

		$result_pmg = $pmg2-$e_pmg;
		$result_hobc = $hobc2-$e_hobc;
		$result_hsd = $hsd2-$e_hsd;
		
		if($retail_code_option=='Select'){
			$retail_code_option="";
		}
		$spreadsheet->getActiveSheet()->mergeCells('B9:D9');
		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'Date (From): '.$fromDate);
		$spreadsheet->getActiveSheet()->SetCellValue('B7', 'Date (To): '.$toDate);
		$spreadsheet->getActiveSheet()->SetCellValue('A8', 'Div: '.$division_option); 
		$spreadsheet->getActiveSheet()->SetCellValue('B8', 'Sales Area: '.$sales_area_option); 
		$spreadsheet->getActiveSheet()->SetCellValue('A9', 'RO Code: '.$retail_code_option);
		$spreadsheet->getActiveSheet()->SetCellValue('B9', 'Description');
		$spreadsheet->getActiveSheet()->SetCellValue('E9', 'ALTRON-Premium');
		$spreadsheet->getActiveSheet()->SetCellValue('F9', 'ALTRON-X');
		$spreadsheet->getActiveSheet()->SetCellValue('G9', 'ACTION+DIESEL');
		$spreadsheet->getActiveSheet()->SetCellValue('A10', 'A');
		$spreadsheet->getActiveSheet()->SetCellValue('A11', 'B');
		$spreadsheet->getActiveSheet()->SetCellValue('A12', 'C=A+B');
		$spreadsheet->getActiveSheet()->SetCellValue('A13', 'D');
		$spreadsheet->getActiveSheet()->SetCellValue('A14', 'E=C-D');
		$spreadsheet->getActiveSheet()->SetCellValue('A15', 'F');
		$spreadsheet->getActiveSheet()->SetCellValue('A16', 'F-E');
		$spreadsheet->getActiveSheet()->SetCellValue('B10', 'Previous Physical Stock (Total of all tanks)');
		$spreadsheet->getActiveSheet()->SetCellValue('B11', 'Purchase as per PSO Invoice (SAP) between two inspections');
		$spreadsheet->getActiveSheet()->SetCellValue('B12', 'Available for Sale');
		$spreadsheet->getActiveSheet()->SetCellValue('B13', 'Sales as per meter reading (Nozzle sales)');
		$spreadsheet->getActiveSheet()->SetCellValue('B14', 'Book Stock');
		$spreadsheet->getActiveSheet()->SetCellValue('B15', 'Current Physical Stock (Total of all tanks)');
		$spreadsheet->getActiveSheet()->SetCellValue('B16', 'Gain / Loss');
		
		$spreadsheet->getActiveSheet()->SetCellValue('E10', $pmg1);
		$spreadsheet->getActiveSheet()->SetCellValue('F10', $hobc1);
		$spreadsheet->getActiveSheet()->SetCellValue('G10', $hsd1);
		
		$spreadsheet->getActiveSheet()->SetCellValue('E11', $pmg4);
		$spreadsheet->getActiveSheet()->SetCellValue('F11', $hobc5);
		$spreadsheet->getActiveSheet()->SetCellValue('G11', $hsd6);	
		
		$spreadsheet->getActiveSheet()->SetCellValue('E12', $c_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F12', $c_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G12', $c_hsd);

		$spreadsheet->getActiveSheet()->SetCellValue('E13', $pmg3);
		$spreadsheet->getActiveSheet()->SetCellValue('F13', $hobc3);
		$spreadsheet->getActiveSheet()->SetCellValue('G13', $hsd3);	
		
		$spreadsheet->getActiveSheet()->SetCellValue('E14', $e_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F14', $e_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G14', $e_hsd);

		$spreadsheet->getActiveSheet()->SetCellValue('E15', $pmg2);
		$spreadsheet->getActiveSheet()->SetCellValue('F15', $hobc2);
		$spreadsheet->getActiveSheet()->SetCellValue('G15', $hsd2);	

		$spreadsheet->getActiveSheet()->SetCellValue('E16', $result_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F16', $result_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G16', $result_hsd);			
		
		
		$spreadsheet->getActiveSheet()->getStyle('A7:B7')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A8:B8')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A9:G9')->applyFromArray($styleArray);
	
		$spreadsheet->getActiveSheet()->getStyle('A7:B9')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A9:G16')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A9:G16')->applyFromArray($BiStyle);
		
		$spreadsheet->getActiveSheet()->SetCellValue('A19', 'Comments:');
		$spreadsheet->getActiveSheet()->getStyle('A19')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A19:E19')->applyFromArray($BStyle);		
		$spreadsheet->getActiveSheet()->mergeCells('B19:E19');	
		$spreadsheet->getActiveSheet()->SetCellValue('B19', $comments);			
	}	
		
	else{
		$query_gain_loss1 = "SELECT a_pmg,a_hobc,a_hsd,date FROM master_calculation WHERE date between '$fromDate' and '$toDate' and dealer_code ='$retail_code_option' order by inspection_id asc limit 1";
		$result_gain_loss1 = mysqli_query ($connect,$query_gain_loss1);
		$row_gain_loss1 = mysqli_fetch_array($result_gain_loss1);
		$pmg1 = $row_gain_loss1[0];
		$hobc1 = $row_gain_loss1[1];
		$hsd1 = $row_gain_loss1[2];
		$a_date = $row_gain_loss1[3];
		
		$query_gain_loss2 = "SELECT f_pmg,f_hobc,f_hsd,date FROM master_calculation WHERE date between '$fromDate' and '$toDate' and dealer_code ='$retail_code_option' order by inspection_id desc limit 1";
		$result_gain_loss2 = mysqli_query ($connect,$query_gain_loss2);
		$row_gain_loss2 = mysqli_fetch_array($result_gain_loss2);
		$pmg2 = $row_gain_loss2[0];
		$hobc2 = $row_gain_loss2[1];
		$hsd2 = $row_gain_loss2[2];				
		$f_date = $row_gain_loss2[3];
		
		$query_gain_loss3 = "SELECT sum(d_pmg),sum(d_hobc),sum(d_hsd) FROM master_calculation WHERE date between '$fromDate' and '$toDate' and dealer_code ='$retail_code_option'";
		$result_gain_loss3 = mysqli_query ($connect,$query_gain_loss3);
		$row_gain_loss3 = mysqli_fetch_array($result_gain_loss3);
		$pmg3 = $row_gain_loss3[0];
		$hobc3 = $row_gain_loss3[1];
		$hsd3 = $row_gain_loss3[2];			
		
		$query_gain_loss4 = "SELECT SUM(quantity) FROM purchase WHERE product='PMG' and date between '$a_date' and '$f_date' and dealer_code='$retail_code_option'";
		$result_gain_loss4 = mysqli_query ($connect,$query_gain_loss4);
		$row_gain_loss4 = mysqli_fetch_array($result_gain_loss4);
		$pmg4 = $row_gain_loss4[0];
		
		$query_gain_loss5 = "SELECT SUM(quantity) FROM purchase WHERE product='HOBC' and date between '$a_date' and '$f_date' and dealer_code='$retail_code_option'";
		$result_gain_loss5 = mysqli_query ($connect,$query_gain_loss5);
		$row_gain_loss5 = mysqli_fetch_array($result_gain_loss5);
		$hobc5 = $row_gain_loss5[0];

		$query_gain_loss6 = "SELECT SUM(quantity) FROM purchase WHERE product='HSD' and date between '$a_date' and '$f_date' and dealer_code='$retail_code_option'";
		$result_gain_loss6 = mysqli_query ($connect,$query_gain_loss6);
		$row_gain_loss6 = mysqli_fetch_array($result_gain_loss6);
		$hsd6 = $row_gain_loss6[0];	
		
		$c_pmg = $pmg1+$pmg4;
		$c_hobc = $hobc1+$hobc5;
		$c_hsd = $hsd1+$hsd6;

		$e_pmg = $c_pmg-$pmg3;
		$e_hobc = $c_hobc-$hobc3;
		$e_hsd = $c_hsd-$hsd3;

		$result_pmg = $pmg2-$e_pmg;
		$result_hobc = $hobc2-$e_hobc;
		$result_hsd = $hsd2-$e_hsd;
	
		if($retail_code_option=='Select'){
			$retail_code_option="";
		}
		$spreadsheet->getActiveSheet()->mergeCells('B9:D9');
		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'Date (From): '.$fromDate);
		$spreadsheet->getActiveSheet()->SetCellValue('B7', 'Date (To): '.$toDate);
		$spreadsheet->getActiveSheet()->SetCellValue('A8', 'Div: '.$division_option); 
		$spreadsheet->getActiveSheet()->SetCellValue('B8', 'Sales Area: '.$sales_area_option); 
		$spreadsheet->getActiveSheet()->SetCellValue('A9', 'RO Code: '.$retail_code_option);
		$spreadsheet->getActiveSheet()->SetCellValue('B9', 'Description');
		$spreadsheet->getActiveSheet()->SetCellValue('E9', 'ALTRON-Premium');
		$spreadsheet->getActiveSheet()->SetCellValue('F9', 'ALTRON-X');
		$spreadsheet->getActiveSheet()->SetCellValue('G9', 'ACTION+DIESEL');
		$spreadsheet->getActiveSheet()->SetCellValue('A10', 'A');
		$spreadsheet->getActiveSheet()->SetCellValue('A11', 'B');
		$spreadsheet->getActiveSheet()->SetCellValue('A12', 'C=A+B');
		$spreadsheet->getActiveSheet()->SetCellValue('A13', 'D');
		$spreadsheet->getActiveSheet()->SetCellValue('A14', 'E=C-D');
		$spreadsheet->getActiveSheet()->SetCellValue('A15', 'F');
		$spreadsheet->getActiveSheet()->SetCellValue('A16', 'F-E');
		$spreadsheet->getActiveSheet()->SetCellValue('B10', 'Previous Physical Stock (Total of all tanks)');
		$spreadsheet->getActiveSheet()->SetCellValue('B11', 'Purchase as per PSO Invoice (SAP) between two inspections');
		$spreadsheet->getActiveSheet()->SetCellValue('B12', 'Available for Sale');
		$spreadsheet->getActiveSheet()->SetCellValue('B13', 'Sales as per meter reading (Nozzle sales)');
		$spreadsheet->getActiveSheet()->SetCellValue('B14', 'Book Stock');
		$spreadsheet->getActiveSheet()->SetCellValue('B15', 'Current Physical Stock (Total of all tanks)');
		$spreadsheet->getActiveSheet()->SetCellValue('B16', 'Gain / Loss');
		
		$spreadsheet->getActiveSheet()->SetCellValue('E10', $pmg1);
		$spreadsheet->getActiveSheet()->SetCellValue('F10', $hobc1);
		$spreadsheet->getActiveSheet()->SetCellValue('G10', $hsd1);
		
		$spreadsheet->getActiveSheet()->SetCellValue('E11', $pmg4);
		$spreadsheet->getActiveSheet()->SetCellValue('F11', $hobc5);
		$spreadsheet->getActiveSheet()->SetCellValue('G11', $hsd6);	
		
		$spreadsheet->getActiveSheet()->SetCellValue('E12', $c_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F12', $c_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G12', $c_hsd);

		$spreadsheet->getActiveSheet()->SetCellValue('E13', $pmg3);
		$spreadsheet->getActiveSheet()->SetCellValue('F13', $hobc3);
		$spreadsheet->getActiveSheet()->SetCellValue('G13', $hsd3);	
		
		$spreadsheet->getActiveSheet()->SetCellValue('E14', $e_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F14', $e_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G14', $e_hsd);

		$spreadsheet->getActiveSheet()->SetCellValue('E15', $pmg2);
		$spreadsheet->getActiveSheet()->SetCellValue('F15', $hobc2);
		$spreadsheet->getActiveSheet()->SetCellValue('G15', $hsd2);	

		$spreadsheet->getActiveSheet()->SetCellValue('E16', $result_pmg);
		$spreadsheet->getActiveSheet()->SetCellValue('F16', $result_hobc);
		$spreadsheet->getActiveSheet()->SetCellValue('G16', $result_hsd);			
		
		
		$spreadsheet->getActiveSheet()->getStyle('A7:B7')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A8:B8')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A9:G9')->applyFromArray($styleArray);
	
		$spreadsheet->getActiveSheet()->getStyle('A7:B9')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A9:G16')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->getStyle('A9:G16')->applyFromArray($BiStyle);
		
		$spreadsheet->getActiveSheet()->SetCellValue('A19', 'Comments:');
		$spreadsheet->getActiveSheet()->getStyle('A19')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle('A19:E19')->applyFromArray($BStyle);
		$spreadsheet->getActiveSheet()->mergeCells('B19:E19');	
		$spreadsheet->getActiveSheet()->SetCellValue('B19', $comments);		
	}
		/////////////////////////////// GAIN_LOSS END ///////////////////////////////

	}*/
	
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
	
	/*
	////////////////////////////////////
	$spreadsheet->setActiveSheetIndex($gainSheetCount);
	$rowcount_gain2 = $rowcount_gain1+2;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_gain2, 'Comments:');
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_gain2)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_gain2.':E'.$rowcount_gain2)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_gain2.':E'.$rowcount_gain2);	
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_gain2, $comments);

	////////////////////////////////////
	$spreadsheet->setActiveSheetIndex($lossSheetCount);
	$rowcount_loss2=$rowcount_loss1+2;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_loss2, 'Comments:');
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_loss2)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_loss2.':E'.$rowcount_loss2)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_loss2.':E'.$rowcount_loss2);	
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_loss2, $comments);

	/////////////////////////////////////
	$spreadsheet->setActiveSheetIndex($safeSheetCount);
	$rowcount_safe2=$rowcount_safe1+2;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_safe2, 'Comments:');
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_safe2)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_safe2.':E'.$rowcount_safe2)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_safe2.':E'.$rowcount_safe2);	
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_safe2, $comments);
	
	////////////////////////////////////
	$spreadsheet->setActiveSheetIndex($unsafeSheetCount);
	$rowcount_unsafe2=$rowcount_unsafe1+2;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_unsafe2, 'Comments:');
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_unsafe2)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_unsafe2.':E'.$rowcount_unsafe2)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_unsafe2.':E'.$rowcount_unsafe2);	
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_unsafe2, $comments);		
	
	////////////////////////////////////
	$spreadsheet->setActiveSheetIndex($goodSheetCount);
	$rowcount_good2=$rowcount_good1+2;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_good2, 'Comments:');
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_good2)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_good2.':E'.$rowcount_good2)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_good2.':E'.$rowcount_good2);	
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_good2, $comments);

	////////////////////////////////////
	$spreadsheet->setActiveSheetIndex($averageSheetCount);
	$rowcount_average2=$rowcount_average1+2;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_average2, 'Comments:');
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_average2)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_average2.':E'.$rowcount_average2)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_average2.':E'.$rowcount_average2);	
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_average2, $comments);

	////////////////////////////////////
	$spreadsheet->setActiveSheetIndex($belowaverageSheetCount);
	$rowcount_belowavg2=$rowcount_belowavg1+2;
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_belowavg2, 'Comments:');
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_belowavg2)->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_belowavg2.':E'.$rowcount_belowavg2)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->mergeCells('B'.$rowcount_belowavg2.':E'.$rowcount_belowavg2);	
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_belowavg2, $comments);	
		
	/////////////////////////////// MAIN END ///////////////////////////////
	
	*/
	$spreadsheet->setActiveSheetIndex(0);
	
	header('Content-Type: application/octet-stream');
	header("Content-Disposition: attachment; filename=Consolidated Inspection Summary.xls");
	header("Pragma: no-cache");
	header("Expires: 0");

	$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
	$objWriter->save('php://output');

}
?>