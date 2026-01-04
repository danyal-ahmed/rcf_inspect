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
	/*$queryretail = "select id from stations where outlet_code='$outlet_code';";
	$sqlretail = oci_parse($conn, $queryretail);
	$resretail = oci_execute($queryretail);
	$rowretail = oci_fetch_row($queryretail);
	$station1 = $rowretail[0];*/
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

$query = "select distinct stations.name, stations.outlet_code, divisions.name, sales_areas.name from stations, salesarea_station, sales_areas, divisions where stations.id = salesarea_station.station_id and salesarea_station.salesarea_id = sales_areas.id and sales_areas.division_id = divisions.id ";

// if inspections are to be fetched for a specific station
if(isset($station) && $station != null){
	$query = $query."  and stations.id = $station "; 
}

//if retails code of station is set
if(isset($outlet_code) && $outlet_code != null && $station == null){
	$query = $query."  and stations.outlet_code = '$outlet_code' "; 
}
// if inspections are to be fetched for a specific date range
/*if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){
	
	// dates format conversion
	$newFromDate = date('d-M-Y',strtotime($from_date));
	$newToDate = date('d-M-Y', strtotime($to_date));
	$query = $query." and purch.created_date between '$newFromDate' and '$newToDate'";
}
*/	

//if sales area filter is set
if(isset($sales_area) && $sales_area != null){
	if($station==null && $outlet_code==null){
	$query = $query."  and stations.id in (select salesarea_station.station_id from salesarea_station where salesarea_id = $sales_area) "; } else if($station!=null && $outlet_code==null){
	$query = $query."  and stations.id = $station "; } else if($station==null && $outlet_code!=null){
	$query = $query."  and stations.outlet_code = '$outlet_code' "; }
}

//if division filter is set
if(isset($division) && $division != null){
	if($station==null && $outlet_code==null){
	$query = $query."  and stations.id in (select salesarea_station.station_id from salesarea_station where salesarea_station.salesarea_id in (select id from sales_areas where division_id = $division)) "; } else if($station!=null && $outlet_code==null){
	$query = $query."  and stations.id = $station "; } else if($station==null && $outlet_code!=null){
	$query = $query."  and stations.outlet_code = '$outlet_code' "; }
}

//file_put_contents("aabbcc.txt",$query);
$_SESSION['query']=$query;
$sql = oci_parse($conn, $query);
$res = oci_execute($sql);

while($row = oci_fetch_row($sql)){
	echo "<tr><td>".$row[0]."</td><td>".$row[1]."</td><td>".$row[2]."</td><td>".$row[3]."</td><td><button class='btn btn-primary' type='button'
	 onclick=\"stockgain('$row[0]','$row[1]','$row[2]','$row[3]','$from_date','$to_date')\"
	> SAP SALES</button></td></tr>";
}
	
?>
