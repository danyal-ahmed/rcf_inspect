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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Station',:user_id,CURRENT_TIMESTAMP,0,'Stations')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

    $name=$_POST['station_name'];
    $outlet_code=$_POST['outlet_code'];
    $cng_code=$_POST['cng_code'];
    $station_type=$_POST['station_type'];
    $latitude=$_POST['latitude'];
    $longitude=$_POST['longitude'];
    $location=$_POST['location'];
    $outlet_category=$_POST['outlet_category'];
    $status=$_POST['status'];
    


//$id_count = 10;
$sql_id = oci_parse($conn, "select max(id) from stations");
oci_execute($sql_id);
$row_id=oci_fetch_row($sql_id);
$id=$row_id[0]+1;

$sql1 = oci_parse($conn, "select id from stations where name='$name' or outlet_code='$outlet_code' and is_deleted=0");
oci_execute($sql1);
    //$res1 = pg_query($sql1) or die ($sql1);
	//$row1=oci_fetch_row($sql1);
$row1=oci_fetch_row($sql1);
	
if(empty($row1[0])){
	$sql = oci_parse($conn, 'INSERT INTO stations (id,name,outlet_code,cng_code,latitude,longitude,station_type,location,outlet_category,is_deleted,creation_date,created_by,status) VALUES 
	(:id,:name,:outlet_code,:cng_code,:latitude,:longitude,:station_type,:location,:outlet_category,0,CURRENT_TIMESTAMP,:created_by,:status)');

	oci_bind_by_name($sql, ':id', $id);	
	oci_bind_by_name($sql, ':name', $name);
	oci_bind_by_name($sql, ':outlet_code', $outlet_code);
	oci_bind_by_name($sql, ':cng_code', $cng_code);
	oci_bind_by_name($sql, ':latitude', $latitude);
	oci_bind_by_name($sql, ':longitude', $longitude);
	oci_bind_by_name($sql, ':station_type', $station_type);
	oci_bind_by_name($sql, ':location', $location);
	oci_bind_by_name($sql, ':outlet_category', $outlet_category);
	oci_bind_by_name($sql, ':created_by', $user_id);
	oci_bind_by_name($sql, ':status', $status);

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
	$err = oci_error();
	echo "Failed ".$err['text'];
}
    




?>
