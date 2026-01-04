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

if($role == 'SUPER ADMIN' || $role == 'RETAIL CONSTRUCTION ADMIN' || $role == 'FACILITIES ADMIN')
{
	echo "Success";die;
}
 
if($role == 'ADMIN')
{
$sql = oci_parse($conn, "select distinct s.id,s.name from sales_areas s, salesarea_user su where su.salesarea_id =s.id and su.is_deleted=0 and s.is_deleted=0 order by s.name asc");
$res = oci_execute($sql); 
} 
else
{
	$sql = oci_parse($conn, "select distinct id from USER_STATION us where us.user_id= $user_id and us.is_deleted=0");
	$res = oci_execute($sql); 
}

$row = oci_fetch_row($sql);
if($row[0]==null || $row[0]=='' || $row[0]==0){
	echo "Failed";
}else{
	echo "Success";
}

?>
