<?php

session_start();

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
$dataArray = array();

$station_id=null; $from_date=null; $to_date=null;

if(isset($_POST['outlet_code_option1']) && $_POST['outlet_code_option1'] != null && $_POST['outlet_code_option1'] != "" && $_POST['outlet_code_option1'] != "Select" ) // if user_name filter is set
{
	$station_id = $_POST['outlet_code_option1'];
}
$query="select id,name from stations where is_deleted=0 AND id=$station_id";
//$query_station1="select id from sales_areastation where is_deleted=0 AND id=$station_id";
//$query_station2="select name from stations where is_deleted=0 AND id=$id ";


if(isset($_POST['fromDate'])  && $_POST['fromDate'] != null && $_POST['fromDate'] != "" ) // if from date filter is set
{
	$from_date = $_POST['fromDate'];
}

if(isset($_POST['toDate'])  && $_POST['toDate'] != null && $_POST['toDate'] != "" ) // if to date filter is set
{
	$to_date = $_POST['toDate'];
}
//$query = "select * from inspections where is_deleted=0";


 $station_id="";
 $stationName="";
 //$salesarea="";
 //$div="";
 //$user="";
//$query2 = "select count(distinct stationid) from inspections where is_deleted=0";

// if inspections are to be fetched for a spacific user
//if(isset($station_id) && $station_id != null){
	//$query = $query." and stationid = '$station_id' ";

	//$query2 = $query2." and stationid = '$station_id' ";
//}

// if inspections are to be fetched for a spacific date range
if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){

	// dates format conversion
	$newFromDate = date('d-M-Y',strtotime($from_date)); // d-M-Y = 01-JUL-2017
	$newToDate = date('d-M-Y', strtotime($to_date)); // d-M-Y = 01-JUL-2017
	$query = $query." and inspection_date between '$newFromDate' and '$newToDate'";
	//$query2 = $query2." and inspection_date between '$newFromDate' and '$newToDate'";
	}
	
// total inspections
//$totalInspections= 0;
//$sql = oci_parse($conn, $query);
//$res = oci_execute($sql);
//while($row = oci_fetch_row($sql)){
	//$totalInspections++;
//}

//total outlets/stations 
//$query2 = "select name from stations where id = $station_id";
$sql_outlet = oci_parse($conn, $query_outlet);
$res_outlet = oci_execute($sql_outlet);
$row_outlet = oci_fetch_row($sql_outlet);

//$sql_station1 = oci_parse($conn, $query_station1);
//$res_station1 = oci_execute($sql_station1);
//$row_station1 = oci_fetch_row($sql_station1);

//$sql_station2 = oci_parse($conn, $query_station2);
//$res_station2 = oci_execute($sql_station2);
//$row_station2 = oci_fetch_row($sql_station2);

$station_Id = $row_outlet[0];
$stationName=$row_outlet[1];
//$salesarea=$row2[2];
//$div=$row2[3];
//$user=$row2[4];

//$data = array("totalInspections"=>$totalInspections,"number_of_outlets"=>$number_of_outlets);
//$data = array("outlet_code"=>$outlet_code,"outlet_name"=>$outlet_name,"salesarea"=>$salesarea,"div"=>$div,"user"=>$user);
$data = array("stationName"=>$stationName);
array_push($dataArray, $data);
echo json_encode($dataArray);


?>
