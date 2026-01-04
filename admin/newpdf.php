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
			  <td style="color:#0AAD39">'.$nozzlecount.'</td>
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