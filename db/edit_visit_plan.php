<?php
session_start();
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	$user_id = $_SESSION['user_id'];
	
    $sql_id1 = oci_parse($conn, "select max(id) from logs");			
	$res_id1 = oci_execute($sql_id1);
	$row_id1 = oci_fetch_row($sql_id1);
	$id = $row_id1[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Edit Visit Plan',:user_id,CURRENT_TIMESTAMP,0,'Visit Plans')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$id=$_POST['id'];
$loc_code=$_POST['loc_code'];
$loc_type=$_POST['loc_type'];
$visit_date=$_POST['visit_date'];
$visit_time=$_POST['visit_time'];
$userid=$_POST['userid'];

$station_id = 0;
$storage_loc_id = 0;


if($loc_type=='station'){
	$sql_check2 = oci_parse($conn, "select id from stations where outlet_code='$loc_code' and is_deleted=0");
	$result2 = oci_execute($sql_check2);
	$row2 = oci_fetch_row($sql_check2);
	if(!empty($row2[0])){
		$station_id = $row2[0];
	}else{
		$station_id = 0;
	}
}else if($loc_type=='storage'){
	$sql_check2 = oci_parse($conn, "select storage_location_id from storage_locations where storage_location_code='$loc_code' and is_deleted=0");
	$result2 = oci_execute($sql_check2);
	$row2 = oci_fetch_row($sql_check2);
	if(!empty($row2[0])){
		$storage_loc_id = $row2[0];
	}else{
		$storage_loc_id = 0;
	}	
}

$sql = oci_parse($conn, "update visit_plans set user_id=$userid,
station_id=$station_id,loc_id=$storage_loc_id,
visit_date='$visit_date',visit_time='$visit_time',
update_date=CURRENT_DATE,updated_by=$user_id where visit_plan_id=$id");
$res = oci_execute($sql);

if($res){
	echo "Success";
}
else{
	$e = oci_error($sql);
    echo "Error: " . $e['message'];
}

?>
