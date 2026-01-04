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
	else{ // session is already set

	$user_id1 = $_SESSION['user_id'];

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
	
	
	$query = "select pr.id,st.name from price_monitoring pr, stations st where pr.is_deleted=0 and st.id = pr.station_id and pr.station_id in (select distinct station_id from user_station where user_id=$user_id1 and is_deleted=0)";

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

	$query = $query. "order by pr.created_on desc";
	$sql = oci_parse($conn, $query);
	$res = oci_execute($sql);

	

$inspec_qry = $_SESSION['inspection_qry'];

$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE inspection_id IN(".$inspec_qry.")) order by id";
$sql_prd = oci_parse($conn,$qry_prd);
$res_prd = oci_execute($sql_prd);



$qry_sql = "select distinct price_monitoring.created_on, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name,price_monitoring.id
 FROM price_monitoring 
 
 inner join stations ON price_monitoring.station_id = stations.id
 inner join users ON price_monitoring.created_by = users.id
 inner join salesarea_station ON stations.id = salesarea_station.station_id
 inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
 inner join divisions ON divisions.id = sales_areas.division_id
       WHERE price_monitoring.id IN(".$inspec_qry.")";
	   
	   
	
	if(isset($division) && $division != null){
	$qry_sql = $qry_sql." and divisions.id = $division ";
	}
	
	//if sales area filter is set
	if(isset($sales_area) && $sales_area != null){
		$qry_sql = $qry_sql." and sales_areas.id = $sales_area ";
	}			
					
    $sql = oci_parse($conn,$qry_sql);
	$res = oci_execute($sql);	
	while($row_gain = oci_fetch_row($sql)){
		$date = date('d-m-Y', strtotime($row_gain[0]));
		$name = $row_gain[1];
		$station_name1 = $row_gain[2];
		$station_code = $row_gain[3];
		$division1 = $row_gain[4];
		$sales_area = $row_gain[5];

		//$productCol = 0;
		$sql_prd1 = oci_parse($conn,$qry_prd);
		$res_prd1 = oci_execute($sql_prd1);

		$output = $output."<tr><td>".$date."</td><td>".$name."</td><td>".$station_name1."</td><td>".$station_code."</td><td>".$division1."</td><td>".$sales_area."</td>";
		while($row_prd1 = oci_fetch_row($sql_prd1))
		{
			$qry_prd_val = "select price_displayed,sap_value from price_monitoring_details WHERE product_id=". $row_prd1[1] ." and price_monitoring_id = ".$row_gain[6] ;
			//file_put_contents("ab.txt",$qry_prd_val);
			$sql_prd_val = oci_parse($conn,$qry_prd_val);
			$res_prd_val = oci_execute($sql_prd_val);
			$row_prd_val = oci_fetch_row($sql_prd_val);
			$txt="Rs: ";
			$output= $output."<td style='background-color:#7ece16;'>".$txt.$row_prd_val[0]."</td>";
			$output= $output."<td style='background-color:#7ece16;'>".$txt.$row_prd_val[1]."</td>";
			$difference=$row_prd_val[1]-$row_prd_val[0];
					if($difference<0){
						$tmp = -1;
						$difference=$tmp*$difference;
						
					}
					$output= $output."<td style='background-color:#7ece16;'>".$txt.$difference."</td>";
			
		}	
		$output = $output."</tr>";

	}
			
	$output1="";
	$sql = oci_parse($conn,$qry_sql);
	$res = oci_execute($sql);	
	while($row_gain = oci_fetch_row($sql)){
		//$date = date('d-m-Y', strtotime($row_gain[0]));
		//$name = $row_gain[1];
		$station_name1 = $row_gain[2];
		$station_code = $row_gain[3];
		$division1 = $row_gain[4];
		$sales_area = $row_gain[5];
		
		$output1 = $output1."<tr><td>".$station_name1."</td><td>".$station_code."</td><td>".$division1."</td><td>".$sales_area."</td>";	
		$output1 = $output1."</tr>";
		
	}
		

	
	require_once('tcpdf/tcpdf.php');  
	$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetTitle("Price Monitoring Report");  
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
	<h1></h1><h2 align="center">Price Monitoring Report</h2><h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Date</b></th><td>'.$completeDate.'</td></tr> 
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Retail Outlet Code</b></th><td>'.$outlet_code.'</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Retail Outlet Name</b></th><td>'.$station_name.'</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Sales Area</b></th><td>'.$salesarea_name.'</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Division</b></th><td>'.$division_name.'</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>User Name</b></th><td>'.$username.'</td></tr>  
		
		
	    
		
		
		
	';	
//	$content1 .= $output;  
	$content1 .= '</table>';
	
	$tagline = '  
	<h1></h1><h4 align="center">SAY NO TO CORRUPTION</h4>';
	
	$content = '';
	$content .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">  
	   <tr> 
            <th width="15%" style="background-color:#2296BF; color:white;" ><b>Date</b></th>   	   
			<th width="12%" style="background-color:#2296BF; color:white;" ><b> Name(TM/DM)</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>Station Name</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>Station code</b></th>  
			<th width="8%" style="background-color:#2296BF; color:white;" ><b>Division</b></th>  
			<th width="8%" style="background-color:#2296BF; color:white;" ><b>Sales Area</b></th>  
			
		';
			while($row_prd = oci_fetch_row($sql_prd)){ 
                $content .= ' <th width="5%" style="background-color:#7ece16; color:white;">'.$row_prd[0].'(OGRA)</th>';  
				  $content .= ' <th width="5%" style="background-color:#7ece16; color:white;">'.$row_prd[0].'(SAP)</th>';  
				    $content .= ' <th width="5%" style="background-color:#7ece16; color:white;">'.$row_prd[0].'(Differential)</th>';  
					
			}
	$content .= '
	   </tr>  
	';  
	$content .= $output;  
	$content .= '</table>'; 
	 $content2 = '';
	$content2 .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">  
	    <tr> 
	    	   
			<th width="25%" style="background-color:#2296BF; color:white;" ><b>Station Name</b></th>  
			<th width="25%" style="background-color:#2296BF; color:white;" ><b>Station Code</b></th>  
			<th width="25%" style="background-color:#2296BF; color:white;" ><b>Division</b></th>  
			<th width="25%" style="background-color:#2296BF; color:white;" ><b>Sales Area</b></th>
			
	   </tr>  
	';  
	$content2 .= $output1;  
	$content2 .= '</table>';  


	
	//$imgPath = "http://203.215.173.200/inspection/application/controllers/logo_pso.jpg";
	$imgPath1="../db1/logo_pso.jpg";
	
	$obj_pdf->Image($imgPath1, 5,  4, 33, 25, 'JPG', '', '', true);
	$obj_pdf->writeHTML($tagline); 
	$obj_pdf->writeHTML($content1);  
	$obj_pdf->writeHTML($content2);
	$obj_pdf->writeHTML($content);
	//$obj_pdf->writeHTML($content3);
	
	
	$obj_pdf->Output('pricemonitoring.pdf', 'I');  
  }
 ?>