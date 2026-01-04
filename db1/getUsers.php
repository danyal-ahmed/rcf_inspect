<?php

session_start();
$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
$role = strtoupper($_SESSION['role']);

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
	//echo "Successfully connected to Oracle<br>";
} else {
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$dataArray = array();

//get department id
$sql = oci_parse($conn, "select DEPARTMENT_ID from DEPARTMENTS where DEPARTMENT_NAME='RCF'");
$res = oci_execute($sql);
$department = oci_fetch_assoc($sql);


if ($role == 'SUPER ADMIN' || $role == 'ADMIN' || $role == 'RETAIL CONSTRUCTION ADMIN' || $role == 'FACILITIES ADMIN') 
{
	$sql = oci_parse($conn, "select distinct u.id,u.full_name from users u where u.is_deleted=0 and u.deactivate_status=0 and u.department_id=" . $department['DEPARTMENT_ID'] . " order by u.full_name asc");
	$res = oci_execute($sql);
	
} elseif ($role == 'DIVISIONAL ENGINEER') {

	$sql = oci_parse($conn, "select distinct u.id,u.full_name from users u where u.is_deleted=0 and u.deactivate_status=0 and id=$user_id");
} else {
	// $sql = oci_parse($conn, "select distinct u.id,u.full_name from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) and u.department_id=" . $department['DEPARTMENT_ID'] . " order by u.full_name asc");
	$sql = oci_parse($conn, "select distinct u.id,u.full_name from users u, user_station us where u.id = us.user_id and u.is_deleted=0 and u.deactivate_status=0 and us.is_deleted=0 and us.station_id in (select distinct station_id from USER_STATION where user_id=$user_id and is_deleted=0) and u.department_id=" . $department['DEPARTMENT_ID'] . " order by u.full_name asc");

	
	$res = oci_execute($sql);
}

$row = oci_fetch_row($sql);
if ($row[0] == null || $row[0] == '' || $row[0] == 0) {
	$data = array("user_id" => $user_id, "user_name" => $full_name);
	array_push($dataArray, $data);
} else {
	$res = oci_execute($sql);
	while ($row = oci_fetch_row($sql)) {
		$data = array("user_id" => $row[0], "user_name" => $row[1]);
		array_push($dataArray, $data);
	}
}
echo json_encode($dataArray);
