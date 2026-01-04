<?php 
	set_time_limit(0);
	session_start();

	$output = '';    
	$outputGain = '';    
	$outputLoss = '';    
	$outputSafe = '';    
	$outputUnsafe = '';    
	$outputGood = '';    
	$outputAvg = '';    
	$outputBelowAvg = '';    
	$outputTankFlush = '';    
	$outputDefected = '';    
	$outputReset = '';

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
	
	$db = "//172.16.28.29:1521/ORA11G";
	if($connect = oci_connect('Inspection', 'DBadmin54321', $db)){
	
	}else{
		$err = oci_error();
		echo "Connection failed" . $err['text'];
	}	
	
	//$rowcount_safe=0;
	//$rowcount_unsafe=0;	
	//$rowcount_good=0;
	//$rowcount_average=0;
	//$rowcount_belowavg=0;
	//$rowcount_gain=0;
	//$rowcount_loss=0;
	$rowcount_tank_flush=0;
	$rowcount_defected_nozzle=0;
	$rowcount_product=0;
	$rowcount_nozzle=0;
	$rowcount_reset_nozzle=0;
	$result;
	//$contentGainLoss='';
	
	$report_date;
	$retail_code_option;
	$station_option;
	$retailOutletId;
	$division_option;
	$sales_area_option;
	$username_option;
	$user_id;
	$fromDate;
	$toDate; 
	/*
	$category = $_SESSION["category"];		
	$inspections = $_SESSION["inspections"]; */
	if(isset($_SESSION["comments"])){
		$comments = $_SESSION["comments"];
	}
	else{
		$comments="";
	}	
	$result1;
	$result2;
	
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
	
	
	require_once('tcpdf/tcpdf.php');  
	$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
	$obj_pdf->SetCreator(PDF_CREATOR); 
	$obj_pdf->SetTitle("Tank Flush Report");  
	$obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
	$obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
	$obj_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
	$obj_pdf->SetDefaultMonospacedFont('helvetica');  
	$obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
	$obj_pdf->SetMargins(PDF_MARGIN_LEFT, '5', PDF_MARGIN_RIGHT);  
	$obj_pdf->setPrintHeader(false);  
	$obj_pdf->setPrintFooter(false);  
	$obj_pdf->SetAutoPageBreak(TRUE, 10);  
	$obj_pdf->SetFont('helvetica', '', 12);  
	$obj_pdf->AddPage();	
	
	$inspec_details_qry = $_SESSION['InspectionDetailsQuery'];
	$query2 = oci_parse($connect, $inspec_details_qry);
	$res = oci_execute($query2);

	while($row = oci_fetch_row($query2))  
	{   
		$output .= '<tr>  
					  <td>'.$row[0].'</td>  
					  <td>'.$row[1].'</td>  
					  <td>'.$row[2].'</td>  
					  <td>'.$row[3].'</td>  
					  
				 </tr>  
					  ';
	}


	//////////////////////////// MAIN PAGE ////////////////////////////

	
	$inspec_qry = $_SESSION['inspection_query'];
	$query1 = oci_parse($connect, $inspec_qry);
	$res_inspection = oci_execute($query1);
	
	//$dataArray = array();
	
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
			$outputGain .= '<tr>
			<td>'.$date.'</td> 
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>';

			$inspec_qryGain = $_SESSION['inspection_query'];
			$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE col_result >= 0 and inspection_id IN(".$inspec_qryGain.")) order by id";
			
			$sql_prd1 = oci_parse($connect,$qry_prd);
			$res_prd1 = oci_execute($sql_prd1);
					
			while($row_prd1 = oci_fetch_row($sql_prd1))
			{
				$qry_prd_val = "select col_result from calculation WHERE col_result >= 0 and product_id=". $row_prd1[1] ." and inspection_id = ".$row_gain[6] ;
				$sql_prd_val = oci_parse($connect,$qry_prd_val);
				$res_prd_val = oci_execute($sql_prd_val);
				$row_prd_val = oci_fetch_row($sql_prd_val);
				$outputGain.= '<td style="color:green;">'.$row_prd_val[0].'</td>';
			}	
			$outputGain.= '</tr>';	
		}		
		
		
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
			$outputLoss .= '<tr>
			<td>'.$date.'</td> 
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>';

			$inspec_qryGain = $_SESSION['inspection_query'];
			$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE col_result < 0 and inspection_id IN(".$inspec_qryGain.")) order by id";
			
			$sql_prd1 = oci_parse($connect,$qry_prd);
			$res_prd1 = oci_execute($sql_prd1);
					
			while($row_prd1 = oci_fetch_row($sql_prd1))
			{
				$qry_prd_val = "select col_result from calculation WHERE col_result < 0 and product_id=". $row_prd1[1] ." and inspection_id = ".$row_gain[6] ;
				$sql_prd_val = oci_parse($connect,$qry_prd_val);
				$res_prd_val = oci_execute($sql_prd_val);
				$row_prd_val = oci_fetch_row($sql_prd_val);
				$outputLoss.= '<td style="color:red;">'.$row_prd_val[0].'</td>';
			}	
			$outputLoss.= '</tr>';	
		}		
		
		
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

		$outputSafe .= '<tr>
			<td>'.$date.'</td> 
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>
		</tr>';		

		}
		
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

		$outputUnsafe .= '<tr>
			<td>'.$date.'</td> 
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>
		</tr>';	
		}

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
	
		$outputGood .= '<tr>
			<td>'.$date.'</td> 
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>
		</tr>';	
		}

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
		
		$outputAvg .= '<tr>
			<td>'.$date.'</td> 
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>
		</tr>';	
		}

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

		$outputBelowAvg .= '<tr>
			<td>'.$date.'</td> 
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>
		</tr>';	
		}	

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
		$product = $row_tank_flush[7];
		
		$outputTankFlush .= '<tr>
			<td>'.$date.'</td> 
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>
			<td>'.$product.'</td>
		</tr>';	
		}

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

		$outputDefected .= '<tr>
			<td>'.$date.'</td> 
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>
			<td>'.$product.'</td>
			<td>'.$reading.'</td>
		</tr>';	
		}
		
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

		$outputReset .= '<tr>
			<td>'.$date.'</td> 
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>
			<td>'.$product.'</td>
			<td>'.$reading.'</td>
		</tr>';	
		}		
		
	}
	
	
	//////////////////////////////MAIN PAGE END ///////////////////////////////////
	
	
	
	
	/////////////////////////////////OTHER SHEETS END //////////////////////////////////////
	
	
	
	$content1 = '';  
	$content1 .= '   
	<h1></h1><h3 align="center">Tank Flush Report</h3><h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th width="20%"><b>Date</b></th><td>'.$report_date.'</td></tr> 
		<tr><th width="20%"><b>Retail Outlet Code</b></th><td>'.$retail_code_option.'</td></tr>  
		<tr><th width="20%"><b>Retail Outlet Name</b></th><td>'.$station_option.'</td></tr>
		<tr><th width="20%"><b>Sales Area</b></th><td>'.$sales_area_option.'</td></tr> 		
		<tr><th width="20%"><b>Division</b></th><td>'.$division_option.'</td></tr>   
		<tr><th width="20%"><b>User</b></th><td>'.$username_option.'</td></tr>    
	';	
	//$content1 .= $output1;  
	$content1 .= '</table>';
	$tagline = '  
	<h1></h1><h4 align="center">SAY NO TO CORRUPTION</h4>';
	
	$content2 = '';
/*	$content2 .='<table border="1" cellspacing="0" cellpadding="5">
              <tr><th></th>
			  <th>SAFE</th><td style="color:#0AAD39">'.$safecount.'</td>
			  <th></th>
			  <th>GOOD</th><td style="color:#0AAD39">'.$goodcount.'</td></tr>
              <tr><th>HSE SURVEY</th>
			  <th></th>
			  <th></th>
			  <th>FORECOURT SURVEY</th>
			  <th>AVERAGE</th><td style="color:#F9C610">'.$avgcount.'</td></tr>
			  <tr><th></th>
			  <th>UNSAFE</th><td style="color:#D10303">'.$unsafecount.'</td>
			  <th></th>
			  <th>BELOW AVERAGE</th><td style="color:#D10303">'.$belowavgcount.'</td></tr>';
	$content2 .= '</table>';
	*/

	$content3 = '';
	$content3 .='<table border="1" cellspacing="0" cellpadding="5">
             <tr> <th>Tank Flush</th>
			  
			  <th>TANK FLUSH </th><td style="color:#0AAD39">'.$tankflushcount.'</td>
			  <th>DEFECTED </th><td style="color:#0AAD39">'.$defectedcount.'</td></tr>
			  <tr><th></th>
			  
			  <th>PRODUCT </th><td style="color:#0AAD39">'.$productcount.'</td>
			  <th>NOZZLE </th><td style="color:#0AAD39">'.$nozzlecount.'</td></tr>';

	$content3 .= '</table>';
	

	$content4 = '';
	$content4 .='<table border="1" cellspacing="0" cellpadding="5">
              <tr><th>No. of Nozzles</th>
			  
			  <th>RESET</th>
			  <td style="color:#0AAD39">'.$resetcount.'</td>
			  <th>NOZZLE</th>
			  <td style="color:#0AAD39">'.$nozzlecount.'</td></tr>';
	$content4 .='</table>';
	/*
	$contentGainLoss = '';
	$contentGainLoss .= '<br /><br />  
	<h3 align="center">STOCK VARIATION REPORT</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">
	<tr>
	<th width="22%"><b>From: </b>'.$fromDate.'</th>
	<th width="22%"><b>To: </b>'.$toDate.'</th>	
	</tr>
	<tr><th><b>Division: </b>'.$division_option.'</th>	
	<th><b>Sales Area: </b>'.$sales_area_option.'</th> 		
	</tr>';
	$contentGainLoss .='</table>';
	$contentGainLoss .= '<table border="1" cellspacing="0" cellpadding="5">
	<tr><th><b>RO Code: </b>'.$retail_code_option.'</th>
	<th><b>Description</b></th> 
	<th><b>ALTRON-PREMIUM</b></th>		
	<th><b>ALTRON-X</b></th>		
	<th><b>ACTION+DIESEL</b></th>		
	</tr>
	<tr><th>A</th><th>Previous Physical Stock (Total of all tanks)</th>
	<td>'.$pmg1.'</td><td>'.$hobc1.'</td><td>'.$hsd1.'</td></tr>	
	<tr><th>B</th><th>Purchase as per PSO Invoice (SAP) between two inspections</th>
	<td>'.$pmg4.'</td><td>'.$hobc5.'</td><td>'.$hsd6.'</td></tr>	
	<tr><th>C=A+B</th><th>Available for Sale</th>
	<td>'.$c_pmg.'</td><td>'.$c_hobc.'</td><td>'.$c_hsd.'</td></tr>	
	<tr><th>D</th><th>Sales as per meter reading (Nozzle sales)</th>
	<td>'.$pmg3.'</td><td>'.$hobc3.'</td><td>'.$hsd3.'</td></tr>	
	<tr><th>E=C-D</th><th>Book Stock</th>
	<td>'.$e_pmg.'</td><td>'.$e_hobc.'</td><td>'.$e_hsd.'</td></tr>	
	<tr><th>F</th><th>Current Physical Stock (Total of all tanks)</th>
	<td>'.$pmg2.'</td><td>'.$hobc2.'</td><td>'.$hsd2.'</td></tr>	
	<tr><th>F-E</th><th>Gain / Loss</th>
	<td>'.$result_pmg.'</td><td>'.$result_hobc.'</td><td>'.$result_hsd.'</td></tr>';
	$contentGainLoss .='</table>';
	$contentGainLoss .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">
	<tr><th><b>Comments</b></th><td width="50%">'.$comments.'</td></tr>';
	$contentGainLoss .= '</table>';*/


	$contentGain = '';
	
	
	
	
	$contentLoss = '';
	
	
	
	
	
	

	
	
	
	
	$contentTankFlush = '';
	$contentTankFlush .= '
	<br /><br />  
	<h3 align="center">TANK FLUSH DETAIL REPORT</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	   <tr>  
		   <th>Date</th>
		   <th>Name (TM/BM)</th>
		   <th>Station Name</th>
		   <th>Station Code</th>
		   <th>Division</th>
		   <th>Sales Area</th>
		   <th>Product</th> 
	   </tr>  
	';
	$contentTankFlush .= $outputTankFlush;
	$contentTankFlush .= '</table>';

	$contentDefected = '';
	$contentDefected .= '
	<br /><br />  
	<h3 align="center">DEFECTED NOZZLE DETAIL REPORT</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	   <tr>  
		   <th>Date</th>
		   <th>Name (TM/BM)</th>
		   <th>Station Name</th>
		   <th>Station Code</th>
		   <th>Division</th>
		   <th>Sales Area</th>
		   <th>Product</th>
		   <th>Nozzle Reading</th>
	   </tr>  
	';
	$contentDefected .= $outputDefected;
	$contentDefected .= '</table>';	
	
	$contentReset = '';
	$contentReset .= '
	<br /><br />  
	<h3 align="center">RESET NOZZLE DETAIL REPORT</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	   <tr>  
		   <th>Date</th>
		   <th>Name (TM/BM)</th>
		   <th>Station Name</th>
		   <th>Station Code</th>
		   <th>Division</th>
		   <th>Sales Area</th>
		   <th>Product</th>
		   <th>Nozzle Reading</th> 
	   </tr>  
	';
	$contentReset .= $outputReset;
	$contentReset .= '</table>';	
	
	
	$content = '';
	
	
	$imgPath = "logo_pso.jpg";
	
	$obj_pdf->Image($imgPath, 5,  2, 30, 25, 'JPG', '', '', true);
	$obj_pdf->writeHTML($tagline);  
	$obj_pdf->writeHTML($content1);  
	$obj_pdf->writeHTML($content2);  
	$obj_pdf->writeHTML($content3);  
	$obj_pdf->writeHTML($content4);    
	$obj_pdf->writeHTML($content);

	//$obj_pdf->AddPage();	
	//$obj_pdf->writeHTML($contentGainLoss);	
	//$obj_pdf->AddPage();
	//$obj_pdf->writeHTML($contentGain);
	//$obj_pdf->AddPage();
	//$obj_pdf->writeHTML($contentLoss);
	
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentTankFlush);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentDefected);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentReset);
	
	
	

	$obj_pdf->Output('inspection_report.pdf', 'I');  
  
 ?>