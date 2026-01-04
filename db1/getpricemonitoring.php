<?php

session_start();
$user_id1 = $_SESSION['user_id'];
$role = $_SESSION['role'];

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
$dataArray = array();

$user_id=null; $from_date=null; $to_date=null; $division=null; $sales_area=null; $station=null; $outlet_code=null;

if(isset($_POST['username_option1']) && $_POST['username_option1'] != null && $_POST['username_option1'] != "" && $_POST['username_option1'] != "Select" ) // if user filter is set
{
	$user_id = $_POST['username_option1'];
}

if(isset($_POST['station_option1']) && $_POST['station_option1'] != null && $_POST['station_option1'] != "" && $_POST['station_option1'] != "Select" ) // if station filter is set
{
	$station = $_POST['station_option1'];
}

if(isset($_POST['retail_code_option1'])  && $_POST['retail_code_option1'] != null && $_POST['retail_code_option1'] != "" && $_POST['retail_code_option1'] != "Select" ) // if outlet_code filter is set
{
	$outlet_code = $_POST['retail_code_option1'];
}

if(isset($_POST['division_option1'])  && $_POST['division_option1'] != null && $_POST['division_option1'] != "" && $_POST['division_option1'] != "Select" ) // if division filter is set
{
	$division = $_POST['division_option1'];
}

if(isset($_POST['sales_area_option1'])  && $_POST['sales_area_option1'] != null && $_POST['sales_area_option1'] != "" && $_POST['sales_area_option1'] != "Select" ) // if sales_area filter is set
{
	$sales_area = $_POST['sales_area_option1'];
}

if(isset($_POST['fromDate'])  && $_POST['fromDate'] != null && $_POST['fromDate'] != "" ) // if sales_area filter is set
{
	$from_date = $_POST['fromDate'];
}

if(isset($_POST['toDate'])  && $_POST['toDate'] != null && $_POST['toDate'] != "" ) // if sales_area filter is set
{
	$to_date = $_POST['toDate'];
}

if($role == 'Admin'){
$query = "select pricemon.id,st.name from price_monitoring pricemon, stations st where pricemon.is_deleted=0 and st.id = pricemon.station_id and pricemon.station_id in (select distinct station_id from user_station where is_deleted=0) "; } else{
$query = "select pricemon.id,st.name from price_monitoring pricemon, stations st where pricemon.is_deleted=0 and st.id = pricemon.station_id and pricemon.station_id in (select distinct station_id from user_station where user_id=$user_id1 and is_deleted=0) "; }
$query_hse_safe = "select distinct id from price_monitoring where is_deleted=0" ;
// if inspections are to be fetched for a spacific user
if(isset($user_id) && $user_id != null){
	$query = $query." and pricemon.created_by = '$user_id' ";
	$query_hse_safe = $query_hse_safe." and created_by = '$user_id' ";
}

// if inspections are to be fetched for a spacific station
if(isset($station) && $station != null){
	$query = $query." and pricemon.station_id = $station ";
	$query_hse_safe = $query_hse_safe." and station_id = $station ";
}

// if inspections are to be fetched for a spacific date range
if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){
	
	// dates format conversion
	$newFromDate = date('d-M-Y',strtotime($from_date));
	$newToDate = date('d-M-Y', strtotime($to_date));
	$query = $query." and pricemon.p_date between '$newFromDate' and '$newToDate'";
	$query_hse_safe = $query_hse_safe." and p_date between '$newFromDate' and '$newToDate'";
}

	
//if retails code of station is set
if(isset($outlet_code) && $outlet_code != null){
	$query = $query." and pricemon.station_id IN (select id from stations where outlet_code = '$outlet_code' ) ";
		$query_hse_safe = $query_hse_safe." and station_id IN (select id from stations where outlet_code = '$outlet_code' ) ";
}

//if sales area filter is set
if(isset($sales_area) && $sales_area != null){
	$query = $query." and pricemon.station_id IN (select station_id from salesarea_station where salesarea_id = $sales_area ) ";
	$query_hse_safe = $query_hse_safe." and station_id IN (select station_id from salesarea_station where salesarea_id = $sales_area ) ";
}

//if division filter is set
if(isset($division) && $division != null){
	$query = $query." and pricemon.station_id IN (select station_id from salesarea_station where salesarea_id IN 
	                    (
						select id from sales_areas where division_id = $division 
						) 
					) ";
					$query_hse_safe = $query_hse_safe." and station_id IN (select station_id from salesarea_station where salesarea_id IN 
	                    (
						select id from sales_areas where division_id = $division 
						) 
					) ";
}
$query = $query. " order by pricemon.created_on desc";
$_SESSION['query']=$query;
//file_put_contents("abcde.txt",$query);
$_SESSION['inspection_qry']=$query_hse_safe;
$sql = oci_parse($conn, $query);
$res = oci_execute($sql);

while($row = oci_fetch_row($sql)){
	
	$inspectionDetails = "select st.name,st.outlet_code,div.name,sale.name,usr.full_name,pricemon.created_on,pricemon.p_time,st.station_type,st.outlet_category
	FROM price_monitoring pricemon, stations st, divisions div, sales_areas sale, users usr, salesarea_station sale_st
	WHERE pricemon.station_id = st.id AND sale_st.station_id = st.id AND sale.id = sale_st.salesarea_id
	    AND sale.division_id = div.id AND usr.id = pricemon.created_by AND pricemon.deactivate_status=0 AND pricemon.id = $row[0]";
		
		
		
	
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
	
		$sqlStationDetails = "select station_type,outlet_category from stations
		where id IN (select station_id from price_monitoring where id = $row[0])";
		$sqlStation = oci_parse($conn, $sqlStationDetails);
		$resStationDetails = oci_execute($sqlStation);
		$rowStationDetails = oci_fetch_row($sqlStation);
	
	
		echo "<tr><td>".$row2[0]."</td><td>".$row2[1]."</td><td>".$row2[2]."</td><td>".$row2[3]."</td><td><button class='btn btn-primary' type='button'
		 onclick=\"stockgain( $row[0],'$row2[0]','$row2[1]','$row2[2]','$row2[3]','$row2[4]','$rowStationDetails[0]','$rowStationDetails[1]')\"
		> Prices</button></td></tr>";
	}
	
}
?>
