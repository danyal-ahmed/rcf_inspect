<?php

session_start();
$user_id = $_SESSION['user_id'];
$role = strtoupper($_SESSION['role']);

$db = "//172.16.28.29:1521/ORA11G";


if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
	//echo "Successfully connected to Oracle<br>";
} else {
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

if ($role == 'SUPER ADMIN' || $role == 'RETAIL CONSTRUCTION ADMIN' || $role == 'FACILITIES ADMIN') {
	echo "Success";
	die;
}

if ($role == 'ADMIN') {
	$sql_division_name = oci_parse($conn, "select distinct d.id,d.name from user_division ud, divisions d where ud.division_id=d.id and 
ud.is_deleted=0 and d.is_deleted=0 order by d.name asc");
	$res_division_name = oci_execute($sql_division_name);
} else {
// 	$sql_division_name = oci_parse($conn, "select distinct d.id,d.name from user_division ud, divisions d where ud.division_id=d.id and 
// ud.user_id= $user_id and ud.is_deleted=0 order by d.name asc");
$sql_division_name = oci_parse($conn, "select distinct id from USER_STATION us where us.user_id= $user_id and us.is_deleted=0");
	$res_division_name = oci_execute($sql_division_name);
}

$row = oci_fetch_row($sql_division_name);

if ($row[0] == null || $row[0] == '' || $row[0] == 0) {
	echo "Failed";
} else {
	echo "Success";
}
