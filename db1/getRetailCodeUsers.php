<?php
session_start();
$user_id = $_SESSION['user_id'];
$role = strtoupper($_SESSION['role']);

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

//get department id
$sql = oci_parse($conn, "select DEPARTMENT_ID from DEPARTMENTS where DEPARTMENT_NAME='RCF'");
$res = oci_execute($sql);
$department = oci_fetch_assoc($sql);

	$outlet_code = $_POST['retailcode_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$outlet_code = implode("','",$outlet_code);
	}

	$dataArray = array();
	
	if ($role == 'DIVISIONAL ENGINEER') {
		$sql_users = oci_parse($conn, "select distinct u.id,u.full_name from users u where u.is_deleted=0 and u.deactivate_status=0 and id=$user_id");
	}
	else 
	{
	$sql_station_id = oci_parse($conn, "select id from stations where outlet_code in ('$outlet_code') and is_deleted=0");
    $res_station_id= oci_execute($sql_station_id);
	while($row0 = oci_fetch_row($sql_station_id)){
		$station_id[] = $row0[0];
	}
	$station_id_string = implode(',',$station_id);

	$sql_users = oci_parse($conn, "select id,full_name from users where id IN 
	(select distinct user_id from user_station where station_id in ($station_id_string) and is_deleted=0)
	and is_deleted=0 and DEACTIVATE_STATUS=0 and department_id=" . $department['DEPARTMENT_ID'] . " order by full_name asc");
	}
	$res_sql_users = oci_execute($sql_users);

	while($row2 = oci_fetch_row($sql_users)){
		
		$user_id = $row2[0]; // salesarea ID of the station
		$user_name = $row2[1]; // salesarea Name of the station
		
		$data = array("user_id"=>$user_id,"user_name"=>$user_name);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
