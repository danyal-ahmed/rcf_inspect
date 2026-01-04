<?php
    //require_once __DIR__ . '/db_connect.php';
    //$db = new DB_CONNECT();
	
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	session_start();
	
	$user_id = $_SESSION['user_id'];
	
    $sql_id1 = oci_parse($conn, "select max(id) from logs");			
	$res_id1 = oci_execute($sql_id1);
	$row_id1 = oci_fetch_row($sql_id1);
	$id = $row_id1[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Edit Storage Location',:user_id,CURRENT_TIMESTAMP,0,'Storage Locations')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$id=$_POST['id'];
$name=$_POST['loc_name'];
$loc_code=$_POST['loc_code'];
$latitude=$_POST['latitude'];
$longitude=$_POST['longitude'];
$location=$_POST['location'];

$sql1 = oci_parse($conn, "select * from storage_locations where storage_location_code='$loc_code' and is_deleted=0 and storage_location_id!=$id");
oci_execute($sql1);
$row1=oci_fetch_row($sql1);
	
if($row1[0]==''){
	$sql = oci_parse($conn, "update storage_locations set storage_location_name='$name',storage_location_code='$loc_code',
	lat='$latitude',lng='$longitude',storage_location_address='$location',
	update_date=CURRENT_DATE,updated_by=$user_id where storage_location_id=$id");
	$r = oci_execute($sql);
	oci_free_statement($sql);
	oci_close($conn);

	if($r){
		echo "Success";}
	else{
		echo "Unable to Execute";
	}
	
}
else{
	echo "Failed";
}
    




?>
