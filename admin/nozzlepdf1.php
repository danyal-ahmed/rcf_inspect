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

	if(isset($_SESSION['username_option1']) && $_SESSION['username_option1'] != null && $_SESSION['username_option1'] != "" && $_SESSION

['username_option1'] != "Select" ) // if user filter is set
	{
		$user_id = $_SESSION['username_option1'];
	}

	if(isset($_SESSION['station_option1']) && $_SESSION['station_option1'] != null && $_SESSION['station_option1'] != "" && $_SESSION

['station_option1'] != "Select" ) // if station filter is set
	{
		$station = $_SESSION['station_option1'];
	}

	if(isset($_SESSION['retail_code_option1'])  && $_SESSION['retail_code_option1'] != null && $_SESSION['retail_code_option1'] != "" && 

$_SESSION['retail_code_option1'] != "Select" ) // if outlet_code filter is set
	{
		$outlet_code = $_SESSION['retail_code_option1'];
	}

	if(isset($_SESSION['division_option1'])  && $_SESSION['division_option1'] != null && $_SESSION['division_option1'] != "" && $_SESSION

['division_option1'] != "Select" ) // if division filter is set
	{
		$division = $_SESSION['division_option1'];
	}

	if(isset($_SESSION['sales_area_option1'])  && $_SESSION['sales_area_option1'] != null && $_SESSION['sales_area_option1'] != "" && 

$_SESSION['sales_area_option1'] != "Select" ) // if sales_area filter is set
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
	
	
$query = "select distinct stations.name, stations.outlet_code, divisions.name, 
      sales_areas.name, stations.id from stations, divisions, sales_areas, salesarea_station where 
      stations.id = salesarea_station.station_id and salesarea_station.salesarea_id = 
      sales_areas.id and sales_areas.division_id = divisions.id";

// if inspections are to be fetched for a spacific station
if(isset($station) && $station != null){
	$query = $query." and stations.id = $station ";
}

// if inspections are to be fetched for a spacific date range
/*if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){
	
	// dates format conversion
	$newFromDate = date('d-M-Y',strtotime($from_date));
	$newToDate = date('d-M-Y', strtotime($to_date));
	$query = $query." and insp.inspection_date between '$newFromDate' and '$newToDate'";
}
*/
	
//if retails code of station is set
if(isset($outlet_code) && $outlet_code != null){
	$query = $query." and stations.outlet_code = '$outlet_code' ";
}

//if sales area filter is set
if(isset($sales_area) && $sales_area != null){
	$query = $query." and stations.id IN (select station_id from salesarea_station where salesarea_id = $sales_area ) ";
}

//if division filter is set
if(isset($division) && $division != null){
	$query = $query." and stations.id IN (select station_id from salesarea_station where salesarea_id IN 
	(select id from sales_areas where division_id = $division) )";
}

$sql = oci_parse($conn, $query);
$res = oci_execute($sql);
	
//$inspec_qry = $_SESSION['inspection_qry'];
						
while($row = oci_fetch_row($sql)){
	$date = date('d-m-Y', strtotime($row[0]));
	$station_name = $row[1];
	$station_code = $row[2];
	$division = $row[3];
	$sales_area = $row[4];

	$output = $output."<tr><td>".$date."</td><td>".$station_name."</td><td>".$station_code."</td><td>".$division."</td><td>".

$sales_area."</td></tr>";
}
	
	
///////////////////////////////////
	
	
$inspec_qry = $_SESSION['inspection_qry'];

$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE inspection_id IN(".$inspec_qry.")) order by 

id";
$sql_prd = oci_parse($conn,$qry_prd);
$res_prd = oci_execute($sql_prd);


$qry_sql = "select distinct inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, 

sales_areas.name,inspections.inspection_id
 FROM inspections 
 inner join calculation ON inspections.inspection_id = calculation.inspection_id
 inner join stations ON inspections.stationid = stations.id
 inner join users ON inspections.inspectedby = users.id
 inner join salesarea_station ON stations.id = salesarea_station.station_id
 inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
 inner join divisions ON divisions.id = sales_areas.division_id
       WHERE inspections.inspection_id IN(".$inspec_qry.")";
				
					
    $sql = oci_parse($conn,$qry_sql);
	$res = oci_execute($sql);	
	while($row_gain = oci_fetch_row($sql)){
		
		$name = $row_gain[1];
		$station_name = $row_gain[2];
		$station_code = $row_gain[3];
		$division = $row_gain[4];
		$sales_area = $row_gain[5];

		//$productCol = 0;
		$sql_prd1 = oci_parse($conn,$qry_prd);
		$res_prd1 = oci_execute($sql_prd1);

		$output4 = $output4."<tr><td>".$name."</td><td>".$station_name."</td><td>".$station_code."</td><td>".$division."</td><td>".

$sales_area."</td>";
		while($row_prd1 = oci_fetch_row($sql_prd1))
		{
			
			$qry_prd_val = "select nozzle_reading from nozzlesreadings WHERE product_id=". $row_prd1[1] ." and inspection_id = ".

$row_gain[6] ;
			$sql_prd_val = oci_parse($conn,$qry_prd_val);
			
			$res_prd_val = oci_execute($sql_prd_val);
			//$row_prd_val = oci_fetch_row($sql_prd_val);
			
			$output4= $output4."<td style=color:#ffffff;>";
			while($row_prd2 = oci_fetch_row($sql_prd_val))
				
		{
			$output4= $output4.$row_prd2[0].",";
			
			
		}
		
			$output4= $output4."</td>";
			//$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$productCol]."".$rowcount_gain,$row_prd_val[0]);
			
			//$productCol++;
		}	
		
	
		$output4 = $output4."</tr>";

	}
	
	
	
	////////////////////////////////////////
			
	
$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE inspection_id IN(".$inspec_qry.")) order by 

id";
$sql_prd = oci_parse($conn,$qry_prd);
$res_prd = oci_execute($sql_prd);

$query = "select distinct stations.name, stations.outlet_code, divisions.name, 
      sales_areas.name, stations.id from stations, divisions, sales_areas, salesarea_station where 
      stations.id = salesarea_station.station_id and salesarea_station.salesarea_id = 
      sales_areas.id and sales_areas.division_id = divisions.id";

// if inspections are to be fetched for a spacific station
if(isset($station) && $station != null){
	$query = $query." and stations.id = $station ";
}
	
//if retails code of station is set
if(isset($outlet_code) && $outlet_code != null){
	$query = $query." and stations.outlet_code = '$outlet_code' ";
}

//if sales area filter is set
if(isset($sales_area) && $sales_area != null){
	$query = $query." and stations.id IN (select station_id from salesarea_station where salesarea_id = $sales_area ) ";
}

//if division filter is set
if(isset($division) && $division != null){
	$query = $query." and stations.id IN (select station_id from salesarea_station where salesarea_id IN 
	(select id from sales_areas where division_id = $division) )";
}
				
					
    $sql = oci_parse($conn,$query);
	$res = oci_execute($sql);	
	while($row_gain = oci_fetch_row($sql)){
		$date = date('d-m-Y', strtotime($row_gain[0]));
		$station_name = $row_gain[2];
		$station_code = $row_gain[3];
		$division = $row_gain[4];
		$sales_area = $row_gain[5];

		$output1 = $output1."<tr><td>".$station_name."</td><td>".$station_code."</td><td>".$division."</td><td>".$sales_area."</td></tr>";	

	}
		//////////////////////////////////////3rd sheet/////////
		
	$inspec_qry = $_SESSION['inspection_qry'];

$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE inspection_id IN(".$inspec_qry.")) order by 

id";
$sql_prd = oci_parse($conn,$qry_prd);
$res_prd = oci_execute($sql_prd);



$qry_sql = "select distinct inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, 

sales_areas.name,inspections.inspection_id
 FROM inspections 
 inner join calculation ON inspections.inspection_id = calculation.inspection_id
 inner join stations ON inspections.stationid = stations.id
 inner join users ON inspections.inspectedby = users.id
 inner join salesarea_station ON stations.id = salesarea_station.station_id
 inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
 inner join divisions ON divisions.id = sales_areas.division_id
       WHERE inspections.inspection_id IN(".$inspec_qry.")";
				
					
    $sql = oci_parse($conn,$qry_sql);
	$res = oci_execute($sql);	
	while($row_gain = oci_fetch_row($sql)){
		$date = date('d-m-Y', strtotime($row_gain[0]));
		$name = $row_gain[1];
		
		//$productCol = 0;
		$sql_prd1 = oci_parse($conn,$qry_prd);
		$res_prd1 = oci_execute($sql_prd1);

		$output3 = $output3."<tr><td>".$date."</td><td>".$name."</td>";
		while($row_prd1 = oci_fetch_row($sql_prd1))
		{
			$qry_prd_val = "select col_result from calculation WHERE product_id=". $row_prd1[1] ." and inspection_id = ".$row_gain[6] ;
			$sql_prd_val = oci_parse($conn,$qry_prd_val);
			$res_prd_val = oci_execute($sql_prd_val);
			$row_prd_val = oci_fetch_row($sql_prd_val);
			//$spreadsheet->getActiveSheet()->SetCellValue($alphabets[$productCol]."".$rowcount_gain,$row_prd_val[0]);
			$output3= $output3."<td>".$row_prd_val[0]."</td>";
			//$productCol++;
		}	
		$output3 = $output3."</tr>";

	}

	
	require_once('tcpdf/tcpdf.php');  
	$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetTitle("Nozzle Sales Report");  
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
	<h1></h1><h2 align="center">Nozzle Sales Report</h2><h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">   
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Retail Outlet Code</b></th><td>'.$outlet_code.'</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Retail Outlet Name</b></th><td>'.$station.'</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Sales Area</b></th><td>'.$sales_area.'</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Division</b></th><td>'.$division.'</td></tr> 
	';	 
	$content1 .= '</table>';
	
	$tagline = '  
	<h1></h1><h4 align="center">SAY NO TO CORRUPTION</h4>';
	
	$content = '';
	$content .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">  
	   <tr> 
            <th width="15%" style="background-color:#2296BF; color:white;" ><b>Date</b></th>   	   
			<th width="15%" style="background-color:#2296BF; color:white;" ><b> Name(TM/DM)</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>Station Name</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>Station code</b></th>  
			<th width="15%" style="background-color:#2296BF; color:white;" ><b>Division</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>Sales Area</b></th>  
			
		';
			while($row_prd = oci_fetch_row($sql_prd)){ 
                $content .= ' <th width="10%" style="background-color:#7ece16; color:white;">'.$row_prd[0].'</th>';  
			}
	$content .= '
	   </tr>  
	';  
	$content .= $output;  
	$content .= '</table>'; 
	//////////////////////////////////
	$qry_prd2 = "select name, id from products where id IN(select distinct product_id from calculation WHERE inspection_id IN(".$inspec_qry.")) 

order by id";
$sql_prd2 = oci_parse($conn,$qry_prd2);
$res_prd2 = oci_execute($sql_prd2);
	 $content2 = '';
	$content2 .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">  
	    <tr>   
			<th width="25%" style="background-color:#2296BF; color:white;" ><b>Station Name</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>Station Code</b></th> 
		    <th width="10%" style="background-color:#2296BF; color:white;" ><b>Division</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>Sales Area</b></th>
		</tr>';  
	$content2 .= $output1;  
	$content2 .= '</table>';  


	//////////////
	
	
$qry_prd4 = "select name, id from products where id IN(select distinct product_id from calculation WHERE inspection_id IN(".$inspec_qry.")) order 

by id";
$sql_prd4 = oci_parse($conn,$qry_prd4);
$res_prd4 = oci_execute($sql_prd4);
$content4 = '';
	$content4 .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">  
	   <tr> 
              
			<th width="15%" style="background-color:#2296BF; color:white;" ><b> Name(TM/DM)</b></th>  
			<th width="20%" style="background-color:#2296BF; color:white;" ><b>Station Name</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>Station code</b></th>  
			<th width="15%" style="background-color:#2296BF; color:white;" ><b>Division</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;" ><b>Sales Area</b></th>  
			
		';
			while($row_prd4 = oci_fetch_row($sql_prd4)){ 
                $content4 .= ' <th width="12%" style="background-color:#7ece16; color:white;">'.$row_prd4[0].'<br>(Nozzles)</th>';  
			}
	$content4 .= '
	   </tr>  
	';  
	$content4 .= $output4;  
	$content4 .= '</table>'; 
	
	
	//$imgPath = "http://203.215.173.200/inspection/application/controllers/logo_pso.jpg";
	$imgPath1="../db1/logo_pso.jpg";
	$obj_pdf->Image($imgPath1, 5,  4, 33, 25, 'JPG', '', '', true);
	$obj_pdf->writeHTML($tagline); 
	$obj_pdf->writeHTML($content1);  
	$obj_pdf->writeHTML($content2);
	$obj_pdf->writeHTML($content);
	$obj_pdf->writeHTML($content4);
	
	//$obj_pdf->writeHTML($content3);
	
	//$obj_pdf->writeHTML($content3);
	
	
	$obj_pdf->Output('nozzlesales.pdf', 'I');  
  }
 ?>