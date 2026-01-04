<?php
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
		$_SESSION['username_option1'] = $_POST['username_option1'];
		$_SESSION['station_option1'] = $_POST['station_option1'];
		$_SESSION['retail_code_option1'] = $_POST['retail_code_option1'];
		$_SESSION['division_option1'] = $_POST['division_option1'];
		$_SESSION['sales_area_option1'] = $_POST['sales_area_option1'];
		$_SESSION['fromDate'] = $_POST['fromDate'];
		$_SESSION['toDate'] = $_POST['toDate'];
		
	}	
}
else
{
	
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

	$successColor = array(
		'font'  => array(
			'bold'  => true,
			'color' => array('rgb' => '00FF00')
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
	//======================= end of styling ===========================//
	
	//========================= Main Sheet ==============================//
	
	$spreadsheet->setActiveSheetIndex(0);
	$spreadsheet->getActiveSheet()->setTitle('Main page ');
	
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
	$spreadsheet->getActiveSheet()->getCell('B3')->setValue('SAP Sales Report ');
	$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($heading);
	
	$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(25);
	$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(25);
	$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15);
	$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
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

	
	$db = "//172.16.28.29:1521/ORA11G";
	if($conn = oci_connect('Inspection', 'DBadmin54321', $db)){
	
	}else{
		$err = oci_error();
		echo "Connection failed" . $err['text'];
	}

	$user_id=null; $from_date=null; $to_date=null; $division=null; $sales_area=null; $station=null;	$outlet_code=null;

	if(isset($_SESSION['username_option1']) && $_SESSION['username_option1'] != null && $_SESSION['username_option1'] != "" && $_SESSION['username_option1'] != "Select" ) // if user filter is set
	{
		$user_id = $_SESSION['username_option1'];
	}

	if(isset($_SESSION['station_option1']) && $_SESSION['station_option1'] != null && $_SESSION['station_option1'] != "" && $_SESSION['station_option1'] != "Select" ) // if station filter is set
	{
		$station = $_SESSION['station_option1'];
	}

	if(isset($_SESSION['retail_code_option1'])  && $_SESSION['retail_code_option1'] != null && $_SESSION['retail_code_option1'] != "" && $_SESSION['retail_code_option1'] != "Select" ) // if outlet_code filter is set
	{
		$outlet_code = $_SESSION['retail_code_option1'];
	}

	if(isset($_SESSION['division_option1'])  && $_SESSION['division_option1'] != null && $_SESSION['division_option1'] != "" && $_SESSION['division_option1'] != "Select" ) // if division filter is set
	{
		$division = $_SESSION['division_option1'];
	}

	if(isset($_SESSION['sales_area_option1'])  && $_SESSION['sales_area_option1'] != null && $_SESSION['sales_area_option1'] != "" && $_SESSION['sales_area_option1'] != "Select" ) // if sales_area filter is set
	{
		$sales_area = $_SESSION['sales_area_option1'];
	}

	if(isset($_SESSION['fromDate'])  && $_SESSION['fromDate'] != null && $_SESSION['fromDate'] != "" ) // if sales_area filter is set
	{
		$from_date = $_SESSION['fromDate'];
	}

	if(isset($_SESSION['toDate'])  && $_SESSION['toDate'] != null && $_SESSION['toDate'] != "" ) // if sales_area filter is set
	{
		$to_date = $_SESSION['toDate'];
	}

	//$query = "select insp.inspection_id,st.name from inspections insp, stations st where insp.is_deleted=0 and st.id = insp.stationid";
    $query = "select purch.id,st.name from purchase_f purch, stations st where purch.is_used=0 and st.outlet_code = purch.dealer_code and purch.dealer_code  in (select distinct outlet_code from stations st,user_station us where us.user_id=$user_id1 ) ";
	
	$username = "";
	//$query1="select distinct id from purchase where is_used=0" ;
	// if inspections are to be fetched for a spacific user
	if(isset($user_id) && $user_id != null){
		$query = $query." and  purch.dealer_code IN (select distinct s.outlet_code from user_station us,stations s where us.user_id = '$user_id' and s.id = us.station_id)";
		
		$query2="select user_name from users where users.id='$user_id'";
		$sql = oci_parse($conn, $query2);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$username = $row[0];
	}

	$station_name = "";
	// if inspections are to be fetched for a spacific station
	if(isset($station) && $station != null){
		$query = $query." and purch.dealer_code IN (select outlet_code from stations where stations.id=$station ) ";
		
	    $query2="select name from stations where stations.id=$station";
		$sql = oci_parse($conn, $query2);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$station_name = $row[0];
	}

	$completeDate = "";
	// if inspections are to be fetched for a spacific date range
	if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){
		// dates format conversion
		$newFromDate = date('d-M-Y',strtotime($from_date));
		$newToDate = date('d-M-Y', strtotime($to_date));
		$query = $query." and purch.created_date between '$newFromDate' and '$newToDate'";
		$completeDate = "From ".$from_date." To ".$to_date;
	}
		
	//if retails code of station is set
	if(isset($outlet_code) && $outlet_code != null){
		$query = $query." and purch.dealer_code  = '$outlet_code' ";
		//$query= $query. "and  dealer_code IN (select outlet_code from stations where outlet_code = '$outlet_code' ) ";
	}

	$salesarea_name = ""; 
	//if sales area filter is set
	if(isset($sales_area) && $sales_area != null){
		$query = $query." and purch.dealer_code IN (select outlet_code from stations,salesarea_station where salesarea_station.station_id=stations.id and salesarea_station.salesarea_id = $sales_area ) ";
		
		$query2="select name from sales_areas where sales_areas.id=$sales_area";
		$sql = oci_parse($conn, $query2);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$salesarea_name = $row[0];
	}

	$division_name = "";
	//if division filter is set
	if(isset($division) && $division != null){
		$query = $query."and purch.dealer_code IN (select outlet_code from stations,salesarea_station,sales_areas where salesarea_station.station_id=stations.id and salesarea_station.salesarea_id=sales_areas.id and sales_areas.division_id=$division) ";
		
		$query2="select name from divisions where divisions.id=$division";
		$sql = oci_parse($conn, $query2);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$division_name = $row[0];
	}
	$query = $query. "order by purch.timestamp desc";
	//file_put_contents("a.txt",$query);
	$sql1 = oci_parse($conn, $query);
	$res = oci_execute($sql1);
		
	
	
	
	// inspections table setup
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$completeDate);
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Retail Outlet Code');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$outlet_code);
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Retail Outlet Name');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$station_name);
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Sales Area');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$salesarea_name);
	$rowcount++;
	
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Division');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$division_name);
	$rowcount++;
	

	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'User Name');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$username);
	$rowcount++;
	
	//$inspecCell = $rowcount;
	//$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'No. of Inspections');
	
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

	$rowcount = $rowcount+1;
	$rowcount1 = $rowcount;

	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($styleArray1);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($bgColor);
	
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($BiStyle);

	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date&Time');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Station Name');
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Station Code');
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Division');
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Sales Area');
	
	
	$rowcount++;
	//$spreadsheet->setActiveSheetIndex(0);
	while($row = oci_fetch_row($sql1)){
		
		$inspectionDetails = "select purch.created_date,purch.timestamp,purch.dealer_code,st.name,div.name,sale.name,st.station_type,st.outlet_category
	FROM purchase purch, stations st, divisions div, sales_areas sale,salesarea_station sale_st
	WHERE purch.dealer_code=st.outlet_code AND sale_st.station_id = st.id AND sale.id = sale_st.salesarea_id
	    AND sale.division_id = div.id AND purch.id = $row[0]
		AND sale_st.is_deleted = 0";
		
		//if division filter is set
		if(isset($division) && $division != null){
		$inspectionDetails = $inspectionDetails." and div.id = $division ";
		}
		
		//if sales area filter is set
		if(isset($sales_area) && $sales_area != null){
			$inspectionDetails = $inspectionDetails." and sale.id = $sales_area ";
		}
			
		$sqlInspectionDetails = oci_parse($conn, $inspectionDetails);
		$resInspectionDetails = oci_execute($sqlInspectionDetails);
		while($row2 = oci_fetch_row($sqlInspectionDetails)){
		
            $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,date("d-m-Y h:i", strtotime($row2[1])); 		
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row2[3]);
			$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row2[2]);
			$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row2[4]);
			$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row2[5]);
			
			
			
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E' ..$rowcount)->applyFromArray($BiStyle);
			
			$rowcount++;
		}
	}	

	
	
	/////////////////Gain starting////////////////////
			
	$gainSheetCount=1; //$gainLossCount;	
	$spreadsheet->createSheet();
	$spreadsheet->setActiveSheetIndex($gainSheetCount);
	$spreadsheet->getActiveSheet()->setTitle('SAP Sales');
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
	$spreadsheet->getActiveSheet()->getCell('C3')->setValue('SAP Sales');
	$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);
			
		//$spreadsheet->setActiveSheetIndex($gainSheetCount);
		
		$azRange = range('A', 'Z');
		foreach ($azRange as $letter)
		{
			$spreadsheet->getActiveSheet()->getColumnDimension($letter)->setWidth(14);
		}
		
		$spreadsheet->getActiveSheet()->mergeCells('B7:C7');
		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'Date');
		$spreadsheet->getActiveSheet()->SetCellValue('B7', $report_date);
		$spreadsheet->getActiveSheet()->getStyle('A7')->applyFromArray($styleArray);
		
		$spreadsheet->getActiveSheet()->SetCellValue('A10', 'Date'); 
		$spreadsheet->getActiveSheet()->SetCellValue('B10', 'Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C10', 'Station Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('D10', 'Station Code');
		$spreadsheet->getActiveSheet()->SetCellValue('E10', 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('F10', 'Sales Area');
		$spreadsheet->getActiveSheet()->SetCellValue('G10', 'Products');
		$spreadsheet->getActiveSheet()->SetCellValue('H10', 'Quantity');
		
		$spreadsheet->getActiveSheet()->getStyle('A10:H10')->applyFromArray($styleArray1);
	    $spreadsheet->getActiveSheet()->getStyle('A10:H10')->applyFromArray($bgColor);
	    $spreadsheet->getActiveSheet()->getStyle('A10:H10')->applyFromArray($BStyle);
	    $spreadsheet->getActiveSheet()->getStyle('A10:H10')->applyFromArray($BiStyle);

		
		$alphabets = array('G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
		$alphaIndex = 0;

		$inspec_qry =  $_SESSION['inspection_qry'];
		$from_date = $_SESSION['from_date'];
		$to_date = $_SESSION['to_date'];

		$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE inspection_id IN(".$inspec_qry.")) order by id";
		//file_put_contents("abcd.txt",$qry_prd);
		$sql_prd = oci_parse($conn,$qry_prd);
		$res_prd = oci_execute($sql_prd);
		while($row_prd = oci_fetch_row($sql_prd)){
			$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex]."10",$row_prd[0]);
			$alphaIndex++;
		}

	    //  if ($alphaIndex > 0) {
			//$alphaIndex--;
		//}
        //}
		//$spreadsheet->getActiveSheet()->getStyle("A8:".$alphabets[$alphaIndex]."8")->applyFromArray($styleArray);		
		//$spreadsheet->getActiveSheet()->getStyle('A10:F10')->applyFromArray($styleArray);
		
		$query_data = oci_parse($conn, $query);
	
		$res_inspection = oci_execute($query_data);
		$rowcount_gain = 11;
				 
		while($row_inspection = oci_fetch_row($query_data)){
			$qry_sql = "select distinct  purchase_f.timestamp, users.full_name, stations.name,purchase_f.dealer_code, divisions.name, sales_areas.name,purchase_f.id,products.name,calculation.col_result
 FROM purchase_f

 inner join stations ON purchase_f.dealer_code = stations.outlet_code
    inner join salesarea_station ON stations.id = salesarea_station.station_id
    inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
    inner join divisions ON divisions.id = sales_areas.division_id
    inner join user_station on user_station.station_id = stations.id
    inner join users On users.id=user_station.user_id
	inner join calculation on calculation.station_id = stations.id
    inner join products on calculation.product_id = products.id
	Where purchase_f.id =$row_inspection[0]";
       //WHERE purchase.id = $row[0]
	   
			$sql2 = oci_parse($conn,$qry_sql);
			$res = oci_execute($sql2);	
			while($row_gain = oci_fetch_row($sql2)){
				$date = date('d-m-Y', strtotime($row_gain[0]));
				$name = $row_gain[1];
				$station_name = $row_gain[2];
				$station_code = $row_gain[3];
				$division = $row_gain[4];
				$sales_area = $row_gain[5];
				$products = $row_gain[4];
				$quantity = $row_gain[5];
				$productCol = 0;
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_gain, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_gain, $name);
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_gain, $station_name);  
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_gain, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_gain, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_gain, $sales_area);
				$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_gain, $products);
				$spreadsheet->getActiveSheet()->SetCellValue('H'.$rowcount_gain, $quantity);
				// show product values here
				$sql_prd1 = oci_parse($conn,$qry_prd);
				$res_prd1 = oci_execute($sql_prd1);
					
				while($row_prd1 = oci_fetch_row($sql_prd1))
				{
					$qry_prd_val = "select col_result from calculation WHERE product_id=". $row_prd1[1] ." and inspection_id = ".$row_gain[6] ;
					$sql_prd_val = oci_parse($conn,$qry_prd_val);
					$res_prd_val = oci_execute($sql_prd_val);
					$row_prd_val = oci_fetch_row($sql_prd_val);
					$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$productCol]."".$rowcount_gain,$row_prd_val[0]);
					$productCol++;
				}	
				
				//$spreadsheet->getActiveSheet()->getStyle('G'.$rowcount_gain.':'.$alphabets[$productCol]."".$rowcount_gain)->applyFromArray($successColor);

				$rowcount_gain++;
			}
		}
		$rowcount_gain1=$rowcount_gain-1;
		////////////////////////////////////////////3rd shit//////////////////////
	$salesdetailsheet=2; //$;	
	$spreadsheet->createSheet();
	$spreadsheet->setActiveSheetIndex($salesdetailsheet);
	$spreadsheet->getActiveSheet()->setTitle('SAP Details');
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
	$objDrawing->setWidth(300); 
	$objDrawing->setHeight(70); 
	$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

	$spreadsheet->getActiveSheet()->mergeCells('C1:G1');
	$spreadsheet->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
	$spreadsheet->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->mergeCells('C3:G3');
	$spreadsheet->getActiveSheet()->getCell('C3')->setValue('SAP Details ');
	$spreadsheet->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($heading);
			
		//$spreadsheet->setActiveSheetIndex($gainSheetCount);
		
		$azRange = range('A', 'Z');
		foreach ($azRange as $letter)
		{
			$spreadsheet->getActiveSheet()->getColumnDimension($letter)->setWidth(14);
		}
		
		$spreadsheet->getActiveSheet()->mergeCells('B7:C7');
		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'Date');
		$spreadsheet->getActiveSheet()->SetCellValue('B7', $report_date);
		$spreadsheet->getActiveSheet()->getStyle('A7')->applyFromArray($styleArray);
		
		$spreadsheet->getActiveSheet()->SetCellValue('A10', 'Date'); 
		$spreadsheet->getActiveSheet()->SetCellValue('B10', 'Invoice No.'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C10', 'Products'); 
		$spreadsheet->getActiveSheet()->SetCellValue('D10', 'Quantity'); 
		
		$spreadsheet->getActiveSheet()->getStyle('A10:D10')->applyFromArray($styleArray1);
	    $spreadsheet->getActiveSheet()->getStyle('A10:D10')->applyFromArray($bgColor);
	    $spreadsheet->getActiveSheet()->getStyle('A10:D10')->applyFromArray($BStyle);
	    $spreadsheet->getActiveSheet()->getStyle('A10:D10')->applyFromArray($BiStyle);

		
		$alphabets = array('C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
		$alphaIndex = 0;

		$inspec_qry =  $_SESSION['inspection_qry'];
		$from_date = $_SESSION['from_date'];
		$to_date = $_SESSION['to_date'];

		$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE inspection_id IN(".$inspec_qry.")) order by id";
		//file_put_contents("abcd.txt",$qry_prd);
		$sql_prd = oci_parse($conn,$qry_prd);
		$res_prd = oci_execute($sql_prd);
		while($row_prd = oci_fetch_row($sql_prd)){
			$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex]."10",$row_prd[0]);
			$alphaIndex++;
		}

		
		$query_main = oci_parse($conn, $query);
		$res_inspection = oci_execute($query_main);
		$rowcount_gain = 11;
				 
		while($row_inspection = oci_fetch_row($query_main)){
			$qry_sql = "select distinct purchase_f.created_date,purchase_f.dealer_code,purchase_f.id,products.name,calculation.col_results,invoice_no
			FROM purchase_f
			inner join stations ON purchase_f.dealer_code = stations.outlet_code
			inner join salesarea_station ON stations.id = salesarea_station.station_id
			inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
			inner join divisions ON divisions.id = sales_areas.division_id
			inner join user_station on user_station.station_id = stations.id
			inner join users On users.id=user_station.user_id
			inner join calculation on calculation.station_id = stations.id
			inner join products on calculation.product_id = products.id
			Where purchase_f.id =$row_inspection[0]";
			 
			
//			WHERE  purchase_f.id = $row_inspection[0]
				 	
			$sql2 = oci_parse($conn,$qry_sql);
			$res = oci_execute($sql2);	
			while($row_gain = oci_fetch_row($sql2)){
				$date = date('d-m-Y', strtotime($row_gain[0]));
				//$outletcode=$row_gain[1];
				//$inspectionID=$row_gain[2];
				$invoice=$row_gain[5];
				$products=$row_gain[3];
				$quantity=$row_gain[4];
				
				
				
               
				//$qry_sql1="select distinct invoice_no,product from purchase_f 
				//WHERE dealer_code = $row_gain[1]";
				//$sql3 = oci_parse($conn,$qry_sql1);
			    //$res3 = oci_execute($sql3);	
				//while($row_gain2=oci_fetch_row($sql3)){
				//$invoice=$row_gain2[0];
				//$product=$row_gain2[1];
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_gain, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_gain, $invoice);
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_gain, $products);
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_gain, $quantity);
				
				
//				$qry_sql2= "select distinct id from products WHERE name='".$row_gain2[1]."'";
	//			$sql4 = oci_parse($conn,$qry_sql2);
		//	    $res4 = oci_execute($sql4);	
				$productCol = 0;
				
				//while($row3 = oci_fetch_row($sql4)){
					//$id=$row3[0];
					
			        //	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_gain, $product);
				    
	
					//$qry_prd_val = "select col_result from calculation WHERE product_id=". $row3[0] ." and inspection_id = ".$row_gain[2] ;
					//file_put_contents("abcd.txt",$qry_prd_val);
					//$sql_prd_val = oci_parse($conn,$qry_prd_val);
					//$res_prd_val = oci_execute($sql_prd_val);
					//$row_prd_val = oci_fetch_row($sql_prd_val);
					//$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$productCol]."".$rowcount_gain,$row_prd_val[0]);
					$productCol++;
				
					//$spreadsheet->getActiveSheet()->getStyle('G'.$rowcount_gain.':'.$alphabets[$productCol]."".$rowcount_gain)->applyFromArray($successColor);
					
					$rowcount_gain++;
				}
				}
				
			}
		}
		$rowcount_gain1=$rowcount_gain-1;
		$spreadsheet->setActiveSheetIndex(0);
////ending 3rd shit///
	header('Content-Type: application/octet-stream');
	header("Content-Disposition: attachment; filename=sapsales.xls");
	header("Pragma: no-cache");
	header("Expires: 0");

	$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls'); 
	$objWriter->save('php://output'); 
	
}
?>