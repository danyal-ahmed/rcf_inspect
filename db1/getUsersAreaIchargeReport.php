<?php

session_start();
$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
$role = $_SESSION['role'];

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
$user_role = $_POST['user_type_option'];
$dataArray = array();	


if($role == 'Admin'){
$sql_users = oci_parse($conn, "select distinct u.id,u.full_name from users u, user_division ud where u.id = ud.user_id and u.role_id='$user_role' and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where is_deleted=0) order by u.full_name asc");
$res_users= oci_execute($sql_users); } else{
$sql_users = oci_parse($conn, "select distinct u.id,u.full_name from users u, user_division ud where u.id = ud.user_id and u.role_id='$user_role' and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) order by u.full_name asc");
$res_users= oci_execute($sql_users); }
	
$row = oci_fetch_row($sql_users);
if($row[0]==null || $row[0]=='' || $row[0]==0){
	$data = array("user_id"=>$user_id,"user_name"=>$full_name); 
	array_push($dataArray, $data);
}
else{
	$res_users= oci_execute($sql_users);
	while($row = oci_fetch_row($sql_users)){
		$user_id = $row[0]; // salesarea ID of the station
		$user_name = $row[1]; // salesarea Name of the station
		
		$data = array("user_id"=>$user_id,"user_name"=>$user_name);
		array_push($dataArray, $data);
	} 
}	
	echo json_encode($dataArray);
?>
