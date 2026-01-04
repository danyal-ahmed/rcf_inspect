<?php


session_start();

$db = "//172.16.28.29:1521/ORA11G";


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

$query_PageDetail = "select distinct s.name, s.outlet_code, d.name, sa.name,  i.inspection_id, s.station_type, s.outlet_category, i.inspection_date, i.inspectiontime from stations s, inspections i, sales_areas sa, salesarea_station ss, divisions d where i.stationid = s.id and s.id = ss.station_id and ss.salesarea_id = sa.id and sa.division_id = d.id and i.is_deleted=0 and i.deactivate_status=0" ;

// if inspections are to be fetched for a specific user
if(isset($user_id) && $user_id != null){
	
	$query_PageDetail = $query_PageDetail." and i.inspectedby = '$user_id' ";
}

// if inspections are to be fetched for a specific station
if(isset($station) && $station != null){
	
	$query_PageDetail = $query_PageDetail." and i.stationid = $station ";
}

// if inspections are to be fetched for a specific date range
if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){

	// dates format conversion
	$newFromDate = date('d-M-Y',strtotime($from_date));
	$newToDate = date('d-M-Y', strtotime($to_date));
	
	$query_PageDetail = $query_PageDetail." and i.inspection_date between '$newFromDate' and '$newToDate' ";
	
	}
	
//if retails code of station is set
if(isset($outlet_code) && $outlet_code != null){
	
	$query_PageDetail = $query_PageDetail." and s.outlet_code = '$outlet_code' ";
}

//if sales area filter is set
if(isset($sales_area) && $sales_area != null){
	
	$query_PageDetail = $query_PageDetail." and sa.id = '$sales_area' ";
}

//if division filter is set
if(isset($division) && $division != null)
{
	
	$query_PageDetail = $query_PageDetail." and d.id = '$division' ";			
					
}

$_SESSION['InspectionDetailsQuery'] = $query_PageDetail; //saving query that fetches inspection and other details.

$sql = oci_parse($conn, $query_PageDetail);
$res = oci_execute($sql);

while($row = oci_fetch_row($sql)){		
/*
	$query_PageDetailAll = "select st.outlet_code,st.name,div.name, sale_st.salesarea_id, sale.name FROM stations st, divisions div, salesarea_station sale_st, sales_areas sale 
	WHERE sale_st.station_id = st.id and  sale_st.station_id = $row[0] AND sale.id = sale_st.salesarea_id AND sale.division_id = div.id order by st.id";
		
	$sql2 = oci_parse($conn, $query_PageDetailAll);		
	$res2 = oci_execute($sql2);

	$row2 = oci_fetch_row($sql2);*/


	echo "<tr><td>".$row[0]."</td><td>".$row[1]."</td><td>".$row[2]."</td><td>".$row[3]."</td><td><button class='btn btn-primary' type='button' 
		onclick=\"inspection('$row[4]','$row[0]','$row[1]','$row[3]','$row[2]','$row[7]','$row[8]','$row[5]','$row[6]')\"> Gain/Loss </button></td></tr>";
		
	
}


?>
