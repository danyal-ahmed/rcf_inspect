<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	$user_id = $_SESSION['user_id'];
 
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$allow_user_id=$_POST['allow_user_id'];
$fir_station_id=$_POST['fir_station_id'];
$ucnvro_station_id=$_POST['ucnvro_station_id'];

if(isset($_POST['fir_fields'])) $fir_fields=$_POST['fir_fields'];
if(isset($_POST['ucnvro_fields'])) $ucnvro_fields=$_POST['ucnvro_fields'];

$sql = oci_parse($conn, "update next_inspection_edit set is_deleted = 1 where user_id=$allow_user_id and is_deleted = 0 ");
$res01 = oci_execute($sql);

$error = 0;

if(isset($fir_fields) && sizeof($fir_fields) > 0) {
	foreach($fir_fields as $value) {

		
		$sql = oci_parse($conn, "INSERT INTO next_inspection_edit
										(inspection_type,station_id,user_id,field_name,is_allowed,allowed_by,allowed_date) 
								VALUES   ('FIR',:station_id,:user_id,:field_name,1,:allowed_by,CURRENT_DATE)");
		oci_bind_by_name($sql, ':station_id', $fir_station_id);
		oci_bind_by_name($sql, ':user_id', $allow_user_id);
		oci_bind_by_name($sql, ':field_name', $value);
		oci_bind_by_name($sql, ':allowed_by', $user_id);
		
		$res01 = oci_execute($sql);

		if(!$res01){
			$error = 1;
		}
	}
}

if(isset($ucnvro_fields) && sizeof($ucnvro_fields) > 0) {
	foreach($ucnvro_fields as $value) {

		
		$sql = oci_parse($conn, "INSERT INTO next_inspection_edit
										(inspection_type,station_id,user_id,field_name,is_allowed,allowed_by,allowed_date) 
								VALUES   ('UCNVRO',:station_id,:user_id,:field_name,1,:allowed_by,CURRENT_DATE)");
		oci_bind_by_name($sql, ':station_id', $ucnvro_station_id);
		oci_bind_by_name($sql, ':user_id', $allow_user_id);
		oci_bind_by_name($sql, ':field_name', $value);
		oci_bind_by_name($sql, ':allowed_by', $user_id);
		
		$res01 = oci_execute($sql);

		if(!$res01){
			$error = 1;
		}
	}
}



if($error == 0){
	echo "Success";
}
else{
	echo "Failed";
}

?>
