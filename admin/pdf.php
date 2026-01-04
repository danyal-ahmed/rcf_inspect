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
	
	$rowcount_safe=0;
	$rowcount_unsafe=0;	
	$rowcount_good=0;
	$rowcount_average=0;
	$rowcount_belowavg=0;
	$rowcount_gain=0;
	$rowcount_loss=0;
	$rowcount_tank_flush=0;
	$rowcount_defected_nozzle=0;
	$rowcount_product=0;
	$rowcount_nozzle=0;
	$rowcount_reset_nozzle=0;
	$result;
	$contentGainLoss='';
	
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
	
	require_once('tcpdf/tcpdf.php');  
	$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetTitle("Consolidated Inspections Summary");  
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
	
	/*
	/////////////////////////////// GAIN_LOSS START///////////////////////////////////
	$fromDate = $_SESSION["fromDate"];	
	$toDate = $_SESSION["toDate"];
	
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

	}
	/////////////////////////////// GAIN_LOSS END ///////////////////////////////	
*/

	//////////////////////////////OTHER SHEETS /////////////////////////////////
	/*
	if($category=='no'){
	$sql = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, 
	master_division d, master_sales_area sa WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id";
	$result = mysqli_query($connect, $sql);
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
		$sql1[] = " s.station_id='$retailOutletId' ";
	}
	else{
	$station_option="";
	}
	if($retail_code_option!='Select'){
		$sql1[] = " i.dealer_code=$retail_code_option ";
	}
	else{
	$retail_code_option="";
	}		
	if($division_option!='Select'){
		$sql_division = "select id from master_division where division_name='$division_option'";
		$result_division = mysqli_query($connect, $sql_division);
		$row_division = mysqli_fetch_row($result_division);
		$division_id = $row_division[0];
	
		$sql1[] = " s.division='$division_id' ";
	}
	else{
	$division_option="";
	}		
	if($sales_area_option!='Select'){
		$sql_sales = "select id from master_sales_area where sales_group_area='$sales_area_option'";
		$result_sales = mysqli_query($connect, $sql_sales);
		$row_sales = mysqli_fetch_row($result_sales);
		$sales_id = $row_sales[0];
	
		$sql1[] = " s.sales_area='$sales_id' ";
	}
	else{
	$sales_area_option="";
	}		
	if($fromDate!='' && $toDate!=''){
		$sql1[] = " i.date between '$fromDate' and '$toDate' ";
	}	
	else{
	$report_date="";
	}	
	if($username_option=='Select'){
		$username_option="";
	}	
	$query = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, master_division d, master_sales_area sa";
	$query .= ' WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id and ' . implode(' AND ', $sql1);
	$result = mysqli_query($connect,$query);		
	}
	
	
	else if($category=='anyDivision'){
	$division_option = $_SESSION["reportDivision"];
		
	$sql_division = "select id from master_division where division_name='$division_option'";
	$result_division = mysqli_query($connect, $sql_division);
	$row_division = mysqli_fetch_row($result_division);
	$division_id = $row_division[0];
		
	$sql = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, master_division d, master_sales_area sa WHERE i.station_id=s.station_id and s.division=d.id and i.dealer_code=s.sap_code and s.sales_area=sa.id and s.division=$division_id";
	$result = mysqli_query($connect, $sql);		
	}	
	while($row = mysqli_fetch_row($result))
	{  
		$station_id = $row[1];
		$inspection_id = $row[5];
		
		
		$query_gain = "SELECT u.full_name, s.station_name, s.sap_code, 
		d.division_name, sa.sales_group_area, si.result_pmg,si.result_hobc,si.result_hsd 
		FROM master_calculation si LEFT OUTER JOIN inspections i on i.id = si.inspection_id,
		master_user_info u, master_station_info s, master_division d, master_sales_area sa 
		WHERE si.station_id=s.station_id and i.user_id=u.user_id and s.division=d.id and 
		s.sales_area=sa.id and si.inspection_id=$inspection_id and si.station_id=$station_id 
		and (si.result_pmg>=0 or si.result_hobc>=0 or si.result_hsd>=0)";
		$result_gain = mysqli_query ($connect,$query_gain);
		while($row_gain = mysqli_fetch_array($result_gain)){
		$name = $row_gain[0];
		$station_name = $row_gain[1];
		$station_code = $row_gain[2];
		$division = $row_gain[3];
		$sales_area = $row_gain[4];
		$pmg = $row_gain[5];
		$hobc = $row_gain[6];
		$hsd = $row_gain[7];
		
		$outputGain .= '<tr>
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>
			<td>'.$pmg.'</td>
			<td>'.$hobc.'</td>
			<td>'.$hsd.'</td>
			<td></td>
		</tr>';	
		}		
		
		$query_loss = "SELECT u.full_name, s.station_name, s.sap_code, 
		d.division_name, sa.sales_group_area, si.result_pmg,si.result_hobc,si.result_hsd 
		FROM master_calculation si LEFT OUTER JOIN inspections i on i.id = si.inspection_id,
		master_user_info u, master_station_info s, master_division d, master_sales_area sa 
		WHERE si.station_id=s.station_id and i.user_id=u.user_id and s.division=d.id and 
		s.sales_area=sa.id and si.inspection_id=$inspection_id and si.station_id=$station_id 
		and (si.result_pmg<0 or si.result_hobc<0 or si.result_hsd<0)";
		$result_loss = mysqli_query ($connect,$query_loss);
		while($row_loss = mysqli_fetch_array($result_loss)){
		$name = $row_loss[0];
		$station_name = $row_loss[1];
		$station_code = $row_loss[2];
		$division = $row_loss[3];
		$sales_area = $row_loss[4];
		$pmg = $row_loss[5];
		$hobc = $row_loss[6];
		$hsd = $row_loss[7];
		
		$outputLoss .= '<tr>
			<td>'.$name.'</td> 
			<td>'.$station_name.'</td> 
			<td>'.$station_code.'</td> 
			<td>'.$division.'</td> 
			<td>'.$sales_area.'</td>
			<td>'.$pmg.'</td>
			<td>'.$hobc.'</td>
			<td>'.$hsd.'</td>
			<td></td>
		</tr>';	
		}		
		
		$query_safe = "SELECT i.timestamp, u.full_name, s.station_name, s.sap_code, d.division_name, sa.sales_group_area 
		FROM master_hse_survey_info si LEFT OUTER JOIN inspections i on i.id = si.inspection_id, master_user_info u, 
		master_station_info s, master_division d, master_sales_area sa WHERE si.station_id=s.station_id and si.user_id=u.user_id 
		and s.division=d.id and s.sales_area=sa.id and si.inspection_id=$inspection_id and si.station_id=$station_id and (si.hse_survey_rating like 'SAFE%' or si.hse_survey_rating>10)";
		$result_safe = mysqli_query ($connect,$query_safe);
		while($row_safe = mysqli_fetch_array($result_safe)){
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
		
		$query_unsafe = "SELECT i.timestamp, u.full_name, s.station_name, s.sap_code, d.division_name, sa.sales_group_area 
		FROM master_hse_survey_info si LEFT OUTER JOIN inspections i on i.id = si.inspection_id, master_user_info u, 
		master_station_info s, master_division d, master_sales_area sa WHERE si.station_id=s.station_id and si.user_id=u.user_id 
		and s.division=d.id and s.sales_area=sa.id and si.inspection_id=$inspection_id and si.station_id=$station_id and (si.hse_survey_rating like 'UNSAFE%' or si.hse_survey_rating<10)";
		$result_unsafe = mysqli_query ($connect,$query_unsafe);
		while($row_unsafe = mysqli_fetch_array($result_unsafe)){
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

		$query_good = "SELECT i.timestamp, u.full_name, s.station_name, s.sap_code, d.division_name, 
		sa.sales_group_area FROM master_custmer_service_survey_info si LEFT OUTER JOIN 
		inspections i on i.id = si.inspection_id, master_user_info u, master_station_info s, 
		master_division d, master_sales_area sa WHERE si.station_id=s.station_id and 
		si.user_id=u.user_id and s.division=d.id and s.sales_area=sa.id and si.inspection_id=$inspection_id and si.station_id=$station_id and (
		si.custmer_survey_forcort_rating like 'GOOD%' or si.custmer_survey_forcort_rating>10)";
		$result_good = mysqli_query ($connect,$query_good);
		while($row_good = mysqli_fetch_array($result_good)){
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

		$query_average = "SELECT i.timestamp, u.full_name, s.station_name, s.sap_code, d.division_name, 
		sa.sales_group_area FROM master_custmer_service_survey_info si LEFT OUTER JOIN 
		inspections i on i.id = si.inspection_id, master_user_info u, master_station_info s, 
		master_division d, master_sales_area sa WHERE si.station_id=s.station_id and 
		si.user_id=u.user_id and s.division=d.id and s.sales_area=sa.id and si.inspection_id=$inspection_id and si.station_id=$station_id and (
		si.custmer_survey_forcort_rating like 'AVERAGE%' or si.custmer_survey_forcort_rating between 6 and 10)";
		$result_average = mysqli_query ($connect,$query_average);
		while($row_average = mysqli_fetch_array($result_average)){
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

		$query_belowavg = "SELECT i.timestamp, u.full_name, s.station_name, s.sap_code, d.division_name, 
		sa.sales_group_area FROM master_custmer_service_survey_info si LEFT OUTER JOIN 
		inspections i on i.id = si.inspection_id, master_user_info u, master_station_info s, 
		master_division d, master_sales_area sa WHERE si.station_id=s.station_id and 
		si.user_id=u.user_id and s.division=d.id and s.sales_area=sa.id and si.inspection_id=$inspection_id and si.station_id=$station_id and (
		si.custmer_survey_forcort_rating like 'BELOW%' or si.custmer_survey_forcort_rating<7)";
		$result_belowavg = mysqli_query ($connect,$query_belowavg);
		while($row_belowavg = mysqli_fetch_array($result_belowavg)){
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

		$query_tank_flush = "SELECT i.timestamp, u.full_name, s.station_name, s.sap_code, 
		d.division_name, sa.sales_group_area,si.tank_type FROM master_tank_info_temp si 
		LEFT OUTER JOIN inspections i on i.id = si.inspection_id, master_user_info u, 
		master_station_info s, master_division d, master_sales_area sa WHERE 
		si.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id and 
		i.user_id=u.user_id and si.inspection_id=$inspection_id and si.station_id=$station_id and si.tank_flush=1";
		$result_tank_flush = mysqli_query ($connect,$query_tank_flush);
		while($row_tank_flush = mysqli_fetch_array($result_tank_flush)){
		$date = $row_tank_flush[0];
		$name = $row_tank_flush[1];
		$station_name = $row_tank_flush[2];
		$station_code = $row_tank_flush[3];
		$division = $row_tank_flush[4];
		$sales_area = $row_tank_flush[5];
		$product = $row_tank_flush[6];
		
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

		$query_defected_nozzle = "SELECT i.timestamp, u.full_name, s.station_name, s.sap_code, 
		d.division_name, sa.sales_group_area,si.dumeter_type,si.dumeter_current_volume FROM master_dumeter_info_temp si 
		LEFT OUTER JOIN inspections i on i.id = si.inspection_id, master_user_info u, 
		master_station_info s, master_division d, master_sales_area sa WHERE 
		si.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id and 
		i.user_id=u.user_id and si.inspection_id=$inspection_id and si.station_id=$station_id and si.dumeter_defect=1";
		$result_defected_nozzle = mysqli_query ($connect,$query_defected_nozzle);
		while($row_defected_nozzle = mysqli_fetch_array($result_defected_nozzle)){
		$date = $row_defected_nozzle[0];
		$name = $row_defected_nozzle[1];
		$station_name = $row_defected_nozzle[2];
		$station_code = $row_defected_nozzle[3];
		$division = $row_defected_nozzle[4];
		$sales_area = $row_defected_nozzle[5];
		$product = $row_defected_nozzle[6];
		$reading = $row_defected_nozzle[7];	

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
		
		$query_reset_nozzle = "SELECT i.timestamp, u.full_name, s.station_name, s.sap_code, 
		d.division_name, sa.sales_group_area,si.dumeter_type,si.dumeter_current_volume FROM master_dumeter_info_temp si 
		LEFT OUTER JOIN inspections i on i.id = si.inspection_id, master_user_info u, 
		master_station_info s, master_division d, master_sales_area sa WHERE 
		si.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id and 
		i.user_id=u.user_id and si.inspection_id=$inspection_id and si.station_id=$station_id and si.reset_status=1";
		$result_reset_nozzle = mysqli_query ($connect,$query_reset_nozzle);
		while($row_reset_nozzle = mysqli_fetch_array($result_reset_nozzle)){
		$date = $row_reset_nozzle[0];
		$name = $row_reset_nozzle[1];
		$station_name = $row_reset_nozzle[2];
		$station_code = $row_reset_nozzle[3];
		$division = $row_reset_nozzle[4];
		$sales_area = $row_reset_nozzle[5];
		$product = $row_reset_nozzle[6];
		$reading = $row_reset_nozzle[7];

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
		
	}*/
			
	
	/////////////////////////////////OTHER SHEETS END //////////////////////////////////////
	
	
	
	$content1 = '';  
	$content1 .= '   
	<h1></h1><h3 align="center">Consolidated Inspections Summary</h3><h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th width="20%"><b>Date</b></th><td>'.$report_date.'</td></tr> 
		<tr><th width="20%"><b>Retail Outlet Code</b></th><td>'.$retail_code_option.'</td></tr>  
		<tr><th width="20%"><b>Retail Outlet Name</b></th><td>'.$station_option.'</td></tr>
		<tr><th width="20%"><b>Sales Area</b></th><td>'.$sales_area_option.'</td></tr> 		
		<tr><th width="20%"><b>Division</b></th><td>'.$division_option.'</td></tr>   
		<tr><th width="20%"><b>User</b></th><td>'.$username_option.'</td></tr>    
	';	
	//$content1 .= $output1;  
	$content1 .= '</table>';
	
	$content2 = '';
	$content2 .='<table border="1" cellspacing="0" cellpadding="5">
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

	$content3 = '';
	$content3 .='<table border="1" cellspacing="0" cellpadding="5">
              <tr><th>Stock Variation</th>
			  <th>GAIN </th><td style="color:#0AAD39">'.$gaincount.'</td>
			  <th>TANK FLUSH </th><td style="color:#0AAD39">'.$tankflushcount.'</td>
			  <th>DEFECTED </th><td style="color:#0AAD39">'.$defectedcount.'</td></tr>
			  <tr><th></th>
			  <th>LOSS </th><td style="color:#D10303">'.$losscount.'</td>
			  <th>PRODUCT </th><td style="color:#0AAD39">'.$productcount.'</td>
			  <th>NOZZLE </th><td style="color:#0AAD39">'.$nozzlecount.'</td></tr>';

	$content3 .= '</table>';

	$content4 = '';
	$content4 .='<table border="1" cellspacing="0" cellpadding="5">
              <tr><th>No. of Inspections</th>
			  <td style="color:#0AAD39">'.$inspectionscount.'</td>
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
	$contentGain .= '
	<br /><br />  
	<h3 align="center">INVENTORY GAIN</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">'; 
	$contentGain .= '<tr>
	   <th width="11%"><b>Date</b></th>
	   <td>'.$report_date.'</td>
	</tr>';
	$contentGain .= '</table>';
	$contentGain .= '<table border="1" cellspacing="0" cellpadding="5">  
	<tr>   
	   <th>Date</th>
	   <th>Name</th>
	   <th>Station Name</th>
	   <th>Station Code</th>
	   <th>Division</th>
	   <th>Sales Area</th>';

	    $inspec_qryGain = $_SESSION['inspection_query'];
	
		$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE col_result >= 0 and inspection_id IN(".$inspec_qryGain.")) order by id";
		$sql_prd = oci_parse($connect,$qry_prd);
		$res_prd = oci_execute($sql_prd);

		while($row_prd = oci_fetch_row($sql_prd)){
			$contentGain.= '<th>'.$row_prd[0].'</th>';
		}
	   
	$contentGain.= '</tr>  
	';
	$contentGain .= $outputGain;
	$contentGain .= '</table>';
	$contentGain .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">
	<tr><th><b>Comments</b></th><td width="50%">'.$comments.'</td></tr>';
	$contentGain .= '</table>';
	
	
	$contentLoss = '';
	$contentLoss .= '
	<br /><br />  
	<h3 align="center">INVENTORY LOSS</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">'; 
	$contentLoss .= '<tr>
	   <th width="11%"><b>Date</b></th>
	   <td>'.$report_date.'</td>
	</tr>';
	$contentLoss .= '</table>';
	$contentLoss .= '<table border="1" cellspacing="0" cellpadding="5">  
	<tr>   
	   <th>Date</th>
	   <th>Name</th>
	   <th>Station Name</th>
	   <th>Station Code</th>
	   <th>Division</th>
	   <th>Sales Area</th>';
	
	   $inspec_qryLoss = $_SESSION['inspection_query'];
	
	   $qry_prd1 = "select name, id from products where id IN(select distinct product_id from calculation WHERE col_result < 0 and inspection_id IN(".$inspec_qryGain.")) order by id";
	   $sql_prd1 = oci_parse($connect,$qry_prd1);
	   $res_prd1 = oci_execute($sql_prd1);

	   while($row_prd = oci_fetch_row($sql_prd1)){
		   $contentLoss.= '<th>'.$row_prd[0].'</th>';
	   }
	  
	$contentLoss.= '</tr>';
	
	$contentLoss .= $outputLoss;
	$contentLoss .= '</table>';		
	$contentLoss .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">
	<tr><th><b>Comments</b></th><td width="50%">'.$comments.'</td></tr>';
	$contentLoss .= '</table>';

	
	$contentSafe = '';
	$contentSafe .= '
	<br /><br />  
	<h3 align="center">HSE SURVEY SAFE RETAIL OUTLETS</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	   <tr>  
		   <th>Date</th>
		   <th>Name (TM/BM)</th>
		   <th>Station Name</th>
		   <th>Station Code</th>
		   <th>Division</th>
		   <th>Sales Area</th>  
	   </tr>  
	';
	$contentSafe .= $outputSafe;
	$contentSafe .= '</table>';
	$contentSafe .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">
	<tr><th><b>Comments</b></th><td width="50%">'.$comments.'</td></tr>';
	$contentSafe .= '</table>';
	
	$contentUnsafe = '';
	$contentUnsafe .= '
	<br /><br />  
	<h3 align="center">HSE SURVEY UNSAFE RETAIL OUTLETS</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	   <tr>  
		   <th>Date</th>
		   <th>Name (TM/BM)</th>
		   <th>Station Name</th>
		   <th>Station Code</th>
		   <th>Division</th>
		   <th>Sales Area</th>  
	   </tr>  
	';
	$contentUnsafe .= $outputUnsafe;
	$contentUnsafe .= '</table>';
	$contentUnsafe .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">
	<tr><th><b>Comments</b></th><td width="50%">'.$comments.'</td></tr>';
	$contentUnsafe .= '</table>';
	
	$contentGood = '';
	$contentGood .= '
	<br /><br />  
	<h3 align="center">FORECOURT SURVEY GOOD RETAIL OUTLETS</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	   <tr>  
		   <th>Date</th>
		   <th>Name (TM/BM)</th>
		   <th>Station Name</th>
		   <th>Station Code</th>
		   <th>Division</th>
		   <th>Sales Area</th>  
	   </tr>  
	';
	$contentGood .= $outputGood;
	$contentGood .= '</table>';	
	$contentGood .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">
	<tr><th><b>Comments</b></th><td width="50%">'.$comments.'</td></tr>';
	$contentGood .= '</table>';
	
	$contentAvg = '';
	$contentAvg .= '
	<br /><br />  
	<h3 align="center">FORECOURT SURVEY AVERAGE RETAIL OUTLETS</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	   <tr>  
		   <th>Date</th>
		   <th>Name (TM/BM)</th>
		   <th>Station Name</th>
		   <th>Station Code</th>
		   <th>Division</th>
		   <th>Sales Area</th>  
	   </tr>  
	';
	$contentAvg .= $outputAvg;
	$contentAvg .= '</table>';
	$contentAvg .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">
	<tr><th><b>Comments</b></th><td width="50%">'.$comments.'</td></tr>';
	$contentAvg .= '</table>';
	
	$contentBelowAvg = '';
	$contentBelowAvg .= '
	<br /><br />  
	<h3 align="center">FORECOURT SURVEY BELOW AVERAGE RETAIL OUTLETS</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	   <tr>  
		   <th>Date</th>
		   <th>Name (TM/BM)</th>
		   <th>Station Name</th>
		   <th>Station Code</th>
		   <th>Division</th>
		   <th>Sales Area</th>  
	   </tr>  
	';
	$contentBelowAvg .= $outputBelowAvg;
	$contentBelowAvg .= '</table>';	
	$contentBelowAvg .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">
	<tr><th><b>Comments</b></th><td width="50%">'.$comments.'</td></tr>';
	$contentBelowAvg .= '</table>';
	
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
	$content .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">  
	   <tr>  
			<th width="30%"><b>Station Name</b></th>  
			<th width="30%"><b>Station Code</b></th>  
			<th width="20%"><b>Division</b></th>  
			<th width="20%"><b>Sales Area</b></th>   
	   </tr>  
	';  
	$content .= $output;  
	$content .= '</table>'; 
	$content .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">
	<tr><th><b>Comments</b></th><td width="50%">'.$comments.'</td></tr>';
	$content .= '</table>'; 
	
	$imgPath = "logo_pso.jpg";
	
	$obj_pdf->Image($imgPath, 5,  2, 30, 25, 'JPG', '', '', true);
	$obj_pdf->writeHTML($content1);  
	$obj_pdf->writeHTML($content2);  
	$obj_pdf->writeHTML($content3);  
	$obj_pdf->writeHTML($content4);    
	$obj_pdf->writeHTML($content);
/*
	while($row = mysqli_fetch_array($result2))  
	{
		$station_id=$row[4];
		
		$query_inspection = "SELECT id from inspections where station_id=$station_id order by id asc limit 1";
		$result_inspection = mysqli_query($connect, $query_inspection);
		$row_inspection = mysqli_fetch_row($result_inspection);
		$inspection_id=$row_inspection[0];
		
		/////////////////////////////// GAIN_LOSS START///////////////////////////////////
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

		}
	
		$contentGainLoss .= '<br /><br />  
		<h3 align="center">STOCK VARIATION REPORT</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">
		<tr>
		<th width="22%"><b>From: </b>'.$fromDate.'</th>
		<th width="22%"><b>To: </b>'.$toDate.'</th>	
		</tr>
		<tr><th><b>Division: </b>'.$divisionName.'</th>	
		<th><b>Sales Area: </b>'.$salesName.'</th> 		
		</tr>';
		$contentGainLoss .='</table>';
		$contentGainLoss .= '<table border="1" cellspacing="0" cellpadding="5">
		<tr><th><b>RO Code: </b>'.$sap_code.'</th>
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
		$contentGainLoss .= '</table>';
		$contentGainLoss .='<h1></h1><h1></h1><h1></h1>';		
		/////////////////////////////// GAIN_LOSS END ///////////////////////////////
	
		
	}	*/
	
	//$obj_pdf->AddPage();	
	//$obj_pdf->writeHTML($contentGainLoss);	
	//$obj_pdf->AddPage();
	//$obj_pdf->writeHTML($contentGain);
	//$obj_pdf->AddPage();
	//$obj_pdf->writeHTML($contentLoss);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentGain);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentLoss);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentSafe);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentUnsafe);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentGood);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentAvg);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentBelowAvg);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentTankFlush);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentDefected);
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($contentReset);
	
	
	//============================== Gain loss each Station =======================//

	$all_inspections = $_SESSION['inspection_query'];

	/*
	// fetch first inspection ids ordered by date
	$sql_first_insp = $all_inspections."order by i.inspection_date asc";
	$inspections_query_first = oci_parse($connect,$sql_first_insp);
	$res_first_insp = oci_execute($inspections_query_first);
	$row_first = oci_fetch_row($inspections_query_first);
	$first_insp_id = $row_first[0];

	// fetch last first inspection ids ordered by date
	$sql_last_insp = $all_inspections."order by i.inspection_date desc";
	$inspections_query_last = oci_parse($connect,$sql_last_insp);
	$res_last_insp = oci_execute($inspections_query_last);
	$row_last = oci_fetch_row($inspections_query_last);
	$last_insp_id = $row_last[0];

	*/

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
		$date_from_to = ' From '.$_SESSION['fromDate_CIS'].' To '.$_SESSION['toDate_CIS'];
		}
		
		$contentStationGainLoss = '';
		$contentStationGainLoss .= '
		<br /><br />  
		<h3 align="center">INVENTORY GAIN/LOSS</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">'; 

		$contentStationGainLoss .= '</table>';
		$contentStationGainLoss .= '  
		<h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th><b>Outlet Code: </b>'.$row_station_name[1].'</th><th><b>Outlet Name: </b>'.$row_station_name[0].'</th></tr> 		
		<tr><th><b>Division: </b>'.$row_salesarea_division[1].'</th><th><b>Sales Area: </b>'.$row_salesarea_division[0].'</th></tr>  		
		<tr><th><b>Date: </b>'.$date_from_to.'</th></tr>';
		
		$contentStationGainLoss .= '<h1></h1><table border="1" cellspacing="0" cellpadding="5">  
		<tr>   
		<th style="background-color:#2296BF; color:white;">STOCK VARIATION</th>
		<th style="background-color:#2296BF; color:white;">Item Description</th>';
		
		$qry_prd = "select name, id from products where id IN (select distinct product_id from calculation WHERE station_id = ".$row[0]." and inspection_id IN (".$all_inspections."))";
		$sql_prd = oci_parse($connect,$qry_prd);
		$res_prd = oci_execute($sql_prd);
		while($row_prd = oci_fetch_row($sql_prd)){
			$contentStationGainLoss.= '<th style="background-color:#2296BF; color:white;">'.$row_prd[0].'</th>';
		}
		$contentStationGainLoss.= '</tr>';

		//============== COl A ================//
		$contentStationGainLoss.= '<tr><td> A </td>';
		$contentStationGainLoss.= '<td>Previous Physical Stock (Total of all tanks)</td>';
		$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
		$result_products = oci_execute($sql_products);
		while($rowproducts = oci_fetch_row($sql_products)){ 
			$col_a = oci_parse($connect, "select col_a from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id = $first_insp_id ");
			$res_col_a = oci_execute($col_a);
			$row_col_a = oci_fetch_row($col_a);
			$contentStationGainLoss.= '<td>'.$row_col_a[0].'</td>'; 
		}
		$contentStationGainLoss.= '</tr>';
		//============== END COl A =============//

		//============== COl B ================//
		$contentStationGainLoss.= '<tr><td> B </td>';
		$contentStationGainLoss.= '<td>Purchase as per PSO Invoice (SAP) between two inspections</td>';
		$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
		$result_products = oci_execute($sql_products);
		while($rowproducts = oci_fetch_row($sql_products)){
			$sql_product_name = oci_parse($connect, "SELECT * FROM products WHERE id=$rowproducts[0]");
			$res_product_name = oci_execute($sql_product_name);
			$rowproduct_name = oci_fetch_row($sql_product_name);
			
			$col_b = oci_parse($connect, "SELECT sum(quantity) FROM purchase_F WHERE dealer_code='$row_station_name[1]' AND created_date BETWEEN '$first_insp_date' AND '$last_insp_date' AND product='$rowproduct_name[1]' AND is_used=1");
			$res_col_b = oci_execute($col_b);
			$row_col_b = oci_fetch_row($col_b);
			$contentStationGainLoss.= '<td>'.$row_col_b[0].'</td>'; 
		}
		$contentStationGainLoss.= '</tr>';
		//============== END COl B =============//

		//============== COl C ================//
		$contentStationGainLoss.= '<tr><td> C=A+B </td>';
		$contentStationGainLoss.= '<td>A+B Available for Sale</td>';
		$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
		$result_products = oci_execute($sql_products);
		while($rowproducts = oci_fetch_row($sql_products)){ 
			$col_c = oci_parse($connect, "select sum(col_c) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
			$res_col_c = oci_execute($col_c);
			$row_col_c = oci_fetch_row($col_c);
			$contentStationGainLoss.= '<td>'.$row_col_c[0].'</td>'; 
		}
		$contentStationGainLoss.= '</tr>';
		//============== END COl C =============//

		//============== COl D ================//
		$contentStationGainLoss.= '<tr><td> D </td>';
		$contentStationGainLoss.= '<td>Sales as per meter reading (Nozzle sales)</td>';
		$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
		$result_products = oci_execute($sql_products);
		while($rowproducts = oci_fetch_row($sql_products)){ 
			$col_d = oci_parse($connect, "select sum(col_d) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
			$res_col_d = oci_execute($col_d);
			$row_col_d = oci_fetch_row($col_d);
			$contentStationGainLoss.= '<td>'.$row_col_d[0].'</td>'; 
		}
		$contentStationGainLoss.= '</tr>';
		//============== END COl D =============//

		//============== COl E ================//
		$contentStationGainLoss.= '<tr><td> E=C-D </td>';
		$contentStationGainLoss.= '<td>C-D Book Stock</td>';
		$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
		$result_products = oci_execute($sql_products);
		while($rowproducts = oci_fetch_row($sql_products)){ 
			$col_e = oci_parse($connect, "select sum(col_e) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
			$res_col_e = oci_execute($col_e);
			$row_col_e = oci_fetch_row($col_e);
			$contentStationGainLoss.= '<td>'.$row_col_e[0].'</td>'; 
		}
		$contentStationGainLoss.= '</tr>';
		//============== END COl E ==========

		//============== COl F ================//
		$contentStationGainLoss.= '<tr><td> F </td>';
		$contentStationGainLoss.= '<td>Current Physical Stock (Total of all tanks)</td>';
		$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
		$result_products = oci_execute($sql_products);
		while($rowproducts = oci_fetch_row($sql_products)){ 
			$col_f = oci_parse($connect, "select col_f from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id = $last_insp_id ");
			$res_col_f = oci_execute($col_f);
			$row_col_f = oci_fetch_row($col_f);
			$contentStationGainLoss.= '<td>'.$row_col_f[0].'</td>'; 
		}
		$contentStationGainLoss.= '</tr>';
		//============== END COl F ==========

		//============== COl F-E ================//
		$contentStationGainLoss.= '<tr><td> F-E </td>';
		$contentStationGainLoss.= '<td>F-E Gain / Loss</td>';
		$sql_products = oci_parse($connect, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
		$result_products = oci_execute($sql_products);
		while($rowproducts = oci_fetch_row($sql_products)){ 
			$col_result = oci_parse($connect, "select sum(col_result) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
			$res_col_result = oci_execute($col_result);
			$row_col_result = oci_fetch_row($col_result);
			$contentStationGainLoss.= '<td>'.$row_col_result[0].'</td>'; 
		}
		$contentStationGainLoss.= '</tr>';
		//============== END COl F-E ==========

		$contentStationGainLoss .= '</table>';
		$obj_pdf->AddPage();
		$obj_pdf->writeHTML($contentStationGainLoss);

	}
	//============================== END Gain loss each Station =======================//

	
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
		
	$contentHse = '';
	$contentHse .= '
	<br /><br />  
	<h3 align="center">HSE SURVEY REPORT</h3><h1></h1><table border="1" cellspacing="0" cellpadding="5">';
	$contentHse .= '</table>';	
	
	$contentHse .= '  
	<h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	<tr><th><b>Outlet Code: </b>'.$row_station_name[1].'</th><th><b>Outlet Name: </b>'.$row_station_name[0].'</th></tr> 		
	<tr><th><b>Division: </b>'.$row_salesarea_division[1].'</th><th><b>Sales Area: </b>'.$row_salesarea_division[0].'</th></tr>  		
	<tr><th><b>Date: </b>'.$date_from_to.'</th></tr>';
	
	$contentHse .= '<h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr>  
		   <th width="10%" style="background-color:#2296BF; color:white;"><b>S.No</b></th>
		   <th width="80%" style="background-color:#2296BF; color:white;"><b>Description</b></th>
		   <th width="10%" style="background-color:#2296BF; color:white;"><b>Points</b></th>
		</tr> 
		<tr>
			<td>1</td>
			<td>3Kg CO2. fire extinguisher with valid expiry is available for Electrical DB Room / Diesel Generator Set</td>
			<td>'.$result1.'</td>
		</tr>
		<tr>
			<td>2</td>
			<td>50kg DCP trolley with valid expiry is properly placed in tank area</td>
			<td>'.$result2.'</td>
		</tr>
		<tr>
			<td>3</td>
			<td>6kg DCP fire extinguisher with valid expiry is available and properly pressurized</td>
			<td>'.$result3.'</td>
		</tr>
		<tr>
			<td>4</td>
			<td>Earthing is properly done to all necessary equipments</td>
			<td>'.$result4.'</td>
		</tr>
		<tr>
			<td>5</td>
			<td>All wiring is properly covered and there are no loose or open wires</td>
			<td>'.$result5.'</td>
		</tr>
		<tr>
			<td>6</td>
			<td>Gas leakage detection system at CNG section is available and working</td>
			<td>'.$result6.'</td>
		</tr>
		<tr>
			<td>7</td>
			<td>The following signs are clearly visible and properly placed at island or canopy columns, No smoking, Swith- Off Engine, Switch- Off Mobile</td>
			<td>'.$result7.'</td>
		</tr>
		<tr>
			<td>8</td>
			<td>Compressors duly covered with protective guards</td>
			<td>'.$result8.'</td>
		</tr>
		<tr>
			<td>9</td>
			<td>Bonding cable is properly intact and working</td>
			<td>'.$result9.'</td>
		</tr>
		<tr>
			<td>10</td>
			<td>Sufficient sand buckets are available filled with clean and dry sand</td>
			<td>'.$result10.'</td>
		</tr>
		<tr>
			<td>11</td>
			<td>Toilets are clean and properly maintained</td>
			<td>'.$result11.'</td>
		</tr>
		<tr>
			<td>12</td>
			<td>The Shop Stop DOES NOT sell any explosive items like lighters, match box</td>
			<td>'.$result12.'</td>
		</tr>
		<tr>
			<td>13</td>
			<td>The CNG compressor room is free of any hazardous or unnecessary materials</td>
			<td>'.$result13.'</td>
		</tr>		
		';
		$contentHse .= '</table>';
	
		$obj_pdf->AddPage();
		$obj_pdf->writeHTML($contentHse);
	
	}
	
	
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
	
	$contentForecourt = '';
	$contentForecourt .= '
		<br /><br />  
		<h3 align="center">FORECOURT SURVEY REPORT</h3><h1></h1><table border="1" cellspacing="0" cellpadding="5"> ';
	$contentForecourt .= '</table>';	
	
	$contentForecourt .= '  
	<h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	<tr><th><b>Outlet Code: </b>'.$row_station_name[1].'</th><th><b>Outlet Name: </b>'.$row_station_name[0].'</th></tr> 		
	<tr><th><b>Division: </b>'.$row_salesarea_division[1].'</th><th><b>Sales Area: </b>'.$row_salesarea_division[0].'</th></tr>  		
	<tr><th><b>Date: </b>'.$date_from_to.'</th></tr>';
	
	$contentForecourt .= '<h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr>  
			   <th width="10%" style="background-color:#2296BF; color:white;"><b>S.No</b></th>
			   <th width="80%" style="background-color:#2296BF; color:white;"><b>Description</b></th>
			   <th width="10%" style="background-color:#2296BF; color:white;"><b>Points</b></th>
			</tr> 
			<tr>
				<td>1</td>
				<td>Forecourt area is clean in all aspects</td>
				<td>'.$result1.'</td>
			</tr>
			<tr>
				<td>2</td>
				<td>All the dispensing units are functioning properly</td>
				<td>'.$result2.'</td>
			</tr>
			<tr>
				<td>3</td>
				<td>All signage and lighting are in proper order</td>
				<td>'.$result3.'</td>
			</tr>
			<tr>
				<td>4</td>
				<td>Lubricants are available and properly displayed on clean lubricant racks</td>
				<td>'.$result4.'</td>
			</tr>
			<tr>
				<td>5</td>
				<td>Meter reading is shown to the customers before and after fuel dispensing</td>
				<td>'.$result5.'</td>
			</tr>
			<tr>
				<td>6</td>
				<td>Wind screen cleaning service is provided to the customers at all times</td>
				<td>'.$result6.'</td>
			</tr>
			<tr>
				<td>7</td>
				<td>Quick oil change is operative</td>
				<td>'.$result7.'</td>
			</tr>
			<tr>
				<td>8</td>
				<td>Only PSO lubricant is sold and changed at the station</td>
				<td>'.$result8.'</td>
			</tr>
			<tr>
				<td>9</td>
				<td>All the fuel prices on the dispensing units and price signage on monolith are updated and clearly visible to the customers</td>
				<td>'.$result9.'</td>
			</tr>
			<tr>
				<td>10</td>
				<td>Dust bins are available and in proper condition</td>
				<td>'.$result10.'</td>
			</tr>
			<tr>
				<td>11</td>
				<td>All the attendants and staff members are in clean and proper uniform</td>
				<td>'.$result11.'</td>
			</tr>
			<tr>
				<td>12</td>
				<td>Slogans wall is in presentable condition</td>
				<td>'.$result12.'</td>
			</tr>
			<tr>
				<td>13</td>
				<td>Clean drinking water is available at the outlet</td>
				<td>'.$result13.'</td>
			</tr>
			<tr>
				<td>14</td>
				<td>Copy of explosive license or valid copy of paid challan is available and displayed in the sales room</td>
				<td>'.$result14.'</td>
			</tr>		
		';
		$contentForecourt .= '</table>';
	
		$obj_pdf->AddPage();
		$obj_pdf->writeHTML($contentForecourt);

	}
	
	///////////////////////// HSE START ////////////////////////////
/*
	if($category=='no'){
	$sql = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, 
	master_division d, master_sales_area sa WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id";
	$result = mysqli_query($connect, $sql);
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
		$sql1[] = " s.station_id='$retailOutletId' ";
	}
	else{
	$station_option="";
	}
	if($retail_code_option!='Select'){
		$sql1[] = " i.dealer_code=$retail_code_option ";
	}
	else{
	$retail_code_option="";
	}		
	if($division_option!='Select'){
		$sql_division = "select id from master_division where division_name='$division_option'";
		$result_division = mysqli_query($connect, $sql_division);
		$row_division = mysqli_fetch_row($result_division);
		$division_id = $row_division[0];
	
		$sql1[] = " s.division='$division_id' ";
	}
	else{
	$division_option="";
	}		
	if($sales_area_option!='Select'){
		$sql_sales = "select id from master_sales_area where sales_group_area='$sales_area_option'";
		$result_sales = mysqli_query($connect, $sql_sales);
		$row_sales = mysqli_fetch_row($result_sales);
		$sales_id = $row_sales[0];
	
		$sql1[] = " s.sales_area='$sales_id' ";
	}
	else{
	$sales_area_option="";
	}		
	if($fromDate!='' && $toDate!=''){
		$sql1[] = " i.date between '$fromDate' and '$toDate' ";
	}	
	else{
	$report_date="";
	}	
	if($username_option=='Select'){
		$username_option="";
	}	
	$query = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, master_division d, master_sales_area sa";
	$query .= ' WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id and ' . implode(' AND ', $sql1);
	$result = mysqli_query($connect,$query);		
	}
	
	
	else if($category=='anyDivision'){
	$division_option = $_SESSION["reportDivision"];
		
	$sql_division = "select id from master_division where division_name='$division_option'";
	$result_division = mysqli_query($connect, $sql_division);
	$row_division = mysqli_fetch_row($result_division);
	$division_id = $row_division[0];
		
	$sql = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, master_division d, master_sales_area sa WHERE i.station_id=s.station_id and s.division=d.id and i.dealer_code=s.sap_code and s.sales_area=sa.id and s.division=$division_id";
	$result = mysqli_query($connect, $sql);		
	}
	
	while($row = mysqli_fetch_row($result))
	{
		$inspection_id = $row[5];
		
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

		$contentHse = '';
		$contentHse .= '
		<br /><br />  
		<h3 align="center">HSE SURVEY REPORT</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
			<tr>  
			   <th><b>S.No</b></th>
			   <th><b>Description</b></th>
			   <th><b>Points</b></th>
			</tr> 
			<tr>
				<td>1</td>
				<td>3Kg CO2. fire extinguisher with valid expiry is available for Electrical DB Room / Diesel Generator Set</td>
				<td>'.$hse_3kg_co_extinguisher.'</td>
			</tr>
			<tr>
				<td>2</td>
				<td>50kg DCP trolley with valid expiry is properly placed in tank area</td>
				<td>'.$hse_50kg_dcp_trolley.'</td>
			</tr>
			<tr>
				<td>3</td>
				<td>6kg DCP fire extinguisher with valid expiry is available and properly pressurized</td>
				<td>'.$hse_6kg_dcp_extinguisher.'</td>
			</tr>
			<tr>
				<td>4</td>
				<td>Earthing is properly done to all necessary equipments</td>
				<td>'.$hse_earthing.'</td>
			</tr>
			<tr>
				<td>5</td>
				<td>All wiring is properly covered and there are no loose or open wires</td>
				<td>'.$hse_all_wiring.'</td>
			</tr>
			<tr>
				<td>6</td>
				<td>Gas leakage detection system at CNG section is available and working</td>
				<td>'.$hse_gas_leakage.'</td>
			</tr>
			<tr>
				<td>7</td>
				<td>The following signs are clearly visible and properly placed at island or canopy columns, No smoking, Swith- Off Engine, Switch- Off Mobile</td>
				<td>'.$hse_visible_sign.'</td>
			</tr>
			<tr>
				<td>8</td>
				<td>Compressors duly covered with protective guards</td>
				<td>'.$hse_compressors_covered_guards.'</td>
			</tr>
			<tr>
				<td>9</td>
				<td>Bonding cable is properly intact and working</td>
				<td>'.$hse_bonding_cable_working.'</td>
			</tr>
			<tr>
				<td>10</td>
				<td>Sufficient sand buckets are available filled with clean and dry sand</td>
				<td>'.$sufficent_buckets_available.'</td>
			</tr>
			<tr>
				<td>11</td>
				<td>Toilets are clean and properly maintained</td>
				<td>'.$hse_toilets_cleans.'</td>
			</tr>
			<tr>
				<td>12</td>
				<td>The Shop Stop DOES NOT sell any explosive items like lighters, match box</td>
				<td>'.$hse_shop_stop.'</td>
			</tr>
			<tr>
				<td>13</td>
				<td>The CNG compressor room is free of any hazardous or unnecessary materials</td>
				<td>'.$hse_cng_compressor_free.'</td>
			</tr>		
		';
		$contentHse .= '</table>';
	
		$obj_pdf->AddPage();
		$obj_pdf->writeHTML($contentHse);
	
	}
	
	///////////////////////// FORECOURT START ////////////////////////////
	
	if($category=='no'){
	$sql = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, 
	master_division d, master_sales_area sa WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id";
	$result = mysqli_query($connect, $sql);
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
		$sql1[] = " s.station_id='$retailOutletId' ";
	}
	else{
	$station_option="";
	}
	if($retail_code_option!='Select'){
		$sql1[] = " i.dealer_code=$retail_code_option ";
	}
	else{
	$retail_code_option="";
	}		
	if($division_option!='Select'){
		$sql_division = "select id from master_division where division_name='$division_option'";
		$result_division = mysqli_query($connect, $sql_division);
		$row_division = mysqli_fetch_row($result_division);
		$division_id = $row_division[0];
	
		$sql1[] = " s.division='$division_id' ";
	}
	else{
	$division_option="";
	}		
	if($sales_area_option!='Select'){
		$sql_sales = "select id from master_sales_area where sales_group_area='$sales_area_option'";
		$result_sales = mysqli_query($connect, $sql_sales);
		$row_sales = mysqli_fetch_row($result_sales);
		$sales_id = $row_sales[0];
	
		$sql1[] = " s.sales_area='$sales_id' ";
	}
	else{
	$sales_area_option="";
	}		
	if($fromDate!='' && $toDate!=''){
		$sql1[] = " i.date between '$fromDate' and '$toDate' ";
	}	
	else{
	$report_date="";
	}	
	if($username_option=='Select'){
		$username_option="";
	}	
	$query = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, master_division d, master_sales_area sa";
	$query .= ' WHERE i.station_id=s.station_id and s.division=d.id and s.sales_area=sa.id and ' . implode(' AND ', $sql1);
	$result = mysqli_query($connect,$query);		
	}
	
	
	else if($category=='anyDivision'){
	$division_option = $_SESSION["reportDivision"];
		
	$sql_division = "select id from master_division where division_name='$division_option'";
	$result_division = mysqli_query($connect, $sql_division);
	$row_division = mysqli_fetch_row($result_division);
	$division_id = $row_division[0];
		
	$sql = "SELECT s.station_name, s.station_id, i.dealer_code, d.division_name, sa.sales_group_area, i.id FROM inspections i, master_station_info s, master_division d, master_sales_area sa WHERE i.station_id=s.station_id and s.division=d.id and i.dealer_code=s.sap_code and s.sales_area=sa.id and s.division=$division_id";
	$result = mysqli_query($connect, $sql);		
	}
	
	while($row = mysqli_fetch_row($result))
	{	
		$inspection_id = $row[5];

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
		
		$contentForecourt = '';
		$contentForecourt .= '
		<br /><br />  
		<h3 align="center">FORECOURT SURVEY REPORT</h3><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
			<tr>  
			   <th><b>S.No</b></th>
			   <th><b>Description</b></th>
			   <th><b>Points</b></th>
			</tr> 
			<tr>
				<td>1</td>
				<td>Forecourt area is clean in all aspects</td>
				<td>'.$a.'</td>
			</tr>
			<tr>
				<td>2</td>
				<td>All the dispensing units are functioning properly</td>
				<td>'.$b.'</td>
			</tr>
			<tr>
				<td>3</td>
				<td>All signage and lighting are in proper order</td>
				<td>'.$c.'</td>
			</tr>
			<tr>
				<td>4</td>
				<td>Lubricants are available and properly displayed on clean lubricant racks</td>
				<td>'.$d.'</td>
			</tr>
			<tr>
				<td>5</td>
				<td>Meter reading is shown to the customers before and after fuel dispensing</td>
				<td>'.$e.'</td>
			</tr>
			<tr>
				<td>6</td>
				<td>Wind screen cleaning service is provided to the customers at all times</td>
				<td>'.$f.'</td>
			</tr>
			<tr>
				<td>7</td>
				<td>Quick oil change is operative</td>
				<td>'.$g.'</td>
			</tr>
			<tr>
				<td>8</td>
				<td>Only PSO lubricant is sold and changed at the station</td>
				<td>'.$h.'</td>
			</tr>
			<tr>
				<td>9</td>
				<td>All the fuel prices on the dispensing units and price signage on monolith are updated and clearly visible to the customers</td>
				<td>'.$i.'</td>
			</tr>
			<tr>
				<td>10</td>
				<td>Dust bins are available and in proper condition</td>
				<td>'.$j.'</td>
			</tr>
			<tr>
				<td>11</td>
				<td>All the attendants and staff members are in clean and proper uniform</td>
				<td>'.$k.'</td>
			</tr>
			<tr>
				<td>12</td>
				<td>Slogans wall is in presentable condition</td>
				<td>'.$l.'</td>
			</tr>
			<tr>
				<td>13</td>
				<td>Clean drinking water is available at the outlet</td>
				<td>'.$m.'</td>
			</tr>
			<tr>
				<td>14</td>
				<td>Copy of explosive license or valid copy of paid challan is available and displayed in the sales room</td>
				<td>'.$n.'</td>
			</tr>		
		';
		$contentForecourt .= '</table>';
	
		$obj_pdf->AddPage();
		$obj_pdf->writeHTML($contentForecourt);
	}	
	*/	
	$obj_pdf->Output('inspection_report.pdf', 'I');  
  
 ?>