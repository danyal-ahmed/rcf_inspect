<?php
    //require_once __DIR__ . '/db_connect.php';
    //$db = new DB_CONNECT();
	
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

    $name=$_POST['station_name'];
    $outlet_code=$_POST['outlet_code'];
    $station_type=$_POST['station_type'];
    $latitude=$_POST['latitude'];
    $longitude=$_POST['longitude'];
    $location=$_POST['location'];
    $outlet_category=$_POST['outlet_category'];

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
	
if($row1[0]==0){
	$sql = oci_parse($conn, 'INSERT INTO stations (id,name,outlet_code,latitude,longitude,station_type,location,outlet_category,is_deleted) VALUES 		(:id,:name,:outlet_code,:latitude,:longitude,:station_type,:location,:outlet_category,0)');
	oci_bind_by_name($sql, ':id', $id);	
	oci_bind_by_name($sql, ':name', $name);
	oci_bind_by_name($sql, ':outlet_code', $outlet_code);
	oci_bind_by_name($sql, ':latitude', $latitude);
	oci_bind_by_name($sql, ':longitude', $longitude);
	oci_bind_by_name($sql, ':station_type', $station_type);
	oci_bind_by_name($sql, ':location', $location);
	oci_bind_by_name($sql, ':outlet_category', $outlet_category);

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
