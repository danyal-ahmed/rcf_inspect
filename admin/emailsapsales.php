<?php
ob_end_clean();
session_start();

	$_SESSION['username_option1'] = $_GET['username_option1'];
	$_SESSION['station_option1'] = $_GET['station_option1'];
	$_SESSION['retail_code_option1'] = $_GET['retail_code_option1'];
	$_SESSION['division_option1'] = $_GET['division_option1'];
	$_SESSION['sales_area_option1'] = $_GET['sales_area_option1'];
	$_SESSION['fromDate'] = $_GET['fromDate'];
	$_SESSION['toDate'] = $_GET['toDate'];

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
	$spreadsheet->getActiveSheet()->setTitle('Main Page ');
	$spreadsheet->getActiveSheet()->getTabColor()->setRGB('f1f442'); 
	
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
	
	$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(100);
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

	$query = "select insp.inspection_id,st.name from inspections insp, stations st where insp.is_deleted=0 and st.id = insp.stationid";

	$username = "";
	// if inspections are to be fetched for a spacific user
	if(isset($user_id) && $user_id != null){
		$query = $query." and insp.inspectedby = '$user_id' ";
		
		$query1 = "select full_name from users where id = '$user_id'";
		$sql = oci_parse($conn, $query1);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$username = $row[0];
	}

	$station_name = "";
	// if inspections are to be fetched for a spacific station
	if(isset($station) && $station != null){
		$query = $query." and insp.stationid = $station ";
		$query1 = "select name from stations where id = $station";
		$sql = oci_parse($conn, $query1);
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
		$query = $query." and insp.inspection_date between '$newFromDate' and '$newToDate'";
		$completeDate = "From ".$from_date." To ".$to_date;
	}
		
	//if retails code of station is set
	if(isset($outlet_code) && $outlet_code != null){
		$query = $query." and insp.stationid IN (select id from stations where outlet_code = '$outlet_code' ) ";
	}

	$salesarea_name = ""; 
	//if sales area filter is set
	if(isset($sales_area) && $sales_area != null){
		$query = $query." and insp.stationid IN (select station_id from salesarea_station where salesarea_id = $sales_area ) ";
		$query1 = "select name from sales_areas where id = $sales_area";
		$sql = oci_parse($conn, $query1);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$salesarea_name = $row[0];
	}

	$division_name = "";
	//if division filter is set
	if(isset($division) && $division != null){
		$query = $query." and insp.stationid IN (select station_id from salesarea_station where salesarea_id IN 
							(
							select id from sales_areas where division_id = $division 
							) 
						) ";
		$query1 = "select name from divisions where id = $division";
		$sql = oci_parse($conn, $query1);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$division_name = $row[0];
	}
	$query = $query. "order by insp.inspection_date,insp.inspectiontime desc";
	$sql = oci_parse($conn, $query);
	$res = oci_execute($sql);
	
	
	
	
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
	//$rowcount++;
	
	//$rowcount++;
	
	//$inspecCell = $rowcount;
	//$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'No. of Inspections');
	
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

	$rowcount = $rowcount+1;
	$rowcount1 = $rowcount;

	// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($styleArray1);
	// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($bgColor);
	
	// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($BStyle);
	// $spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($BiStyle);


	// $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Station Name');
	// $spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Station Code');
	// $spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'User name');
	// $spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Division');
	// $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Sales Area');
	
	
	$rowcount++;
	//$spreadsheet->setActiveSheetIndex(0);
	$azRange = range('A', 'Z');
		foreach ($azRange as $letter)
		{
			$spreadsheet->getActiveSheet()->getColumnDimension($letter)->setWidth(30);
		}
		
		//$spreadsheet->getActiveSheet()->mergeCells('B7:C7');
		$spreadsheet->getActiveSheet()->SetCellValue('A7', 'Retail Outlet Code');
		$spreadsheet->getActiveSheet()->SetCellValue('B7', $outlet_code);
		//$spreadsheet->getActiveSheet()->getStyle('A7')->applyFromArray($styleArray);
		 
		$spreadsheet->getActiveSheet()->SetCellValue('A14', 'Date Time'); 
		$spreadsheet->getActiveSheet()->SetCellValue('B14', 'Station Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C14', 'Station Code');
		$spreadsheet->getActiveSheet()->SetCellValue('D14', 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('E14', 'Sales Area');
		$spreadsheet->getActiveSheet()->SetCellValue('F14', 'Invoice Number');
		$spreadsheet->getActiveSheet()->SetCellValue('G14', 'Product');
		$spreadsheet->getActiveSheet()->SetCellValue('H14', 'Quantity');
		
		$spreadsheet->getActiveSheet()->getStyle('A14:H14')->applyFromArray($styleArray1);
	    $spreadsheet->getActiveSheet()->getStyle('A14:H14')->applyFromArray($bgColor);
	    $spreadsheet->getActiveSheet()->getStyle('A14:H14')->applyFromArray($BStyle);
	    $spreadsheet->getActiveSheet()->getStyle('A14:H14')->applyFromArray($BiStyle);

		
		$alphabets = array('F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
		$alphaIndex = 0;
		/*
		$inspec_qry =  $_SESSION['inspection_qry'];
		$from_date = $_SESSION['from_date'];
		$to_date = $_SESSION['to_date'];*/
		/*
		$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE inspection_id IN(".$inspec_qry.")) order by id";
		file_put_contents("abcd.txt",$qry_prd);
		$sql_prd = oci_parse($conn,$qry_prd);
		$res_prd = oci_execute($sql_prd);
		while($row_prd = oci_fetch_row($sql_prd)){
			$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex]."14",$row_prd[0]);
			$alphaIndex++;
		}
		*/
		$rowcount_gain = 15;
		
		$query = "select purchase_f.timestamp, stations.name, stations.outlet_code, divisions.name, 
		sales_areas.name, purchase_f.invoice_no, purchase_f.product,
		purchase_f.quantity from stations, salesarea_station, sales_areas, divisions, purchase_f where 
		purchase_f.dealer_code = stations.outlet_code and stations.id = salesarea_station.station_id and 
		salesarea_station.salesarea_id = sales_areas.id and sales_areas.division_id = divisions.id ";

		// if inspections are to be fetched for a specific station
		if(isset($station) && $station != null){
			$query = $query."  and stations.id = $station "; 
		}

		//if retails code of station is set
		if(isset($outlet_code) && $outlet_code != null && $station == null){
			$query = $query."  and purchase_f.dealer_code = '$outlet_code' "; 
		}
		// if inspections are to be fetched for a specific date range
		if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){
			
			// dates format conversion
			$newFromDate = date('d-M-Y',strtotime($from_date));
			$newToDate = date('d-M-Y', strtotime($to_date));
			$query = $query." and purchase_f.creation_date between '$newFromDate' and '$newToDate'";
		}
			

		//if sales area filter is set
		if(isset($sales_area) && $sales_area != null){
			if($station==null && $outlet_code==null){
			$query = $query."  and stations.id in (select salesarea_station.station_id from salesarea_station where salesarea_id = $sales_area) "; } else if($station!=null && $outlet_code==null){
			$query = $query."  and stations.id = $station "; } else if($station==null && $outlet_code!=null){
			$query = $query."  and stations.outlet_code = '$outlet_code' "; }
		}

		//if division filter is set
		if(isset($division) && $division != null){
			if($station==null && $outlet_code==null){
			$query = $query."  and stations.id in (select salesarea_station.station_id from salesarea_station where salesarea_station.salesarea_id in (select id from sales_areas where division_id = $division)) "; } else if($station!=null && $outlet_code==null){
			$query = $query."  and stations.id = $station "; } else if($station==null && $outlet_code!=null){
			$query = $query."  and stations.outlet_code = '$outlet_code' "; }
		}	
		$query = $query."  order by purchase_f.creation_date desc"; 	
		$sql2 = oci_parse($conn,$query);
		$res = oci_execute($sql2);
		
		while($row_gain = oci_fetch_row($sql2)){
			$datetime = date('d-m-Y h:i:s',strtotime($row_gain[0]));
			$station_name = $row_gain[1];
			$station_code = $row_gain[2];
			$division = $row_gain[3];
			$sales_area = $row_gain[4];
			$invoice = $row_gain[5];
			$product = $row_gain[6];
			$quantity = $row_gain[7];

			$productCol = 0;
			
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_gain, $datetime);  
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_gain, $station_name);  
			$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_gain, $station_code);
			$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_gain, $division);
			$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_gain, $sales_area);
			$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount_gain, $invoice);
			$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount_gain, $product);
			$spreadsheet->getActiveSheet()->SetCellValue('H'.$rowcount_gain, $quantity);
			
			// show product values here
			/*$sql_prd1 = oci_parse($conn,$qry_prd);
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
			*/
			//$spreadsheet->getActiveSheet()->getStyle('G'.$rowcount_gain.':'.$alphabets[$productCol]."".$rowcount_gain)->applyFromArray($successColor);

			$rowcount_gain++;
		}
		$rowcount_gain1=$rowcount_gain-1;
	
	
	/////////////////Gain starting////////////////////
	/*		
	$gainSheetCount=1; //$gainLossCount;	
	$spreadsheet->createSheet();
	$spreadsheet->setActiveSheetIndex($gainSheetCount);
	$spreadsheet->getActiveSheet()->setTitle('Nozzle Sales');
	$spreadsheet->getActiveSheet()->getTabColor()->setRGB('12911f'); // Green
	*/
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
	/*	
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
		$spreadsheet->getActiveSheet()->SetCellValue('B10', 'Name(TM/BM)'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C10', 'Station Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('D10', 'Station Code');
		$spreadsheet->getActiveSheet()->SetCellValue('E10', 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('F10', 'Sales Area');
		
		$spreadsheet->getActiveSheet()->getStyle('A10:I10')->applyFromArray($styleArray1);
	    $spreadsheet->getActiveSheet()->getStyle('A10:I10')->applyFromArray($bgColor);
	    $spreadsheet->getActiveSheet()->getStyle('A10:I10')->applyFromArray($BStyle);
	    $spreadsheet->getActiveSheet()->getStyle('A10:I10')->applyFromArray($BiStyle);

		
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

		$query1 = oci_parse($conn, $inspec_qry);
		$res_inspection = oci_execute($query1);
		$rowcount_gain = 11;
				 
		while($row_inspection = oci_fetch_row($query1)){
			$qry_sql = "select distinct inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name ,inspections.inspection_id
			FROM inspections 
			inner join calculation ON inspections.inspection_id = calculation.inspection_id
			inner join stations ON inspections.stationid = stations.id
			inner join users ON inspections.inspectedby = users.id
			inner join salesarea_station ON stations.id = salesarea_station.station_id
			inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
			inner join divisions ON divisions.id = sales_areas.division_id
			WHERE inspections.inspection_id = $row_inspection[0]";
				 	
			$sql2 = oci_parse($conn,$qry_sql);
			$res = oci_execute($sql2);	
			while($row_gain = oci_fetch_row($sql2)){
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
	$nozzlesheet=2; //$gainLossCount;	
	$spreadsheet->createSheet();
	$spreadsheet->setActiveSheetIndex($nozzlesheet);
	$spreadsheet->getActiveSheet()->setTitle('Nozzle ');
	$spreadsheet->getActiveSheet()->getTabColor()->setRGB('12911f');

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
	$spreadsheet->getActiveSheet()->getCell('C3')->setValue('Nozzle ');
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
		
		//$spreadsheet->getActiveSheet()->SetCellValue('A10', 'Date'); 
		$spreadsheet->getActiveSheet()->SetCellValue('A10', 'Name(TM/BM)'); 
		$spreadsheet->getActiveSheet()->SetCellValue('B10', 'Station Name'); 
		$spreadsheet->getActiveSheet()->SetCellValue('C10', 'Station Code');
		$spreadsheet->getActiveSheet()->SetCellValue('D10', 'Division');
		$spreadsheet->getActiveSheet()->SetCellValue('E10', 'Sales Area');
		
		$spreadsheet->getActiveSheet()->getStyle('A10:H10')->applyFromArray($styleArray1);
	    $spreadsheet->getActiveSheet()->getStyle('A10:H10')->applyFromArray($bgColor);
	    $spreadsheet->getActiveSheet()->getStyle('A10:H10')->applyFromArray($BStyle);
	    $spreadsheet->getActiveSheet()->getStyle('A10:H10')->applyFromArray($BiStyle);

		
		$alphabets = array('F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
		$alphaIndex = 0;
		foreach($alphabets as $alphas){
			$spreadsheet->getActiveSheet()->getColumnDimension($alphas)->setWidth(60);
			
		}

		$inspec_qry =  $_SESSION['inspection_qry'];
		$from_date = $_SESSION['from_date'];
		$to_date = $_SESSION['to_date'];

		$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE inspection_id IN(".$inspec_qry.")) order by id";
		
		$sql_prd = oci_parse($conn,$qry_prd);
		$res_prd = oci_execute($sql_prd);
		while($row_prd = oci_fetch_row($sql_prd)){
			$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$alphaIndex]."10",$row_prd[0]."(Nozzles)");
			$alphaIndex++;
		}

	
		
		$query1 = oci_parse($conn, $inspec_qry);
		$res_inspection = oci_execute($query1);
		$rowcount_gain = 11;
				 
		while($row_inspection = oci_fetch_row($query1)){
			$qry_sql = "select distinct inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name ,inspections.inspection_id
			FROM inspections 
			inner join calculation ON inspections.inspection_id = calculation.inspection_id
			inner join stations ON inspections.stationid = stations.id
			inner join users ON inspections.inspectedby = users.id
			inner join salesarea_station ON stations.id = salesarea_station.station_id
			inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
			inner join divisions ON divisions.id = sales_areas.division_id
			WHERE inspections.inspection_id = $row_inspection[0]";
			//file_put_contents("ali123.txt",$qry_sql);
				 	
			$sql2 = oci_parse($conn,$qry_sql);
			$res = oci_execute($sql2);	
			while($row_gain = oci_fetch_row($sql2)){
				//$date = date('d-m-Y', strtotime($row_gain[0]));
				$name = $row_gain[1];
				$station_name = $row_gain[2];
				$station_code = $row_gain[3];
				$division = $row_gain[4];
				$sales_area = $row_gain[5];

				$productCol = 0;
				
				//$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_gain, $date);
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount_gain, $name);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount_gain, $station_name);  
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount_gain, $station_code);
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount_gain, $division);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount_gain, $sales_area);
				
				// show product values here
				$sql_prd1 = oci_parse($conn,$qry_prd);
				$res_prd1 = oci_execute($sql_prd1);
					
				while($row_prd1 = oci_fetch_row($sql_prd1))
				{
					
					$qry_prd_val1 = "select nozzle_reading from nozzlesreadings WHERE product_id=". $row_prd1[1] ." and inspection_id = ".$row_gain[6] ;
					$sql_prd_val1 = oci_parse($conn,$qry_prd_val1);
					$res_prd_val1 = oci_execute($sql_prd_val1);
				//	$row_prd_val = oci_fetch_row($sql_prd_val);
					$value="";
					while($row_prd5 = oci_fetch_row($sql_prd_val1))
					{
					$value=$value.$row_prd5[0].",";
					
					}
					$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$productCol]."".$rowcount_gain,$value);
					$productCol++;
				}	
				
				//$spreadsheet->getActiveSheet()->getStyle('G'.$rowcount_gain.':'.$alphabets[$productCol]."".$rowcount_gain)->applyFromArray($successColor);

				$rowcount_gain++;
			}
		}*/
		//$rowcount_gain1=$rowcount_gain-1;
		$spreadsheet->setActiveSheetIndex(0);


//ob_end_clean();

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
$email->Subject   = 'SAP Sales Report';
$email->Body      = 'PFA';
$email->AddAddress( $to );

$email->addStringAttachment($data, 'SAP_Sales_Report.xls' );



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

