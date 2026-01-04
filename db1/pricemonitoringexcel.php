<?php
ob_end_clean();
session_start();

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
	
	require_once 'PHPExcel.php';
    require_once 'PHPExcel/IOFactory.php';
	$objPHPExcel = new PHPExcel();
	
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
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'color' => array('rgb' => '2296BF')
		)
	  ); 

	$bgColor1 = array(
		'fill' => array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'color' => array('rgb' => '4AD100')
		)
	  );   

	$bgColorR = array(
		'fill' => array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'color' => array('rgb' => 'E94848')
		)
	  ); 

	$bgColorG = array(
		'fill' => array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'color' => array('rgb' => '4AD100')
		)
	  ); 
	  
	$BtStyle = array(
	  'borders' => array(
		'top' => array(
		  'style' => PHPExcel_Style_Border::BORDER_THIN
		)
	  )
	);

	$BiStyle = array(
	  'borders' => array(
		'inside' => array(
		  'style' => PHPExcel_Style_Border::BORDER_THIN
		)
	  )
	);

	$BStyle = array(
	  'borders' => array(
		'outline' => array(
		  'style' => PHPExcel_Style_Border::BORDER_THIN
		)
	  )
	);
	//======================= end of styling ===========================//
	
	//========================= Main Sheet ==============================//
	
	$objPHPExcel->setActiveSheetIndex(0);
	$objPHPExcel->getActiveSheet()->setTitle('Main Page ');
	$objPHPExcel->getActiveSheet()->getTabColor()->setRGB('f4ee42');
	$objDrawing = new PHPExcel_Worksheet_Drawing();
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
	$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

	$objPHPExcel->getActiveSheet()->mergeCells('B1:E1');
	$objPHPExcel->getActiveSheet()->getCell('B1')->setValue('SAY NO TO CORRUPTION');
	$objPHPExcel->getActiveSheet()->getStyle('B1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->mergeCells('B3:E3');
	$objPHPExcel->getActiveSheet()->getCell('B3')->setValue('Price Monitoring  Report ');
	$objPHPExcel->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('B3')->applyFromArray($heading);
	
	$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
	$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
	$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(25);
	
	
	
	$rowcount = 6;
	$rowcount0 = 6;
	$new='';
	$count=0;
	$temp='';
	$j=0;
	$k=1;

	
	$db = "//172.16.28.29:1521/ORA11G" ;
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

	$query = "select pr.id,st.name from price_monitoring pr, stations st where pr.is_deleted=0 and st.id = pr.station_id";

	$username = "";
	// if inspections are to be fetched for a spacific user
	if(isset($user_id) && $user_id != null){
		$query = $query." and pr.created_by = '$user_id' ";
		
		$query1 = "select full_name from users where id = '$user_id'";
		$sql = oci_parse($conn, $query1);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$username = $row[0];
	}

	$station_name = "";
	// if inspections are to be fetched for a spacific station
	if(isset($station) && $station != null){
		$query = $query." and pr.station_id = $station ";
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
		$query = $query." and pr.created_on between '$newFromDate' and '$newToDate'";
		$completeDate = "From ".$from_date." To ".$to_date;
	}
		
	//if retails code of station is set
	if(isset($outlet_code) && $outlet_code != null){
		$query = $query." and pr.station_id IN (select id from stations where outlet_code = '$outlet_code' ) ";
	}

	$salesarea_name = ""; 
	//if sales area filter is set
	if(isset($sales_area) && $sales_area != null){
		$query = $query." and pr.station_id IN (select station_id from salesarea_station where salesarea_id = $sales_area ) ";
		$query1 = "select name from sales_areas where id = $sales_area";
		$sql = oci_parse($conn, $query1);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$salesarea_name = $row[0];
	}

	$division_name = "";
	//if division filter is set
	if(isset($division) && $division != null){
		$query = $query." and pr.station_id IN (select station_id from salesarea_station where salesarea_id IN 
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
	$query = $query. "order by pr.created_on,pr.p_time desc";
	$sql = oci_parse($conn, $query);
	$res = oci_execute($sql);
	
	
	
	
	// inspections table setup
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'Date');
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,$completeDate);
	$rowcount++;
	
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'Retail Outlet Code');
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,$outlet_code);
	$rowcount++;
	
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'Retail Outlet Name');
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,$station_name);
	$rowcount++;
	
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'Sales Area');
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,$salesarea_name);
	$rowcount++;
	
	
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'Division');
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,$division_name);
	$rowcount++;
	

	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'User');
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,$username);
	$rowcount++;
	
	//$inspecCell = $rowcount;
	//$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'No. of Inspections');
	
	$objPHPExcel->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
	$objPHPExcel->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

	$rowcount = $rowcount+1;
	$rowcount1 = $rowcount;

	$objPHPExcel->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($styleArray1);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($bgColor);
	
	$objPHPExcel->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($BStyle);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($BiStyle);

	
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,'Station Name');
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,'Station Code');
	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowcount,'Division');
	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowcount,'Sales Area');
	
	
	$rowcount++;
	//$objPHPExcel->setActiveSheetIndex(0);
	while($row = oci_fetch_row($sql)){
		
		$inspectionDetails = "select st.name,st.outlet_code,div.name,sale.name,usr.full_name,pr.created_on,pr.p_time
		FROM price_monitoring pr, stations st, divisions div, sales_areas sale, users usr, salesarea_station sale_st
		WHERE pr.station_id = st.id AND sale_st.station_id = st.id AND sale.id = sale_st.salesarea_id
			AND sale.division_id = div.id AND usr.id = pr.created_by AND pr.id = $row[0]";
		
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
		
           
			$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount,$row2[0]);
			$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount,$row2[1]);
			$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowcount,$row2[2]);
			$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowcount,$row2[3]);
			
			
			$objPHPExcel->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($BStyle);
			$objPHPExcel->getActiveSheet()->getStyle('A'.$rowcount.':D'.$rowcount)->applyFromArray($BiStyle);
			
			$rowcount++;
		}
	}	
	
	
	/////////////////Gain starting////////////////////
			
	$gainSheetCount=1; //$gainLossCount;	
	$objPHPExcel->createSheet();
	$objPHPExcel->setActiveSheetIndex($gainSheetCount);
	$objPHPExcel->getActiveSheet()->setTitle('Product Wise Prices');
	$objPHPExcel->getActiveSheet()->getTabColor()->setRGB('12911f'); 

	 $objDrawing = new PHPExcel_Worksheet_Drawing();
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
	$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
	
	$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
	$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
	$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(25);

	$objPHPExcel->getActiveSheet()->mergeCells('C1:G1');
	$objPHPExcel->getActiveSheet()->getCell('C1')->setValue('SAY NO TO CORRUPTION');
	$objPHPExcel->getActiveSheet()->getStyle('C1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->mergeCells('C3:G3');
	$objPHPExcel->getActiveSheet()->getCell('C3')->setValue('Product Wise Prices');
	$objPHPExcel->getActiveSheet()->getStyle('C3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('C3')->applyFromArray($heading);
			
		//$objPHPExcel->setActiveSheetIndex($gainSheetCount);
		
		$azRange = range('A', 'Z');
		foreach ($azRange as $letter)
		{
			$objPHPExcel->getActiveSheet()->getColumnDimension($letter)->setWidth(14);
		}
		
		$objPHPExcel->getActiveSheet()->mergeCells('B7:C7');
		$objPHPExcel->getActiveSheet()->SetCellValue('A7', 'Date');
		$objPHPExcel->getActiveSheet()->SetCellValue('B7', $report_date);
		$objPHPExcel->getActiveSheet()->getStyle('A7')->applyFromArray($styleArray);
		
		$objPHPExcel->getActiveSheet()->SetCellValue('A10', 'Date'); 
		$objPHPExcel->getActiveSheet()->SetCellValue('B10', 'Name(TM/BM)'); 
		$objPHPExcel->getActiveSheet()->SetCellValue('C10', 'Station Name'); 
		$objPHPExcel->getActiveSheet()->SetCellValue('D10', 'Station Code');
		$objPHPExcel->getActiveSheet()->SetCellValue('E10', 'Division');
		$objPHPExcel->getActiveSheet()->SetCellValue('F10', 'Sales Area');
		
		
		
		$objPHPExcel->getActiveSheet()->getStyle('A10:O10')->applyFromArray($styleArray1);
	    $objPHPExcel->getActiveSheet()->getStyle('A10:O10')->applyFromArray($bgColor);
	    $objPHPExcel->getActiveSheet()->getStyle('A10:O10')->applyFromArray($BStyle);
	    $objPHPExcel->getActiveSheet()->getStyle('A10:O10')->applyFromArray($BiStyle);

		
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
			$objPHPExcel->getActiveSheet()->SetCellValue($alphabets[$alphaIndex]."10",$row_prd[0]."(Price Displayed)");
			$alphaIndex++;
			$objPHPExcel->getActiveSheet()->SetCellValue($alphabets[$alphaIndex]."10",$row_prd[0]."(SAP Value)");
			$alphaIndex++;
			$objPHPExcel->getActiveSheet()->SetCellValue($alphabets[$alphaIndex]."10",$row_prd[0]."(Difference)");
			$alphaIndex++;
		}
		
		

	
		$query1 = oci_parse($conn, $inspec_qry);
		$res_inspection = oci_execute($query1);
		$rowcount_gain = 11;
				 
		while($row_inspection = oci_fetch_row($query1)){
	$qry_sql = "select distinct price_monitoring.created_on, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name,price_monitoring.id
				FROM price_monitoring 
				 inner join stations ON price_monitoring.station_id = stations.id
				 inner join users ON price_monitoring.created_by = users.id
				 inner join salesarea_station ON stations.id = salesarea_station.station_id
				 inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
				 inner join divisions ON divisions.id = sales_areas.division_id
				  WHERE price_monitoring.id IN(".$inspec_qry.")";
				  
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
				
				$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowcount_gain, $date);
				$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowcount_gain, $name);
				$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowcount_gain, $station_name);  
				$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowcount_gain, $station_code);
				$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowcount_gain, $division);
				$objPHPExcel->getActiveSheet()->SetCellValue('F'.$rowcount_gain, $sales_area);
				
				
				
				// show product values here
				$sql_prd1 = oci_parse($conn,$qry_prd);
				$res_prd1 = oci_execute($sql_prd1);
				////ogra///
				// $sql_prdogra = oci_parse($conn,$qry_prdogra);
				// $res_prdogra = oci_execute($sql_prdogra);
					
				while($row_prd1 = oci_fetch_row($sql_prd1))
				{
					$txt="Rs: ";
					$qry_prd_val = "select price_displayed,sap_value from price_monitoring_details WHERE product_id=". $row_prd1[1] ." and price_monitoring_id = ".$row_gain[6] ;
					$sql_prd_val = oci_parse($conn,$qry_prd_val);
					$res_prd_val = oci_execute($sql_prd_val);
					$row_prd_val = oci_fetch_row($sql_prd_val);
					$objPHPExcel->getActiveSheet()->SetCellValue($alphabets[$productCol]."".$rowcount_gain,$txt.$row_prd_val[0]);
					$productCol++;
					$objPHPExcel->getActiveSheet()->SetCellValue($alphabets[$productCol]."".$rowcount_gain,$txt.$row_prd_val[1]);
					$productCol++;
					$difference=$row_prd_val[1]-$row_prd_val[0];
					if($difference<0){
						$tmp = -1;
						$difference=$tmp*$difference;
						
						
						
					}
				$format=number_format($difference, 2);
					$objPHPExcel->getActiveSheet()->SetCellValue($alphabets[$productCol]."".$rowcount_gain,$txt.$format);
					$productCol++;
				}	
				
				
				//////ogra.//////
				
				
				//$objPHPExcel->getActiveSheet()->getStyle('G'.$rowcount_gain.':'.$alphabets[$productCol]."".$rowcount_gain)->applyFromArray($successColor);

				$rowcount_gain++;
			
				
			}
		}
		$rowcount_gain1=$rowcount_gain-1;
		
	
		$objPHPExcel->setActiveSheetIndex(0);
////ending 2nd shit///
	header('Content-Type: application/octet-stream');
	header("Content-Disposition: attachment; filename=pricemonitoring.xls");
	header("Pragma: no-cache");
	header("Expires: 0");

	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5'); 
	$objWriter->save('php://output'); 
	
}
?>