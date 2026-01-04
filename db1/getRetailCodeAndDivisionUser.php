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

	$division_id = $_POST['division_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$division_id = implode(',',$division_id);
	}

	$outlet_code = $_POST['retail_code_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$outlet_code = implode("','",$outlet_code);
	}


	$dataArray = array();	
	
	if ($role == 'DIVISIONAL ENGINEER') {
		$sql_user_id = oci_parse($conn, "select distinct u.id,u.full_name from users u where u.is_deleted=0 and u.deactivate_status=0 and id=$user_id");
	}
	else 
	{
	$sql_user_id = oci_parse($conn, "select ud.user_id from user_division ud,users usr where ud.division_id in ($division_id) and ud.is_deleted=0 and ud.user_id = usr.id
	and ud.user_id IN(select user_id from user_station where is_deleted = 0 AND station_id IN
						( select id from stations where outlet_code in ('$outlet_code') AND is_deleted = 0)
					) and usr.is_deleted=0 and usr.DEACTIVATE_STATUS=0 and usr.department_id=" . $department['DEPARTMENT_ID'] . " order by usr.full_name asc");
	}
    $res_user_id= oci_execute($sql_user_id);
	
	while($row = oci_fetch_row($sql_user_id)){
		$sql_users = oci_parse($conn, "select id,full_name from users where id=$row[0] and is_deleted=0");
		$res_users= oci_execute($sql_users);
		$row2 = oci_fetch_row($sql_users);
		
		$user_id = $row2[0]; // salesarea ID of the station
		$user_name = $row2[1]; // salesarea Name of the station
		
		$data = array("user_id"=>$user_id,"user_name"=>$user_name);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
