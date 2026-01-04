<?php

session_start();
$user_id1 = $_SESSION['user_id'];
$role = $_SESSION['role'];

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

if(isset($_POST['user_name_option1']) && $_POST['user_name_option1'] != null && $_POST['user_name_option1'] != "" && $_POST['user_name_option1'] != "Select" ) // if user_name filter is set
{
	$user_id = $_POST['user_name_option1'];
}

if(isset($_POST['user_type_option1']) && $_POST['user_type_option1'] != null && $_POST['user_type_option1'] != "" && $_POST['user_type_option1'] != "Select" ) // if user_type filter is set
{
	$role_id = $_POST['user_type_option1'];
}

if(isset($_POST['fromDate'])  && $_POST['fromDate'] != null && $_POST['fromDate'] != "" ) // if from date filter is set
{
	$from_date = $_POST['fromDate'];
}

if(isset($_POST['toDate'])  && $_POST['toDate'] != null && $_POST['toDate'] != "" ) // if to date filter is set
{
	$to_date = $_POST['toDate'];
}

if($role == 'Admin'){
	$query = "select * from inspections where is_deleted=0 and stationid in (select distinct station_id from user_station where is_deleted=0)"; 
	} else
	{
	$query = "select * from inspections where is_deleted=0 and stationid in (select distinct station_id from user_station where user_id=$user_id1 and is_deleted=0)"; 
}

if($role == 'Admin'){
	$query2 = "select distinct stationId from inspections where is_deleted=0 and stationid in (select distinct station_id from user_station where is_deleted=0)"; 
	} else
	{
	$query2 = "select distinct stationId from inspections where is_deleted=0 and stationid in (select distinct station_id from user_station where user_id=$user_id1 and is_deleted=0)"; 
}
// if inspections are to be fetched for a spacific user
if(isset($user_id) && $user_id != null){
	$query = $query." and inspectedby = '$user_id' ";
	$query2 = $query2." and inspectedby = '$user_id' ";
}

// if inspections are to be fetched for a spacific role
if(isset($role_id) && $role_id != null){
	$query = $query." and inspectedby IN ( select id from users where role_id = '$role_id' )";
	$query2 = $query2." and inspectedby IN ( select id from users where role_id = '$role_id' )";
}

// if inspections are to be fetched for a spacific date range
if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){

	// dates format conversion
	$newFromDate = date('d-M-Y',strtotime($from_date));
	$newToDate = date('d-M-Y', strtotime($to_date));
	$query = $query." and inspection_date between '$newFromDate' and '$newToDate'";
	$query2 = $query2." and inspection_date between '$newFromDate' and '$newToDate'";
	}
	
// total inspections
$totalInspections= 0;
$sql = oci_parse($conn, $query);
$res = oci_execute($sql);
while($row = oci_fetch_row($sql)){
	$totalInspections++;
}

//total outlets/stations 
$totalOutlets= 0;
$sql2 = oci_parse($conn, $query2);
$res2 = oci_execute($sql2);
while($row2 = oci_fetch_row($sql2)){
	$totalOutlets++;
}

$data = array("totalInspections"=>$totalInspections,"totalOutlets"=>$totalOutlets);
array_push($dataArray, $data);
echo json_encode($dataArray);


?>
