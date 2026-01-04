<?php  
    ob_end_clean();
	session_start();
	
	if(isset($_POST['setSession'])){
		if($_POST['setSession'] == "yes"){
			$_SESSION['outlet_code_option1_OWR'] = $_POST['outlet_code_option1'];
			//$_SESSION['user_type_option1_AIWR'] = $_POST['user_type_option1'];
			$_SESSION['fromDate_OWR'] = $_POST['fromDate'];
			$_SESSION['toDate_OWR'] = $_POST['toDate'];	
		}	
	}
	else{ // session is already set

	$db = "//172.16.28.29:1521/ORA11G";
	if($conn = oci_connect('Inspection', 'DBadmin54321', $db)){
	
	}else{
		$err = oci_error();
		echo "Connection failed" . $err['text'];
	}

	$dataArray = array();
	$station_id=null; $from_date=null; $to_date=null;

	if(isset($_SESSION['outlet_code_option1_OWR']) && $_SESSION['outlet_code_option1_OWR'] != null && $_SESSION['outlet_code_option1_OWR'] != "" && $_SESSION['outlet_code_option1_OWR'] != "Select" ) // if user_name filter is set
	{
		$station_id = $_SESSION['outlet_code_option1_OWR'];
	}

	if(isset($_SESSION['fromDate_OWR'])  && $_SESSION['fromDate_OWR'] != null && $_SESSION['fromDate_OWR'] != "" ) // if from date filter is set
	{
		$from_date = $_SESSION['fromDate_OWR'];
	}

	if(isset($_SESSION['toDate_OWR'])  && $_SESSION['toDate_OWR'] != null && $_SESSION['toDate_OWR'] != "" ) // if to date filter is set
	{
		$to_date = $_SESSION['toDate_OWR'];
	}

	
	$query = "select insp.inspection_id,insp.inspection_date,insp.inspectiontime,insp.inspectedby,st.name,st.outlet_code,st.id,st.station_type,st.outlet_category from inspections insp, stations st where insp.is_deleted=0 and insp.deactivate_status=0 and st.id = insp.stationid ";
	//$query = "select insp.inspection_id,st.name from inspections insp, stations st where insp.is_deleted=0 and st.id = insp.stationid";
	$query2="select count(distinct stationid) from inspections where is_deleted=0 and deactivate_status=0";

	
	// if inspections are to be fetched for a spacific user
	if(isset($station_id) && $station_id != null){
		$query = $query." and insp.stationId = '$station_id' ";
		$query2 = $query2." and stationid = '$station_id' ";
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
	
	$query_station_name = "select name,outlet_code from stations where id = $station_id";
	$sql_st_name = oci_parse($conn, $query_station_name);
	$res_st_name = oci_execute($sql_st_name);
	$row_st_name = oci_fetch_row($sql_st_name);


	while($row = oci_fetch_row($sql)){
		
		if(is_numeric($row[3])){
	$fullname = oci_parse($conn, "select full_name from users where id='$row[3]' and is_deleted=0");
	$resfullname = oci_execute($fullname);
	$rowfullname = oci_fetch_row($fullname);
	}
	else{
	$fullname = oci_parse($conn, "select full_name from users where user_name='$row[3]' and is_deleted=0");
	$resfullname = oci_execute($fullname);
	$rowfullname = oci_fetch_row($fullname);
	}
	
	$querySalesarea = "select sale.name,div.name from divisions div, sales_areas sale,salesarea_station sale_st 
	WHERE sale_st.station_id = '$row[6]' AND sale.id = sale_st.salesarea_id AND sale.division_id = div.id AND sale_st.is_deleted = 0";
	$sqlSalesarea = oci_parse($conn, $querySalesarea);
	$resSalesarea = oci_execute($sqlSalesarea);
	$rowSalesarea = oci_fetch_row($sqlSalesarea);
	
//$inspectionDetails = "select st.name,st.outlet_code,usr.full_name,insp.inspection_date,insp.inspectiontime,usr.id,st.id
	//	FROM inspections insp, stations st, users usr
	//	WHERE insp.stationid = st.id AND usr.id = insp.inspectedby AND insp.inspection_id = $row[0]";
			
//		$sqlInspectionDetails = oci_parse($conn, $inspectionDetails);
	//	$resInspectionDetails = oci_execute($sqlInspectionDetails);
		//while($row2 = oci_fetch_row($sqlInspectionDetails)){
		//	$sqlStationDetails = "select station_type,outlet_category from stations
	//	where id IN (select stationId from inspections where inspection_id = $row[0])";
//		$sqlStation = oci_parse($conn, $sqlStationDetails);
//		$resStationDetails = oci_execute($sqlStation);
//		$rowStationDetails = oci_fetch_row($sqlStation);
		
		//$querySalesarea = "select sale.name,div.name from divisions div, sales_areas sale,salesarea_station sale_st 
		//WHERE sale_st.station_id = '$row2[6]' AND sale.id = sale_st.salesarea_id AND sale.division_id = div.id AND sale_st.is_deleted = 0";
		//$sqlSalesarea = oci_parse($conn, $querySalesarea);
		//$resSalesarea = oci_execute($sqlSalesarea);
		//$rowSalesarea = oci_fetch_row($sqlSalesarea);
		
			$output = $output."<tr><td>".date("d-m-Y", strtotime($row[1]))." ".$row[2]."</td><td>".$row[4]."</td><td>".$rowfullname[0]."</td><td>".$row[5]."</td><td>".$rowSalesarea[1]."</td><td>".$rowSalesarea[0]."</td></tr>";
		//} // end of inner loop
	} //	
	$totalInspections = oci_num_rows($sql);
	$sqlOutlets=oci_parse($conn,$query2);
	$resCountOutlets=oci_execute($sqlOutlets);
	$rowCountOutlet=oci_fetch_row($sqlOutlets);
	$totalOutlets=$rowCountOutlet[0];
	//total outlets/stations 
	//$totalOutlets= 1;
	
	
	require_once('tcpdf/tcpdf.php');  
	$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetTitle("Outlet Code Wise Report");  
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
	//	<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Retail Outlet Name</b></th><td>'.$row_st_name[0].'</td></tr> 
	$content1 = '';  
	$content1 .= '   
	<h1></h1><h2 align="center">Outlet Code Wise Report</h2><h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Date</b></th><td>'.$completeDate.'</td></tr> 
	
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Retail Outlet Code</b></th><td>'.$row_st_name[1].'</td></tr>  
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
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>Station Code</b></th>  
			<th width="12%" style="background-color:#2296BF; color:white;" ><b>Division</b></th>  
			<th width="13%" style="background-color:#2296BF; color:white;" ><b>Sales Area</b></th>  
	   </tr>  
	';  
	$content .= $output;  
	$content .= '</table>'; 
	$imgPath='logo_pso.jpg';
	//$imgPath = "http://203.215.173.200/inspection/application/controllers/logo_pso.jpg";
	
	$obj_pdf->Image($imgPath, 5,  4, 33, 25, 'JPG', '', '', true);
	$obj_pdf->writeHTML($tagline); 
	$obj_pdf->writeHTML($content1);  
	$obj_pdf->writeHTML($content);  
	$obj_pdf->Output('outlet_codewise_report.pdf', 'I');  
  
  }
 ?>