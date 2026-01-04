<?php  
    ob_end_clean();
	session_start();
	
	if(isset($_POST['setSession'])){
		if($_POST['setSession'] == "yes"){
			$_SESSION['user_name_option1_AIWR'] = $_POST['user_name_option1'];
			$_SESSION['user_type_option1_AIWR'] = $_POST['user_type_option1'];
		
			$_SESSION['fromDate_AIWR'] = $_POST['fromDate'];
			$_SESSION['toDate_AIWR'] = $_POST['toDate'];
			
		}	
	}
	else{ // session is already set

	$user_id1 = $_SESSION['user_id'];
	$role = $_SESSION['role'];
	
	$output = '';  
	
	$db = "//172.16.28.29:1521/ORA11G";

	if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
	{
			//echo "Successfully connected to Oracle<br>";
	}else{
		$err = oci_error();
		echo "Connection failed" . $err['text'];
	}
	 
	$dataArray = array();
	$user_id=null; $role_id=null; $from_date=null; $to_date=null;

	if(isset($_SESSION['user_name_option1_AIWR']) && $_SESSION['user_name_option1_AIWR'] != null && $_SESSION['user_name_option1_AIWR'] != "" && $_SESSION['user_name_option1_AIWR'] != "Select" ) // if user filter is set
	{
		$user_id = $_SESSION['user_name_option1_AIWR'];
	}

	if(isset($_SESSION['user_type_option1_AIWR']) && $_SESSION['user_type_option1_AIWR'] != null && $_SESSION['user_type_option1_AIWR'] != "" && $_SESSION['user_type_option1_AIWR'] != "Select" ) // if user_type filter is set
	{
		$role_id = $_SESSION['user_type_option1_AIWR'];
	}

	if(isset($_SESSION['fromDate_AIWR'])  && $_SESSION['fromDate_AIWR'] != null && $_SESSION['fromDate_AIWR'] != "" ) // if sales_area filter is set
	{
		$from_date = $_SESSION['fromDate_AIWR'];
	}

	if(isset($_SESSION['toDate_AIWR'])  && $_SESSION['toDate_AIWR'] != null && $_SESSION['toDate_AIWR'] != "" ) // if sales_area filter is set
	{
		$to_date = $_SESSION['toDate_AIWR'];
	}
	
	if($role == 'Admin'){
	$query = "select insp.inspection_id,st.name from inspections insp, stations st where insp.is_deleted=0 and st.id = insp.stationid and insp.stationid in (select distinct station_id from user_station where is_deleted=0)"; } else{
	$query = "select insp.inspection_id,st.name from inspections insp, stations st where insp.is_deleted=0 and st.id = insp.stationid and insp.stationid in (select distinct station_id from user_station where user_id=$user_id1 and is_deleted=0)"; }
	
	if($role == 'Admin'){
		$query2 = "select distinct stationId from inspections where is_deleted=0 and stationid in (select distinct station_id from user_station where is_deleted=0)"; 
		} else
		{
		$query2 = "select distinct stationId from inspections where is_deleted=0 and stationid in (select distinct station_id from user_station where user_id=$user_id1 and is_deleted=0)"; 
	}

	$username = ""; $user_type="";
	// if inspections are to be fetched for a spacific user
	if(isset($user_id) && $user_id != null){
		$query = $query." and insp.inspectedby = '$user_id' ";
		$query2 = $query2." and inspectedby = '$user_id' ";
		
		$query1 = "select full_name from users where id = '$user_id'";
		$sql = oci_parse($conn, $query1);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$username = $row[0];
	}
	
	// if inspections are to be fetched for a spacific role
	if(isset($role_id) && $role_id != null){
		$query = $query." and insp.inspectedby IN ( select id from users where role_id = '$role_id' )";
		$query2 = $query2." and inspectedby IN ( select id from users where role_id = '$role_id' )";
		
		$query1 = "select role from roles where id = '$role_id'";
		$sql = oci_parse($conn, $query1);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$user_type = $row[0];
	}

	$completeDate = "";
	// if inspections are to be fetched for a spacific date range
	if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){
		
		// dates format conversion
		$newFromDate = date('d-M-Y',strtotime($from_date));
		$newToDate = date('d-M-Y', strtotime($to_date));
		$query = $query." and insp.inspection_date between '$newFromDate' and '$newToDate'";
		$query2 = $query2." and inspection_date between '$newFromDate' and '$newToDate'";
		
		$completeDate = "From ".$from_date." To ".$to_date;
	}

	$query = $query. " order by insp.inspection_date desc";
	$sql = oci_parse($conn, $query);
	$res = oci_execute($sql);

	while($row = oci_fetch_row($sql)){
		
		$inspectionDetails = "select st.name,st.outlet_code,div.name,sale.name,usr.full_name,insp.inspection_date,insp.inspectiontime,usr.id
		FROM inspections insp, stations st, divisions div, sales_areas sale, users usr, salesarea_station sale_st
		WHERE insp.stationid = st.id AND sale_st.station_id = st.id AND sale.id = sale_st.salesarea_id
			AND sale.division_id = div.id AND usr.id = insp.inspectedby AND insp.inspection_id = $row[0]
			AND sale_st.is_deleted = 0";
			
		$sqlInspectionDetails = oci_parse($conn, $inspectionDetails);
		$resInspectionDetails = oci_execute($sqlInspectionDetails);
		while($row2 = oci_fetch_row($sqlInspectionDetails)){
		
			$userRole = "select r.role from roles r,users us where us.role_id = r.id AND us.id = '$row2[7]'";
			$sql1 = oci_parse($conn, $userRole);
			$res1 = oci_execute($sql1);
			$row1 = oci_fetch_row($sql1);
		
			$output = $output."<tr><td>".date("d-m-Y", strtotime($row2[5]))." ".$row2[6]."</td><td>".$row2[0]."</td><td>".$row2[4]."</td><td>".$row1[0]."</td><td>".$row2[1]."</td><td>".$row2[2]."</td><td>".$row2[3]."</td></tr>";
		} // end of inner loop
	} // end of outer loop
	
	$totalInspections = oci_num_rows($sql);
	
	//total outlets/stations 
	$totalOutlets= 0;
	$sql2 = oci_parse($conn, $query2);
	$res2 = oci_execute($sql2);
	while($row3 = oci_fetch_row($sql2)){
		$totalOutlets++;
	}
	
	
	require_once('tcpdf/tcpdf.php');  
	$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetTitle("Area Incharge Wise Report");  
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
	

	$content1 = '';  
	$content1 .= '   
	<h1></h1><h2 align="center">Area Incharge Wise Report</h2><h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Date</b></th><td>'.$completeDate.'</td></tr> 
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>User Name</b></th><td>'.$username.'</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>User Type</b></th><td>'.$user_type.'</td></tr>  
	</table>
	<h1></h1>
	<table border="1" cellspacing="0" cellpadding="5">
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>No. of Inspections</b></th><td  style="color:green;">'.$totalInspections.'</td></tr> 
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>No. of Outlets</b></th><td  style="color:green;">'.$totalOutlets.'</td></tr> 		
	';	
	//$content1 .= $output1;  
	$content1 .= '</table>';
	
	$tagline = '  
	<h1></h1><h4 align="center">SAY NO TO CORRUPTION</h4>';
	
	$content = '';
	$content .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">  
	   <tr>  
			<th width="20%" style="background-color:#2296BF; color:white;" ><b>Date&Time</b></th>  
			<th width="20%" style="background-color:#2296BF; color:white;" ><b>Station Name</b></th>  
			<th width="15%" style="background-color:#2296BF; color:white;" ><b>User Name</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>User Type</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>Dealer Code</b></th>  
			<th width="12%" style="background-color:#2296BF; color:white;" ><b>Division</b></th>  
			<th width="13%" style="background-color:#2296BF; color:white;" ><b>Sales Area</b></th>  
	   </tr>  
	';  
	$content .= $output;  
	$content .= '</table>'; 
	
	$imgPath = "logo_pso.jpg";
	
	$obj_pdf->Image($imgPath, 5,  4, 33, 25, 'JPG', '', '', true);
	$obj_pdf->writeHTML($tagline); 
	$obj_pdf->writeHTML($content1);  
	$obj_pdf->writeHTML($content);  
	$obj_pdf->Output('area_incharge_wise_report.pdf', 'I');  
  
  }
 ?>