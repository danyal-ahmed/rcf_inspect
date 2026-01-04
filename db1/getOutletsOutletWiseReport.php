<?php

session_start();
$user_id = $_SESSION['user_id'];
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
	
	
	
	if($role == 'Admin'){
	$sql = oci_parse($conn, "select distinct s.id, s.outlet_code from user_station us, stations s where us.station_id = s.id and us.is_deleted=0 order by s.outlet_code asc");
    $res = oci_execute($sql); } else{ 
	$sql = oci_parse($conn, "select distinct s.id, s.outlet_code from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0 order by s.outlet_code asc");
    $res = oci_execute($sql); }
	
	while($row = oci_fetch_row($sql)){
		$data = array("station_id"=>$row[0],"station_outlet_code"=>$row[1]);
		array_push($dataArray, $data);
	}
	
	echo json_encode($dataArray);
?>
