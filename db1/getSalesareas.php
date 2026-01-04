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
 
$dataArray = array();

if($role == 'SUPER ADMIN' || $role == 'ADMIN' || $role == 'RETAIL CONSTRUCTION ADMIN' || $role == 'FACILITIES ADMIN')
{
$sql = oci_parse($conn, "select distinct s.id,s.name from sales_areas s, salesarea_user su where su.salesarea_id =s.id and su.is_deleted=0 and s.is_deleted=0 order by s.name asc");
$res = oci_execute($sql); 
} 
else
{
	$sql = oci_parse($conn, "SELECT distinct sa.id,sa.name from sales_areas sa
    JOIN salesarea_station st   ON sa.id = st.SALESAREA_ID
    JOIN user_station      us   ON st.STATION_ID = us.STATION_ID
WHERE
        us.user_id = ".$user_id."
    AND sa.is_deleted = 0
	AND sa.deactivate_status = 0
    AND st.is_deleted = 0
    AND us.is_deleted = 0
ORDER BY sa.name");
$res = oci_execute($sql); 
}

while($row = oci_fetch_row($sql)){
	$data = array("salesarea_id"=>$row[0],"salesarea_name"=>$row[1]);
	array_push($dataArray, $data);
}

echo json_encode($dataArray);
